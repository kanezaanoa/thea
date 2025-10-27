<?php

namespace App\Http\Controllers;

use App\Models\Production;
use App\Models\Parcelle;
use App\Models\Fertilisant;
use App\Models\Utilisateur;
use App\Models\Categorie;
use App\Models\Periode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // ============ STATISTIQUES GÉNÉRALES ============
        $totalProductions = Production::count();
        $totalParcelles = Parcelle::count();
        $totalVulgarisateurs = Utilisateur::where('role', 'Vulgarisateur')->count();
        $totalFertilisants = Fertilisant::sum('quantite');

        // Production totale (prévue vs récolte)
        $quantitePrevue = Production::sum('quantite');
        $quantiteRecoltee = Production::sum('quantiteRecolte');
        $tauxRealisation = $quantitePrevue > 0 ? round(($quantiteRecoltee / $quantitePrevue) * 100, 2) : 0;

        // ============ PRODUCTIONS PAR CATÉGORIE ============
        $productionsParCategorie = Production::select('categories.nom', DB::raw('SUM(productions.quantiteRecolte) as total'))
            ->join('categories', 'productions.id_categorie', '=', 'categories.id')
            ->groupBy('categories.nom')
            ->orderBy('total', 'desc')
            ->get();

        // ============ PRODUCTIONS PAR PÉRIODE ============
        $productionsParPeriode = Production::select('periodes.nom', DB::raw('SUM(productions.quantiteRecolte) as total'))
            ->join('periodes', 'productions.id_periode', '=', 'periodes.id')
            ->groupBy('periodes.nom')
            ->orderBy('periodes.dateDebut', 'desc')
            ->limit(5)
            ->get();

        // ============ TOP 10 PARCELLES ============
        $productionsParParcelle = Production::select(
                'parcelles.nom',
                'parcelles.superficie',
                DB::raw('SUM(productions.quantiteRecolte) as total'),
                DB::raw('SUM(productions.quantiteRecolte) / NULLIF(parcelles.superficie, 0) as rendement')
            )
            ->join('parcelles', 'productions.id_parcelle', '=', 'parcelles.id')
            ->groupBy('parcelles.nom', 'parcelles.superficie')
            ->orderBy('total', 'desc')
            ->limit(10)
            ->get();

        // ============ MEILLEURS VULGARISATEURS (GLOBAL) ============
        $meilleursVulgarisateurs = Production::select(
                'utilisateurs.nom',
                DB::raw('SUM(productions.quantiteRecolte) as total'),
                DB::raw('COUNT(productions.id) as nb_productions')
            )
            ->join('utilisateurs', 'productions.id_utilisateur', '=', 'utilisateurs.id')
            ->where('utilisateurs.role', 'Vulgarisateur')
            ->groupBy('utilisateurs.nom')
            ->orderBy('total', 'desc')
            ->limit(5)
            ->get();

        // ============ MEILLEURS PRODUCTEURS PAR CATÉGORIE ============
        $meilleursParCategorie = Categorie::all()->map(function($categorie) {
            $meilleur = Production::select(
                    'utilisateurs.nom',
                    DB::raw('SUM(productions.quantiteRecolte) as total')
                )
                ->join('utilisateurs', 'productions.id_utilisateur', '=', 'utilisateurs.id')
                ->where('productions.id_categorie', $categorie->id)
                ->groupBy('utilisateurs.nom')
                ->orderBy('total', 'desc')
                ->first();

            return [
                'categorie' => $categorie->nom,
                'producteur' => $meilleur->nom ?? 'Aucun',
                'quantite' => $meilleur->total ?? 0
            ];
        });

        // ============ ANALYSE RENDEMENT PARCELLES ============
        $rendementParcelles = Parcelle::select(
                'parcelles.nom',
                'parcelles.superficie',
                DB::raw('SUM(productions.quantiteRecolte) as total_recolte'),
                DB::raw('SUM(productions.quantiteRecolte) / NULLIF(parcelles.superficie, 0) as rendement_par_hectare')
            )
            ->leftJoin('productions', 'parcelles.id', '=', 'productions.id_parcelle')
            ->groupBy('parcelles.id', 'parcelles.nom', 'parcelles.superficie')
            ->having('total_recolte', '>', 0)
            ->orderBy('rendement_par_hectare', 'desc')
            ->get();

        $rendementMoyen = $rendementParcelles->avg('rendement_par_hectare');

        // ============ CATÉGORIES LES PLUS PRODUCTIVES ============
        $categoriesClassement = Categorie::select(
                'categories.nom',
                DB::raw('SUM(productions.quantiteRecolte) as total'),
                DB::raw('COUNT(productions.id) as nb_productions'),
                DB::raw('AVG(productions.quantiteRecolte) as moyenne')
            )
            ->leftJoin('productions', 'categories.id', '=', 'productions.id_categorie')
            ->groupBy('categories.id', 'categories.nom')
            ->orderBy('total', 'desc')
            ->get();

        // Calculer les parts de marché
        $totalMarche = $categoriesClassement->sum('total');
        $categoriesClassement = $categoriesClassement->map(function($cat) use ($totalMarche) {
            $cat->part_marche = $totalMarche > 0 ? round(($cat->total / $totalMarche) * 100, 2) : 0;
            return $cat;
        });

        // ============ ÉVOLUTION MENSUELLE ============
        $evolutionMensuelle = Production::select(
                DB::raw('DATE_FORMAT(dateRecolte, "%Y-%m") as mois'),
                DB::raw('SUM(quantiteRecolte) as total')
            )
            ->whereNotNull('dateRecolte')
            ->groupBy('mois')
            ->orderBy('mois', 'desc')
            ->limit(12)
            ->get()
            ->reverse();

        // ============ COMPARAISON PARCELLES ============
        $comparaisonParcelles = Parcelle::select(
                'parcelles.nom',
                DB::raw('SUM(productions.quantite) as prevu'),
                DB::raw('SUM(productions.quantiteRecolte) as recolte'),
                DB::raw('(SUM(productions.quantiteRecolte) / NULLIF(SUM(productions.quantite), 0)) * 100 as taux_reussite')
            )
            ->leftJoin('productions', 'parcelles.id', '=', 'productions.id_parcelle')
            ->groupBy('parcelles.id', 'parcelles.nom')
            ->having('prevu', '>', 0)
            ->orderBy('taux_reussite', 'desc')
            ->get();

        // ============ FERTILISANTS EN STOCK FAIBLE ============
        $fertilisantsFaibles = Fertilisant::where('quantite', '<', 10)->get();

        // ============ DERNIÈRES PRODUCTIONS ============
        $dernieresProductions = Production::with(['utilisateur', 'parcelle', 'categorie', 'periode'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('dashboard.index', compact(
            // Statistiques générales
            'totalProductions',
            'totalParcelles',
            'totalVulgarisateurs',
            'totalFertilisants',
            'quantitePrevue',
            'quantiteRecoltee',
            'tauxRealisation',
            // Graphiques de base
            'productionsParCategorie',
            'productionsParPeriode',
            'productionsParParcelle',
            'meilleursVulgarisateurs',
            // Statistiques avancées
            'meilleursParCategorie',
            'rendementParcelles',
            'rendementMoyen',
            'categoriesClassement',
            'evolutionMensuelle',
            'comparaisonParcelles',
            // Alertes et dernières données
            'fertilisantsFaibles',
            'dernieresProductions'
        ));
    }
}
 