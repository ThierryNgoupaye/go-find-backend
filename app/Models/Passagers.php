<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Passagers extends Model
{
    use HasFactory;

    public $timestamps = false;

    public $incrementing =true;

    protected $table = "passagers";

    protected $fillable = [
        'id_passager',
        'nbre_place_choisi',
        'trajet_id',
        'passager_username'
    ];

    public $primaryKey = "id_passager";
}
