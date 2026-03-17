<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Facture extends Model
{
    use HasFactory;

    protected $fillable = [

        'reference',
        'client_id',
        'date',
        'date_echeance',
        'total_ht',
        'total_tva',
        'total_ttc',
        'statut'

    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function details()
    {
        return $this->hasMany(DetailFacture::class);
    }

}