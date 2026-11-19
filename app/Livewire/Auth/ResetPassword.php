<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;

class ResetPassword extends Component
{
    #[Layout('components.layouts.auth', [
        'title' => 'Reset Password',
    ])]

    public $token;
    public $email;
    public $password;
    public $password_confirmation;
    public $showPassword = false;
    public $error;
    public $success;

    protected $messages = [
        'email.required' => 'Email wajib diisi!',
        'email.email' => 'Format email tidak valid!',
        'password.required' => 'Password wajib diisi!',
        'password.min' => 'Password minimal 8 karakter!',
        'password.regex' => 'Password harus mengandung minimal 1 huruf dan 1 angka!',
        'password.confirmed' => 'Konfirmasi password tidak cocok!',
    ];

    public function mount($token = null)
    {
        $this->token = $token;
        
        // Pre-fill email from query string if provided
        if (request()->has('email')) {
            $this->email = request()->query('email');
        }
    }

    public function togglePassword()
    {
        $this->showPassword = !$this->showPassword;
    }

    public function resetPassword()
    {
        $this->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|string|min:8|regex:/^(?=.*[a-zA-Z])(?=.*\d).+$/|confirmed',
        ]);

        $status = Password::reset(
            [
                'email' => $this->email,
                'password' => $this->password,
                'password_confirmation' => $this->password_confirmation,
                'token' => $this->token,
            ],
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->setRememberToken(Str::random(60));
                $user->save();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            // HAPUS TOKEN SETELAH BERHASIL (single-use)
            DB::table('password_reset_tokens')
                ->where('email', $this->email)
                ->delete();

            session()->flash('success', 'Password berhasil direset! Silakan login dengan password baru.');

            return redirect()->route('login');
        } else {
            $this->error = __($status); // "This password reset token is invalid." or "The given token has expired."
            $this->success = null;
        }
    }

    public function render()
    {
        return view('livewire.auth.reset-password', [
            'title' => 'Reset Password',
            'jam' => now()->format('Y-m-d H:i:s'),
        ]);
    }
}