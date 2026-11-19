<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;

class ForgotPassword extends Component
{
    #[Layout('components.layouts.auth', [
        'title' => 'Lupa Password',
    ])]

    public $email;
    public $error;
    public $success;

    protected $messages = [
        'email.required' => 'Email wajib diisi!',
        'email.email' => 'Format email tidak valid!',
    ];

    public function sendResetLink()
    {
        $this->validate([
            'email' => 'required|email',
        ]);

        // Rate limiting: max 3 requests per minute per email+IP
        $key = Str::lower($this->email) . '|' . request()->ip();
        $maxAttempts = 3;
        $decaySeconds = 60;

        if (RateLimiter::tooManyAttempts($key, $maxAttempts)) {
            $seconds = RateLimiter::availableIn($key);
            $this->error = "Terlalu banyak permintaan. Coba lagi dalam {$seconds} detik.";
            return;
        }

        $status = Password::sendResetLink(
            ['email' => $this->email]
        );

        if ($status === Password::RESET_LINK_SENT) {
            RateLimiter::clear($key);
            $this->success = 'Link reset password telah dikirim ke email Anda. Cek inbox (dan spam).';
            $this->error = null;
            $this->email = '';
        } else {
            RateLimiter::hit($key, $decaySeconds);
            $this->error = __($status); // "We can't find a user with that email address."
            $this->success = null;
        }
    }

    public function render()
    {
        return view('livewire.auth.forgot-password', [
            'title' => 'Lupa Password',
            'jam' => now()->format('Y-m-d H:i:s'),
        ]);
    }
}