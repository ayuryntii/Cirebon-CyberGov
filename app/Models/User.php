<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // admin, auditor, opd, executive
        'department_id',
        'phone',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function getRoleLabelAttribute(): string
    {
        return match($this->role) {
            'admin' => 'Administrator Persandian Diskominfo',
            'auditor' => 'Petugas Patroli / Auditor TTIS',
            'opd' => 'Penanggung Jawab IT OPD',
            'executive' => 'Pimpinan (Kepala Bidang / Kepala Dinas)',
            default => 'Pengguna Terdaftar',
        };
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isAuditor(): bool
    {
        return $this->role === 'auditor';
    }

    public function isOpd(): bool
    {
        return $this->role === 'opd';
    }

    public function isExecutive(): bool
    {
        return $this->role === 'executive';
    }
}
