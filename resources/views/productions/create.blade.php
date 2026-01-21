<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer une production</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    @include('layouts.nav')
    @extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-2xl">
    <h1 class="text-3xl font-bold mb-6">Créer une production</h1>

    <div class="bg-white p-6 rounded-lg shadow">
        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-4 mb-4 rounded">
                <strong>Attention !</strong>
                <ul class="mt-2 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('productions.store') }}" method="POST" class="space-y-4">
            @csrf

            <!-- Utilisateur -->
            <div>
                <label class="block font-medium mb-1">Utilisateur</label>
                <select name="id_utilisateur" required class="w-full border-gray-300 rounded-lg p-2">
                    <option value="">-- Sélectionner --</option>
                    @foreach($utilisateurs as $utilisateur)
                        <option value="{{ $utilisateur->id }}">{{ $utilisateur->nom }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Parcelle -->
            <div>
                <label class="block font-medium mb-1">Parcelle</label>
                <select name="id_parcelle" required class="w-full border-gray-300 rounded-lg p-2">
                    <option value="">-- Sélectionner --</option>
                    @foreach($parcelles as $parcelle)
                        <option value="{{ $parcelle->id }}">{{ $parcelle->nom }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Période -->
            <div>
                <label class="block font-medium mb-1">Période</label>
                <select name="id_periode" required class="w-full border-gray-300 rounded-lg p-2">
                    <option value="">-- Sélectionner --</option>
                    @foreach($periodes as $periode)
                        <option value="{{ $periode->id }}">{{ $periode->nom }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Catégorie -->
            <div>
                <label class="block font-medium mb-1">Catégorie</label>
                <select name="id_categorie" required class="w-full border-gray-300 rounded-lg p-2">
                    <option value="">-- Sélectionner --</option>
                    @foreach($categories as $categorie)
                        <option value="{{ $categorie->id }}">{{ $categorie->nom }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Quantité prévue -->
            <div>
                <label class="block font-medium mb-1">Quantité prévue(T)</label>
                <input type="number" name="quantite" min="1" required class="w-full border-gray-300 rounded-lg p-2">
            </div>

            <!-- Quantité récoltée -->
            <div>
                <label class="block font-medium mb-1">Quantité récoltée (KG)</label>
                <input type="number" name="quantiteRecolte" min="0" class="w-full border-gray-300 rounded-lg p-2">
            </div>

            <!-- Date récolte
            <div>
                <label class="block font-medium mb-1">Date récolte</label>
                <input type="date" name="dateRecolte" class="w-full border-gray-300 rounded-lg p-2">
            </div>-->

            <!-- Fertilisants -->
       <div class="mt-4">
    <label class="block font-medium mb-2 text-gray-700">Fertilisants utilisés (Optionnel)</label>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 p-4 bg-gray-50 border border-gray-200 rounded-lg">
        @foreach($fertilisants as $fertilisant)
            <label class="flex items-center space-x-3 p-2 bg-white rounded border hover:bg-green-50 cursor-pointer shadow-sm transition">
                <input type="checkbox"
                       name="fertilisants[]"
                       value="{{ $fertilisant->id }}"
                       {{ (is_array(old('fertilisants')) && in_array($fertilisant->id, old('fertilisants'))) ? 'checked' : '' }}
                       class="w-5 h-5 text-green-600 border-gray-300 rounded focus:ring-green-500">

                <div class="flex flex-col">
                    <span class="text-sm font-semibold text-gray-800">{{ $fertilisant->nom }}</span>
                    <span class="text-xs text-gray-500">Stock : {{ $fertilisant->quantite }}</span>
                </div>
            </label>
        @endforeach

        @if($fertilisants->isEmpty())
            <p class="text-sm text-red-500 italic">Aucun fertilisant en stock.</p>
        @endif
    </div>
    <p class="text-xs text-gray-500 mt-2 italic">Cochez les produits pour les ajouter à cette production. Laissez vide si aucun n'est utilisé.</p>
</div>

            <div class="flex justify-end space-x-4 mt-4">
                <a href="{{ route('productions.index') }}" class="px-4 py-2 rounded bg-gray-300 hover:bg-gray-400">Annuler</a>
                <button type="submit" class="px-6 py-2 rounded bg-green-600 hover:bg-green-700 text-white">Enregistrer</button>
            </div>

        </form>
    </div>
</div>
@endsection
