<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Utilisateur extends Authenticatable
{
    use Notifiable;

    protected $table = 'utilisateurs'; // <- IMPORTANT

    protected $fillable = [
        'nom',
        'email',
        'password',
        'role',
        'telephone',
        'adresse',
        'acces',
    ];

    protected $hidden = ['password', 'remember_token'];

    public function productions()
    {
        return $this->hasMany(Production::class, 'id_utilisateur');
    }
}
