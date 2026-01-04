<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Tymon\JWTAuth\Contracts\JWTSubject;

class Utilisateurs extends Authenticatable implements JWTSubject
{

    use HasApiTokens, Notifiable;


    protected $table = 'utilisateurs';
    protected $primaryKey = 'id_utilisateur';

    public $incrementing = true;

    public $timestamps = false;

    protected $fillable = [
        'id_utilisateur',
        'age',
        'nom',
        'prenom',
        'sexe',
        'telephone',
        'password',
        'username',
        'email'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims(): array
    {
        return [];
    }


}
