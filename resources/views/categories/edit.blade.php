<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Catégorie</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

@include('layouts.nav')

<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <a href="{{ route('categories.index') }}" class="text-green-600 hover:text-green-700 mb-6 inline-block">
            ← Retour à la liste
        </a>

        <div class="bg-white rounded-lg shadow p-6">
            <h1 class="text-2xl font-bold text-gray-800 mb-6">Modifier Catégorie de Thé</h1>

            <form action="{{ route('categories.update', $categorie) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="space-y-4">
                    <div>
                        <label for="nom" class="block text-sm font-medium text-gray-700 mb-2">
                            Nom de la Catégorie <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nom" id="nom" value="{{ old('nom', $categorie->nom) }}" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                               placeholder="Ex: Thé Vert, Thé Noir, Thé Blanc...">
                        @error('nom')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                        <p class="font-medium text-green-800 mb-2">Statistiques actuelles :</p>
                        <ul class="space-y-1 text-sm text-green-800">
                            <li>• <strong>{{ $categorie->productions->count() }}</strong> productions enregistrées</li>
                            <li>• <strong>{{ number_format($categorie->productions->sum('quantiteRecolte')) }} kg</strong> récoltés au total</li>
                        </ul>
                    </div>

                    @if($categorie->productions->count() > 0)
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 text-sm text-yellow-800">
                        <p class="font-medium">Attention</p>
                        <p>Cette catégorie est utilisée par des productions existantes. Toute modification sera reflétée sur ces productions.</p>
                    </div>
                    @endif
                </div>

                <div class="mt-6 flex justify-end space-x-3">
                    <a href="{{ route('categories.index') }}" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                        Annuler
                    </a>
                    <button type="submit" class="px-6 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg font-semibold transition">
                        Mettre à jour
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
