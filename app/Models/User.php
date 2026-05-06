<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Mass assignable attributes
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',
    ];

    /**
     * Hidden attributes for arrays / JSON
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Attribute casting (modern Laravel style)
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'status' => 'boolean',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES (OPTIONAL BUT VERY USEFUL)
    |--------------------------------------------------------------------------
    */

    /**
     * Only active users
     */
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    /**
     * Only inactive users
     */
    public function scopeInactive($query)
    {
        return $query->where('status', 0);
    }

    /**
     * Filter by role
     */
    public function scopeRole($query, $role)
    {
        return $query->where('role', $role);
    }
}
