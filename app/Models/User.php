<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'username', 'role', 'work_area', 'bkph', 'rph', 'wilayah', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['email_verified_at' => 'datetime', 'password' => 'hashed'];
    }

    public function isAsper(): bool
    {
        return $this->role === 'Asper BKPH';
    }

    public function isMandor(): bool
    {
        return $this->role === 'Mandor';
    }

    public function isAdminWilayah(): bool
    {
        return $this->role === 'Admin Wilayah';
    }

    public function canManageUsers(): bool
    {
        return $this->isAsper() || $this->isMandor();
    }

    public function canManageOperations(): bool
    {
        return ! $this->isAsper();
    }
}
