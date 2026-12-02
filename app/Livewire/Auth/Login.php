<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;


class Login extends Component
{

    #[Layout('components.layouts.auth', [
        'title' => 'Login',
    ])] //{{-- pengganti ->layout(components.layouts.auth) --}}


    public $email;
    public $password;
    public $remember = false;
    public $error;
    public $showPassword = false;

    protected $messages = [
        'email.required' => 'Email wajib diisi!',
        'email.email'    => 'Format email tidak valid!',
        'password.required' => 'Password wajib diisi!',
    ];



    public function togglePassword()
    {
        $this->showPassword = !$this->showPassword;
    }

    protected function throttleKey()
    {
        return Str::lower($this->email) . '|' . request()->ip();
    }



    public function login()
    {
        $this->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $key = $this->throttleKey();
        $maxAttempts = 5;
        $decaySeconds = 60;

        // ❌ Sudah kena limit
        if (RateLimiter::tooManyAttempts($key, $maxAttempts)) {
            $seconds = RateLimiter::availableIn($key);

            $this->error = "Terlalu banyak percobaan login. Coba lagi dalam {$seconds} detik.";
            return;
        }

        // ❌ Login gagal
        if (!Auth::attempt([
            'email' => $this->email,
            'password' => $this->password,
        ], $this->remember)) {
            RateLimiter::hit($key, $decaySeconds);
            $this->error = 'Email atau password salah';
            return;
        }

        // ❌ Email belum diverifikasi
        if (!Auth::user()->hasVerifiedEmail()) {
            session()->invalidate();
            session()->regenerateToken();
            Auth::logout();
            $this->error = 'Email Anda belum diverifikasi. Silakan cek inbox dan klik link verifikasi.';
            return;
        }

        // ❌ User belum diaktifkan admin
        if (!Auth::user()->is_active) {
            session()->invalidate();
            session()->regenerateToken();
            Auth::logout();
            $this->error = 'Akun Anda belum diaktifkan admin. Silakan hubungi admin untuk aktivasi.';
            return;
        }

        // ✅ Login sukses
        RateLimiter::clear($key);
        session()->forget('register_success');
        session()->regenerate();

        Auth::user()->update(['last_login_at' => now()]); // optional: track last login

        return redirect()->intended(route('dashboard'));
    }


    public function render()
    {

        return view('livewire.auth.login', [
            'title' => 'Login',
            'jam'   => now()->format('Y-m-d H:i:s'),
        ]);
    }
}
