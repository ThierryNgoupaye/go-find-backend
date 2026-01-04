<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    use HasFactory;
    protected $table = 'locations';
    protected $primaryKey = 'id_location';

    public $incrementing = 'true';

    public $timestamps = 'false';

    protected $fillable = [
        'id_location',
        'date_debut',
        'date_fin',
        'id_pieces',
        'username_locataire',
    ];
}
