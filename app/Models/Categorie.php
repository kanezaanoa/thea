<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    use HasFactory;
    protected $table = 'categories';
    protected $fillable = ['nom'];
    
    public function productions()
    {
        return $this->hasMany(Production::class, 'id_categorie');
    }
}
