<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Auth\ForgotPassword;
use App\Livewire\Auth\ResetPassword;
use App\Livewire\Auth\VerifyEmail;
use App\Livewire\PublicRegister;
use App\Livewire\Dashboard;
use App\Livewire\Religion;
use App\Livewire\MaritalStatus;
use App\Livewire\Department;
use App\Livewire\Position;
use App\Livewire\Personel;
use App\Livewire\PersonelActivation;
use App\Livewire\PrintNominatif;
use App\Livewire\NominatifNik;
use App\Livewire\NominatifCustom;
use App\Livewire\NomKel;
use App\Livewire\Monthly110;
use App\Livewire\Monthly110Matra;
use App\Livewire\Monthly112;
use App\Livewire\Monthly210;
use App\Livewire\Monthly212;
use App\Livewire\MonthlyRekap;
use App\Livewire\NomNyata;
use App\Livewire\RekapPangkatMatra;
use App\Livewire\Users;
use App\Livewire\RolePermissionManager;

// GUEST (BELUM LOGIN)
Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
    Route::get('/register', Register::class)->name('register');
    
    // Password Reset
    Route::get('/forgot-password', ForgotPassword::class)->name('password.request');
    Route::post('/forgot-password', ForgotPassword::class)->name('password.email');
    Route::get('/reset-password/{token}', ResetPassword::class)->name('password.reset');
    Route::post('/reset-password/{token}', ResetPassword::class)->name('password.update');
    
    // QR Public Registration (no auth required, rate limited per IP)
    Route::middleware('throttle:10,1')->group(function () {
        Route::get('/register/qr/{token}', PublicRegister::class)->name('qr.register');

        // Download PDF Formulir (guest, via campaign token + NRP)
        Route::get('/download/formulir-inti/{token}/{nrp}', [\App\Http\Controllers\PersonelFormController::class, 'download'])
            ->name('formulir-inti.download');
        Route::get('/download/kta-k/{token}/{nrp}', [\App\Http\Controllers\PersonelFormController::class, 'downloadKtaK'])
            ->name('kta-k.download');
        Route::get('/download/ktp-tni/{token}/{nrp}', [\App\Http\Controllers\PersonelFormController::class, 'downloadKtpTni'])
            ->name('ktp-tni.download');
        Route::get('/download/form-ronda/{token}/{nrp}', [\App\Http\Controllers\PersonelFormController::class, 'downloadFormRonda'])
            ->name('form-ronda.download');
        Route::get('/download/fakta-integritas/{token}/{nrp}', [\App\Http\Controllers\PersonelFormController::class, 'downloadFaktaIntegritas'])
            ->name('fakta-integritas.download');
    });

    Route::get('/', fn() => redirect()->route('login'));
});

// EMAIL VERIFICATION
// Notice page: guest (user baru register belum login)
Route::get('/email/verify', VerifyEmail::class)->name('verification.notice');

// Verify link: NO auth required, only signed URL (from email)
Route::get('/email/verify/{id}/{hash}', VerifyEmail::class)
    ->name('verification.verify')
    ->middleware('signed');

Route::get('/report/nominatif/download/{format?}', \App\Http\Controllers\NominatifPublicDownloadController::class)
    ->whereIn('format', ['pdf', 'excel'])
    ->name('nominatif.download');

// PROTECTED AREA (require authenticated)
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', Dashboard::class)->name('dashboard');

    // Master data — izin granular per menu
    Route::prefix('master')->group(function () {
        Route::get('/religions', Religion::class)->middleware('permission:manage-religions')->name('religions');
        Route::get('/marital-status', MaritalStatus::class)->middleware('permission:manage-marital-status')->name('maritalstatus');
        Route::get('/department', Department::class)->middleware('permission:manage-departments')->name('department');
        Route::get('/position', Position::class)->middleware('permission:manage-positions')->name('position');
        Route::get('/rank-menu', \App\Livewire\MasterRankMenu::class)->middleware('permission:view-master-rank')->name('rank-menu');

        Route::get('/strength-types', \App\Livewire\StrengthTypeManager::class)->middleware('permission:manage-strength-types')->name('strength-types');

        // User Management
        Route::get('/users', Users::class)->middleware('permission:manage-users')->name('users');
        Route::get('/roles-permissions', RolePermissionManager::class)->middleware('permission:manage-role-permission')->name('roles-permissions');
        // New Role Menu management page
        Route::get('/role-menu', \App\Livewire\RoleMenuManager::class)->middleware('permission:manage-role-menu')->name('role-menu');
    });

    // QR Campaign — butuh izin manage-campaign
    Route::prefix('qr-campaign')->middleware('permission:manage-campaign')->group(function () {
        Route::get('/', \App\Livewire\QrCampaignManager::class)->name('qr-campaign');
        Route::get('/{qrCampaign}/print', [\App\Http\Controllers\QrCampaignController::class, 'print'])->name('qr-campaign.print');
        Route::get('/{id}/registrations', [\App\Http\Controllers\QrCampaignController::class, 'registrations'])->name('qr-campaign.registrations');
        Route::get('/{id}/registrations-detail', [\App\Http\Controllers\QrCampaignController::class, 'registrationsDetail'])->name('qr-campaign.registrations-detail');
    });

    // Personel & Activation — izin granular per menu
    Route::prefix('personel')->group(function () {
        Route::middleware('permission:manage-personel')->group(function () {
            Route::get('/', Personel::class)->name('personel');
            Route::get('/{personel}/documents/{document}', [\App\Http\Controllers\PersonelFormController::class, 'downloadStoredDocument'])->name('personel.documents.download');
            Route::get('/{personel}/legacy-documents/{column}', [\App\Http\Controllers\PersonelFormController::class, 'downloadLegacyDocument'])->name('personel.legacy-documents.download');
            Route::get('/{personel}/photo/download', [\App\Http\Controllers\PersonelFormController::class, 'downloadPhoto'])->name('personel.photo.download');
            Route::get('/download/formulir-inti/{nrp}', [\App\Http\Controllers\PersonelFormController::class, 'print'])->name('formulir-inti.print');
            Route::get('/download/kta-k/{nrp}', [\App\Http\Controllers\PersonelFormController::class, 'printKtaK'])->name('kta-k.print');
            Route::get('/download/ktp-tni/{nrp}', [\App\Http\Controllers\PersonelFormController::class, 'printKtpTni'])->name('ktp-tni.print');
            Route::get('/download/form-ronda/{nrp}', [\App\Http\Controllers\PersonelFormController::class, 'printFormRonda'])->name('form-ronda.print');
            Route::get('/download/fakta-integritas/{nrp}', [\App\Http\Controllers\PersonelFormController::class, 'printFaktaIntegritas'])->name('fakta-integritas.print');
        });
        Route::get('/activation', PersonelActivation::class)->middleware('permission:manage-activation')->name('personelactivation');
    });

    // Verifikasi registrasi baru dari dropdown header — redirect ke activation dengan NRP
    Route::get('/registration-log/{id}/verify', function ($id) {
        $log = \App\Models\RegistrationLog::findOrFail($id);
        return redirect()->route('personelactivation', ['nrp' => $log->nrp]);
    })->name('registration-log.verify');

    // Laporan (report + monthly) — izin granular per menu
    Route::prefix('report')->group(function () {
        Route::get('/nominatif', PrintNominatif::class)->middleware('permission:view-report-nominatif')->name('nominatif');
        Route::get('/nominatif-nik', NominatifNik::class)->middleware('permission:view-report-nominatif-nik')->name('nominatifnik');
        Route::get('/nominatif-custom', NominatifCustom::class)->middleware('permission:view-report-nominatif-custom')->name('nominatifcustom');
        Route::get('/keluarga', NomKel::class)->middleware('permission:view-report-keluarga')->name('nomkel');
        Route::get('/nomnyata', NomNyata::class)->middleware('permission:view-report-nomnyata')->name('nomnyata');
    });

    Route::get('/rekapitulasi/rutin-pmpp', \App\Livewire\RekapRutinPmpp::class)
        ->middleware('permission:view-rekap-rutin-pmpp')->name('rekap-rutin-pmpp');

    Route::get('/rekapitulasi/rutin-pmpp-pangkat', \App\Livewire\RekapRutinPmppPangkat::class)
        ->middleware('permission:view-rekap-rutin-pmpp-pangkat')->name('rekap-rutin-pmpp-pangkat');

    Route::get('/rekapitulasi/personel-per-satker', \App\Livewire\RekapPersonelPerSatker::class)
        ->middleware('permission:view-rekap-personel-per-satker')->name('rekap-personel-per-satker');

    Route::get('/rekapitulasi/personel-per-satker-pangkat', \App\Livewire\RekapPersonelPerSatkerPangkat::class)
        ->middleware('permission:view-rekap-personel-per-satker-pangkat')->name('rekap-personel-per-satker-pangkat');

    Route::get('/rekapitulasi/personel-per-matra', \App\Livewire\RekapPersonelPerMatra::class)
        ->middleware('permission:view-rekap-personel-per-matra')->name('rekap-personel-per-matra');

    Route::get('/rekapitulasi/personel-per-matra-pangkat', \App\Livewire\RekapPersonelPerMatraPangkat::class)
        ->middleware('permission:view-rekap-personel-per-matra-pangkat')->name('rekap-personel-per-matra-pangkat');

    Route::prefix('monthly')->group(function () {
        Route::get('/110', Monthly110::class)->middleware('permission:view-monthly-110')->name('monthly110');
        Route::get('/110-matra', Monthly110Matra::class)->middleware('permission:view-monthly-110')->name('monthly110matra');
        Route::get('/112', Monthly112::class)->middleware('permission:view-monthly-112')->name('monthly112');
        Route::get('/210', Monthly210::class)->middleware('permission:view-monthly-210')->name('monthly210');
        Route::get('/212', Monthly212::class)->middleware('permission:view-monthly-212')->name('monthly212');
        Route::get('/rekap', MonthlyRekap::class)->middleware('permission:view-monthly-rekap')->name('monthlyrekap');
        Route::get('/rekap-pangkat-matra', RekapPangkatMatra::class)->middleware('permission:view-monthly-rekap-pangkat-matra')->name('rekappangkatmatra');
    });
});

// SERVER TIME
Route::get('/server-time', fn() => now()->format('Y-m-d H:i:s'))->name('server.time');

Route::post('/logout', function () {
    Auth::logout();

    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect()->route('login');
})->name('logout');

Route::get('/logout', fn() => abort(403));
