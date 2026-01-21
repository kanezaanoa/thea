<?php
namespace App\Http\Controllers;

use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UtilisateurController extends Controller
{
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
            ->appends(['search' => $search]);

        return view('utilisateurs.index', compact('utilisateurs', 'search'));
    }

    // Formulaire pour créer un nouvel utilisateur (accessible à tous pour dev)
    public function create()
    {
        return view('utilisateurs.create');
    }

    // Enregistrer un nouvel utilisateur (accessible à tous pour dev)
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

    // Formulaire pour modifier un utilisateur (accessible à tous pour dev)
    public function edit(Utilisateur $utilisateur)
    {
        return view('utilisateurs.edit', compact('utilisateur'));
    }

    // Mettre à jour un utilisateur (accessible à tous pour dev)
    public function update(Request $request, Utilisateur $utilisateur)
    {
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

    // Supprimer un utilisateur (accessible à tous pour dev)
    public function destroy(Utilisateur $utilisateur)
    {
        $utilisateur->delete();

        return redirect()->route('utilisateurs.index')
            ->with('success', 'Utilisateur supprimé avec succès');
    }
}
