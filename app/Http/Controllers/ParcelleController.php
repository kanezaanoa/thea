<?php

namespace App\Http\Controllers;
use App\Models\Parcelle;


use Illuminate\Http\Request;

class ParcelleController extends Controller
{
        public function index()
    {
        $parcelles = Parcelle::withCount('productions')->paginate(15);
        return view('parcelle.index', compact('parcelles'));
    }
    
    public function create()
    {
        return view('parcelle.create');
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'longitude' => 'nullable|string',
            'superficie' => 'nullable|string',
            'colline' => 'nullable|string'
        ]);
        
        Parcelle::create($validated);
        return redirect()->route('parcelles.index')->with('success', 'Parcelle créée');
    }
    
    public function edit(Parcelle $parcelle)
    {
        return view('parcelle.edit', compact('parcelle'));
    }
    
    public function update(Request $request, Parcelle $parcelle)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'longitude' => 'nullable|string',
            'superficie' => 'nullable|string',
            'colline' => 'nullable|string'
        ]);
        
        $parcelle->update($validated);
        return redirect()->route('parcelles.index')->with('success', 'Parcelle mise à jour');
    }
    
    public function destroy(Parcelle $parcelle)
    {
        $parcelle->delete();
        return redirect()->route('parcelles.index')->with('success', 'Parcelle supprimée');
    }
}
