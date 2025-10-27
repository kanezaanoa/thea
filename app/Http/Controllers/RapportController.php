<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Production;
use App\Models\Fertilisant;

class RapportController extends Controller
{
    // Page principale des rapports
    public function index()
    {
        return view('rapports.index');
    }

    // Rapport de production avec recherche
    public function production(Request $request)
    {
        $query = $request->input('query');

        $productions = Production::with(['categorie', 'parcelle'])
            ->when($query, function($q) use ($query) {
                $q->whereHas('categorie', function($q2) use ($query) {
                    $q2->where('nom', 'like', "%$query%");
                })
                ->orWhereHas('parcelle', function($q3) use ($query) {
                    $q3->where('nom', 'like', "%$query%");
                });
            })
            ->get();

        return view('rapports.production', compact('productions', 'query'));
    }

    // Rapport de performance avec recherche et taux de réalisation
    public function performance(Request $request)
    {
        $query = $request->input('query');

        $productions = Production::with(['categorie', 'parcelle', 'utilisateur'])
            ->when($query, function($q) use ($query) {
                $q->whereHas('categorie', function($q2) use ($query) {
                    $q2->where('nom', 'like', "%$query%");
                })
                ->orWhereHas('parcelle', function($q3) use ($query) {
                    $q3->where('nom', 'like', "%$query%");
                })
                ->orWhereHas('utilisateur', function($q4) use ($query) {
                    $q4->where('nom', 'like', "%$query%");
                });
            })
            ->get();

        // Calcul du taux de réalisation
        $productions->transform(function ($prod) {
            $quantite_prevue = $prod->quantite ?? 0;
            $quantite_recolte = $prod->quantiteRecolte ?? 0;

            $prod->taux_realisation = $quantite_prevue > 0
                ? round(($quantite_recolte / $quantite_prevue) * 100, 2)
                : 0;

            return $prod;
        });

        return view('rapports.performance', compact('productions', 'query'));
    }

    // Rapport d'inventaire avec recherche
    public function inventaire(Request $request)
    {
        $query = $request->input('query');

        $inventaire = Fertilisant::when($query, function($q) use ($query) {
            $q->where('nom', 'like', "%$query%");
        })->get();

        return view('rapports.inventaire', compact('inventaire', 'query'));
    }

    // Rapport comparatif prévision vs récolte avec recherche
    public function comparatif(Request $request)
    {
        $query = $request->input('query');

        $comparatifs = Production::with(['categorie', 'periode'])
            ->when($query, function($q) use ($query) {
                $q->whereHas('categorie', function($q2) use ($query) {
                    $q2->where('nom', 'like', "%$query%");
                })
                ->orWhereHas('periode', function($q3) use ($query) {
                    $q3->where('nom', 'like', "%$query%");
                });
            })
            ->get();

        return view('rapports.comparatif', compact('comparatifs', 'query'));
    }
}
