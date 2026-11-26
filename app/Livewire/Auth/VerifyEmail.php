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
                    $this->verified = true;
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
        // User sudah login → pakai user yang sedang login
        if (Auth::check()) {
            $user = Auth::user();
        } else {
            // User baru register (belum login) → ambil email dari session
            $registerEmail = session('register_email');
            if (!$registerEmail || (int) session('register_email_at', 0) < now()->subHour()->timestamp) {
                $this->error = 'Sesi pendaftaran sudah kadaluarsa. Silakan register ulang atau login.';
                return;
            }
            $user = User::where('email', $registerEmail)->first();
            if (!$user) {
                $this->error = 'Akun tidak ditemukan.';
                return;
            }
            if ($user->hasVerifiedEmail()) {
                // User sudah verified → tidak perlu resend
                session()->forget('register_email');
                session()->forget('register_email_at');
                session()->forget('register_success');
                $this->success = 'Email Anda sudah terverifikasi.';
                return;
            }
        }

        if ($user->hasVerifiedEmail()) {
            $this->success = 'Email Anda sudah terverifikasi.';
            return;
        }

        // Rate limiting: max 1 request per minute per user, PLUS max 3 per IP/hari
        $userKey = 'verification.' . $user->id . '|' . request()->ip();
        $ipKey   = 'verification.ip.' . request()->ip();
        $maxUserAttempts = 1;
        $maxIpAttempts   = 3;
        $decaySeconds    = 60;
        $ipDecaySeconds  = 86400;

        if (RateLimiter::tooManyAttempts($userKey, $maxUserAttempts)) {
            $seconds = RateLimiter::availableIn($userKey);
            $this->error = "Terlalu cepat. Coba lagi dalam {$seconds} detik.";
            return;
        }

        if (RateLimiter::tooManyAttempts($ipKey, $maxIpAttempts)) {
            $this->error = 'Terlalu banyak permintaan dari IP ini hari ini. Coba lagi besok.';
            return;
        }

        $user->sendEmailVerificationNotification();
        RateLimiter::hit($userKey, $decaySeconds);
        RateLimiter::hit($ipKey, $ipDecaySeconds);

        $this->success = 'Link verifikasi baru telah dikirim ke ' . $user->email . '. Cek inbox (dan spam).';
        $this->error = null;
    }

    public function render()
    {
        // User sudah login dan verified → redirect ke dashboard
        if (Auth::check() && Auth::user()->hasVerifiedEmail()) {
            return redirect()->route('dashboard');
        }

        return view('livewire.auth.verify-email', [
            'title' => 'Verifikasi Email',
            'jam' => now()->format('Y-m-d H:i:s'),
        ]);
    }
}