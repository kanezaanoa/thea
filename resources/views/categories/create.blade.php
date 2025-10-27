<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Parcelles</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    @include('layouts.nav')
@extends('layouts.app')


@section('content')
<div class="min-h-screen bg-gradient-to-br from-green-50 to-green-100 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md mx-auto bg-white shadow-2xl rounded-2xl overflow-hidden border border-green-100">

        {{-- En-tête --}}
        <div class="bg-green-600 text-white py-4 px-6 text-center">
            <h2 class="text-2xl font-bold uppercase">🌿 Ajouter une catégorie</h2>
            <p class="text-sm text-green-100 mt-1">Remplissez les informations ci-dessous</p>
        </div>

        {{-- Formulaire --}}
        <form action="{{ route('categories.store') }}" method="POST" class="p-8 space-y-6">
            @csrf

            {{-- Nom de la catégorie --}}
            <div>
                <label for="nom" class="block text-gray-700 font-semibold mb-2">
                    Nom de la catégorie <span class="text-red-500">*</span>
                </label>
                <input type="text" name="nom" id="nom"
                       value="{{ old('nom') }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 shadow-sm
                              focus:ring-2 focus:ring-green-600 focus:outline-none"
                       placeholder="Ex : Légumes, Fruits, Plantes médicinales..." required>
                @error('nom')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Boutons --}}
            <div class="flex justify-between items-center pt-6 border-t border-gray-200">
                <a href="{{ route('categories.index') }}"
                   class="bg-gray-400 hover:bg-gray-500 text-white px-5 py-2 rounded-lg shadow-md transition">
                    ⬅️ Annuler
                </a>
                <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-2 rounded-lg shadow-md transition transform hover:scale-105">
                    ✅ Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
