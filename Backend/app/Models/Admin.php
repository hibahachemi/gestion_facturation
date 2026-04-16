<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;

class Admin extends Authenticatable
{
    use HasFactory, Notifiable;


    protected $table = 'admins';

    
    protected $fillable = [
        'email',
        'password',
        'role',
        'utilisateurs_id',
    ];

    
    protected $hidden = [
        'password',
        'remember_token',
    ];

   
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = Hash::make($value);
    }

    
    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'utilisateurs_id');
    }

    public function hasRole($role)
    {
        return $this->role === $role;
    }
}