<?php

namespace App\Http\Controllers;

use App\Models\Fertilisant;
use Illuminate\Http\Request;

class FertilisantController extends Controller
{
    public function index(Request $request)
    {
        $query = Fertilisant::orderBy('nom');

        // Recherche
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('nom', 'like', "%{$search}%");
        }

        $fertilisants = $query->paginate(15);

        return view('fertilisants.index', compact('fertilisants'));
    }

    public function create()
    {
        return view('fertilisants.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'dateExpiration' => 'nullable|date',
            'quantite' => 'required|string',
        ]);

        // Convertir la virgule en point et s'assurer que c'est un nombre valide
        $quantite = str_replace(',', '.', $validated['quantite']);

        if (!is_numeric($quantite) || $quantite < 0) {
            return back()->withErrors(['quantite' => 'La quantité doit être un nombre positif'])->withInput();
        }

        $validated['quantite'] = $quantite;

        Fertilisant::create($validated);
        return redirect()->route('fertilisants.index')->with('success', 'Fertilisant ajouté avec succès');
    }

    public function edit(Fertilisant $fertilisant)
    {
        return view('fertilisants.edit', compact('fertilisant'));
    }

    public function update(Request $request, Fertilisant $fertilisant)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'dateExpiration' => 'nullable|date',
            'quantite' => 'required|string',
        ]);

        // Convertir la virgule en point et s'assurer que c'est un nombre valide
        $quantite = str_replace(',', '.', $validated['quantite']);

        if (!is_numeric($quantite) || $quantite < 0) {
            return back()->withErrors(['quantite' => 'La quantité doit être un nombre positif'])->withInput();
        }

        $validated['quantite'] = $quantite;

        $fertilisant->update($validated);

        return redirect()->route('fertilisants.index')->with('success', 'Fertilisant mis à jour avec succès');
    }

    public function show(Fertilisant $fertilisant)
    {
        return view('fertilisants.show', compact('fertilisant'));
    }

    public function destroy(Fertilisant $fertilisant)
    {
        $fertilisant->delete();
        return redirect()->route('fertilisants.index')->with('success', 'Fertilisant supprimé avec succès');
    }
}
