<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['username', 'name', 'role', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    public const ROLES = [
        'ADMIN' => 'Administrator (semua modul)',
        'PURCH' => 'Purchasing (MM)',
        'WH' => 'Gudang (MM / SD Shipping)',
        'PPIC' => 'PPIC (PP)',
        'SALES' => 'Sales (SD)',
        'FIN' => 'Finance (FI)',
        'CTRL' => 'Controlling (CO)',
    ];

    public function favorites()
    {
        return $this->hasMany(UserFavorite::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'ADMIN';
    }

    /** Apakah user boleh membuka T-code tertentu (dicek di middleware dan menu). */
    public function canTcode(string $tcode): bool
    {
        $def = config('erp.tcodes')[strtoupper($tcode)] ?? null;
        if (! $def) {
            return false;
        }

        return $this->isAdmin() || in_array($this->role, $def['roles'], true) || in_array('*', $def['roles'], true);
    }

    public function roleLabel(): string
    {
        return self::ROLES[$this->role] ?? $this->role;
    }
}
