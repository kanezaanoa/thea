@extends('layouts.app')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-4">Rapport Comparatif (Prévision vs Récolte)</h1>

    <!-- Formulaire de recherche -->
    <form method="GET" action="{{ route('rapports.comparatif') }}" class="mb-4">
        <input type="text" name="query" placeholder="Rechercher par période ou catégorie"
               value="{{ request('query') }}"
               class="border rounded px-3 py-2 w-1/2">
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Rechercher
        </button>
    </form>

    @if($comparatifs->isEmpty())
        <p class="text-center text-red-600">Aucune donnée disponible pour cette recherche.</p>
    @else
        <table class="min-w-full bg-white border">
            <thead>
                <tr class="bg-gray-200">
                    <th class="px-4 py-2 border">Période</th>
                    <th class="px-4 py-2 border">Catégorie</th>
                    <th class="px-4 py-2 border">Quantité prévue</th>
                    <th class="px-4 py-2 border">Quantité récoltée</th>
                    <th class="px-4 py-2 border">Taux de réalisation (%)</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($comparatifs as $comp)
                    @php
                        $taux = $comp->quantite > 0
                                ? round(($comp->quantiteRecolte / $comp->quantite) * 100, 2)
                                : 0;
                    @endphp
                    <tr class="border-t">
                        <td class="px-4 py-2 border">{{ $comp->periode->nom ?? '-' }}</td>
                        <td class="px-4 py-2 border">{{ $comp->categorie->nom ?? '-' }}</td>
                        <td class="px-4 py-2 border">{{ $comp->quantite ?? 0 }}</td>
                        <td class="px-4 py-2 border">{{ $comp->quantiteRecolte ?? 0 }}</td>
                        <td class="px-4 py-2 border">{{ $taux }}%</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
