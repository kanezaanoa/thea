<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use Illuminate\Http\Request;

class CategorieController extends Controller
{
    // Afficher toutes les catégories avec recherche
    public function index(Request $request)
    {
        // Récupère le mot-clé de recherche (s'il existe)
        $search = $request->input('search');

        // Recherche par nom si un mot-clé est saisi, sinon affiche tout
        $categories = Categorie::withCount('productions')
            ->when($search, function ($query, $search) {
                return $query->where('nom', 'like', '%' . $search . '%');
            })
            ->orderBy('nom')
            ->paginate(15);

        return view('categories.index', compact('categories', 'search'));
    }

    // Afficher le formulaire de création
    public function create()
    {
        return view('categories.create');
    }

    // Enregistrer une nouvelle catégorie
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255|unique:categories,nom',
        ]);

        Categorie::create($validated);

        return redirect()->route('categories.index')->with('success', 'Catégorie créée avec succès');
    }

    // Afficher le formulaire d'édition
    public function edit(Categorie $categorie)
    {
        return view('categories.edit', compact('categorie'));
    }

    // Mettre à jour une catégorie
    public function update(Request $request, Categorie $categorie)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255|unique:categories,nom,' . $categorie->id,
        ]);

        $categorie->update($validated);

        return redirect()->route('categories.index')->with('success', 'Catégorie mise à jour avec succès');
    }

    // Supprimer une catégorie
    public function destroy(Categorie $categorie)
    {
        $categorie->delete();

        return redirect()->route('categories.index')->with('success', 'Catégorie supprimée avec succès');
    }


    }
