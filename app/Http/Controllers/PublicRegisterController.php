<?php

namespace App\Http\Controllers;

use App\Livewire\PublicRegister;
use Livewire\Livewire;

class PublicRegisterController extends Controller
{
    public function __invoke($token)
    {
        return Livewire::mount(PublicRegister::class, ['token' => $token])->render();
    }
}