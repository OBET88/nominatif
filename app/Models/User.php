<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Traits\HasRoles;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'username',
        'password',
        'is_active',
    ];

    /**
     * Guard role assignment: role hanya bisa diubah lewat method ini
     * (dipanggil oleh admin di Users component). Tidak lewat $fillable
     * untuk mencegah mass-assignment self-elevation.
     */
    public function guardAssignRole(string $role): void
    {
        if (!in_array($role, ['admin', 'user'], true)) {
            throw new \InvalidArgumentException("Role '{$role}' tidak valid.");
        }
        $this->forceFill(['role' => $role])->save();

        // Sinkronkan pula ke pivot Spatie (role_user) agar middleware
        // permission:manage-* bisa menikmati relasi roles() bukan cuma kolom legacy.
        $this->assignRole($role);
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'last_login_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }
}
