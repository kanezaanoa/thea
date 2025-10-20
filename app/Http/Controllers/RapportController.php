<?php
// app/Http/Controllers/RapportController.php
namespace App\Http\Controllers;
use App\Models\Production;
use App\Models\Parcelle;
use App\Models\Categorie;
use App\Models\Periode;
use Illuminate\Http\Request;
use Carbon\Carbon;

class RapportController extends Controller
{
    public function index()
    {
        // Rapport général
        $totalProductions = Production::count();
        $totalQuantitePrevu = Production::sum('quantite');
        $totalQuantiteRecolte = Production::sum('quantiteRecolte');
        
        // Par mois (12 derniers mois)
        $productionsParMois = Production::selectRaw('MONTH(created_at) as mois, YEAR(created_at) as annee, COUNT(*) as total')
            ->where('created_at', '>=', Carbon::now()->subMonths(12))
            ->groupBy('annee', 'mois')
            ->orderBy('annee')
            ->orderBy('mois')
            ->get();
        
        // Top 5 parcelles
        $topParcelles = Production::selectRaw('id_parcelle, SUM(quantiteRecolte) as total')
            ->whereNotNull('quantiteRecolte')
            ->groupBy('id_parcelle')
            ->orderByDesc('total')
            ->limit(5)
            ->with('parcelle')
            ->get();
        
        // Par catégorie
        $parCategorie = Production::selectRaw('id_categorie, COUNT(*) as nombre, SUM(quantiteRecolte) as total')
            ->groupBy('id_categorie')
            ->with('categorie')
            ->get();
        
        return view('rapports.index', compact(
            'totalProductions',
            'totalQuantitePrevu',
            'totalQuantiteRecolte',
            'productionsParMois',
            'topParcelles',
            'parCategorie'
        ));
    }
}