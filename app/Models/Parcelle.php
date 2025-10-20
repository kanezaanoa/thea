<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Parcelle extends Model
{
    use HasFactory;
    protected $table = 'parcelles';
    protected $fillable = ['nom', 'longitude', 'superficie', 'colline'];
    
    public function productions()
    {
        return $this->hasMany(Production::class, 'id_parcelle');
    }
}
