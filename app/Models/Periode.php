<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Periode extends Model
{
    use HasFactory;

    protected $table = 'periodes';

    protected $fillable = [
        'nom',
        'dateDebut',
        'dateFin',
    ];

    protected $casts = [
        'dateDebut' => 'date',
        'dateFin' => 'date',
    ];

    // Relations
    public function productions()
    {
        return $this->hasMany(Production::class, 'id_periode');
    }

    // Accesseurs
    public function getDureeAttribute()
    {
        return $this->dateDebut->diffInDays($this->dateFin);
    }

    public function isActive()
    {
        $today = Carbon::today();
        return $today->between($this->dateDebut, $this->dateFin);
    }
}
