<?php

use Illuminate\Http\Request;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\API\AiController;
use App\Http\Controllers\AuthCompanyRequestController;
use App\Http\Controllers\ContentController;
use App\Http\Controllers\HealthcareProfessionalController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Booking\AppointmentController;
use App\Http\Controllers\BrochureController;
use App\Http\Controllers\BrochureDemoController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DailyQuestionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DashboardDailyActionController;
use App\Http\Controllers\CongressPublicController;
use App\Http\Controllers\DashboardCongressController;
use App\Http\Controllers\DashboardEventController;
use App\Http\Controllers\DashboardLessonController;
use App\Http\Controllers\DashboardLessonFollowUpController;
use App\Http\Controllers\DashboardPharmaController;
use App\Http\Controllers\DashboardPharmaContentController;
use App\Http\Controllers\PharmaScreenController;
use App\Http\Controllers\SatisfactionPublicController;
use App\Http\Controllers\DashboardReportController;
use App\Http\Controllers\DashboardUserController;
use App\Http\Controllers\DashboardVideoAdsController;
use App\Http\Controllers\DashboardVideoViewsController;
use App\Http\Controllers\GenerateDocumentController;
use App\Http\Controllers\GuideController;
use App\Http\Controllers\InfographicController;
use App\Http\Controllers\IntEmpTrackerController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\InvoiceTestController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\MktShortLinkController;
use App\Http\Controllers\MktToolsController;
use App\Http\Controllers\NotificationTestController;
use App\Http\Controllers\PodcastController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductPreDataController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\SaleAssignmentController;
use App\Http\Controllers\TrainingPermissionController;
use App\Http\Controllers\WebController;
use App\Http\Controllers\Booking\ConfigController;
use App\Http\Controllers\Booking\ConversationController;
use App\Http\Controllers\Booking\ExpertSetupController;
use App\Http\Controllers\Booking\ExpertShowcaseController;
use App\Http\Controllers\Booking\OfferImageController;
use App\Http\Controllers\Booking\PlacesController;
use App\Http\Controllers\Booking\RevenueController;
use App\Http\Controllers\Booking\BookingInvoiceController;
use Illuminate\Support\Facades\Route;
use TCG\Voyager\Facades\Voyager;

Route::group(['prefix' => 'admin'], function () {
    Voyager::routes();
});

// Sous-domaine des pages partenaires : racine → page de démonstration (avant la route générique).
Route::domain(config('brochures.domain'))->get('/', fn () => redirect('/demo'))->name('brochures.home');

/*
 * Écrans Pharma (PWA au comptoir) : à la racine du sous-domaine (avant la route générique « / »),
 * sous /pharma ailleurs (local, cms.). Les données passent par /api/pharma/*.
 */
$pharmaScreen = function () {
    Route::get('/', [PharmaScreenController::class, 'show'])->name('home');
    Route::get('/manifest.webmanifest', [PharmaScreenController::class, 'manifest'])->name('manifest');
    Route::get('/sw.js', [PharmaScreenController::class, 'serviceWorker'])->name('sw');
};
Route::domain(config('pharma.domain'))->name('pharma.')->group($pharmaScreen);
Route::prefix('pharma')->name('pharma.local.')->group($pharmaScreen);

// Boutique OrthoMaster Shop (avant la route générique « / »).
require __DIR__ . '/shop.php';

Route::get('/', function () {
    $domain = request()->getHost();

    if ($domain === 'cms.orthomaster.fr') {
        return redirect('/admin');
    }

    if ($domain === 'auth.orthomaster.fr') {
        return redirect('/register');
    }

    if ($domain === 'expert.orthomaster.fr') {
        return redirect('/demo');
    }

    return redirect()->away('https://orthomaster.fr', 301);
});


Route::get('/login', function () {
    return redirect()->route('voyager.login');
})->name('login');

Route::get('/register', [AuthController::class, 'register'])->name('register.index');
Route::post('/register', [AuthController::class, 'submit'])->name('register.submit');
Route::post('/register/check-email', [AuthController::class, 'checkEmail'])->name('register.email.check');

Route::get('/forgot-password', [AuthController::class, 'viewForgotPage'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password', [AuthController::class, 'viewResetPage'])->name('password.reset');
Route::post('/password', [AuthController::class, 'reset'])->name('password.update');

Route::post('/group/create-by-user', [AuthCompanyRequestController::class, 'storeByUser'])->name('register.store.user');

Route::get('/group/register/{code}', [AuthCompanyRequestController::class, 'view'])->name('register.company.view');
Route::post('/group/register/{code}/draft', [AuthCompanyRequestController::class, 'submit'])->name('register.company.draft');

Route::get('/group/members', [AuthCompanyRequestController::class, 'redirectRegisterView'])->name('register.company.redirect');

Route::get('/legal-notice', [WebController::class, 'legalNotice'])->name('web.legal-notice');

/*
 * Pages partenaires des experts.
 *  - /demo                 page de démonstration (données fictives)
 *  - /demo/{slug}          éditeur (lien signé envoyé à l'expert, ou administrateur)
 *  - /experts/{slug}       page publique (domaine cms) ; sur le sous-domaine : /{slug} (fin du fichier)
 */
Route::get('/demo', [BrochureController::class, 'sample'])
    ->name('brochures.sample');
Route::get('/demo/{expert:slug}', [BrochureDemoController::class, 'show'])
    ->name('brochures.demo');
Route::post('/demo/{expert:slug}', [BrochureDemoController::class, 'save'])
    ->middleware('throttle:60,1')
    ->name('brochures.demo.save');
Route::post('/demo/{expert:slug}/avatar', [BrochureDemoController::class, 'avatar'])
    ->middleware('throttle:10,1')
    ->name('brochures.demo.avatar');
Route::post('/demo/{expert:slug}/domain', [BrochureDemoController::class, 'addDomain'])
    ->middleware('throttle:20,1')
    ->name('brochures.demo.domain');
Route::post('/demo/{expert:slug}/publish', [BrochureDemoController::class, 'publish'])
    ->name('brochures.demo.publish');
Route::get('experts/{expert:slug}', [BrochureController::class, 'show'])
    ->where('expert', '[a-z0-9-]+')
    ->name('brochures.show');


Route::group(['prefix' => 'admin', 'middleware' => ['cmsAdmin']], function () {
    Route::get('/', [DashboardUserController::class, 'index'])->name('voyager.dashboard');

    // Accounts
    Route::prefix('dashboard/users')
        ->name('dashboard.users.')
        ->group(function () {
            Route::get('/', [DashboardUserController::class, 'index'])->name('index');
            Route::get('/data', [DashboardUserController::class, 'chartData'])->name('data');
        });

    // Lessons
    Route::prefix('dashboard/lessons')
        ->name('dashboard.lessons.')
        ->group(function () {
            Route::get('/', [DashboardLessonController::class, 'index'])->name('index');
            Route::get('/data', [DashboardLessonController::class, 'chartData'])->name('data');
            Route::get('/search-lessons', [DashboardLessonController::class, 'searchLessons'])->name('search-lessons');
            // Suivi qualité (Qualiopi) : complétion + questionnaires de satisfaction
            Route::get('/suivi', [DashboardLessonFollowUpController::class, 'index'])->name('suivi');
            Route::get('/suivi/export', [DashboardLessonFollowUpController::class, 'export'])->name('suivi.export');
            Route::get('/suivi/export-completion', [DashboardLessonFollowUpController::class, 'exportCompletion'])->name('suivi.export-completion');
            Route::post('/suivi/send', [DashboardLessonFollowUpController::class, 'send'])->name('suivi.send');
        });

    // Videos
    Route::prefix('dashboard/medias')
        ->name('medias.')
        ->group(function () {
            Route::get('/', [MediaController::class, 'index'])->name('index');
            Route::get('/data', [MediaController::class, 'chartData'])->name('data');
            Route::get('/search-experts', [MediaController::class, 'searchExperts'])->name('search-experts');
            Route::get('/search-videos', [MediaController::class, 'searchVideos'])->name('search-videos');

            Route::get('/create', [MediaController::class, 'create'])->name('create');
            Route::post('/', [MediaController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [MediaController::class, 'edit'])->name('edit');
            Route::put('/{id}', [MediaController::class, 'update'])->name('update');
            Route::post('/{id}/create-version', [MediaController::class, 'createVersion'])->name('create-version');

            Route::post('/{id}/content/image', [MediaController::class, 'uploadContentImage'])->name('content.image');

            Route::get('/{id}/linked/{type}', [MediaController::class, 'linkedList'])->name('linked');
        });
    Route::get('medias/list', [MediaController::class, 'list'])->name('medias.list');

    // Questions du public aux tables rondes
    Route::prefix('dashboard/congres')
        ->name('dashboard.congres')
        ->controller(DashboardCongressController::class)
        ->group(function () {
            Route::get('/', 'index');
            Route::get('/create', 'create')->name('.create');
            Route::post('/', 'store')->name('.store');
            Route::get('/{board}/edit', 'edit')->name('.edit');
            Route::put('/{board}', 'update')->name('.update');
            Route::delete('/{board}', 'destroy')->name('.destroy');
            Route::get('/{board}/live', 'live')->name('.live');
            Route::get('/{board}/live/data', 'liveData')->name('.live.data');
            Route::post('/{board}/start', 'start')->name('.start');
            Route::post('/{board}/stop', 'stop')->name('.stop');
            Route::post('/{board}/screen-link', 'regenerateScreenLink')->name('.screen-link');
            Route::post('/{board}/operator-code', 'regenerateOperatorCode')->name('.operator-code');
            Route::post('/{board}/arrange', 'arrange')->name('.arrange');
            Route::delete('/{board}/questions/{question}', 'deleteQuestion')->name('.questions.destroy');
        });

    // Contenu des écrans Pharma : symptômes, rubriques, vidéos (liens S3), quiz et bilan
    Route::prefix('dashboard/pharma/content')
        ->name('dashboard.pharma.content')
        ->controller(DashboardPharmaContentController::class)
        ->group(function () {
            Route::get('/', 'index');
            Route::get('/rubrics/{rubric}', 'rubric')->name('.rubric');
            Route::put('/rubrics/{rubric}', 'updateRubric')->name('.rubric.update');
            Route::put('/rubrics/{rubric}/bilan', 'saveBilan')->name('.rubric.bilan');
            Route::post('/rubrics/{rubric}/quiz-import', 'importQuiz')->name('.rubric.quiz-import');
            Route::get('/rubrics/{rubric}/videos/create', 'createVideo')->name('.videos.create');
            Route::post('/rubrics/{rubric}/videos', 'storeVideo')->name('.videos.store');
            Route::get('/videos/{video}/edit', 'editVideo')->name('.videos.edit');
            Route::put('/videos/{video}', 'updateVideo')->name('.videos.update');
            Route::delete('/videos/{video}', 'destroyVideo')->name('.videos.destroy');
            Route::post('/videos/{video}/move', 'moveVideo')->name('.videos.move');
            Route::get('/rubrics/{rubric}/questions/create', 'createQuestion')->name('.questions.create');
            Route::post('/rubrics/{rubric}/questions', 'storeQuestion')->name('.questions.store');
            Route::get('/questions/{question}/edit', 'editQuestion')->name('.questions.edit');
            Route::put('/questions/{question}', 'updateQuestion')->name('.questions.update');
            Route::delete('/questions/{question}', 'destroyQuestion')->name('.questions.destroy');
            Route::post('/questions/{question}/move', 'moveQuestion')->name('.questions.move');
            Route::get('/{symptom}', 'symptom')->name('.symptom');
            Route::put('/{symptom}', 'updateSymptom')->name('.symptom.update');
            Route::post('/{symptom}/visible', 'toggleSymptom')->name('.symptom.visible');
            Route::post('/{symptom}/move', 'moveSymptom')->name('.symptom.move');
        });

    // Kiosques Pharma : points de vente, accès des membres, écrans rattachés
    Route::prefix('dashboard/pharma')
        ->name('dashboard.pharma')
        ->controller(DashboardPharmaController::class)
        ->group(function () {
            Route::get('/', 'index');
            Route::get('/create', 'create')->name('.create');
            Route::get('/search-companies', 'searchCompanies')->name('.search-companies');
            Route::get('/settings', 'settings')->name('.settings');
            Route::post('/settings', 'saveSettings')->name('.settings.save');
            Route::post('/settings/banner', 'saveBanner')->name('.settings.banner');
            Route::post('/', 'store')->name('.store');
            Route::get('/{kiosk}/edit', 'edit')->name('.edit');
            Route::put('/{kiosk}', 'update')->name('.update');
            Route::delete('/{kiosk}', 'destroy')->name('.destroy');
            Route::post('/{kiosk}/access', 'saveAccess')->name('.access');
            Route::post('/{kiosk}/devices', 'attachDevice')->name('.devices.attach');
            Route::put('/{kiosk}/devices/{device}', 'renameDevice')->name('.devices.rename');
            Route::delete('/{kiosk}/devices/{device}', 'detachDevice')->name('.devices.detach');
            Route::post('/{kiosk}/reload', 'reloadDevices')->name('.reload');
            Route::post('/{kiosk}/devices/{device}/reload', 'reloadDevice')->name('.devices.reload');
        });

    // Events
    Route::get('dashboard/events', [DashboardEventController::class, 'index'])
        ->name('dashboard.events');
    Route::prefix('dashboard/events/{pastEvent}/prepare')
        ->group(function () {
            Route::get('/', [DashboardEventController::class, 'prepare'])
                ->name('dashboard.events.prepare');

            Route::post('/sponsors', [DashboardEventController::class, 'addSponsor'])
                ->name('dashboard.events.prepare.sponsors.add');

            Route::delete('/sponsors/{company}', [DashboardEventController::class, 'removeSponsor'])
                ->name('dashboard.events.prepare.sponsors.remove');

            Route::post('/participants', [DashboardEventController::class, 'addParticipant'])
                ->name('dashboard.events.prepare.participants.add');

            Route::delete('/participants/{user}', [DashboardEventController::class, 'removeParticipant'])
                ->name('dashboard.events.prepare.participants.remove');

            Route::post('/settings', [DashboardEventController::class, 'saveSettings'])
                ->name('dashboard.events.prepare.settings');

            Route::get('/search-companies', [DashboardEventController::class, 'searchCompanies'])
                ->name('dashboard.events.prepare.search-companies');

            Route::get('/search-users', [DashboardEventController::class, 'searchUsers'])
                ->name('dashboard.events.prepare.search-users');

            Route::post('/complete', [DashboardEventController::class, 'completeEdition'])
                ->name('dashboard.events.prepare.complete');

            Route::get('/stats', [DashboardEventController::class, 'stats'])
                ->name('dashboard.events.stats');
        });

    // Test admin (hors menu) : refait facture + certificat + programme d'une facture FIFPL / OPCO-EP
    // et envoie l'e-mail de fin de formation à une adresse saisie. Rien n'est enregistré.
    Route::get('dashboard/test-invoices', [InvoiceTestController::class, 'form'])
        ->name('test-invoices');
    Route::post('dashboard/test-invoices', [InvoiceTestController::class, 'send'])
        ->name('test-invoices.send');
    Route::post('dashboard/test-invoices/fake-opco', [InvoiceTestController::class, 'fakeOpco'])
        ->name('test-invoices.fake-opco');

    // Invoices
    Route::prefix('dashboard/invoices')
        ->group(function () {
            Route::get('/', [InvoiceController::class, 'list'])
                ->name('invoices.list');

            Route::post('/{invoiceId}/virement', [InvoiceController::class, 'markAsVirement'])
                ->name('invoices.virement');

            // OPCO-EP : facture d'UNE convention choisie ; attestation (certificats) d'une facture
            Route::post('/opco/generate', [InvoiceController::class, 'generateOpcoInvoice'])
                ->name('invoices.opco.generate');
            Route::post('/{invoiceId}/opco-attestation', [InvoiceController::class, 'createOpcoAttestation'])
                ->whereNumber('invoiceId')
                ->name('invoices.opco.attestation');
            // OPCO-EP : constater le règlement par l'OPCO (tous les utilisateurs du CMS, sans retour)
            Route::post('/{invoiceId}/opco-paid', [InvoiceController::class, 'markOpcoPaid'])
                ->whereNumber('invoiceId')
                ->name('invoices.opco.paid');
            Route::post('/{invoiceId}/opco-certificates', [InvoiceController::class, 'sendOpcoCertificates'])
                ->whereNumber('invoiceId')
                ->name('invoices.opco.certificates');
        });


    // Reports
    // OPCO-EP : correction des conventions de décembre (fin au 30/12), une par une (admin)
    Route::prefix('dashboard/opco-decembre')->name('opco-decembre.')->group(function () {
        Route::get('/', [\App\Http\Controllers\OpcoDecemberFixController::class, 'index'])->name('index');
        Route::get('/{contractId}/apercu', [\App\Http\Controllers\OpcoDecemberFixController::class, 'preview'])
            ->whereNumber('contractId')->name('preview');
        Route::post('/{contractId}/devis', [\App\Http\Controllers\OpcoDecemberFixController::class, 'replaceDevis'])
            ->whereNumber('contractId')->name('devis');
        Route::post('/{contractId}/facture', [\App\Http\Controllers\OpcoDecemberFixController::class, 'reissueInvoice'])
            ->whereNumber('contractId')->name('facture');
    });

    // Processus FIFPL / OPCO-EP (schémas, tous les utilisateurs du CMS)
    Route::view('dashboard/processus', 'dashboard.processus.index')->name('dashboard.processus');

    Route::prefix('dashboard/reports')
        ->name('dashboard.reports.')
        ->group(function () {
            Route::get('/', [DashboardReportController::class, 'index'])->name('index');
            Route::get('/export', [DashboardReportController::class, 'export'])->name('export');
        });


    Route::get('/dashboard/staffs/kpi', [DashboardController::class, 'staffIndex'])->name('voyager.dashboard.staff');
    Route::post('/dashboard/staffs/kpi', [DashboardController::class, 'syncStaff']);
    Route::post('/dashboard/staffs/log/{id}', [DashboardController::class, 'confirmStaffLog'])->name('kpi.log.confirm');
    Route::get('/dashboard/staffs/calendar', [DashboardController::class, 'staffCalendarIndex'])->name('voyager.dashboard.staff.calendar');
    Route::post('/dashboard/staffs/calendar', [DashboardController::class, 'syncStaffCalendar']);

    // AI Search
    Route::get('dashboard/ai-search', [\App\Http\Controllers\AiSearchDashboardController::class, 'index'])
        ->name('admin.ai-search.dashboard');


    Route::get('/kpi-daily-logs/{id}/edit', [DashboardController::class, 'editStaffDailyLog']);
    Route::post('/kpi-daily-logs/{id}/edit', [DashboardController::class, 'updateStaffDailyLog'])->name('kpi.log.update');


    Route::get('/dashboard/charts/app-opens', [DashboardController::class, 'getAppOpensChartData'])->name('dashboard.app-opens-chart-data');
    Route::get('/dashboard/charts/media-views', [DashboardController::class, 'getMediaViewsByHourChartData'])->name('dashboard.media-views-chart-data');

    // Images
    Route::post('/upload-image-s3/lesson', [ImageController::class, 'uploadLessonImageToS3'])->name('upload.image.s3.lesson');
    Route::post('/upload-image-s3/student-certificate', [ImageController::class, 'uploadStudentCertificateToS3'])->name('upload.image.s3.student');
    Route::delete('/delete-image-s3', [ImageController::class, 'deleteFromS3'])->name('delete.image.s3');


    // Route::get('/upload-video-s3', [VideoController::class, 'edit'])->name('edit.video.s3');
    // Route::post('/upload-video-s3', [VideoController::class, 'uploadToS3'])->name('upload.video.s3');
    // Route::delete('/delete-video-s3', [VideoController::class, 'delete'])->name('delete.video.s3');

    // Lessons
    Route::get('/modules/{moduleId}/lessons/create', [LessonController::class, 'create'])->name('lessons.create');

    Route::get('/modules/{moduleId}/lessons', [LessonController::class, 'index'])->name('modules.lessons.index');
    Route::get('/modules/{moduleId}/lessons/order', [LessonController::class, 'orderView'])->name('modules.lessons.order');
    Route::post('/modules/{moduleId}/lessons/order', [LessonController::class, 'updateOrder'])->name('modules.lessons.order.update');

    Route::get('/lessons/{id}/content', [ContentController::class, 'edit'])->name('content.edit');
    Route::post('/lessons/{id}/content', [ContentController::class, 'update'])->name('content.update');
    Route::post('/lessons/{id}/content/updateAsDraft', [ContentController::class, 'updateAsDraft'])->name('content.update.draft');

    // RPPS
    Route::get('/healthcare_professionals', [HealthcareProfessionalController::class, 'index'])->name('healthcare.index');

    // Admin
    Route::get('/admins', [AdminController::class, 'index'])->name('cmsAdmin.index');

    // User accounts
    Route::get('/accounts', [AccountController::class, 'index'])->name('accounts.index');
    Route::get('/account', [AccountController::class, 'create'])->name('account.create');
    Route::post('/account', [AccountController::class, 'store'])->name('account.store');
    Route::get('/accounts/{id}', [AccountController::class, 'edit'])->name('account.edit');
    Route::put('/accounts/{id}', [AccountController::class, 'update'])->name('account.update');

    Route::post('/accounts/{id}/confirm', [AccountController::class, 'confirm'])->name('account.confirm');
    Route::post('/accounts/{id}/delete', [AccountController::class, 'destroy'])->name('account.delete');
    Route::get('/accounts/{id}/resend', [AccountController::class, 'resend'])->name('account.resend');

    // Boutique : produits, rayons, stock, commandes, codes promo, réglages
    Route::prefix('shop')->name('shop.admin.')->group(function () {
        Route::get('/', fn () => redirect()->route('shop.admin.orders.index'))->name('index');
        Route::resource('products', \App\Http\Controllers\Shop\Admin\ProductController::class)->except('show');
        Route::resource('categories', \App\Http\Controllers\Shop\Admin\CategoryController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::get('stock', [\App\Http\Controllers\Shop\Admin\StockController::class, 'index'])->name('stock.index');
        Route::get('stock/{variant}', [\App\Http\Controllers\Shop\Admin\StockController::class, 'show'])->name('stock.show');
        Route::post('stock/{variant}', [\App\Http\Controllers\Shop\Admin\StockController::class, 'move'])->name('stock.move');

        Route::controller(\App\Http\Controllers\Shop\Admin\OrderController::class)->group(function () {
            Route::get('orders', 'index')->name('orders.index');
            Route::get('orders/{order}', 'show')->name('orders.show');
            Route::post('orders/{order}/prepare', 'prepare')->name('orders.prepare');
            Route::post('orders/{order}/ship', 'ship')->name('orders.ship');
            Route::post('orders/{order}/deliver', 'deliver')->name('orders.deliver');
            Route::post('orders/{order}/cancel', 'cancel')->name('orders.cancel');
            Route::post('orders/{order}/refund', 'refund')->name('orders.refund');
            Route::post('refunds/{refund}/retry', 'retryRefund')->name('orders.refund.retry');
            Route::get('invoices', 'invoices')->name('invoices.index');
            Route::get('invoices/{invoice}', 'invoice')->name('invoices.show');
        });
        Route::resource('promos', \App\Http\Controllers\Shop\Admin\PromoCodeController::class)->except('show');
        Route::get('settings', [\App\Http\Controllers\Shop\Admin\SettingController::class, 'edit'])->name('settings.index');
        Route::put('settings', [\App\Http\Controllers\Shop\Admin\SettingController::class, 'update'])->name('settings.update');
    });

    // Accès à la boutique (carte « Shop »)
    Route::put('/accounts/{user}/shop-access', [\App\Http\Controllers\Shop\Admin\AccessController::class, 'update'])->name('account.shop-access');

    Route::get('/accounts/{id}/sync', [AccountController::class, 'sync'])->name('account.sync');

    Route::get('/accounts/{id}/training-permissions', [TrainingPermissionController::class, 'storeWithUser'])->name('account.training-permissions');
    Route::post('/accounts/{id}/training-permissions', [TrainingPermissionController::class, 'updateWithUser'])->name('account.training-permissions.update');

    // Companies
    Route::get('/companies', [CompanyController::class, 'index'])->name('voyager.companies.index');
    Route::get('/companies/{id}', [CompanyController::class, 'show'])->name('voyager.companies.show');

    Route::get('/companies/{id}/odoo', [CompanyController::class, 'connectOdoo'])->name('companies.odoo.connect');
    Route::get('/companies/{id}/send-emails', [CompanyController::class, 'sendAuthEmails'])->name('companies.emails.send');

    Route::get('/companies/{id}/back-editable', [CompanyController::class, 'backEditable'])->name('companies.back-editable');
    Route::post('/companies/{id}/fill-data', [CompanyController::class, 'fillDataFromTemps'])->name('companies.fill-data');
    Route::post('/companies/{id}/user/{userId}/update-manager', [CompanyController::class, 'updateManager'])->name('companies.manager.update');

    Route::get('/companies/{id}/invite-code', [CompanyController::class, 'generateInviteCode'])->name('companies.invite-code.generate');
    Route::get('/companies/{id}/integrity-check', [CompanyController::class, 'integrityCheck'])->name('companies.integrity-check');
    Route::get('/companies/manager/{id}/register-company-email', [CompanyController::class, 'resendEmailRegisterCompany'])->name('companies.register-company-email');

    Route::get('/sale-assignments', [SaleAssignmentController::class, 'index'])->name('sales.index');
    Route::post('/sale-assignments/{saleId}/user/{userId}', [SaleAssignmentController::class, 'remove'])->name('sales.remove');

    // Products
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/product', [ProductController::class, 'create'])->name('products.create');
    Route::post('/product', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{id}', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');

    Route::get('/rules', [ProductController::class, 'getRules'])->name('rules.default');
    Route::get('/rules/products', [ProductController::class, 'viewRules'])->name('rules.products');
    Route::get('/rules/products/edit', [ProductController::class, 'editRules'])->name('rules.products.edit');
    Route::post('/rules/products/edit', [ProductController::class, 'updateRules'])->name('rules.products.update');

    // Product predata
    Route::get('/products-predata', [ProductPreDataController::class, 'index'])->name('products.predata.index');
    Route::get('/products-predata/export', [ProductPreDataController::class, 'export'])->name('products.predata.export');
    Route::post('/products-predata/import/preview', [ProductPreDataController::class, 'importPreview'])->name('products.predata.preview');
    Route::post('/products-predata/import/apply', [ProductPreDataController::class, 'importApply'])->name('products.predata.apply');

    // Ads
    Route::prefix('dashboard/video-ads')
        ->group(function () {
            Route::get('/', [DashboardVideoAdsController::class, 'index'])
                ->name('dashboard.video-ads');

            Route::get('/data', [DashboardVideoAdsController::class, 'chartData'])
                ->name('dashboard.video-ads.data');
        });
    Route::prefix('dashboard/video-ads/{videoAd}/targets')
        ->group(function () {
            Route::get('/', [DashboardVideoAdsController::class, 'targets'])
                ->name('dashboard.video-ads.targets');

            Route::post('/', [DashboardVideoAdsController::class, 'storeTargets'])
                ->name('dashboard.video-ads.targets.store');

            Route::delete('/{effectiveFrom}', [DashboardVideoAdsController::class, 'destroyTargets'])
                ->name('dashboard.video-ads.targets.destroy');
        });


    // Videos views
    Route::prefix('reports/video-views')
        ->group(function () {
            Route::get('/', [DashboardVideoViewsController::class, 'index'])
                ->name('dashboard.videos');

            Route::get('/data', [DashboardVideoViewsController::class, 'tableData'])
                ->name('dashboard.videos.data');
        });



    // Sales
    Route::group(['prefix' => 'dashboard/staffs'], function () {
        Route::get('/', [IntEmpTrackerController::class, 'dashboard'])->name('telesales.dashboard');
        Route::get('/summary', [IntEmpTrackerController::class, 'summaryData'])->name('telesales.summary.data');
        Route::get('/calls', [IntEmpTrackerController::class, 'callLogsData'])->name('telesales.calls.data');
        Route::get('/recalls', [IntEmpTrackerController::class, 'recallReminders'])->name('telesales.recalls.data');
        Route::get('/meetings', [IntEmpTrackerController::class, 'meetingReminders'])->name('telesales.meetings.data');
        Route::post('/calls/{id}/meeting', [IntEmpTrackerController::class, 'updateMeeting'])->name('telesales.calls.meeting');
        Route::post('/calls/{id}/customer-type', [IntEmpTrackerController::class, 'defineCustomerType'])->name('telesales.calls.define');

        // Contacts
        Route::post('/contacts', [IntEmpTrackerController::class, 'storeContact'])->name('telesales.contacts.store');
        Route::get('/contacts/sync', [IntEmpTrackerController::class, 'syncContacts'])
            ->name('telesales.contacts.sync')->middleware('cmsAdmin');

        // Devices of salers
        Route::get('/devices', [IntEmpTrackerController::class, 'devices'])
            ->name('telesales.devices')->middleware('cmsAdmin');
        Route::get('/devices/data', [IntEmpTrackerController::class, 'devicesData'])->name('telesales.devices.data');
        Route::get('/devices/alerts', [IntEmpTrackerController::class, 'deviceAlertsData'])->name('telesales.devices.alerts');
        Route::post('/devices', [IntEmpTrackerController::class, 'deviceStore'])->name('telesales.devices.store');
        Route::post('/devices/{id}', [IntEmpTrackerController::class, 'deviceUpdate'])->name('telesales.devices.update');
        Route::delete('/devices/alerts', [IntEmpTrackerController::class, 'deviceAlertsClear'])->name('telesales.devices.alerts.clear');
        Route::delete('/devices/{id}', [IntEmpTrackerController::class, 'deviceDestroy'])->name('telesales.devices.destroy');
        Route::delete('/devices/alerts/{id}', [IntEmpTrackerController::class, 'deviceAlertDestroy'])->name('telesales.devices.alerts.destroy');

        // Install guide
        Route::get('/install-guide', [IntEmpTrackerController::class, 'installGuide'])->name('telesales.install.guide');
        Route::get('/install-guide/download', function () {
            $path = storage_path('app/call-tracker/tracker.zip');
            abort_unless(file_exists($path), 404);
            return response()->download($path, 'tracker.zip');
        })->name('telesales.install.download');
    });

    // Generate
    Route::group(['prefix' => 'generate/document'], function () {
        Route::get('contract', [GenerateDocumentController::class, 'generateContractView'])->name('generate.document.contract');
        Route::post('contract', [GenerateDocumentController::class, 'generateContract'])->name('generate.document.contract.export');
        Route::post('invoice', [GenerateDocumentController::class, 'generateInvoice'])->name('generate.document.invoice.export');
    });


    // Marketing Tools
    Route::get('/tools', [MktToolsController::class, 'index'])->name('mkt.tools');
    Route::post('/tools/short-link', [MktToolsController::class, 'storeShortLink'])->name('mkt.shortlink.store');

    Route::group(['prefix' => 'dashboard/short-links'], function () {
        // Liste des short links
        Route::get('/', [MktShortLinkController::class, 'index'])
            ->name('dashboard.short-links');

        // Tableau de bord de tracking
        Route::get('/tracking', [MktShortLinkController::class, 'tracking'])
            ->name('dashboard.short-links.tracking');

        // Endpoint JSON pour le fetch dynamique des filtres
        Route::get('/tracking/data', [MktShortLinkController::class, 'trackingData'])
            ->name('dashboard.short-links.tracking.data');

        // Édition d'un short link (formulaire à créer selon vos besoins)
        Route::get('/{shortLink}/edit', [MktShortLinkController::class, 'edit'])
            ->name('dashboard.short-links.edit');
        Route::put('/{shortLink}', [MktShortLinkController::class, 'update'])
            ->name('dashboard.short-links.update');
    });

    // Guide
    Route::get('guides/create-media', [GuideController::class, 'createMedia'])
        ->name('guides.create-media');

    // Daily question
    Route::prefix('daily-questions')
        ->name('voyager.daily-questions.')
        ->group(function () {
            Route::get('/', [DailyQuestionController::class, 'index'])->name('index');
            Route::get('/create', [DailyQuestionController::class, 'create'])->name('create');
            Route::post('/', [DailyQuestionController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [DailyQuestionController::class, 'edit'])->name('edit');
            Route::match(['put', 'patch'], '/{id}', [DailyQuestionController::class, 'update'])->name('update');
        });

    // Podcast
    Route::prefix('podcasts')
        ->name('voyager.podcasts.')
        ->group(function () {
            Route::get('/', [PodcastController::class, 'index'])->name('index');
            Route::get('/create', [PodcastController::class, 'create'])->name('create');
            Route::post('/', [PodcastController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [PodcastController::class, 'edit'])->name('edit');
            Route::match(['put', 'patch'], '/{id}', [PodcastController::class, 'update'])->name('update');
        });

    // Infographic
    Route::prefix('infographics')
        ->name('infographics.')
        ->group(function () {
            Route::get('/', [InfographicController::class, 'index'])->name('index');
            Route::get('/create', [InfographicController::class, 'create'])->name('create');
            Route::post('/', [InfographicController::class, 'store'])->name('store');
            Route::get('/search-videos', [InfographicController::class, 'searchVideos'])->name('search-videos');
            Route::get('/{id}/edit', [InfographicController::class, 'edit'])->name('edit');
            Route::put('/{id}', [InfographicController::class, 'update'])->name('update');
            Route::delete('/{id}', [InfographicController::class, 'destroy'])->name('destroy');
        });
    Route::get('dashboard/daily-actions', [DashboardDailyActionController::class, 'index'])
        ->name('dashboard.daily-actions');

    // Test notification
    Route::prefix('notifications')
        ->name('notifications.')
        ->group(function () {
            Route::get('/test', [NotificationTestController::class, 'index'])->name('test');
            Route::get('/test/devices/{userId}', [NotificationTestController::class, 'devices'])->name('test.devices');
            Route::get('/test/targets/{type}', [NotificationTestController::class, 'targets'])->name('test.targets');
            Route::post('/test', [NotificationTestController::class, 'send'])->name('test.send');
        });



    /* ===================== RENDEZ-VOUS EXPERTS ===================== */
    Route::prefix('booking')
        ->name('booking.')
        ->group(function () {

            /* --- Experts --- */
            Route::controller(ExpertSetupController::class)
                ->prefix('experts')
                ->name('experts.')
                ->group(function () {
                    Route::get('/', 'index')->name('index');

                    Route::prefix('{expertId}')->whereNumber('expertId')->group(function () {
                        Route::get('/', 'show')->name('show');
                        Route::put('settings', 'updateSettings')->name('settings.update');
                        Route::put('consultation', 'updateConsultation')->name('consultation.update');

                        Route::post('locations', 'storeLocation')->name('locations.store');
                        Route::put('locations/{location}', 'updateLocation')->name('locations.update');
                        Route::post('locations/{location}/archive', 'archiveLocation')->name('locations.archive');
                        Route::post('locations/{location}/restore', 'restoreLocation')->name('locations.restore');

                        Route::post('offers', 'storeOffer')->name('offers.store');
                        Route::put('offers/{offer}', 'updateOffer')->name('offers.update');
                        Route::delete('offers/{offer}', 'destroyOffer')->name('offers.destroy');

                        Route::post('rules', 'storeRules')->name('rules.store');
                        Route::put('rules/{rule}/location', 'updateRuleLocation')->name('rules.location');
                        Route::delete('rules/{rule}', 'destroyRule')->name('rules.destroy');

                        Route::post('exceptions', 'storeExceptions')->name('exceptions.store');
                        Route::delete('exceptions/{exception}', 'destroyException')->name('exceptions.destroy');

                        /* Page vitrine */
                        Route::prefix('showcase')->name('showcase.')->controller(ExpertShowcaseController::class)->group(function () {
                            Route::put('slug', 'updateSlug')->name('slug');
                            Route::post('publish', 'publish')->name('publish');
                            Route::post('unpublish', 'unpublish')->name('unpublish');
                            Route::delete('draft', 'discardDraft')->name('draft.destroy');
                        });

                        /* Images d'un thème */
                        Route::prefix('offers/{offer}/images')->name('offers.images.')->group(function () {
                            Route::get('/', [OfferImageController::class, 'index'])->name('index');
                            Route::post('/', [OfferImageController::class, 'store'])->name('store');
                            Route::put('{image}', [OfferImageController::class, 'update'])->name('update');
                            Route::post('{image}/move', [OfferImageController::class, 'move'])->name('move');
                            Route::delete('{image}', [OfferImageController::class, 'destroy'])->name('destroy');
                        });
                    });
                });

            /* --- Configuration générale --- */
            Route::controller(ConfigController::class)
                ->prefix('config')
                ->name('config.')
                ->group(function () {
                    Route::get('/', 'index')->name('index');

                    Route::post('policies', 'storePolicy')->name('policies.store');
                    Route::delete('policies/{policy}', 'destroyPolicy')->name('policies.destroy');

                    Route::post('commissions', 'storeCommission')->name('commissions.store');
                    Route::delete('commissions/{commission}', 'destroyCommission')->name('commissions.destroy');

                    Route::post('reasons', 'storeReason')->name('reasons.store');
                    Route::put('reasons/{reason}', 'updateReason')->name('reasons.update');
                });

            /* --- Rendez-vous --- */
            Route::controller(AppointmentController::class)
                ->prefix('appointments')
                ->name('appointments.')
                ->group(function () {
                    Route::get('/', 'index')->name('index');
                    Route::get('experts-search', 'expertsSearch')->name('experts-search');

                    Route::prefix('{bookingId}')->whereNumber('bookingId')->group(function () {
                        Route::get('/', 'show')->name('show');
                        Route::post('cancel', 'cancel')->name('cancel');
                        Route::post('accept', 'accept')->name('accept');
                        Route::post('decline', 'decline')->name('decline');
                        Route::post('no-show/{reportId}/resolve', 'resolveNoShow')->whereNumber('reportId')->name('noshow.resolve');
                        Route::post('no-show/{reportId}/dismiss', 'dismissNoShow')->whereNumber('reportId')->name('noshow.dismiss');

                        Route::post('refund', 'refund')->name('refund');
                        Route::post('invoices/{invoiceId}/retry', 'retryInvoice')->whereNumber('invoiceId')->name('invoices.retry');
                        Route::post('invoices/{invoiceId}/resend', 'resendInvoice')->whereNumber('invoiceId')->name('invoices.resend');

                        Route::post('blocks/{blockId}/meet', 'createMeet')->whereNumber('blockId')->name('meet');
                        Route::post('blocks/{blockId}/meet/cancel', 'cancelMeet')->whereNumber('blockId')->name('meet.cancel');

                        Route::post('blocks/{blockId}/meet/close', 'closeMeet')->whereNumber('blockId')->name('meet.close');
                        Route::post('blocks/{blockId}/meet/reopen', 'reopenMeet')->whereNumber('blockId')->name('meet.reopen');
                        Route::post('blocks/{blockId}/meet/sync', 'syncMeet')->whereNumber('blockId')->name('meet.sync');
                    });
                });

            /* --- Factures et avoirs (VE / RVE) --- */
            Route::get('invoices', [BookingInvoiceController::class, 'index'])->name('invoices.index');

            /* --- Revenus (tableau de bord) --- */
            Route::get('revenue', [RevenueController::class, 'index'])->name('revenue.index');

            /* --- Messagerie expert ↔ demandeur (lecture seule) --- */
            Route::controller(ConversationController::class)
                ->prefix('conversations')
                ->name('conversations.')
                ->group(function () {
                    Route::get('/', 'index')->name('index');
                    Route::get('{conversationId}', 'show')->whereNumber('conversationId')->name('show');
                });

            /* --- Recherche d'adresses (Google Places, clé côté serveur) --- */
            Route::controller(PlacesController::class)
                ->prefix('places')
                ->name('places.')
                ->middleware('throttle:120,1')
                ->group(function () {
                    Route::get('autocomplete', 'autocomplete')->name('autocomplete');
                    Route::get('{placeId}', 'details')->where('placeId', '[A-Za-z0-9_-]+')->name('details');
                });
        });
});


// Demo
Route::get('/00e7eb2a475/chat', [AiController::class, 'view']);
Route::post('/api/ask-notebook', [AiController::class, 'ask']);

// Route::get('/test/auto-programme', [GeneratePdfController::class, 'testAutotProgFilePdf']);
// Route::get('/test-fifpl-cert', [TestingController::class, 'testFifplCert']);
// Route::get('/test-meeting', [MeetingController::class, 'createMeeting']);
// Route::get('/check-odoo/export-2025', [CheckOdooInvoiceController::class, 'exportInvoicesToExcel2025']);

// Quizz
Route::get('/quiz/{slug}', [QuizController::class, 'show'])->name('quiz.show');
Route::post('/quiz/{slug}/submit', [QuizController::class, 'submit'])->name('quiz.submit');
Route::post('/submissions/{submission}/contact', [QuizController::class, 'contact'])->name('quiz.contact');

// Video Ads partagé : HORS de tout middleware admin/auth ----
Route::prefix('dashboard/video-ads/shared/{company}')
    ->group(function () {
        Route::get('/', [DashboardVideoAdsController::class, 'shared'])
            ->name('dashboard.video-ads.shared');

        Route::get('/data', [DashboardVideoAdsController::class, 'sharedChartData'])
            ->name('dashboard.video-ads.shared.data');
    });

// ---- Rapport partagé : HORS de tout middleware admin/auth ----
Route::get('medias/shared/{code}', [MediaController::class, 'shared'])
    ->name('medias.shared');
Route::get('medias/shared/{code}/search-experts', [MediaController::class, 'sharedSearchExperts'])
    ->name('medias.shared.search-experts');
Route::get('medias/shared/{code}/search-videos', [MediaController::class, 'sharedSearchVideos'])
    ->name('medias.shared.search-videos');

// Questions du public aux tables rondes (auth.orthomaster.fr/congres)
Route::get('/congres', [CongressPublicController::class, 'enter'])->name('congres.enter');
// Avant /congres/{code} : sinon « operator » serait lu comme un code de séance.
Route::get('/congres/operator', [CongressPublicController::class, 'operatorEnter'])->name('congres.operator.enter');
Route::get('/congres/operator/{code}', [CongressPublicController::class, 'operator'])->name('congres.operator');
Route::get('/congres/{code}', [CongressPublicController::class, 'reader'])->name('congres.reader');
Route::get('/congres/{code}/ecran/{token}', [CongressPublicController::class, 'screen'])->name('congres.screen');

// Questionnaire de satisfaction à froid (auth.orthomaster.fr/satisfaction/{token}), lien envoyé par e-mail
Route::get('/satisfaction/{token}', [SatisfactionPublicController::class, 'show'])
    ->where('token', '[A-Za-z0-9]{32}')
    ->name('satisfaction.show');
Route::post('/satisfaction/{token}', [SatisfactionPublicController::class, 'submit'])
    ->where('token', '[A-Za-z0-9]{32}')
    ->middleware('throttle:20,1')
    ->name('satisfaction.submit');

// Redirection publique des short links (idéalement sur le domaine go.orthomaster.fr)
Route::get('/sh/{code}', [MktToolsController::class, 'redirect'])->name('mkt.shortlink.redirect');
Route::get('/open/{path?}', function (Request $request, ?string $path = null) {
    $query = $request->getQueryString(); // Ex: screen=patient&id=123
    $suffix = $path ?? '';
    if ($query) {
        $suffix .= '?' . $query;
    }

    return view('deeplink', ['suffix' => $suffix]);
})->where('path', '.*');

/*
 * Page publique sur le sous-domaine : https://expert.orthomaster.fr/{slug}
 * En dernier : les routes fixes (/demo…) passent avant. Les autres routes de ce domaine
 * répondent 404 (RestrictExpertDomain).
 */
Route::domain(config('brochures.domain'))
    ->get('/{expert:slug}', [BrochureController::class, 'show'])
    ->where('expert', '[a-z0-9-]+')
    ->name('brochures.public');
