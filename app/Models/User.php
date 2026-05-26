<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Auth\Authenticatable as AuthenticatableTrait;

class User extends Model implements Authenticatable
{
    use AuthenticatableTrait;

    protected $fillable = [
        'name', 'email', 'password', 'role',
        'avatar', 'phone', 'address', 'gender'
    ];

    protected $hidden = ['password'];

    public function isAdmin(): bool {
        return $this->role === 'admin';
    }

    public function movies() {
        return $this->hasMany(Movie::class);
    }

    public function getAvatarUrlAttribute(): string {
        return $this->avatar
            ? asset('storage/' . $this->avatar)
            : null;
    }
}