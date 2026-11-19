<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use App\Models\User;

class Register extends Component
{
    #[Layout('components.layouts.auth', [
        'title' => 'Daftar Akun',
    ])]

    public $name;
    public $email;
    public $password;
    public $password_confirmation;
    public $terms = false;
    public $showPassword = false;
    public $error;

    protected $messages = [
        'name.required' => 'Nama lengkap wajib diisi!',
        'name.min' => 'Nama minimal 2 karakter!',
        'name.max' => 'Nama maksimal 255 karakter!',
        'email.required' => 'Email wajib diisi!',
        'email.email' => 'Format email tidak valid!',
        'email.unique' => 'Email sudah terdaftar!',
        'password.required' => 'Password wajib diisi!',
        'password.min' => 'Password minimal 8 karakter!',
        'password.regex' => 'Password harus mengandung minimal 1 huruf dan 1 angka!',
        'password.confirmed' => 'Konfirmasi password tidak cocok!',
        'terms.required' => 'Anda harus menyetujui syarat & ketentuan!',
        'terms.accepted' => 'Anda harus menyetujui syarat & ketentuan!',
    ];

    public function togglePassword()
    {
        $this->showPassword = !$this->showPassword;
    }

    public function register()
    {
        $this->validate([
            'name' => 'required|string|min:2|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|regex:/^(?=.*[a-zA-Z])(?=.*\d).+$/|confirmed',
            'terms' => 'required|accepted',
        ]);

        try {
            $user = User::create([
                'name' => $this->name,
                'email' => $this->email,
                'password' => Hash::make($this->password),
            ]);

            // Send email verification notification
            $user->sendEmailVerificationNotification();

            session()->flash('success', 'Registrasi berhasil! Link verifikasi telah dikirim ke email Anda.');

            return redirect()->route('verification.notice');

        } catch (\Exception $e) {
            $this->error = 'Terjadi kesalahan saat mendaftar: ' . $e->getMessage();
        }
    }

    public function render()
    {
        return view('livewire.auth.register', [
            'title' => 'Daftar Akun',
            'jam' => now()->format('Y-m-d H:i:s'),
        ]);
    }
}