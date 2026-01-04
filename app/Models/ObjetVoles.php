<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ObjetVoles extends Model
{
    use HasFactory;

    public $incrementing = 'true';

    protected $table = 'objets_voles';

    protected $primaryKey = "id_objet";

    protected $fillable = [
        'id_objet',
        'id_unique',
        'nom_objet',
        'type',
        'etat',
        'idProprietaire',
        'date_vol',
        'description',
        'lienPhotoObjet'
    ];

    public $timestamps = 'false';
}
