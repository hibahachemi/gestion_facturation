<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'date_reservations',
        'heure_reservations',
        'ville',
        'guides_id',
        'touristes_id',
    ];

    public function guide()
    {
        return $this->belongsTo(Guide::class, 'guides_id');
    }

    public function touriste()
    {
        return $this->belongsTo(Touriste::class, 'touristes_id');
    }
}