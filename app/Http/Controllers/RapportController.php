<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Production;
use App\Models\Fertilisant;
use App\Models\Parcelle; // <--- CETTE LIGNE RÉPARE L'ERREUR
use Illuminate\Support\Facades\DB; // Optionnel mais recommandé pour DB::raw

class RapportController extends Controller
{
    // Page principale des rapports
    public function index()
    {
        return view('rapports.index');
    }

    // Rapport de production avec recherche et année
    public function production(Request $request)
    {
        $query = $request->input('query');
        $annee = $request->input('annee');

        $productions = Production::with(['categorie', 'parcelle', 'periode'])
            ->when($query, function($q) use ($query) {
                $q->where(function($subQuery) use ($query) {
                    $subQuery->whereHas('categorie', function($q2) use ($query) {
                        $q2->where('nom', 'like', "%$query%");
                    })
                    ->orWhereHas('parcelle', function($q3) use ($query) {
                        $q3->where('nom', 'like', "%$query%");
                    })
                    ->orWhereHas('periode', function($q4) use ($query) {
                        $q4->where('nom', 'like', "%$query%");
                    });
                });
            })
            ->when($annee, function($q) use ($annee) {
                $q->whereHas('periode', function($q2) use ($annee) {
                    $q2->whereYear('dateDebut', $annee)
                       ->orWhereYear('dateFin', $annee);
                });
            })
            ->get();

        // Récupérer les années disponibles
        $annees = \DB::table('periodes')
            ->selectRaw('YEAR(dateDebut) as annee')
            ->union(
                \DB::table('periodes')->selectRaw('YEAR(dateFin) as annee')
            )
            ->distinct()
            ->orderBy('annee', 'desc')
            ->pluck('annee');

        return view('rapports.production', compact('productions', 'query', 'annee', 'annees'));
    }

    // Rapport de performance avec recherche, année et taux de réalisation
   // Analyse de rendement (anciennement performance)
   public function performance(Request $request)
{
    $annee = $request->input('annee');
    $query = $request->input('query'); // Recherche textuelle (Parcelle ou Période)

    // Calcul du rendement : Somme des récoltes / Superficie
    $rendementParcelles = Parcelle::select(
            'parcelles.nom',
            'periodes.nom as periode_nom',
            'parcelles.superficie',
            DB::raw('SUM(productions.quantiteRecolte) as total_recolte'),
            DB::raw('SUM(productions.quantiteRecolte) / NULLIF(parcelles.superficie, 0) as rendement')
        )
        ->join('productions', 'parcelles.id', '=', 'productions.id_parcelle')
        ->join('periodes', 'productions.id_periode', '=', 'periodes.id')

        // Filtre par année (Sélecteur)
        ->when($annee, function($q) use ($annee) {
            $q->whereYear('periodes.dateDebut', $annee);
        })

        // Recherche croisée : Parcelle OU Période
        ->when($query, function($q) use ($query) {
            $q->where(function($sub) use ($query) {
                $sub->where('parcelles.nom', 'like', "%$query%")
                    ->orWhere('periodes.nom', 'like', "%$query%");
            });
        })

        ->groupBy('parcelles.id', 'parcelles.nom', 'parcelles.superficie', 'periodes.id', 'periodes.nom')
        ->having('total_recolte', '>', 0)
        ->orderBy('rendement', 'desc')
        ->get();

    $rendementMoyen = $rendementParcelles->avg('rendement') ?? 0;

    $annees = DB::table('periodes')
                ->selectRaw('YEAR(dateDebut) as annee')
                ->distinct()
                ->orderBy('annee', 'desc')
                ->pluck('annee');

    return view('rapports.performance', compact('rendementParcelles', 'rendementMoyen', 'query', 'annee', 'annees'));
}

    // Rapport d'inventaire avec recherche (pas de filtre année car pas lié aux périodes)
    public function inventaire(Request $request)
    {
        $query = $request->input('query');

        $inventaire = Fertilisant::when($query, function($q) use ($query) {
            $q->where('nom', 'like', "%$query%");
        })->get();

        return view('rapports.inventaire', compact('inventaire', 'query'));
    }

    // Rapport comparatif prévision vs récolte avec recherche et année
    // Rapport comparatif prévision vs récolte avec recherche et année
public function comparatif(Request $request)
{
    $query = $request->input('query');
    $annee = $request->input('annee');

    // On retire toute mention de 'utilisateur' ou 'user' dans le with()
    $comparatifs = Production::with(['categorie', 'periode', 'parcelle'])
        ->when($query, function($q) use ($query) {
            $q->where(function($subQuery) use ($query) {
                $subQuery->whereHas('categorie', function($q2) use ($query) {
                    $q2->where('nom', 'like', "%$query%");
                })
                ->orWhereHas('parcelle', function($q3) use ($query) {
                    $q3->where('nom', 'like', "%$query%");
                })
                ->orWhereHas('periode', function($q4) use ($query) {
                    $q4->where('nom', 'like', "%$query%");
                });
            });
        })
        ->when($annee, function($q) use ($annee) {
            $q->whereHas('periode', function($q2) use ($annee) {
                $q2->whereYear('dateDebut', $annee)
                   ->orWhereYear('dateFin', $annee);
            });
        })
        ->get();

    // Récupérer les années disponibles
    $annees = \DB::table('periodes')
        ->selectRaw('YEAR(dateDebut) as annee')
        ->union(
            \DB::table('periodes')->selectRaw('YEAR(dateFin) as annee')
        )
        ->distinct()
        ->orderBy('annee', 'desc')
        ->pluck('annee');

    return view('rapports.comparatif', compact('comparatifs', 'query', 'annee', 'annees'));
}
    }

