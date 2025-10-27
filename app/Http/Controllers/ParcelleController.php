<?php

namespace App\Http\Controllers;

use App\Models\Parcelle;
use Illuminate\Http\Request;

class ParcelleController extends Controller
{
    public function index(Request $request)
    {
        $query = Parcelle::withCount('productions');

        // Vérifie si une recherche est faite
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('nom', 'like', "%{$search}%")
                  ->orWhere('colline', 'like', "%{$search}%");
        }

        $parcelles = $query->paginate(15);

        return view('parcelles.index', compact('parcelles'));
    }

    public function create()
    {
        return view('parcelles.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'superficie' => 'nullable|numeric|min:0',
            'colline' => 'nullable|string|max:255',
        ]);

        Parcelle::create($validated);
        return redirect()->route('parcelles.index')->with('success', 'Parcelle créée avec succès');
    }

    public function edit(Parcelle $parcelle)
    {
        return view('parcelles.edit', compact('parcelle'));
    }

    public function update(Request $request, Parcelle $parcelle)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'superficie' => 'nullable|numeric|min:0',
            'colline' => 'nullable|string|max:255',
        ]);

        $parcelle->update($validated);
        return redirect()->route('parcelles.index')->with('success', 'Parcelle mise à jour avec succès');
    }

    public function destroy(Parcelle $parcelle)
    {
        $parcelle->delete();
        return redirect()->route('parcelles.index')->with('success', 'Parcelle supprimée avec succès');
    }
}
