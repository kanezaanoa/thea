<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Periode extends Model
{
    use HasFactory;
    protected $table = 'periodes';
    protected $fillable = ['nom', 'dateDebut', 'dateFin'];
    protected $dates = ['dateDebut', 'dateFin'];
    
    public function productions()
    {
        return $this->hasMany(Production::class, 'id_periode');
    }
}
