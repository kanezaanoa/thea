<?php
// app/Http/Controllers/PeriodeController.php
namespace App\Http\Controllers;
use App\Models\Periode;
use Illuminate\Http\Request;

class PeriodeController extends Controller
{
    public function index()
    {
        $periodes = Periode::withCount('productions')->orderBy('dateDebut', 'desc')->paginate(15);
        return view('periode.index', compact('periodes'));
    }
    
    public function create()
    {
        return view('periode.create');
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'dateDebut' => 'required|date',
            'dateFin' => 'required|date|after:dateDebut'
        ]);
        
        Periode::create($validated);
        return redirect()->route('periodes.index')->with('success', 'Période créée avec succès');
    }
    
    public function edit(Periode $periode)
    {
        return view('periode.edit', compact('periode'));
    }
    
    public function update(Request $request, Periode $periode)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'dateDebut' => 'required|date',
            'dateFin' => 'required|date|after:dateDebut'
        ]);
        
        $periode->update($validated);
        return redirect()->route('periodes.index')->with('success', 'Période mise à jour');
    }
    
    public function destroy(Periode $periode)
    {
        $periode->delete();
        return redirect()->route('periodes.index')->with('success', 'Période supprimée');
    }
}