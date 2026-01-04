<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trajet extends Model
{
    use HasFactory;

    protected $table = 'trajets';
    protected $primaryKey = 'id_trajet';

    public $incrementing = 'true';

    public $timestamps = 'false';

    protected $fillable = [
        'id_trajet',
        'commentaire_voyage',
        'heure_depart',
        'nbre_places',
        'point_arrivee',
        'point_depart',
        'prix',
        'username_conducteur'
    ];
}
