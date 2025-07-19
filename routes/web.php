<?php

use App\Livewire\Dashboard;
use App\Livewire\Religion;
use App\Livewire\MaritalStatus;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
route::get('/', Dashboard::class)->name('dashboard');
route::get('/religions', Religion::class)->name('religions');
route::get('/maritalstatus', MaritalStatus::class)->name('maritalstatus');
// route::get('/maritalstatus', MaritalStatus::class)->name('maritalstatus');
