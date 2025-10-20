<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Utilisateur extends Model
{
    use HasFactory;

        protected $table = 'utilisateurs';
    protected $fillable = ['nom', 'email', 'password', 'telephone', 'adresse', 'role', 'acces'];
    protected $hidden = ['password'];
    
    public function productions()
    {
        return $this->hasMany(Production::class, 'id_utilisateur');
    }

}
