<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailFacture extends Model
{
    use HasFactory;

    protected $table = 'detail_factures';

    protected $fillable = [

        'facture_id',
        'produit_id',
        'quantite',
        'prix',
        'tva',
        'total'

    ];

    public function facture()
    {
        return $this->belongsTo(Facture::class);
    }

    public function produit()
    {
        return $this->belongsTo(Produit::class);
    }

}