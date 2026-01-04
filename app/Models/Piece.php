<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Piece extends Model
{
    use HasFactory;
    protected $table = 'pieces';
    protected $primaryKey = 'id_piece';

    public $incrementing = 'true';

    public $timestamps = 'false';

    protected $fillable = [
        'id_piece',
        'nom_piece',
        'prix_piece',
        'maison_id',
        'etat',
        'description_piece',
        'id_location',
        'lienPhotoPiece'
    ];
}
