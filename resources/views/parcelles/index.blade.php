<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Parcelles</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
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

    <div class="container mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Liste des Parcelles</h1>

            <div class="flex space-x-2">
                <!-- Formulaire de recherche -->
                <form action="{{ route('parcelles.index') }}" method="GET" class="flex">
                    <input type="text" name="search" placeholder="Rechercher par nom ou colline..." 
                        value="{{ request('search') }}"
                        class="px-3 py-2 rounded-l border border-gray-300 focus:outline-none">
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-r">
                        Rechercher
                    </button>
                </form>

                <!-- Bouton créer nouvelle parcelle -->
                <a href="{{ route('parcelles.create') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg shadow">
                    + Nouvelle Parcelle
                </a>
            </div>
        </div>

        {{-- Message de succès --}}
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white shadow rounded-lg overflow-hidden">
            <table class="min-w-full table-auto">
                <thead class="bg-green-600 text-white">
                    <tr>
                        <th class="px-4 py-2">Nom</th>
                        <th class="px-4 py-2">Colline</th>
                        <th class="px-4 py-2">Superficie (ha)</th>
                        <th class="px-4 py-2">Latitude</th>
                        <th class="px-4 py-2">Longitude</th>
                        <th class="px-4 py-2">Productions</th>
                        <th class="px-4 py-2 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($parcelles as $parcelle)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-4 py-2">{{ $parcelle->nom }}</td>
                            <td class="px-4 py-2">{{ $parcelle->colline ?? '—' }}</td>
                            <td class="px-4 py-2">{{ $parcelle->superficie ?? '—' }}</td>
                            <td class="px-4 py-2">{{ $parcelle->latitude ?? '—' }}</td>
                            <td class="px-4 py-2">{{ $parcelle->longitude ?? '—' }}</td>
                            <td class="px-4 py-2 text-center">{{ $parcelle->productions_count }}</td>
                            <td class="px-4 py-2 text-center space-x-2">
                                <a href="{{ route('parcelles.edit', $parcelle->id) }}" class="text-blue-600 hover:text-blue-800">Modifier</a>
                                <form action="{{ route('parcelles.destroy', $parcelle->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800" onclick="return confirm('Supprimer cette parcelle ?')">
                                        Supprimer
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-gray-500">Aucune parcelle trouvée.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $parcelles->withQueryString()->links() }}
        </div>
    </div>
</body>
</html>
