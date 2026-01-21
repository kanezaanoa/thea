<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier la production</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    @include('layouts.nav')
@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-2xl">
    <h1 class="text-3xl font-bold mb-6">Modifier la production</h1>

    <div class="bg-white p-6 rounded-lg shadow">
        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-4 mb-4 rounded">
                <ul class="mt-2 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('productions.update', $production) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <!-- Utilisateur -->
            <div>
                <label class="block font-medium mb-1">Utilisateur</label>
                <select name="id_utilisateur" required class="w-full border-gray-300 rounded-lg p-2">
                    @foreach($utilisateurs as $utilisateur)
                        <option value="{{ $utilisateur->id }}" {{ $production->id_utilisateur == $utilisateur->id ? 'selected' : '' }}>
                            {{ $utilisateur->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Parcelle -->
            <div>
                <label class="block font-medium mb-1">Parcelle</label>
                <select name="id_parcelle" required class="w-full border-gray-300 rounded-lg p-2">
                    @foreach($parcelles as $parcelle)
                        <option value="{{ $parcelle->id }}" {{ $production->id_parcelle == $parcelle->id ? 'selected' : '' }}>
                            {{ $parcelle->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Période -->
            <div>
                <label class="block font-medium mb-1">Période</label>
                <select name="id_periode" required class="w-full border-gray-300 rounded-lg p-2">
                    @foreach($periodes as $periode)
                        <option value="{{ $periode->id }}" {{ $production->id_periode == $periode->id ? 'selected' : '' }}>
                            {{ $periode->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Catégorie -->
            <div>
                <label class="block font-medium mb-1">Catégorie</label>
                <select name="id_categorie" required class="w-full border-gray-300 rounded-lg p-2">
                    @foreach($categories as $categorie)
                        <option value="{{ $categorie->id }}" {{ $production->id_categorie == $categorie->id ? 'selected' : '' }}>
                            {{ $categorie->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Quantité prévue -->
            <div>
                <label class="block font-medium mb-1">Quantité prévue(T)</label>
                <input type="number" name="quantite" min="1" required value="{{ $production->quantite }}" class="w-full border-gray-300 rounded-lg p-2">
            </div>

            <!-- Quantité récoltée -->
            <div>
                <label class="block font-medium mb-1">Quantité récoltée (KG)</label>
                <input type="number" name="quantiteRecolte" min="0" value="{{ $production->quantiteRecolte }}" class="w-full border-gray-300 rounded-lg p-2">
            </div>

            <!-- Date récolte
            <div>
                <label class="block font-medium mb-1">Date récolte</label>
                <input type="date" name="dateRecolte" value="{{ $production->dateRecolte }}" class="w-full border-gray-300 rounded-lg p-2">
            </div>-->

             <!-- Fertilisants -->
      <div class="mt-4">
    <label class="block font-bold text-gray-700 mb-2">Fertilisants utilisés</label>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 bg-gray-50 p-4 rounded-lg border border-gray-200">
        @foreach($fertilisants as $fertilisant)
            <label class="flex items-center space-x-3 p-2 bg-white rounded border hover:bg-green-50 cursor-pointer shadow-sm transition">
                <input type="checkbox"
                       name="fertilisants[]"
                       value="{{ $fertilisant->id }}"
                       {{ $production->fertilisants->contains($fertilisant->id) ? 'checked' : '' }}
                       class="w-5 h-5 text-green-600 rounded border-gray-300 focus:ring-green-500">

                <span class="text-gray-700 font-medium">
                    {{ $fertilisant->nom }}
                </span>
            </label>
        @endforeach
    </div>

    <p class="text-xs text-gray-500 mt-2 italic">
        Cochez pour ajouter, décochez pour enlever. Laissez tout vide si aucun fertilisant n'est utilisé.
    </p>
</div>

            <div class="flex justify-end space-x-4 mt-4">
                <a href="{{ route('productions.index') }}" class="px-4 py-2 rounded bg-gray-300 hover:bg-gray-400">Annuler</a>
                <button type="submit" class="px-6 py-2 rounded bg-green-600 hover:bg-green-700 text-white">Mettre à jour</button>
            </div>
        </form>
    </div>
</div>
@endsection
