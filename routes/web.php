<?php
use App\Http\Controllers\DepartmentImportController;


use App\Livewire\Dashboard;
use App\Livewire\Department;
use App\Livewire\MaritalStatus;
use App\Livewire\Position;
use App\Livewire\Religion;
use App\Livewire\Personel;
use Illuminate\Support\Facades\Route;



// Route::get('/', function () {
//     return view('welcome');
// });
route::get('/', Dashboard::class)->name('dashboard');
route::get('/religions', Religion::class)->name('religions');
route::get('/maritalstatus', MaritalStatus::class)->name('maritalstatus');
route::get('/department', Department::class)->name('department');
route::get('/position', Position::class)->name('position');
route::get('/personel', Personel::class)->name('position');
//Route::post('/departments/import', [DepartmentImportController::class, 'import'])->name('departments.import');

// route::get('/maritalstatus', MaritalStatus::class)->name('maritalstatus');
