<?php
// app/Http/Controllers/UtilisateurController.php
namespace App\Http\Controllers;
use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UtilisateurController extends Controller
{
    public function index()
    {
        $utilisateurs = Utilisateur::withCount('productions')->paginate(15);
        return view('utilisateur.index', compact('utilisateurs'));
    }
    
    public function create()
    {
        return view('utilisateur.create');
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email|unique:utilisateurs,email',
            'password' => 'required|string|min:6',
            'telephone' => 'nullable|string',
            'adresse' => 'nullable|string',
            'role' => 'required|in:Admin,Vulgarisateur',
            'acces' => 'nullable|string'
        ]);
        
        $validated['password'] = Hash::make($validated['password']);
        
        Utilisateur::create($validated);
        return redirect()->route('utilisateurs.index')->with('success', 'Utilisateur créé avec succès');
    }
    
    public function edit(Utilisateur $utilisateur)
    {
        return view('utilisateur.edit', compact('utilisateur'));
    }
    
    public function update(Request $request, Utilisateur $utilisateur)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email|unique:utilisateurs,email,' . $utilisateur->id,
            'password' => 'nullable|string|min:6',
            'telephone' => 'nullable|string',
            'adresse' => 'nullable|string',
            'role' => 'required|in:Admin,Vulgarisateur',
            'acces' => 'nullable|string'
        ]);
        
        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }
        
        $utilisateur->update($validated);
        return redirect()->route('utilisateurs.index')->with('success', 'Utilisateur mis à jour');
    }
    
    public function destroy(Utilisateur $utilisateur)
    {
        $utilisateur->delete();
        return redirect()->route('utilisateurs.index')->with('success', 'Utilisateur supprimé');
    }
}

