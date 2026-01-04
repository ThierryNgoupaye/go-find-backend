<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Maison extends Model
{
    use HasFactory;
    protected $table = 'maisons';
    protected $primaryKey = 'id_maison';

    public $incrementing = 'true';

    public $timestamps = 'false';

    protected $fillable = [
        'id_maison',
        'lieu',
        'nbre_pieces',
        'prix_maison',
        'username_bailleur',
        'etat',
        'description_maison',
        'lienPhotoMaison'
    ];

}
