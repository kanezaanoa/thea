<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Parcelle extends Model
{
    use HasFactory;

    protected $table = 'parcelles';

    protected $fillable = [
        'nom',
        'longitude',
        'latitude',
        'superficie',
        'colline',
    ];

    // Relations
    public function productions()
    {
        return $this->hasMany(Production::class, 'id_parcelle');
    }

    // Accesseurs
    public function getSuperficieFormatteeAttribute()
    {
        return number_format($this->superficie, 2) . ' ha';
    }
}
