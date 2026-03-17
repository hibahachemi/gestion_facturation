<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [

        'nom',
        'email',
        'telephone',
        'adresse',
        'ville',
        'pays',
        'entreprise'

    ];

    public function factures()
    {
        return $this->hasMany(Facture::class);
    }

}