<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{

    protected $table = 'produits';

    protected $fillable = [
        'nom',
       'reference',
        'prix',
        'tva'
    ];

    public function detailfactures()
    {
        return $this->hasMany(DetailFacture::class);
    }

}