<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord - Gestion de Thé</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-100">
    @include('layouts.nav')

    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">📊 Tableau de Bord Complet</h1>

        <!-- ============ CARTES STATISTIQUES ============ -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Total Productions</p>
                        <p class="text-3xl font-bold text-blue-600">{{ $totalProductions }}</p>
                    </div>
                    <div class="bg-blue-100 p-3 rounded-full">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Total Parcelles</p>
                        <p class="text-3xl font-bold text-green-600">{{ $totalParcelles }}</p>
                    </div>
                    <div class="bg-green-100 p-3 rounded-full">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Vulgarisateurs</p>
                        <p class="text-3xl font-bold text-purple-600">{{ $totalVulgarisateurs }}</p>
                    </div>
                    <div class="bg-purple-100 p-3 rounded-full">
                        <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Taux Réalisation</p>
                        <p class="text-3xl font-bold text-yellow-600">{{ $tauxRealisation }}%</p>
                    </div>
                    <div class="bg-yellow-100 p-3 rounded-full">
                        <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                        </svg>
                    </div>
                </div>
                <div class="mt-2">
                    <div class="flex justify-between text-xs text-gray-600">
                        <span>Prévu: {{ number_format($quantitePrevue) }} kg</span>
                        <span>Récolté: {{ number_format($quantiteRecoltee) }} kg</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============ GRAPHIQUES PRINCIPAUX ============ -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold mb-4">🍵 Productions par Catégorie</h2>
                <canvas id="categoriesChart"></canvas>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold mb-4">📅 Évolution Mensuelle</h2>
                <canvas id="evolutionChart"></canvas>
            </div>
        </div>

        <!-- ============ MEILLEURS PRODUCTEURS PAR CATÉGORIE ============ -->
        <div class="bg-white rounded-lg shadow p-6 mb-8">
            <h2 class="text-xl font-semibold mb-4">🏆 Meilleurs Producteurs par Catégorie</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($meilleursParCategorie as $meilleur)
                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="font-semibold text-gray-800">{{ $meilleur['categorie'] }}</h3>
                        <span class="bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded-full">🥇</span>
                    </div>
                    <p class="text-sm text-gray-600 mb-1">{{ $meilleur['producteur'] }}</p>
                    <p class="text-lg font-bold text-green-600">{{ number_format($meilleur['quantite']) }} kg</p>
                </div>
                @endforeach
            </div>
        </div>

        <!-- ============ CLASSEMENT CATÉGORIES ============ -->
        <div class="bg-white rounded-lg shadow p-6 mb-8">
            <h2 class="text-xl font-semibold mb-4">📊 Classement des Catégories</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rang</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Catégorie</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Productions</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Récolté</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Moyenne</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Part Marché</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($categoriesClassement as $index => $categorie)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-2xl">
                                    @if($index === 0) 🥇
                                    @elseif($index === 1) 🥈
                                    @elseif($index === 2) 🥉
                                    @else {{ $index + 1 }}
                                    @endif
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap font-semibold">{{ $categorie->nom }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $categorie->nb_productions }}</td>
                            <td class="px-6 py-4 whitespace-nowrap font-bold text-green-600">{{ number_format($categorie->total) }} kg</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ number_format($categorie->moyenne, 0) }} kg</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <span class="font-semibold">{{ $categorie->part_marche }}%</span>
                                    <div class="ml-2 flex-1 bg-gray-200 rounded-full h-2 w-20">
                                        <div class="bg-green-600 h-2 rounded-full" style="width: {{ $categorie->part_marche }}%"></div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- SUITE DANS PARTIE 2 -->
        <!-- PARTIE 2 : CONTINUATION DU DASHBOARD -->

        <!-- ============ TOP PARCELLES & RENDEMENTS ============ -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <!-- Top 10 Parcelles -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold mb-4">🌾 Top 10 Parcelles Productives</h2>
                <div class="space-y-3">
                    @foreach($productionsParParcelle as $parcelle)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                        <div class="flex-1">
                            <p class="font-semibold text-gray-800">{{ $parcelle->nom }}</p>
                            <p class="text-xs text-gray-500">{{ $parcelle->superficie }} ha</p>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-green-600">{{ number_format($parcelle->total) }} kg</p>
                            <p class="text-xs text-gray-600">{{ number_format($parcelle->rendement, 0) }} kg/ha</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Meilleurs Vulgarisateurs -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold mb-4">👨‍🌾 Top 5 Vulgarisateurs</h2>
                <div class="space-y-3">
                    @foreach($meilleursVulgarisateurs as $index => $vulgarisateur)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                        <div class="flex items-center flex-1">
                            <span class="text-2xl mr-3">
                                @if($index === 0) 🥇
                                @elseif($index === 1) 🥈
                                @elseif($index === 2) 🥉
                                @else {{ $index + 1 }}
                                @endif
                            </span>
                            <div>
                                <p class="font-semibold text-gray-800">{{ $vulgarisateur->nom }}</p>
                                <p class="text-xs text-gray-500">{{ $vulgarisateur->nb_productions }} productions</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-purple-600">{{ number_format($vulgarisateur->total) }} kg</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

       <!-- ============ ANALYSE RENDEMENTS ============ -->
<div class="bg-white rounded-lg shadow p-6 mb-8">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-xl font-semibold">📈 Analyse des Rendements par Parcelle</h2>
        <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-semibold">
            Rendement Moyen : {{ number_format($rendementMoyen, 2, ',', ' ') }} kg/ha
        </span>
    </div>

    @if($rendementParcelles->isEmpty())
        <p class="text-gray-500 italic text-center py-4">
            Aucune donnée de rendement disponible pour le moment.
        </p>
    @else
        <div class="overflow-x-auto">
            <table class="min-w-full border border-gray-200 rounded-lg overflow-hidden">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Parcelle</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Superficie (ha)</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Total Récolté (kg)</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Rendement (kg/ha)</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Performance</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($rendementParcelles as $parcelle)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap font-semibold text-gray-800">{{ $parcelle->nom }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-600">{{ number_format($parcelle->superficie, 2, ',', ' ') }} ha</td>
                        <td class="px-6 py-4 whitespace-nowrap font-bold text-green-600">
                            {{ number_format($parcelle->total_recolte, 0, ',', ' ') }} kg
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap font-semibold">
                            {{ number_format($parcelle->rendement_par_hectare, 2, ',', ' ') }} kg/ha
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($parcelle->rendement_par_hectare > $rendementMoyen * 1.2)
                                <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold">
                                    Excellent ⭐
                                </span>
                            @elseif($parcelle->rendement_par_hectare > $rendementMoyen)
                                <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-semibold">
                                    Bon 👍
                                </span>
                            @elseif($parcelle->rendement_par_hectare > $rendementMoyen * 0.8)
                                <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-semibold">
                                    Moyen ⚠️
                                </span>
                            @else
                                <span class="px-2 py-1 bg-red-100 text-red-800 rounded-full text-xs font-semibold">
                                    Faible 📉
                                </span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>


        <!-- ============ COMPARAISON PRÉVU VS RÉCOLTÉ ============ -->
        <div class="bg-white rounded-lg shadow p-6 mb-8">
            <h2 class="text-xl font-semibold mb-4">🎯 Comparaison Prévisions vs Récoltes</h2>
            <canvas id="comparaisonChart" class="mb-4"></canvas>
            <div class="overflow-x-auto mt-4">
                <table class="min-w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Parcelle</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Prévu</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Récolté</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Taux Réussite</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($comparaisonParcelles as $comparaison)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap font-semibold">{{ $comparaison->nom }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ number_format($comparaison->prevu) }} kg</td>
                            <td class="px-6 py-4 whitespace-nowrap font-bold text-green-600">
                                {{ number_format($comparaison->recolte) }} kg
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="font-bold {{ $comparaison->taux_reussite >= 100 ? 'text-green-600' : 'text-orange-600' }}">
                                    {{ number_format($comparaison->taux_reussite, 1) }}%
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($comparaison->taux_reussite >= 110)
                                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold">
                                        Dépassé 🚀
                                    </span>
                                @elseif($comparaison->taux_reussite >= 90)
                                    <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-semibold">
                                        Atteint ✅
                                    </span>
                                @elseif($comparaison->taux_reussite >= 70)
                                    <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-semibold">
                                        Proche ⚠️
                                    </span>
                                @else
                                    <span class="px-2 py-1 bg-red-100 text-red-800 rounded-full text-xs font-semibold">
                                        Insuffisant ❌
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ============ ALERTES & NOTIFICATIONS ============ -->
        @if($fertilisantsFaibles->count() > 0)
        <div class="bg-red-50 border-l-4 border-red-500 p-6 rounded-lg mb-8">
            <div class="flex items-center mb-4">
                <svg class="w-6 h-6 text-red-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
                <h2 class="text-xl font-semibold text-red-800">⚠️ Alertes Stock Fertilisants</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($fertilisantsFaibles as $fertilisant)
                <div class="bg-white border border-red-200 rounded-lg p-4">
                    <p class="font-semibold text-gray-800">{{ $fertilisant->nom }}</p>
                    <p class="text-sm text-gray-600 mb-2">{{ $fertilisant->type }}</p>
                    <div class="flex items-center justify-between">
                        <span class="text-2xl font-bold text-red-600">{{ $fertilisant->quantite }} kg</span>
                        <span class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full font-semibold">
                            Stock Faible
                        </span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- ============ DERNIÈRES PRODUCTIONS ============ -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold mb-4">📋 Dernières Productions Enregistrées</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Parcelle</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Catégorie</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Période</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Vulgarisateur</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Quantité</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($dernieresProductions as $production)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                {{ $production->created_at->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap font-semibold">
                                {{ $production->parcelle->nom }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs">
                                    {{ $production->categorie->nom }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                {{ $production->periode->nom }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                {{ $production->utilisateur->nom }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap font-bold text-green-600">
                                {{ number_format($production->quantiteRecolte) }} kg
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ============ SCRIPTS CHART.JS ============ -->
    <script>
        // Configuration générale
        Chart.defaults.font.family = "'Inter', sans-serif";
        Chart.defaults.color = '#6B7280';

        // 1. Graphique Productions par Catégorie (Donut)
        const ctxCategories = document.getElementById('categoriesChart').getContext('2d');
        new Chart(ctxCategories, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($productionsParCategorie->pluck('nom')) !!},
                datasets: [{
                    data: {!! json_encode($productionsParCategorie->pluck('total')) !!},
                    backgroundColor: [
                        '#3B82F6', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6',
                        '#EC4899', '#14B8A6', '#F97316', '#06B6D4', '#84CC16'
                    ],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: {
                            padding: 15,
                            font: { size: 12 }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.label + ': ' + context.parsed.toLocaleString() + ' kg';
                            }
                        }
                    }
                }
            }
        });

        // 2. Graphique Évolution Mensuelle (Ligne)
        const ctxEvolution = document.getElementById('evolutionChart').getContext('2d');
        new Chart(ctxEvolution, {
            type: 'line',
            data: {
                labels: {!! json_encode($evolutionMensuelle->pluck('mois')) !!},
                datasets: [{
                    label: 'Production (kg)',
                    data: {!! json_encode($evolutionMensuelle->pluck('total')) !!},
                    borderColor: '#10B981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    tension: 0.4,
                    fill: true,
                    borderWidth: 3,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    pointBackgroundColor: '#10B981',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Production: ' + context.parsed.y.toLocaleString() + ' kg';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return value.toLocaleString() + ' kg';
                            }
                        }
                    }
                }
            }
        });

        // 3. Graphique Comparaison Prévu vs Récolté (Barres)
        const ctxComparaison = document.getElementById('comparaisonChart').getContext('2d');
        new Chart(ctxComparaison, {
            type: 'bar',
            data: {
                labels: {!! json_encode($comparaisonParcelles->pluck('nom')) !!},
                datasets: [
                    {
                        label: 'Prévu',
                        data: {!! json_encode($comparaisonParcelles->pluck('prevu')) !!},
                        backgroundColor: 'rgba(59, 130, 246, 0.7)',
                        borderColor: '#3B82F6',
                        borderWidth: 2
                    },
                    {
                        label: 'Récolté',
                        data: {!! json_encode($comparaisonParcelles->pluck('recolte')) !!},
                        backgroundColor: 'rgba(16, 185, 129, 0.7)',
                        borderColor: '#10B981',
                        borderWidth: 2
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'top'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': ' + context.parsed.y.toLocaleString() + ' kg';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return value.toLocaleString() + ' kg';
                            }
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>
