<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Fertilisant extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'dateExpiration',
        'quantite',
    ];

    protected $casts = [
        'dateExpiration' => 'date',
        
        'quantite' => 'decimal:2',
    ];

    // Relations
    public function productions()
    {
        return $this->belongsToMany(Production::class, 'production_fertilisant', 'id_fertilisant', 'id_production');
    }

    // Accesseurs
    public function isExpire()
    {
        if (!$this->dateExpiration) {
            return false;
        }
        return Carbon::today()->greaterThan($this->dateExpiration);
    }

    public function getStatutAttribute()
    {
        if ($this->isExpire()) {
            return 'Expiré';
        }
        if ($this->quantite <= 0) {
            return 'Épuisé';
        }
        if ($this->quantite < 10) {
            return 'Stock faible';
        }
        return 'Disponible';
    }
}
