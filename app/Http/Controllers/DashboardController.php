<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Production;
use App\Models\Parcelle;
use App\Models\Categorie;
use App\Models\Utilisateur;
use App\Models\Fertilisant;
use DB;

class DashboardController extends Controller
{
    public function index()
    {
        // ===== STATISTIQUES GÉNÉRALES =====
        $totalProductions = Production::where('quantiteRecolte', '>', 0)->count();
        $totalParcelles = Parcelle::where('nom','!=','')->count();
        $totalVulgarisateurs = Utilisateur::where('role', 'Vulgarisateur')->count();
        $totalFertilisants = Fertilisant::sum('quantite');

        $quantitePrevue = Production::sum(DB::raw('quantite * 1000')); // kg
        $quantiteRecoltee = Production::sum('quantiteRecolte');       // kg

        $tauxRealisation = $quantitePrevue > 0
            ? round(($quantiteRecoltee / $quantitePrevue) * 100, 2)
            : 0;


        // ===== PRODUCTIONS PAR CATÉGORIE =====
        $productionsParCategorie = Production::select('categories.nom', DB::raw('SUM(productions.quantiteRecolte) as total'))
            ->join('categories', 'productions.id_categorie', '=', 'categories.id')
            ->groupBy('categories.nom')
            ->orderBy('total', 'desc')
            ->get();

        // ===== TOP 10 PARCELLES =====
        // ===== TOP 10 PARCELLES =====
$productionsParParcelle = Production::select(
        'parcelles.id',
        'parcelles.nom',
        'parcelles.superficie',
        DB::raw('SUM(productions.quantiteRecolte) as total'), // ✅ Garder 'total'
        DB::raw('SUM(productions.quantiteRecolte) / NULLIF(parcelles.superficie, 0) as rendement')
    )
    ->join('parcelles', 'productions.id_parcelle', '=', 'parcelles.id')
    ->groupBy('parcelles.id', 'parcelles.nom', 'parcelles.superficie')
    ->orderBy('total', 'desc')
    ->limit(10)
    ->get()
    ->map(function($parcelle) {
        // Total général par catégorie
        $parcelle->total_par_categorie = Production::select(
                'categories.id as categorie_id',
                'categories.nom as categorie',
                DB::raw('SUM(productions.quantiteRecolte) as total_recolte'),
                DB::raw('COUNT(*) as nombre_recoltes')
            )
            ->join('categories', 'productions.id_categorie', '=', 'categories.id')
            ->where('productions.id_parcelle', $parcelle->id)
            ->groupBy('categories.id', 'categories.nom')
            ->orderBy('total_recolte', 'desc')
            ->get()
            ->map(function($categorie) use ($parcelle) {
                // Détails par période pour chaque catégorie
                $categorie->details_par_periode = Production::select(
                        'periodes.nom as periode',
                        'periodes.dateDebut',
                        'periodes.dateFin',
                        DB::raw('SUM(productions.quantiteRecolte) as quantite'),
                        DB::raw('COUNT(*) as nb_recoltes')
                    )
                    ->join('periodes', 'productions.id_periode', '=', 'periodes.id')
                    ->where('productions.id_parcelle', $parcelle->id)
                    ->where('productions.id_categorie', $categorie->categorie_id)
                    ->groupBy('periodes.id', 'periodes.nom', 'periodes.dateDebut', 'periodes.dateFin')
                    ->orderBy('periodes.dateDebut')
                    ->get();

                return $categorie;
            });

        return $parcelle;
    });

        // ===== MEILLEURS VULGARISATEURS =====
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

        // ===== MEILLEURS PRODUCTEURS PAR CATÉGORIE =====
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

        // ===== ANALYSE RENDEMENT PARCELLES =====
     // ===== ANALYSE RENDEMENT PARCELLES PAR PÉRIODE =====
$rendementParcelles = Parcelle::select(
        'parcelles.nom',
        'periodes.nom as periode',
        'parcelles.superficie',
        DB::raw('SUM(productions.quantiteRecolte) as total_recolte'),
        DB::raw('SUM(productions.quantiteRecolte) / NULLIF(parcelles.superficie, 0) as rendement')
    )
    ->join('productions', 'parcelles.id', '=', 'productions.id_parcelle')
    ->join('periodes', 'productions.id_periode', '=', 'periodes.id')
    ->whereNotNull('productions.quantiteRecolte')
    ->groupBy(
        'parcelles.id',
        'parcelles.nom',
        'parcelles.superficie',
        'periodes.id',
        'periodes.nom'
    )
    ->having('total_recolte', '>', 0)
    ->orderBy('periodes.nom', 'desc')
    ->orderBy('parcelles.nom')
    ->get();

$rendementMoyen = $rendementParcelles->avg('rendement');
        // ===== CATÉGORIES LES PLUS PRODUCTIVES =====
    // ===== CATÉGORIES PAR PARCELLE ET PÉRIODE =====
$categoriesClassement = Categorie::select(
        'categories.nom as categorie',
        'parcelles.nom as parcelle',
        'periodes.nom as periode',
        'periodes.dateDebut',
        'periodes.dateFin',
        DB::raw('SUM(productions.quantiteRecolte) as total'),
        DB::raw('COUNT(productions.id) as nb_productions'),
        DB::raw('AVG(productions.quantiteRecolte) as moyenne')
    )
    ->leftJoin('productions', 'categories.id', '=', 'productions.id_categorie')
    ->leftJoin('periodes', 'productions.id_periode', '=', 'periodes.id')
    ->leftJoin('parcelles', 'productions.id_parcelle', '=', 'parcelles.id')
    ->groupBy(
        'categories.id',
        'categories.nom',
        'periodes.id',
        'periodes.nom',
        'periodes.dateDebut',
        'periodes.dateFin',
        'parcelles.id',
        'parcelles.nom'
    )
    ->orderBy('periodes.dateDebut', 'asc')
    ->orderBy('categories.nom', 'asc')
    ->orderBy('parcelles.nom', 'asc')
    ->get();

// Calcul du total par période pour la part de marché
$totauxParPeriode = $categoriesClassement->groupBy('periode')->map(function($groupe) {
    return $groupe->sum('total');
});

// Ajout de la part de marché
$categoriesClassement = $categoriesClassement->map(function($cat) use ($totauxParPeriode) {
    $totalPeriode = $totauxParPeriode[$cat->periode] ?? 0;
    $cat->part_marche = $totalPeriode > 0 ? round(($cat->total / $totalPeriode) * 100, 2) : 0;
    return $cat;
});

        // ===== ÉVOLUTION ANNUELLE PAR PARCELLE =====
     // ===== ÉVOLUTION ANNUELLE PAR PARCELLE =====
$parcellesFiltrees = ['teza','tora','rwegura','ijenda','buhoro'];

// Récupérer les noms de périodes (ex: "2020-2021") au lieu des années
$annees = Production::join('periodes', 'productions.id_periode', '=', 'periodes.id')
    ->select('periodes.nom')
    ->distinct()
    ->orderBy('periodes.dateDebut')
    ->pluck('periodes.nom')
    ->toArray();

$parcelles = Parcelle::whereIn(DB::raw('LOWER(nom)'), $parcellesFiltrees)->get();

$colors = ['#2196F3','#E91E63','#FF9800','#4CAF50','#00BCD4'];

$chartData = $parcelles->map(function($parcelle, $index) use ($annees, $colors) {
    // Récupérer les productions par nom de période (ex: "2020-2021")
    $prodParPeriode = Production::join('periodes', 'productions.id_periode', '=', 'periodes.id')
        ->where('productions.id_parcelle', $parcelle->id)
        ->select(
            'periodes.nom as periode',
            DB::raw('SUM(productions.quantiteRecolte) as total')
        )
        ->groupBy('periodes.nom')
        ->pluck('total', 'periode')
        ->toArray();

    return [
        'label' => ucfirst($parcelle->nom),
        'data' => array_map(
            fn($periode) => isset($prodParPeriode[$periode]) ? $prodParPeriode[$periode] / 1000 : 0,
            $annees
        ),
        'borderColor' => $colors[$index % count($colors)],
        'borderWidth' => 3,
        'tension' => 0.4,
        'fill' => false
    ];
})->toArray();



        // ===== COMPARAISON PARCELLES =====
        // ===== COMPARAISON PARCELLES PAR ANNÉE =====
$comparaisonParcelles = Parcelle::select(
        'parcelles.nom',
        DB::raw('YEAR(productions.created_at) as annee'), // Changez selon votre champ de date
        DB::raw('SUM(productions.quantite) as prevu'),
        DB::raw('SUM(productions.quantiteRecolte) as recolte'),
        DB::raw('(SUM(productions.quantiteRecolte) / NULLIF(SUM(productions.quantite), 0)) * 100 as taux_reussite')
    )
    ->leftJoin('productions', 'parcelles.id', '=', 'productions.id_parcelle')
    ->groupBy('parcelles.id', 'parcelles.nom', 'annee')
    ->having('prevu', '>', 0)
    ->orderBy('annee', 'desc')
    ->orderBy('taux_reussite', 'desc')
    ->get();
        // ===== FERTILISANTS EN STOCK FAIBLE =====
        $fertilisantsFaibles = Fertilisant::where('quantite', '<', 10)->get();

        // ===== DERNIÈRES PRODUCTIONS =====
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
            'productionsParParcelle',
            'meilleursVulgarisateurs',
            'meilleursParCategorie',
            'rendementParcelles',
            'rendementMoyen',
            'categoriesClassement',
            'comparaisonParcelles',
            'fertilisantsFaibles',
            'dernieresProductions',
            'chartData',
            'annees'
        ));
    }
}
