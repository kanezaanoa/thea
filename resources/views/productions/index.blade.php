<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des productions</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    @include('layouts.nav')
    @extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">Liste des productions</h1>

    {{-- Barre de recherche et bouton ajouter --}}
    <div class="flex flex-col md:flex-row justify-between items-center mb-4 gap-4">
        <form action="{{ route('productions.index') }}" method="GET" class="flex w-full md:w-1/2">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Rechercher par utilisateur, parcelle, catégorie ou période..."
                   class="flex-1 border border-gray-300 rounded-l-lg px-4 py-2 focus:ring-2 focus:ring-green-500 focus:outline-none">
            <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-r-lg font-semibold transition">
                Rechercher
            </button>
        </form>

        <a href="{{ route('productions.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded inline-block font-semibold transition">
            Ajouter une production
        </a>
    </div>

    {{-- Tableau des productions --}}
    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="table-auto w-full">
            <thead class="bg-gray-200">
                <tr>
                    <th class="px-4 py-2">Utilisateur</th>
                    <th class="px-4 py-2">Parcelle</th>
                    <th class="px-4 py-2">Catégorie</th>
                    <th class="px-4 py-2">Période</th>
                    <th class="px-4 py-2">Quantité prévue(T)</th>
                    <!--th class="px-4 py-2">Date récolte</th-->
                    <th class="px-4 py-2">Quantité récoltée(KG)</th>
                    <th class="px-4 py-2">Fertilisants</th>
                    <th class="px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($productions as $production)
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-4 py-2">{{ $production->utilisateur->nom ?? '-' }}</td>
                    <td class="px-4 py-2">{{ $production->parcelle->nom ?? '-' }}</td>
                    <td class="px-4 py-2">{{ $production->categorie->nom ?? '-' }}</td>
                    <td class="px-4 py-2">{{ $production->periode->nom ?? '-' }}</td>
                    <td class="px-4 py-2">{{ $production->quantite }}</td>
                    <!--td class="px-4 py-2">{{ $production->dateRecolte ?? '-' }}</td-->
                    <td class="px-4 py-2">{{ $production->quantiteRecolte ?? '-' }}</td>
                    <td class="px-4 py-2">
                        @if($production->fertilisants->count() > 0)
                            {{ $production->fertilisants->pluck('nom')->join(', ') }}
                        @else
                            -
                        @endif
                    </td>
                    <td class="px-4 py-2 flex gap-2">
                        <a href="{{ route('productions.edit', $production) }}"
                           class="bg-yellow-400 hover:bg-yellow-500 text-white px-2 py-1 rounded">Modifier</a>
                        <form action="{{ route('productions.destroy', $production) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Supprimer cette production ?')"
                                    class="bg-red-600 hover:bg-red-700 text-white px-2 py-1 rounded">
                                Supprimer
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center py-4 text-gray-500">Aucune production trouvée.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $productions->appends(['search' => request('search')])->links() }}
    </div>
</div>
@endsection
</body>
</html>
