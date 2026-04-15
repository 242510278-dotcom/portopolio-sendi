<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'name', 'username', 'email', 'password', 'photo_profile', 'short_bio', 'role'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    // Relasi
    public function about()
    {
        return $this->hasOne(About::class);
    }

    public function skills()
    {
        return $this->hasMany(Skill::class);
    }

    public function experiences()
    {
        return $this->hasMany(Experience::class);
    }

    public function contacts()
    {
        return $this->hasMany(Contact::class);
    }

    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    // Cek role
    public function isAdmin()
    {
        return $this->role === 'admin';
    }
}