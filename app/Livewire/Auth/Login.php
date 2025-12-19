<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;

class Login extends Component
{

     #[Layout('components.layouts.auth', [
        'title' => 'Login',
    ])] //{{-- pengganti ->layout(components.layouts.auth) --}}


    public $email;
    public $password;
    public $error;

    public function login()
    {
        $this->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt([
            'email' => $this->email,
            'password' => $this->password,
        ])) {

            session()->regenerate();

            return redirect()->intended('/dashboard');
        }

        $this->error = 'Email atau password salah';
    }

    public function render()
    {
       
        return view('livewire.auth.login', [
        'title' => 'Login',
        'jam'   => now()->format('Y-m-d H:i:s'),
    ]);
    }
}
