<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Production;
use App\Models\Utilisateur;
use App\Models\Periode;
use App\Models\Parcelle;
use App\Models\Categorie;
use App\Models\Fertilisant;

class ProductionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // Tous les utilisateurs connectés
    }

    // Liste des productions avec recherche
    public function index(Request $request)
    {
        $query = Production::with(['utilisateur', 'parcelle', 'categorie', 'periode', 'fertilisants']);

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('utilisateur', fn($q) => $q->where('nom', 'like', "%$search%"))
                  ->orWhereHas('parcelle', fn($q) => $q->where('nom', 'like', "%$search%"))
                  ->orWhereHas('categorie', fn($q) => $q->where('nom', 'like', "%$search%"))
                  ->orWhereHas('periode', fn($q) => $q->where('nom', 'like', "%$search%"));
        }

        $productions = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('productions.index', compact('productions'));
    }

    // Formulaire création
    public function create()
    {
        $periodes = Periode::all();
        $parcelles = Parcelle::all();
        $categories = Categorie::all();
        $fertilisants = Fertilisant::where('quantite', '>', 0)->get();
        $utilisateurs = Utilisateur::all();

        return view('productions.create', compact('periodes','parcelles','categories','fertilisants','utilisateurs'));
    }

    // Enregistrer une production
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_utilisateur' => 'required|exists:utilisateurs,id',
            'id_periode' => 'required|exists:periodes,id',
            'id_parcelle' => 'required|exists:parcelles,id',
            'id_categorie' => 'required|exists:categories,id',
            'quantite' => 'required|integer|min:1',
            'dateRecolte' => 'nullable|date',
            'quantiteRecolte' => 'nullable|numeric|min:0',
            'fertilisants' => 'nullable|array',
            'fertilisants.*' => 'exists:fertilisants,id',
        ]);

        if (!empty($validated['quantiteRecolte'])) {
            $validated['quantiteRecolte'] = str_replace(',', '.', $validated['quantiteRecolte']);
        }

        $production = Production::create($validated);

        // Attacher fertilisants si présents
        $production->fertilisants()->sync($request->fertilisants ?? []);

        return redirect()->route('productions.index')->with('success', 'Production créée avec succès');
    }

    // Formulaire édition
    public function edit(Production $production)
    {
        $periodes = Periode::all();
        $parcelles = Parcelle::all();
        $categories = Categorie::all();
        $fertilisants = Fertilisant::where('quantite', '>', 0)->get();
        $utilisateurs = Utilisateur::all();

        return view('productions.edit', compact('production','periodes','parcelles','categories','fertilisants','utilisateurs'));
    }

    // Mettre à jour une production
    public function update(Request $request, Production $production)
    {
        $validated = $request->validate([
            'id_utilisateur' => 'required|exists:utilisateurs,id',
            'id_periode' => 'required|exists:periodes,id',
            'id_parcelle' => 'required|exists:parcelles,id',
            'id_categorie' => 'required|exists:categories,id',
            'quantite' => 'required|integer|min:1',
            'dateRecolte' => 'nullable|date',
            'quantiteRecolte' => 'nullable|numeric|min:0',
            'fertilisants' => 'nullable|array',
            'fertilisants.*' => 'exists:fertilisants,id',
        ]);

        if (!empty($validated['quantiteRecolte'])) {
            $validated['quantiteRecolte'] = str_replace(',', '.', $validated['quantiteRecolte']);
        }

        $production->update($validated);

        // ⚡ Synchroniser fertilisants, même si aucun n'est sélectionné
        $production->fertilisants()->sync($request->fertilisants ?? []);

        return redirect()->route('productions.index')->with('success', 'Production mise à jour avec succès');
    }

    // Supprimer une production
    public function destroy(Production $production)
    {
        $production->fertilisants()->detach(); // retirer les relations avant suppression
        $production->delete();

        return redirect()->route('productions.index')->with('success', 'Production supprimée avec succès');
    }
}
