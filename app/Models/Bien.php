<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bien extends Model
{
    protected $fillable = [
        'titre',
        'email',
        'description',
        'type',
        'adresse',
        'nombre_chambres',
        'nombre_salles_bain',
        'prix_nuit',
        'photo_principale',
        'user_id',
    ];

    /**
     * Relation avec le propriétaire du bien
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
