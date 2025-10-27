<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapports</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    @include('layouts.nav')

    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">📊 Centre de Rapports</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Rapport de Production -->
            <a href="{{ route('rapports.production') }}" class="block bg-white rounded-lg shadow hover:shadow-lg transition p-6 group">
                <div class="flex items-center justify-between mb-4">
                    <div class="bg-blue-100 p-3 rounded-full group-hover:bg-blue-200 transition">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Rapport de Production</h3>
                <p class="text-gray-600 text-sm">Détails complets des productions avec filtres avancés</p>
            </a>

            <!-- Rapport de Performance -->
            <a href="{{ route('rapports.performance') }}" class="block bg-white rounded-lg shadow hover:shadow-lg transition p-6 group">
                <div class="flex items-center justify-between mb-4">
                    <div class="bg-green-100 p-3 rounded-full group-hover:bg-green-200 transition">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                        </svg>
                    </div>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Rapport de Performance</h3>
                <p class="text-gray-600 text-sm">Rendement des parcelles et vulgarisateurs</p>
            </a>

            <!-- Rapport d'Inventaire -->
            <a href="{{ route('rapports.inventaire') }}" class="block bg-white rounded-lg shadow hover:shadow-lg transition p-6 group">
                <div class="flex items-center justify-between mb-4">
                    <div class="bg-purple-100 p-3 rounded-full group-hover:bg-purple-200 transition">
                        <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </div>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Rapport d'Inventaire</h3>
                <p class="text-gray-600 text-sm">État des stocks de fertilisants</p>
            </a>

            <!-- Rapport Comparatif -->
            <a href="{{ route('rapports.comparatif') }}" class="block bg-white rounded-lg shadow hover:shadow-lg transition p-6 group">
                <div class="flex items-center justify-between mb-4">
                    <div class="bg-yellow-100 p-3 rounded-full group-hover:bg-yellow-200 transition">
                        <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path>
                        </svg>
                    </div>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Rapport Comparatif</h3>
                <p class="text-gray-600 text-sm">Évolution et comparaison temporelle</p>
            </a>
        </div>

        <!-- Guide d'utilisation -->
        <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
            <h2 class="text-lg font-semibold text-blue-800 mb-4">💡 Guide d'utilisation</h2>
            <ul class="space-y-2 text-sm text-blue-700">
                <li class="flex items-start">
                    <span class="mr-2">•</span>
                    <span><strong>Rapport de Production:</strong> Consultez toutes les productions avec filtres par période, catégorie, parcelle ou vulgarisateur. Possibilité d'export PDF/Excel.</span>
                </li>
                <li class="flex items-start">
                    <span class="mr-2">•</span>
                    <span><strong>Rapport de Performance:</strong> Analysez le rendement par hectare, identifiez les meilleures parcelles et vulgarisateurs.</span>
                </li>
                <li class="flex items-start">
                    <span class="mr-2">•</span>
                    <span><strong>Rapport d'Inventaire:</strong> Vérifiez l'état des stocks, les fertilisants expirés ou en stock faible.</span>
                </li>
                <li class="flex items-start">
                    <span class="mr-2">•</span>
                    <span><strong>Rapport Comparatif:</strong> Visualisez l'évolution mensuelle et comparez les périodes entre elles.</span>
                </li>
            </ul>
        </div>
    </div>
</body>
</html>
