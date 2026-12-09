<?php

namespace App\Services\Opco;

use App\Http\Controllers\GeneratePdfController;
use App\Models\Cart;
use App\Models\Company;
use App\Models\Contract;
use App\Models\FundingOrganization;
use App\Models\Invoice;
use App\Models\User;
use App\Organization;
use App\Status;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

/**
 * Correction des conventions OPCO-EP signées en décembre AVANT la règle du 30 décembre
 * (OpcoInvoiceService::trainingEnd) : leur devis porte une fin de formation à signature + 1 mois
 * et leur facture est datée de janvier de l'année suivante.
 *
 * Une convention à la fois, depuis le CMS (admin) :
 *  1. aperçu du devis refait (mêmes contenu, signature et signataire, dates corrigées) — rien n'est enregistré ;
 *  2. « Remplacer le devis » : nouveau PDF sur S3, contracts.document mis à jour, ancien fichier gardé
 *     (contracts.devis_previous_document) ; aucun e-mail ;
 *  3. « Recréer la facture » (après 2) : nouvelle facture Odoo datée du 30/12, l'ancienne est marquée
 *     invoices.replaced_by_id → à supprimer à la main dans Odoo (repasser en brouillon puis supprimer).
 */
class OpcoDecemberFixService
{
    public function __construct(
        private OpcoInvoiceService $opco,
        private GeneratePdfController $pdf,
    ) {}

    /* ===================================================================
     * Conventions concernées
     * =================================================================== */

    /** Fin de formation selon l'ancienne règle (signature + 1 mois), pour repérer les conventions à corriger. */
    public function legacyEnd(Contract $contract): Carbon
    {
        return $this->opco->signedAt($contract)->copy()->setTimezone('Europe/Paris')->addMonth()->startOfDay();
    }

    /**
     * Conventions OPCO-EP actives à corriger : la fin de formation change avec la règle du 30 décembre ET
     * leur facture a été faite avec l'ancienne règle (invoices.sent_at = ancienne fin de formation),
     * ou la correction est en cours / faite (pour suivre l'avancement). Les conventions signées après la
     * mise en place de la règle ont déjà les bonnes dates et n'apparaissent pas.
     */
    public function contracts(): Collection
    {
        $contracts = Contract::where('organization', OpcoInvoiceService::ORGANIZATION)
            ->where('type', 'signed')
            ->where('status', Status::ACTIVE->value)
            ->where('created_at', '>=', now()->subMonths(13))
            ->orderBy('id')
            ->get()
            ->filter(fn (Contract $c) => !$this->legacyEnd($c)->isSameDay(OpcoInvoiceService::trainingEnd($this->opco->signedAt($c))));

        $invoices = Invoice::whereIn('id', $contracts->pluck('invoice_id')->filter())->get()->keyBy('id');
        $fixedIds = Invoice::whereIn('replaced_by_id', $invoices->keys())->pluck('replaced_by_id')->flip();

        return $contracts->filter(function (Contract $c) use ($invoices, $fixedIds) {
            if ($c->devis_corrected_at) {
                return true;
            }
            $invoice = $c->invoice_id ? ($invoices[$c->invoice_id] ?? null) : null;
            if (!$invoice) {
                return false; // pas encore facturée : la tâche du jour la fera avec la bonne date
            }

            return isset($fixedIds[$invoice->id])
                // ±1 jour : l'ancienne date était calculée en UTC, celle-ci à l'heure de Paris
                || ($invoice->sent_at && abs(Carbon::parse(Carbon::parse($invoice->sent_at)->format('Y-m-d'))
                    ->diffInDays(Carbon::parse($this->legacyEnd($c)->format('Y-m-d')), false)) <= 1);
        })->values();
    }

    /** Une ligne de l'écran par convention. */
    public function rows(): Collection
    {
        $contracts = $this->contracts();
        $companies = Company::whereIn('id', $contracts->pluck('company_id')->filter()->unique())->get()->keyBy('id');
        $invoices = Invoice::whereIn('id', $contracts->pluck('invoice_id')->filter())->get()->keyBy('id');
        $replaced = Invoice::whereIn('replaced_by_id', $invoices->keys())->get()->groupBy('replaced_by_id');

        return $contracts->map(function (Contract $c) use ($companies, $invoices, $replaced) {
            $signedAt = $this->opco->signedAt($c);
            $invoice = $c->invoice_id ? ($invoices[$c->invoice_id] ?? null) : null;
            $signer = User::find($c->created_by);

            return (object) [
                'contract'       => $c,
                'company'        => $companies[$c->company_id]->name ?? '—',
                'signed_at'      => $signedAt->copy()->setTimezone('Europe/Paris'),
                'legacy_end'     => $this->legacyEnd($c),
                'new_end'        => OpcoInvoiceService::trainingEnd($signedAt),
                'invoice'        => $invoice,
                // La facture actuelle est déjà la bonne si elle en remplace une ancienne
                'invoice_fixed'  => $invoice && isset($replaced[$invoice->id]),
                'old_invoices'   => $invoice ? ($replaced[$invoice->id] ?? collect()) : collect(),
                'signatures'     => $this->signatureCandidates($c),
                'signatory'      => $signer ? trim($signer->first_name . ' ' . $signer->name) : '',
            ];
        });
    }

    /** Anciennes factures remplacées : à supprimer à la main dans Odoo. */
    public function invoicesToDeleteInOdoo(): Collection
    {
        return Invoice::whereNotNull('replaced_by_id')->orderBy('id')->get();
    }

    /* ===================================================================
     * Signature d'origine
     * =================================================================== */

    /**
     * L'image de la signature est sur S3 (signatures/AAAA/MM/JJ/<uuid>.png, enregistrée juste avant la
     * convention) mais son adresse n'est pas gardée en base : on propose les images du jour de la signature
     * les plus proches de l'heure de la convention, à vérifier à l'écran.
     *
     * @return array<int, array{url: string, at: string, gap: int}>
     */
    public function signatureCandidates(Contract $contract): array
    {
        return Cache::remember('opco-dec-sig-' . $contract->id, 600, function () use ($contract) {
            $signedAt = Carbon::parse($contract->getRawOriginal('created_at'));
            $disk = Storage::disk('s3');
            $out = [];

            try {
                foreach ($disk->files('signatures/' . $signedAt->format('Y/m/d')) as $path) {
                    $at = Carbon::createFromTimestamp($disk->lastModified($path));
                    $gap = $at->diffInSeconds($signedAt, false); // > 0 : image avant la convention
                    if ($gap < -300) {
                        continue; // enregistrée bien après la convention : pas la sienne
                    }
                    $out[] = ['url' => $disk->url($path), 'at' => $at->setTimezone('Europe/Paris')->format('d/m/Y H:i:s'), 'gap' => abs((int) $gap)];
                }
            } catch (Throwable $e) {
                Log::warning('OPCO décembre : signatures illisibles — ' . $e->getMessage(), ['contract-' . $contract->id]);
            }

            usort($out, fn ($a, $b) => $a['gap'] <=> $b['gap']);

            return array_slice($out, 0, 3);
        });
    }

    /* ===================================================================
     * Devis corrigé
     * =================================================================== */

    /** PDF du devis refait (dates corrigées), sans rien enregistrer. */
    public function devisContent(Contract $contract, string $signatureUrl, string $signatory): string
    {
        $this->assertSignature($signatureUrl);
        $signatory = trim($signatory);
        if ($signatory === '') {
            throw new RuntimeException('Indiquez le nom du signataire.');
        }

        $cart = Cart::with(['members', 'items', 'items.package'])->find($contract->cart_id);
        if (!$cart) {
            throw new RuntimeException("Convention {$contract->no} : panier introuvable.");
        }
        $group = $cart->groupItemsByDurationBestFit(Organization::OPCO_MAX_DURATION->value)
            ->get($this->opco->dossierIndex($contract));
        if (!$group) {
            throw new RuntimeException("Convention {$contract->no} : dossier introuvable dans le panier.");
        }
        $company = $contract->company_id ? Company::find($contract->company_id) : null;
        if (!$company) {
            throw new RuntimeException("Convention {$contract->no} : entreprise introuvable.");
        }

        $signedAt = $this->opco->signedAt($contract)->copy()->setTimezone('Europe/Paris');
        $end = OpcoInvoiceService::trainingEnd($signedAt)->format('d/m/Y');
        $organizationId = FundingOrganization::where('name', OpcoInvoiceService::ORGANIZATION)->value('id') ?? 1;

        // Mêmes paramètres qu'à la signature (API\ContractController), seules les dates changent
        return $this->pdf->quotationTemp(
            $cart->id,
            $contract->no,
            $signedAt->format('d/m/Y'),
            $end,
            $company,
            $signedAt->format('d/m/Y') . ' - ' . $end,
            $organizationId,
            $cart->members,
            $group,
            Organization::OPCO_UNIT_PRICE->value,
            (float) ($cart->tva ?? setting('system.tva')),
            $cart->calculateGroupDuration($group),
            $signatureUrl,
            $signatory,
            'content'
        );
    }

    /** Enregistre le devis corrigé (nouveau fichier) et le met sur la convention. Aucun e-mail. */
    public function replaceDevis(Contract $contract, string $signatureUrl, string $signatory): string
    {
        $content = $this->devisContent($contract, $signatureUrl, $signatory);

        $path = 'quotations_signed/' . $contract->cart_id . '/' . $contract->no . '-corrige-' . now()->format('YmdHis') . '.pdf';
        if (!Storage::disk('s3')->put($path, $content)) {
            throw new RuntimeException("Convention {$contract->no} : devis non enregistré.");
        }
        $url = Storage::disk('s3')->url($path);

        // Sans toucher updated_at (tableau de bord commercial)
        $contract->timestamps = false;
        $contract->devis_previous_document = $contract->devis_previous_document ?: $contract->document;
        $contract->document = $url;
        $contract->devis_corrected_at = now();
        $contract->save();

        Log::info('OPCO décembre : devis remplacé', ['contract-' . $contract->id, $url]);

        return $url;
    }

    /* ===================================================================
     * Facture recréée
     * =================================================================== */

    /**
     * Nouvelle facture datée de la fin de formation corrigée ; l'ancienne (s'il y en a une) est marquée
     * remplacée et reste dans Odoo jusqu'à sa suppression à la main.
     *
     * @return array{old: ?Invoice, new: Invoice}
     */
    public function reissueInvoice(Contract $contract): array
    {
        if (!$contract->devis_corrected_at) {
            throw new RuntimeException("Convention {$contract->no} : remplacez d'abord le devis.");
        }

        $old = $contract->invoice_id ? Invoice::find($contract->invoice_id) : null;
        if ($old) {
            if ($old->certification || (int) $old->sent_cnt > 0) {
                throw new RuntimeException("Facture {$old->no} : attestation déjà faite ou certificats envoyés, correction à faire à la main.");
            }
            if (Invoice::where('replaced_by_id', $old->id)->exists()) {
                throw new RuntimeException("La facture {$old->no} est déjà la facture corrigée.");
            }
        }

        // Détacher l'ancienne facture, puis créer la nouvelle (Odoo + PDF) ; en cas d'échec, on rattache l'ancienne.
        $contract->timestamps = false;
        $contract->invoice_id = null;
        $contract->save();

        try {
            $new = $this->opco->issueForContract($contract->fresh());
        } catch (Throwable $e) {
            if ($old) {
                DB::table('contracts')->where('id', $contract->id)->whereNull('invoice_id')->update(['invoice_id' => $old->id]);
            }
            throw $e;
        }

        if ($old) {
            $old->update(['replaced_by_id' => $new->id, 'sent_at' => null]);
        }

        Log::info('OPCO décembre : facture recréée', ['contract-' . $contract->id, 'old' => $old?->no, 'new' => $new->no]);

        return ['old' => $old, 'new' => $new];
    }

    /* ===================================================================
     * Divers
     * =================================================================== */

    /** Seules nos images de signature (S3 signatures/…) peuvent être mises dans le devis. */
    private function assertSignature(string $url): void
    {
        $prefix = Storage::disk('s3')->url('signatures/');
        if (!str_starts_with($url, $prefix) || !preg_match('#\.png$#i', $url)) {
            throw new RuntimeException('Signature non valide.');
        }
    }
}
