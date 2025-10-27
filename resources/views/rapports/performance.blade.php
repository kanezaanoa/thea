@extends('layouts.app')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-4">Rapport de Performance</h1>

    <!-- Formulaire de recherche -->
    <form method="GET" action="{{ route('rapports.performance') }}" class="mb-4">
        <input type="text" name="query" placeholder="Rechercher par utilisateur, catégorie ou parcelle"
               value="{{ request('query') }}"
               class="border rounded px-3 py-2 w-1/2">
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Rechercher
        </button>
    </form>

    @if($productions->isEmpty())
        <p class="text-center text-red-600">Aucune donnée disponible pour cette recherche.</p>
    @else
        <table class="min-w-full bg-white border">
            <thead>
                <tr class="bg-gray-200">
                    <th class="px-4 py-2 border">Utilisateur</th>
                    <th class="px-4 py-2 border">Parcelle</th>
                    <th class="px-4 py-2 border">Catégorie</th>
                    <th class="px-4 py-2 border">Quantité prévue</th>
                    <th class="px-4 py-2 border">Quantité récoltée</th>
                    <th class="px-4 py-2 border">Taux de réalisation (%)</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($productions as $prod)
                    <tr class="border-t">
                        <td class="px-4 py-2 border">{{ $prod->utilisateur->nom ?? '-' }}</td>
                        <td class="px-4 py-2 border">{{ $prod->parcelle->nom ?? '-' }}</td>
                        <td class="px-4 py-2 border">{{ $prod->categorie->nom ?? '-' }}</td>
                        <td class="px-4 py-2 border">{{ $prod->quantite ?? 0 }}</td>
                        <td class="px-4 py-2 border">{{ $prod->quantiteRecolte ?? 0 }}</td>
                        <td class="px-4 py-2 border">{{ $prod->taux_realisation ?? 0 }}%</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
