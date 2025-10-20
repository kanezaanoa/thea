<?php
// app/Http/Controllers/CategorieController.php
namespace App\Http\Controllers;
use App\Models\Categorie;
use Illuminate\Http\Request;

class CategorieController extends Controller
{
    public function index()
    {
        $categories = Categorie::withCount('productions')->paginate(15);
        return view('categorie.index', compact('categories'));
    }
    
    public function create()
    {
        return view('categorie.create');
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255|unique:categories,nom'
        ]);
        
        Categorie::create($validated);
        return redirect()->route('categories.index')->with('success', 'Catégorie créée avec succès');
    }
    
    public function edit(Categorie $categorie)
    {
        return view('categorie.edit', compact('categorie'));
    }
    
    public function update(Request $request, Categorie $categorie)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255|unique:categories,nom,' . $categorie->id
        ]);
        
        $categorie->update($validated);
        return redirect()->route('categories.index')->with('success', 'Catégorie mise à jour');
    }
    
    public function destroy(Categorie $categorie)
    {
        $categorie->delete();
        return redirect()->route('categories.index')->with('success', 'Catégorie supprimée');
    }
}