<?php
use App\Http\Controllers\DepartmentImportController;

use App\Livewire\Auth\Login;
use App\Livewire\Dashboard;
use App\Livewire\Department;
use App\Livewire\MaritalStatus;
use App\Livewire\Position;
use App\Livewire\Religion;
use App\Livewire\Personel;
use App\Livewire\PersonelActivation;
use App\Livewire\PrintNominatif;
use App\Livewire\NominatifNik;
use App\Livewire\NomKel;
use App\Livewire\monthly110;
use App\Livewire\monthly112;
use App\Livewire\monthly110matra;
use App\Livewire\Monthly210;
use App\Livewire\Monthly212;
use App\Livewire\MonthlyRekap;
use App\Livewire\NomNyata;
use App\Livewire\RekapPangkatMatra;
use Illuminate\Support\Facades\Route;



// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/login', Login::class)->name('login');
Route::get('/', Login::class)->name('login');


Route::get('/dashboard', Dashboard::class)->name('dashboard');
Route::get('/religions', Religion::class)->name('religions');
Route::get('/maritalstatus', MaritalStatus::class)->name('maritalstatus');
Route::get('/department', Department::class)->name('department');
Route::get('/position', Position::class)->name('position');
Route::get('/personel', Personel::class)->name('personel');
Route::get('/personelactivation', PersonelActivation::class)->name('personelactivation');
Route::get('/nominatif', PrintNominatif::class)->name('nominatif');
Route::get('/nominatifnik', NominatifNik::class)->name('nominatifnik');
Route::get('/nominatifkeluarga', NomKel::class)->name('nomkel');
Route::get('/monthly110', Monthly110::class)->name('monthly110');
Route::get('/monthly110matra', monthly110matra::class)->name('monthly110matra');
Route::get('/monthly112', Monthly112::class)->name('monthly112');
Route::get('/monthly210', Monthly210::class)->name('monthly210');
Route::get('/monthly212', Monthly212::class)->name('monthly212');
Route::get('/monthlyrekap', MonthlyRekap::class)->name('monthlyrekap');
Route::get('/rekappangkatmatra', RekapPangkatMatra::class)->name('rekappangkatmatra');
Route::get('/nomnyata', NomNyata::class)->name('nomnyata');

Route::get('/server-time', function () {
    return now()->format('Y-m-d H:i:s');
})->name('server.time');




//Route::post('/departments/import', [DepartmentImportController::class, 'import'])->name('departments.import');

// route::get('/maritalstatus', MaritalStatus::class)->name('maritalstatus');
