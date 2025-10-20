<?php

namespace App\Http\Controllers;

use App\Models\Production;
use App\Models\Categorie;
use App\Models\Parcelle;
use App\Models\Periode;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Fertilisant;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProductions = Production::count();
        $totalQuantitePrevu = Production::sum('quantite') ?? 0;
        $totalQuantiteRecolte = Production::sum('quantiteRecolte') ?? 0;

        $tauxReussite = $totalQuantitePrevu > 0
            ? round(($totalQuantiteRecolte / $totalQuantitePrevu) * 100, 2)
            : 0;

        $productionsEnCours = Production::whereNull('dateRecolte')->count();
        $productionsTerminees = Production::whereNotNull('dateRecolte')->count();

        $periodeActuelle = Periode::where('dateDebut', '<=', Carbon::now())
            ->where('dateFin', '>=', Carbon::now())
            ->first();

        $productionsMois = Production::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->count();

        $produPartCategorie = Production::selectRaw('categories.nom as nom, COUNT(productions.id) as total')
            ->join('categories', 'productions.id_categorie', '=', 'categories.id')
            ->groupBy('categories.nom')
            ->get();

        $produParParcelle = Production::selectRaw('parcelles.nom as nom, SUM(productions.quantiteRecolte) as total')
            ->join('parcelles', 'productions.id_parcelle', '=', 'parcelles.id')
            ->whereNotNull('productions.quantiteRecolte')
            ->groupBy('parcelles.nom')
            ->get();
        $productions = Production::with(['categorie', 'parcelle', 'periode'])->latest()->paginate(10);
        $utilisateurs = User::all();
        $periodes = Periode::all();
        $parcelles = Parcelle::all();
        $categories = Categorie::all();
        $fertilisants = Fertilisant::all(); 
        return view('dashboard', compact(
            'totalProductions',
            'totalQuantitePrevu',
            'totalQuantiteRecolte',
            'tauxReussite',
            'productionsEnCours',
            'productionsTerminees',
            'periodeActuelle',
            'productionsMois',
            'produPartCategorie',
            'produParParcelle',
            'productions',
            'utilisateurs',
            'periodes',
            'parcelles',
            'categories',
            'fertilisants'
        ));
    }
}