<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Livewire\Auth\Login;
use App\Livewire\Dashboard;
use App\Livewire\Religion;
use App\Livewire\MaritalStatus;
use App\Livewire\Department;
use App\Livewire\Position;
use App\Livewire\Personel;
use App\Livewire\PersonelActivation;
use App\Livewire\PrintNominatif;
use App\Livewire\NominatifNik;
use App\Livewire\NomKel;
use App\Livewire\Monthly110;
use App\Livewire\Monthly110Matra;
use App\Livewire\Monthly112;
use App\Livewire\Monthly210;
use App\Livewire\Monthly212;
use App\Livewire\MonthlyRekap;
use App\Livewire\NomNyata;
use App\Livewire\RekapPangkatMatra;

// GUEST (BELUM LOGIN)
Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
    Route::get('/', fn() => redirect()->route('login'));
});

// PROTECTED AREA
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', Dashboard::class)->name('dashboard');

    Route::prefix('master')->group(function () {
        Route::get('/religions', Religion::class)->name('religions');
        Route::get('/marital-status', MaritalStatus::class)->name('maritalstatus');
        Route::get('/department', Department::class)->name('department');
        Route::get('/position', Position::class)->name('position');
    });

    Route::prefix('personel')->group(function () {
        Route::get('/', Personel::class)->name('personel');
        Route::get('/activation', PersonelActivation::class)->name('personelactivation');
    });

    Route::prefix('report')->group(function () {
        Route::get('/nominatif', PrintNominatif::class)->name('nominatif');
        Route::get('/nominatif-nik', NominatifNik::class)->name('nominatifnik');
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

// SERVER TIME
Route::get('/server-time', fn() => now()->format('Y-m-d H:i:s'))->name('server.time');

Route::post('/logout', function () {
    Auth::logout();

    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect()->route('login');
})->name('logout');

Route::get('/logout', fn() => abort(403));
