<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use App\Models\User;
use Illuminate\Support\Str;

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
            $base = Str::slug($this->name, '_');
            $username = $base;
            $suffix = '';
            while (User::where('username', $username)->exists()) {
                $suffix = $suffix ? (int)$suffix + 1 : (string)mt_rand(100, 999);
                $username = $base . '_' . $suffix;
            }

            $user = User::create([
                'name' => $this->name,
                'email' => $this->email,
                'username' => $username,
                'password' => $this->password,  // cast 'hashed' otomatis
                'is_active' => false,            // Perlu persetujuan admin
            ]);

            // Send email verification notification
            $user->sendEmailVerificationNotification();

            session('register_email', $user->email);
            session('register_email_at', now()->timestamp);
            session('register_success', 'Registrasi berhasil! Cek email Anda untuk link verifikasi. Anda dapat login setelah email terverifikasi dan admin mengaktifkan akun Anda.');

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