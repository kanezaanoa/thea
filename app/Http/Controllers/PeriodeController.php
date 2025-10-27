<?php

namespace App\Http\Controllers;

use App\Models\Periode;
use Illuminate\Http\Request;

class PeriodeController extends Controller
{
    public function index(Request $request)
    {
        // Préparation de la requête
        $query = Periode::withCount('productions')->orderBy('dateDebut', 'desc');

        // Si une recherche est envoyée
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nom', 'like', '%' . $search . '%');
        }

        // Pagination des résultats
        $periodes = $query->paginate(15);

        // On garde le terme recherché dans la pagination
        $periodes->appends($request->only('search'));

        return view('periodes.index', compact('periodes'));
    }

    public function create()
    {
        return view('periodes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'dateDebut' => 'required|date',
            'dateFin' => 'required|date|after:dateDebut',
        ]);

        Periode::create($validated);

        return redirect()->route('periodes.index')->with('success', 'Période créée avec succès');
    }

    public function edit(Periode $periode)
    {
        return view('periodes.edit', compact('periode'));
    }

    public function update(Request $request, Periode $periode)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'dateDebut' => 'required|date',
            'dateFin' => 'required|date|after:dateDebut',
        ]);

        $periode->update($validated);

        return redirect()->route('periodes.index')->with('success', 'Période mise à jour avec succès');
    }

    public function destroy(Periode $periode)
    {
        $periode->delete();

        return redirect()->route('periodes.index')->with('success', 'Période supprimée avec succès');
    }
}
