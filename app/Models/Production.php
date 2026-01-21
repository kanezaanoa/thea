<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Production extends Model
{
    use HasFactory;

    protected $table = 'productions';

    protected $fillable = [
        'id_utilisateur',
        'id_periode',
        'id_parcelle',
        'id_categorie',
        'quantite',
        'dateRecolte',
        'quantiteRecolte',
    ];

    protected $casts = [
        'dateRecolte' => 'date',
         'quantiteRecolte' => 'decimal:3
         ',
    ];

    // Relations

    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'id_utilisateur');
    }

    public function periode()
    {
        return $this->belongsTo(Periode::class, 'id_periode');
    }

    public function parcelle()
    {
        return $this->belongsTo(Parcelle::class, 'id_parcelle');
    }

    public function categorie()
    {
        return $this->belongsTo(Categorie::class, 'id_categorie');
    }

    public function fertilisants()
    {
        return $this->belongsToMany(
            Fertilisant::class,
            'production_fertilisant',
            'id_production',
            'id_fertilisant'
        );
    }

    // Accesseurs

    public function getTauxRealisationAttribute()
    {
        if ($this->quantite <= 0) {
            return 0;
        }
        return round(($this->quantiteRecolte / $this->quantite) * 100, 2);
    }

    public function getStatutAttribute()
    {
        return $this->dateRecolte ? 'Récolté' : 'En cours';
    }
}
