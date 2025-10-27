<?php
namespace App\Policies;

use App\Models\Utilisateur;
use App\Models\HistoriqueModification;

class HistoriquePolicy
{
    public function view(Utilisateur $user)
    {
        return $user->role === 'Admin';
    }
}
