<?php

namespace App\Http\Controllers;
use App\Models\Production;
use App\Models\Utilisateur;
use App\Models\Periode;
use App\Models\Parcelle;
use App\Models\Categorie;
use App\Models\Fertilisant;


use Illuminate\Http\Request;

class ProductionController extends Controller
{
    public function index()
    {
        $productions = Production::with(['utilisateur', 'periode', 'parcelle', 'categorie', 'fertilisants'])
            ->paginate(15);
        return view('production.index', compact('productions'));
    }
    
    public function create()
    {
        $utilisateurs = Utilisateur::all();
        $periodes = Periode::all();
        $parcelles = Parcelle::all();
        $categories = Categorie::all();
        $fertilisants = Fertilisant::all();
        
        return view('production.create', compact('utilisateurs', 'periodes', 'parcelles', 'categories', 'fertilisants'));
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_utilisateur' => 'required|exists:utilisateurs,id',
            'id_periode' => 'required|exists:periodes,id',
            'id_parcelle' => 'required|exists:parcelles,id',
            'id_categorie' => 'required|exists:categories,id',
            'quantite' => 'required|integer|min:1',
            'dateRecolte' => 'nullable|date',
            'quantiteRecolte' => 'nullable|integer|min:0',
            'fertilisants' => 'nullable|array',
            'fertilisants.*' => 'exists:fertilisants,id'
        ]);
        
        $production = Production::create($validated);
        
        if ($request->has('fertilisants')) {
            $production->fertilisants()->attach($request->fertilisants);
        }
        
        return redirect()->route('production.show', $production)->with('success', 'Production créée avec succès');
    }
    
    public function show(Production $production)
    {
        $production->load(['utilisateur', 'periode', 'parcelle', 'categorie', 'fertilisants']);
        return view('production.show', compact('production'));
    }
    
    public function edit(Production $production)
    {
        $utilisateurs = Utilisateur::all();
        $periodes = Periode::all();
        $parcelles = Parcelle::all();
        $categories = Categorie::all();
        $fertilisants = Fertilisant::all();
        
        return view('production.edit', compact('production', 'utilisateurs', 'periodes', 'parcelles', 'categories', 'fertilisants'));
    }
    
    public function update(Request $request, Production $production)
    {
        $validated = $request->validate([
            'id_utilisateur' => 'required|exists:utilisateurs,id',
            'id_periode' => 'required|exists:periodes,id',
            'id_parcelle' => 'required|exists:parcelles,id',
            'id_categorie' => 'required|exists:categories,id',
            'quantite' => 'required|integer|min:1',
            'dateRecolte' => 'nullable|date',
            'quantiteRecolte' => 'nullable|integer|min:0',
            'fertilisants' => 'nullable|array',
            'fertilisants.*' => 'exists:fertilisants,id'
        ]);
        
        $production->update($validated);
        
        if ($request->has('fertilisants')) {
            $production->fertilisants()->sync($request->fertilisants);
        }
        
        return redirect()->route('productions.show', $production)->with('success', 'Production mise à jour');
    }
    
    public function destroy(Production $production)
    {
        $production->delete();
        return redirect()->route('productions.index')->with('success', 'Production supprimée');
    }
    
    public function search(Request $request)
    {
        $query = Production::query();
        
        if ($request->filled('parcelle')) {
            $query->where('id_parcelle', $request->parcelle);
        }
        if ($request->filled('periode')) {
            $query->where('id_periode', $request->periode);
        }
        if ($request->filled('categorie')) {
            $query->where('id_categorie', $request->categorie);
        }
        if ($request->filled('statut')) {
            if ($request->statut === 'en_cours') {
                $query->whereNull('dateRecolte');
            } else {
                $query->whereNotNull('dateRecolte');
            }
        }
        
        $productions = $query->with(['utilisateur', 'periode', 'parcelle', 'categorie'])
            ->paginate(15);
        
        return view('productions.index', compact('productions'));
    }
}
