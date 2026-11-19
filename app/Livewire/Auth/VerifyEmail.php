<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use App\Models\User;
use Livewire\Attributes\Layout;

class VerifyEmail extends Component
{
    #[Layout('components.layouts.auth', [
        'title' => 'Verifikasi Email',
    ])]

    public $error;
    public $success;

    public $email;

    public $verified = false;

    public function mount($id = null, $hash = null)
    {
        // Handle verification link from email: /email/verify/{id}/{hash}
        if ($id && $hash) {
            $user = User::find($id);

            if ($user && URL::hasValidSignature(request())) {
                $this->email = $user->email; // Pass email to view
                
                if (!$user->hasVerifiedEmail()) {
                    $user->markEmailAsVerified();
                    $this->verified = true;
                    $this->success = 'Email berhasil diverifikasi! Mengarahkan ke login...';
                } else {
                    $this->success = 'Email sudah terverifikasi. Silakan login.';
                }
            } else {
                $this->error = 'Link verifikasi tidak valid atau sudah kadaluarsa.';
            }
        } elseif (Auth::check()) {
            // User is logged in, show their email
            $this->email = Auth::user()->email;
        }
    }

    public function resendVerification()
    {
        $user = Auth::user();

        if (!$user) {
            $this->error = 'Silakan login terlebih dahulu.';
            return;
        }

        if ($user->hasVerifiedEmail()) {
            return redirect()->intended('/dashboard');
        }

        // Rate limiting: max 1 request per minute
        $key = 'verification.' . $user->id . '|' . request()->ip();
        $maxAttempts = 1;
        $decaySeconds = 60;

        if (RateLimiter::tooManyAttempts($key, $maxAttempts)) {
            $seconds = RateLimiter::availableIn($key);
            $this->error = "Terlalu cepat. Coba lagi dalam {$seconds} detik.";
            return;
        }

        $user->sendEmailVerificationNotification();
        RateLimiter::hit($key, $decaySeconds);

        $this->success = 'Link verifikasi baru telah dikirim ke email Anda. Cek inbox (dan spam).';
        $this->error = null;
    }

    public function render()
    {
        return view('livewire.auth.verify-email', [
            'title' => 'Verifikasi Email',
            'jam' => now()->format('Y-m-d H:i:s'),
        ]);
    }
}