<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fertilisant extends Model
{
    use HasFactory;
    protected $table = 'fertilisants';
    protected $fillable = ['nom', 'dateExpiration', 'quantite'];
    protected $dates = ['dateExpiration'];
    
    public function productions()
    {
        return $this->belongsToMany(Production::class, 'production_fertilisant', 'id_fertilisant', 'id_production');
    }
}
