<?php
use App\Http\Controllers\DepartmentImportController;


use App\Livewire\Dashboard;
use App\Livewire\Department;
use App\Livewire\MaritalStatus;
use App\Livewire\Position;
use App\Livewire\Religion;
use App\Livewire\Personel;
use App\Livewire\PersonelActivation;
use App\Livewire\PrintNominatif;
use App\Livewire\NominatifNik;
use App\Livewire\monthly110;
use Illuminate\Support\Facades\Route;



// Route::get('/', function () {
//     return view('welcome');
// });
route::get('/', Dashboard::class)->name('dashboard');
route::get('/religions', Religion::class)->name('religions');
route::get('/maritalstatus', MaritalStatus::class)->name('maritalstatus');
route::get('/department', Department::class)->name('department');
route::get('/position', Position::class)->name('position');
route::get('/personel', Personel::class)->name('personel');
route::get('/personelactivation', PersonelActivation::class)->name('personelactivation');
route::get('/nominatif', PrintNominatif::class)->name('nominatif');
route::get('/nominatifnik', NominatifNik::class)->name('nominatifnik');
route::get('/monthly110', monthly110::class)->name('monthly110');

//Route::post('/departments/import', [DepartmentImportController::class, 'import'])->name('departments.import');

// route::get('/maritalstatus', MaritalStatus::class)->name('maritalstatus');
