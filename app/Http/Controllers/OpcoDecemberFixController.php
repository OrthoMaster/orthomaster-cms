<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Services\Opco\OpcoDecemberFixService;
use App\Services\Opco\OpcoInvoiceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * CMS (admin) — /admin/dashboard/opco-decembre : conventions OPCO-EP de décembre à corriger
 * (fin de formation au 30/12), une par une : aperçu du devis, remplacement du devis, nouvelle facture.
 */
class OpcoDecemberFixController extends Controller
{
    public function __construct(private OpcoDecemberFixService $fix) {}

    /** GET /admin/dashboard/opco-decembre */
    public function index()
    {
        abort_unless(InvoiceController::canManageOpco(), 403);

        $toDelete = $this->fix->invoicesToDeleteInOdoo();

        return view('dashboard.opco-decembre.index', [
            'rows'     => $this->fix->rows(),
            'toDelete' => $toDelete,
            'newNos'   => \App\Models\Invoice::whereIn('id', $toDelete->pluck('replaced_by_id'))->pluck('no', 'id'),
        ]);
    }

    /** GET /admin/dashboard/opco-decembre/{contract}/apercu — PDF du devis corrigé, rien n'est enregistré */
    public function preview(Request $request, int $contractId)
    {
        abort_unless(InvoiceController::canManageOpco(), 403);
        $contract = $this->contract($contractId);

        try {
            $pdf = $this->fix->devisContent($contract, (string) $request->query('signature'), (string) $request->query('signatory'));
        } catch (Throwable $e) {
            return response('Aperçu impossible : ' . e($e->getMessage()), 422);
        }

        return response($pdf, 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $contract->no . '-apercu.pdf"',
        ]);
    }

    /** POST /admin/dashboard/opco-decembre/{contract}/devis — enregistre le devis corrigé */
    public function replaceDevis(Request $request, int $contractId)
    {
        abort_unless(InvoiceController::canManageOpco(), 403);
        $contract = $this->contract($contractId);

        try {
            $this->fix->replaceDevis($contract, (string) $request->input('signature'), (string) $request->input('signatory'));
        } catch (Throwable $e) {
            Log::error($e->getMessage(), ['contract-' . $contractId, 'opco-dec-devis']);
            return back()->with('message', "Devis {$contract->no} non remplacé : " . $e->getMessage())->with('alert-type', 'error');
        }

        return back()->with('message', "Devis {$contract->no} remplacé (dates corrigées). Vous pouvez recréer la facture.")->with('alert-type', 'success');
    }

    /** POST /admin/dashboard/opco-decembre/{contract}/facture — nouvelle facture datée de la fin corrigée */
    public function reissueInvoice(int $contractId)
    {
        abort_unless(InvoiceController::canManageOpco(), 403);
        $contract = $this->contract($contractId);

        try {
            $result = $this->fix->reissueInvoice($contract);
        } catch (Throwable $e) {
            Log::error($e->getMessage(), ['contract-' . $contractId, 'opco-dec-invoice']);
            return back()->with('message', "Facture de {$contract->no} non recréée : " . $e->getMessage())->with('alert-type', 'error');
        }

        $message = "Facture {$result['new']->no} créée pour {$contract->no}.";
        if ($result['old']) {
            $message .= " L'ancienne facture {$result['old']->no} est à supprimer dans Odoo.";
        }

        return back()->with('message', $message)->with('alert-type', 'success');
    }

    private function contract(int $id): Contract
    {
        return Contract::where('id', $id)
            ->where('organization', OpcoInvoiceService::ORGANIZATION)
            ->where('type', 'signed')
            ->firstOrFail();
    }
}
