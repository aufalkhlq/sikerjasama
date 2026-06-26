<?php

use App\Http\Controllers\AkunRekananController;
use App\Http\Controllers\AuditProposalController;
use App\Http\Controllers\CooperationController;
use App\Http\Controllers\CooperationProgressController;
use App\Http\Controllers\CooperationProposalController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FieldOfCooperationController;
use App\Http\Controllers\ManagementUserController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PublishCooperationController;
use App\Http\Controllers\RepositoryController;
use App\Http\Controllers\RequestRekananController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\TaskListController;
use App\Http\Controllers\TypeOfCooperationController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/download/file-pendukung/{id}', [CooperationProposalController::class, 'downloadPendukung']);

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/detail/{id}', [DashboardController::class, 'detail'])->name('dashboard.detail');
    Route::post('/dashboard/save-kelengkapan', [DashboardController::class, 'saveKelengkapan'])->name('dashboard.saveKelengkapan');
    Route::resource('field-of-cooperation', FieldOfCooperationController::class);
    Route::resource('type-of-cooperation', TypeOfCooperationController::class);
    Route::resource('akun-rekanan', AkunRekananController::class);

    Route::patch('akun-rekanan/{id}/pic', [AkunRekananController::class, 'updatePic'])
        ->name('akun-rekanan.update-pic');

    Route::resource('management-user', ManagementUserController::class);
    Route::resource('repository', RepositoryController::class);
    Route::resource('tasklist', TaskListController::class);
    Route::post('/proposal/pencairan', [CooperationProposalController::class, 'pencairan'])
        ->name('proposal.pencairan');
    Route::resource('cooperation', CooperationController::class);
    Route::post('cooperation/timelines/{timeline}/logs', [CooperationController::class, 'storeTimelineLog'])
        ->name('cooperation.timelines.logs.store');
    Route::resource('roles', RoleController::class)->except(['show']);
    Route::resource('menus', MenuController::class)->except(['show']);
    Route::get('pengajuan-rekanan', [RequestRekananController::class, 'index'])->name('pengajuan-rekanan');

    Route::resource('audit-keuangan', AuditProposalController::class);
    Route::post('/audit/proposals/{id}/approve', [AuditProposalController::class, 'approve'])
        ->name('audit.proposals.approve');

    Route::resource('payment', PaymentController::class);
    Route::post('payment/{id}/save-va', [PaymentController::class, 'saveVa'])->name('payment.save-va');
    Route::post('payment/{id}/save-transfer', [PaymentController::class, 'saveTransfer'])->name('payment.save-transfer');

    // New: assign PIC internal for agency and review agency status
    Route::post('pengajuan-rekanan/{id}/assign-pic', [RequestRekananController::class, 'assignPic'])->name('pengajuan-rekanan.assign-pic');
    Route::patch('pengajuan-rekanan/{id}/review', [RequestRekananController::class, 'review'])->name('pengajuan-rekanan.review');

    // Cooperation Proposal routes
    Route::get('/cooperation-proposal', [CooperationProposalController::class, 'index'])->name('cooperation-proposal.index');
    Route::post('/cooperation-proposal', [CooperationProposalController::class, 'store'])->name('cooperation-proposal.store');
    Route::delete('/cooperation-proposal/{id}', [CooperationProposalController::class, 'destroy'])->name('cooperation-proposal.destroy');
    Route::post('/cooperation-proposal/{id}/assign-pic', [CooperationProposalController::class, 'assignPic'])->name('cooperation-proposal.assign-pic');

    // Cooperation Progress (Pelaporan Aktivitas Kerjasama)
    Route::get('/cooperation-progress', [CooperationProgressController::class, 'index'])->name('cooperation-progress.index');
    Route::post('/cooperation-progress/{proposal}', [CooperationProgressController::class, 'store'])->name('cooperation-progress.store');

    Route::resource('publish-cooperation', PublishCooperationController::class);
    Route::post('cooperation/{proposal}/rincian-penggunaan', [\App\Http\Controllers\CooperationController::class, 'storeRincianPenggunaan'])
        ->name('cooperation.rincian-penggunaan.store');
    Route::post('/publish-cooperation/{proposal}', [PublishCooperationController::class, 'publish'])
        ->name('publish-cooperation.publish');
});

// use App\Http\Controllers\Auth\IdpAuthController;
use Laravel\Fortify\Http\Controllers\AuthenticatedSessionController;

Route::middleware(['web', 'guest'])->group(function () {

    // ----------------------------------------------------
    // 1. SSO Login Setup (Default Application Entry Point)
    // ----------------------------------------------------

    // Named 'login' so Laravel's 'auth' middleware redirects unauthenticated users here
    // Route::get('/sso/login', function () {
    //     return view('auth.sso-login'); // Create this view (or render your Inertia/Vue page)
    // })->name('login');

    // IDP Handshake routes (from previous step)
    // Route::get('/auth/idp/redirect', [IdpAuthController::class, 'redirect'])->name('idp.redirect');
    // Route::get('/auth/idp/callback', [IdpAuthController::class, 'callback'])->name('idp.callback');

    // ----------------------------------------------------
    // 2. Backoffice Login Setup (Admin Username/Password)
    // ----------------------------------------------------

    // The admin login page containing the username & password forms
    Route::get('/backoffice/login', function () {
        // return view('auth.backoffice-login'); // Create this view (or render your Inertia/Vue page)
        return Inertia::render('Auth/Login', [
            'canResetPassword' => Route::has('password.request'),
            'status' => session('status'),
        ]);
        // return 'here';
    })->name('backoffice-login');

    // Send admin credentials straight to Fortify's processing pipeline
    Route::post('/backoffice/login', [AuthenticatedSessionController::class, 'store'])
        ->name('backoffice.login.store');

    Route::get('login', function () {
        return Inertia::render('Auth/SsoLogin', [
        ]);
    })->name('login');
});

// 3. Keep Logout Active
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware(['web'])
    ->name('logout');
