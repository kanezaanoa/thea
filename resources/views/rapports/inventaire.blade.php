@extends('layouts.app')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-4">Rapport d'Inventaire</h1>

    <!-- Formulaire de recherche -->
    <form method="GET" action="{{ route('rapports.inventaire') }}" class="mb-4 flex space-x-2">
        <input type="text" name="query" value="{{ $query ?? '' }}" placeholder="Rechercher fertilisant"
               class="border rounded px-3 py-2 flex-1">
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Rechercher</button>
    </form>

    <!-- Bouton imprimer -->
    <button onclick="window.print()" class="mb-4 bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
        Imprimer
    </button>

    <div id="printable">
        <table class="min-w-full bg-white border">
            <thead>
                <tr class="bg-gray-200">
                    <th class="px-4 py-2 border">Fertilisant</th>
                    <th class="px-4 py-2 border">Quantité disponible</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($inventaire as $item)
                    <tr class="border-t">
                        <td class="px-4 py-2 border">{{ $item->nom }}</td>
                        <td class="px-4 py-2 border">{{ $item->quantite ?? 0 }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="px-4 py-2 text-center border">Aucune donnée disponible</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
