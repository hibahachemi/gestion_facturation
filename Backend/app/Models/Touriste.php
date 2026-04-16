<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Touriste extends Model
{
    use HasFactory;

    protected $table = 'touristes';

    
    protected $fillable = [
        'nom',
        'prenom',
        'telephone',
        'ville',
        'utilisateurs_id', 
    ];

    
    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'utilisateurs_id');
    }


    public function getNomCompletAttribute()
    {
        return "{$this->nom} {$this->prenom}";
    }
}