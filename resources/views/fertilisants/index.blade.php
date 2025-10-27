<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Fertilisants</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
@include('layouts.nav')

<div class="container mx-auto px-4 py-8">
    <!-- En-tête et bouton + recherche -->
    <div class="flex flex-col md:flex-row justify-between items-center mb-6 space-y-3 md:space-y-0">
        <h1 class="text-3xl font-bold text-gray-800">Liste des Fertilisants</h1>

        <div class="flex space-x-3">
            <!-- Barre de recherche -->
            <form action="{{ route('fertilisants.index') }}" method="GET" class="flex">
                <input
                    type="text"
                    name="search"
                    placeholder="Rechercher un fertilisant..."
                    value="{{ request('search') }}"
                    class="px-3 py-2 border border-gray-300 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                >
                <button
                    type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-r-lg transition"
                >
                    🔍
                </button>
            </form>

            <!-- Bouton pour ajouter -->
            <a href="{{ route('fertilisants.create') }}"
               class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-semibold transition">
                + Nouveau Fertilisant
            </a>
        </div>
    </div>

    <!-- Message de succès -->
    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <!-- Tableau -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantité</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date d’expiration</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($fertilisants as $fertilisant)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                        {{ $fertilisant->nom }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $fertilisant->quantite }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $fertilisant->dateExpiration ? \Carbon\Carbon::parse($fertilisant->dateExpiration)->format('d/m/Y') : 'N/A' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <a href="{{ route('fertilisants.edit', $fertilisant) }}" class="text-blue-600 hover:text-blue-900 mr-3">Modifier</a>
                        <form action="{{ route('fertilisants.destroy', $fertilisant) }}" method="POST" class="inline" onsubmit="return confirm('Voulez-vous vraiment supprimer ce fertilisant ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900">Supprimer</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-4 text-gray-500">Aucun fertilisant trouvé.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $fertilisants->withQueryString()->links() }}
        </div>
    </div>
</div>
</body>
</html>
