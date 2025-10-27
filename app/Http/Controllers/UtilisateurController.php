<?php

namespace App\Http\Controllers;

use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UtilisateurController extends Controller
{
    public function __construct()
    {
        // Seul l'admin peut accéder à create et store
        $this->middleware('role:Admin')->only(['create', 'store']);

        // Les autres actions sont accessibles à tous les utilisateurs connectés
        $this->middleware('auth');
    }

    // Liste des utilisateurs avec recherche
    public function index(Request $request)
    {
        $search = $request->input('search');

        $utilisateurs = Utilisateur::withCount('productions')
            ->when($search, function($query, $search) {
                $query->where('nom', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('telephone', 'like', "%{$search}%")
                      ->orWhere('role', 'like', "%{$search}%");
            })
            ->orderBy('nom')
            ->paginate(15)
            ->appends(['search' => $search]); // pour conserver la recherche dans la pagination

        return view('utilisateurs.index', compact('utilisateurs', 'search'));
    }

    // Formulaire pour créer un nouvel utilisateur (vulgarisateur)
    public function create()
    {
        return view('utilisateurs.create');
    }

    // Enregistrer un nouvel utilisateur
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email|unique:utilisateurs,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:Admin,Vulgarisateur',
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string|max:255',
            'acces' => 'nullable|string|max:255',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        Utilisateur::create($validated);

        return redirect()->route('utilisateurs.index')
            ->with('success', 'Utilisateur créé avec succès');
    }

    // Formulaire pour modifier un utilisateur
    public function edit(Utilisateur $utilisateur)
    {
        // Vérifie que seul l'utilisateur lui-même ou l'admin peut éditer
        if(Auth::user()->role !== 'Admin' && Auth::id() !== $utilisateur->id){
            abort(403, "Accès refusé : vous ne pouvez pas modifier cet utilisateur.");
        }

        return view('utilisateurs.edit', compact('utilisateur'));
    }

    // Mettre à jour un utilisateur
    public function update(Request $request, Utilisateur $utilisateur)
    {
        if(Auth::user()->role !== 'Admin' && Auth::id() !== $utilisateur->id){
            abort(403, "Accès refusé : vous ne pouvez pas modifier cet utilisateur.");
        }

        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email|unique:utilisateurs,email,' . $utilisateur->id,
            'password' => 'nullable|string|min:6',
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string|max:255',
            'role' => 'required|in:Admin,Vulgarisateur',
            'acces' => 'nullable|string|max:255',
        ]);

        if(!empty($validated['password'])){
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $utilisateur->update($validated);

        return redirect()->route('utilisateurs.index')
            ->with('success', 'Utilisateur mis à jour avec succès');
    }

    // Supprimer un utilisateur
    public function destroy(Utilisateur $utilisateur)
    {
        // Seul l'utilisateur lui-même ou l'admin peut supprimer
        if(Auth::user()->role !== 'Admin' && Auth::id() !== $utilisateur->id){
            abort(403, "Accès refusé : vous ne pouvez pas supprimer cet utilisateur.");
        }

        $utilisateur->delete();

        return redirect()->route('utilisateurs.index')
            ->with('success', 'Utilisateur supprimé avec succès');
    }
}
