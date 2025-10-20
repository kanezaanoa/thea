<?php
// app/Http/Controllers/FertilisantController.php
namespace App\Http\Controllers;
use App\Models\Fertilisant;
use Illuminate\Http\Request;

class FertilisantController extends Controller
{
    public function index()
    {
        $fertilisants = Fertilisant::withCount('productions')->paginate(15);
        return view('fertilisant.index', compact('fertilisants'));
    }
    
    public function create()
    {
        return view('fertilisant.create');
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'quantite' => 'required|integer|min:0',
            'dateExpiration' => 'nullable|date|after:today'
        ]);
        
        Fertilisant::create($validated);
        return redirect()->route('fertilisants.index')->with('success', 'Fertilisant créé avec succès');
    }
    
    public function edit(Fertilisant $fertilisant)
    {
        return view('fertilisant.edit', compact('fertilisant'));
    }
    
    public function update(Request $request, Fertilisant $fertilisant)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'quantite' => 'required|integer|min:0',
            'dateExpiration' => 'nullable|date'
        ]);
        
        $fertilisant->update($validated);
        return redirect()->route('fertilisants.index')->with('success', 'Fertilisant mis à jour');
    }
    
    public function destroy(Fertilisant $fertilisant)
    {
        $fertilisant->delete();
        return redirect()->route('fertilisants.index')->with('success', 'Fertilisant supprimé');
    }
}