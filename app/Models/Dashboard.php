<?php

namespace App\Http\Controllers;

use App\Models\Production;
use App\Models\Parcelle;
use App\Models\Fertilisant;
use App\Models\Utilisateur;
use App\Models\Categorie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistiques générales
        $totalProductions = Production::count();
        $totalParcelles = Parcelle::count();
        $totalVulgarisateurs = Utilisateur::where('role', 'Vulgarisateur')->count();
        $totalFertilisants = Fertilisant::sum('quantite');

        // Production totale (prévue vs récolte)
        $quantitePrevue = Production::sum('quantite');
        $quantiteRecoltee = Production::sum('quantiteRecolte');
        $tauxRealisation = $quantitePrevue > 0 ? round(($quantiteRecoltee / $quantitePrevue) * 100, 2) : 0;

        // Productions par catégorie
        $productionsParCategorie = Production::select('categories.nom', DB::raw('SUM(productions.quantiteRecolte) as total'))
            ->join('categories', 'productions.id_categorie', '=', 'categories.id')
            ->groupBy('categories.nom')
            ->get();

        // Productions par période
        $productionsParPeriode = Production::select('periodes.nom', DB::raw('SUM(productions.quantiteRecolte) as total'))
            ->join('periodes', 'productions.id_periode', '=', 'periodes.id')
            ->groupBy('periodes.nom')
            ->orderBy('periodes.dateDebut', 'desc')
            ->limit(5)
            ->get();

        // Productions par parcelle (top 10)
        $productionsParParcelle = Production::select('parcelles.nom', DB::raw('SUM(productions.quantiteRecolte) as total'))
            ->join('parcelles', 'productions.id_parcelle', '=', 'parcelles.id')
            ->groupBy('parcelles.nom')
            ->orderBy('total', 'desc')
            ->limit(10)
            ->get();

        // Meilleurs vulgarisateurs
        $meilleursVulgarisateurs = Production::select('utilisateurs.nom', DB::raw('SUM(productions.quantiteRecolte) as total'))
            ->join('utilisateurs', 'productions.id_utilisateur', '=', 'utilisateurs.id')
            ->where('utilisateurs.role', 'Vulgarisateur')
            ->groupBy('utilisateurs.nom')
            ->orderBy('total', 'desc')
            ->limit(5)
            ->get();

        // Fertilisants en stock faible
        $fertilisantsFaibles = Fertilisant::where('quantite', '<', 10)->get();

        // Dernières productions
        $dernieresProductions = Production::with(['utilisateur', 'parcelle', 'categorie', 'periode'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('dashboard.index', compact(
            'totalProductions',
            'totalParcelles',
            'totalVulgarisateurs',
            'totalFertilisants',
            'quantitePrevue',
            'quantiteRecoltee',
            'tauxRealisation',
            'productionsParCategorie',
            'productionsParPeriode',
            'productionsParParcelle',
            'meilleursVulgarisateurs',
            'fertilisantsFaibles',
            'dernieresProductions'
        ));
    }
}
