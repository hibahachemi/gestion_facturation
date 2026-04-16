<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guide extends Model
{
    use HasFactory;

    protected $table = 'guides';
    protected $fillable = [
        'nom',
        'prenom',
        'deplome',
        'etude',
        'telephone',
        'ville',
        'utilisateurs_id',
    ];

    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'utilisateurs_id');
    }

    
    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'guides_id');
    }

    
    public function getNomCompletAttribute()
    {
        return "{$this->nom} {$this->prenom}";
    }
}