@extends('layouts.app')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-4">Rapport de Production</h1>

    <!-- Formulaire de recherche -->
    <form method="GET" action="{{ route('rapports.production') }}" class="mb-4 flex">
        <input type="text" name="query" value="{{ request('query') }}"
               placeholder="Rechercher par catégorie ou parcelle"
               class="border rounded-l px-4 py-2 w-full">
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-r hover:bg-blue-700">
            Rechercher
        </button>
    </form>

    <!-- Bouton imprimer -->
    <button onclick="window.print()"
            class="mb-4 bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
        Imprimer
    </button>

    <div id="printable">
        <table class="min-w-full bg-white border">
            <thead>
                <tr class="bg-gray-200">
                    <th class="px-4 py-2 border">Catégorie</th>
                    <th class="px-4 py-2 border">Parcelle</th>
                    <th class="px-4 py-2 border">Quantité récoltée</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($productions as $p)
                    <tr class="border-t">
                        <td class="px-4 py-2 border">{{ $p->categorie->nom ?? '-' }}</td>
                        <td class="px-4 py-2 border">{{ $p->parcelle->nom ?? '-' }}</td>
                        <td class="px-4 py-2 border">{{ $p->quantiteRecolte }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-2 text-center border">Aucune production trouvée</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
