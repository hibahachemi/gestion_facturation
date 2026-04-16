<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // Pour Auth
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;

class Utilisateur extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'utilisateurs';

    /**
     * Champs remplissables en mass-assignment
     */
    protected $fillable = [
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

   
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = Hash::make($value);
    }

    public function admin()
    {
        return $this->hasOne(Admin::class, 'utilisateurs_id');
    }

    public function guide()
    {
        return $this->hasOne(Guide::class, 'utilisateurs_id');
    }

    public function touriste()
    {
        return $this->hasOne(Touriste::class, 'utilisateurs_id');
    }

    
    public function hasRole($role)
    {
        return $this->role === $role;
    }
}