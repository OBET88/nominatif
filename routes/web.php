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

// PROTECTED AREA (require authenticated)
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', Dashboard::class)->name('dashboard');

    // Master data — butuh izin manage-master
    Route::prefix('master')->middleware('permission:manage-master')->group(function () {
        Route::get('/religions', Religion::class)->name('religions');
        Route::get('/marital-status', MaritalStatus::class)->name('maritalstatus');
        Route::get('/department', Department::class)->name('department');
        Route::get('/position', Position::class)->name('position');

        // User Management (admin only)
        Route::middleware('role:admin')->group(function () {
            Route::get('/users', Users::class)->name('users');
            Route::get('/roles-permissions', RolePermissionManager::class)->name('roles-permissions');
        });
    });

    // QR Campaign — butuh izin manage-campaign
    Route::prefix('qr-campaign')->middleware('permission:manage-campaign')->group(function () {
        Route::get('/', \App\Livewire\QrCampaignManager::class)->name('qr-campaign');
        Route::get('/{qrCampaign}/print', [\App\Http\Controllers\QrCampaignController::class, 'print'])->name('qr-campaign.print');
        Route::get('/{id}/registrations', [\App\Http\Controllers\QrCampaignController::class, 'registrations'])->name('qr-campaign.registrations');
        Route::get('/{id}/registrations-detail', [\App\Http\Controllers\QrCampaignController::class, 'registrationsDetail'])->name('qr-campaign.registrations-detail');
    });

    // Personel & laporan — butuh izin manage-personel
    Route::prefix('personel')->middleware('permission:manage-personel')->group(function () {
        Route::get('/', Personel::class)->name('personel');
        Route::get('/activation', PersonelActivation::class)->name('personelactivation');
        Route::get('/download/formulir-inti/{nrp}', [\App\Http\Controllers\PersonelFormController::class, 'print'])->name('formulir-inti.print');
    });

    // Verifikasi registrasi baru dari dropdown header — redirect ke activation dengan NRP
    Route::get('/registration-log/{id}/verify', function ($id) {
        $log = \App\Models\RegistrationLog::findOrFail($id);
        return redirect()->route('personelactivation', ['nrp' => $log->nrp]);
    })->name('registration-log.verify');

    // Laporan (report + monthly) — butuh izin view-reports
    Route::middleware('permission:view-reports')->group(function () {
        Route::prefix('report')->group(function () {
            Route::get('/nominatif', PrintNominatif::class)->name('nominatif');
            Route::get('/nominatif-nik', NominatifNik::class)->name('nominatifnik');
            Route::get('/nominatif-custom', NominatifCustom::class)->name('nominatifcustom');
            Route::get('/keluarga', NomKel::class)->name('nomkel');
            Route::get('/nomnyata', NomNyata::class)->name('nomnyata');
        });

        Route::prefix('monthly')->group(function () {
            Route::get('/110', Monthly110::class)->name('monthly110');
            Route::get('/110-matra', Monthly110Matra::class)->name('monthly110matra');
            Route::get('/112', Monthly112::class)->name('monthly112');
            Route::get('/210', Monthly210::class)->name('monthly210');
            Route::get('/212', Monthly212::class)->name('monthly212');
            Route::get('/rekap', MonthlyRekap::class)->name('monthlyrekap');
            Route::get('/rekap-pangkat-matra', RekapPangkatMatra::class)->name('rekappangkatmatra');
        });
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
