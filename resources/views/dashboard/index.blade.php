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

    <!-- ===================== STATISTIQUES ===================== -->
    <!--div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-gray-500 text-sm">Total Productions</p>
            <p class="text-3xl font-bold text-blue-600">{{ $quantiteRecoltee }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-gray-500 text-sm">Total Parcelles</p>
            <p class="text-3xl font-bold text-green-600">{{ $totalParcelles }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-gray-500 text-sm">Vulgarisateurs</p>
            <p class="text-3xl font-bold text-purple-600">{{ $totalVulgarisateurs }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-gray-500 text-sm">Taux Réalisation</p>
            <p class="text-3xl font-bold text-yellow-600">{{$tauxRealisation-- }}%</p>
        </div>
    </div-->

    <!-- ===================== GRAPHIQUES ===================== -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Production par catégorie -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold mb-4">🍵 Productions par Catégorie</h2>
            <canvas id="categoriesChart" width="600" height="400"></canvas>
        </div>

        <!-- Comparaison Prévu vs Récolté -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold mb-4">🎯 Comparaison Prévu vs Récolté par Parcelle</h2>
            <canvas id="comparaisonChart" width="600" height="400"></canvas>
        </div>
    </div>

    <!-- Évolution annuelle par parcelle -->
    <!-- Évolution annuelle par parcelle -->
<div class="bg-white rounded-lg shadow p-6 mb-8 overflow-x-auto">
    <h2 class="text-xl font-semibold mb-4">📈 Évolution Annuelle par Parcelle</h2>
    <div style="position: relative; height: 520px; max-width: 900px; margin: 0 auto;">
        <canvas id="evolutionParParcelleChart"></canvas>
    </div>
</div>

    <!-- Meilleurs Producteurs par Catégorie -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <h2 class="text-xl font-semibold mb-4">🏆 Meilleurs Producteurs par Catégorie</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($meilleursParCategorie as $meilleur)
            <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                <h3 class="font-semibold text-gray-800">{{ $meilleur['categorie'] }}</h3>
                <p class="text-sm text-gray-600">{{ $meilleur['producteur'] }}</p>
                <p class="text-lg font-bold text-green-600">{{ number_format($meilleur['quantite']) }} kg</p>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Classement des catégories -->
    <!-- Classement des catégories par parcelle et période -->
<div class="bg-white rounded-lg shadow p-6 mb-8">
    <h2 class="text-xl font-semibold mb-4">📊 Catégories par Parcelle et Période</h2>

    <div class="overflow-x-auto">
        <table class="min-w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Période</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Catégorie</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Parcelle</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Récolté</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nb Productions</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Moyenne</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Part Marché</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @php $currentPeriode = null; @endphp
                @foreach($categoriesClassement as $item)
                    @if($currentPeriode !== $item->periode)
                        @php $currentPeriode = $item->periode; @endphp
                        <tr class="bg-blue-50">
                            <td colspan="7" class="px-6 py-3 font-bold text-blue-900">
                                📅 {{ $item->periode }}
                                <span class="text-sm text-gray-600 ml-2">
                                    ({{ \Carbon\Carbon::parse($item->dateDebut)->format('d/m/Y') }} -
                                    {{ \Carbon\Carbon::parse($item->dateFin)->format('d/m/Y') }})
                                </span>
                            </td>
                        </tr>
                    @endif
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $item->periode }}</td>
                        <td class="px-6 py-4 font-semibold">{{ $item->categorie }}</td>
                        <td class="px-6 py-4">{{ $item->parcelle ?? 'N/A' }}</td>
                        <td class="px-6 py-4 font-bold text-green-600">{{ number_format($item->total) }} kg</td>
                        <td class="px-6 py-4 text-center">{{ $item->nb_productions }}</td>
                        <td class="px-6 py-4">{{ number_format($item->moyenne, 2) }} kg</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <span class="mr-2">{{ $item->part_marche }}%</span>
                                <div class="w-16 bg-gray-200 rounded-full h-2">
                                    <div class="bg-green-500 h-2 rounded-full"
                                         style="width: {{ min($item->part_marche, 100) }}%">
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
    <!-- Top Parcelles et Meilleurs Vulgarisateurs -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-semibold mb-4">🌾 Top 10 Parcelles Productives</h2>
        <div class="space-y-3">
            @forelse($productionsParParcelle as $parcelle)
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100">
                <div>
                    <p class="font-semibold text-gray-800">{{ $parcelle->nom ?? $parcelle->parcelle }}</p>
                    <p class="text-xs text-gray-500">{{ $parcelle->superficie }} ha</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-green-600">{{ number_format($parcelle->total ?? $parcelle->total_recolte) }} kg</p>
                    <p class="text-xs text-gray-600">{{ number_format($parcelle->rendement, 0) }} kg/ha</p>
                </div>
            </div>

            <!-- Afficher les détails par catégorie (optionnel) -->
            @if(isset($parcelle->total_par_categorie) && count($parcelle->total_par_categorie) > 0)
            <div class="ml-4 mt-2 space-y-2">
                @foreach($parcelle->total_par_categorie as $cat)
                <div class="flex justify-between text-sm p-2 bg-white rounded border border-gray-200">
                    <span class="text-gray-700">📦 {{ $cat->categorie }}</span>
                    <span class="font-semibold text-blue-600">{{ number_format($cat->total_recolte) }} kg</span>
                </div>

                <!-- Détails par période (optionnel - avec collapse) -->
                <div class="ml-4 text-xs text-gray-600">
                    @foreach($cat->details_par_periode as $periode)
                    <div class="flex justify-between py-1">
                        <span>• {{ $periode->periode }}</span>
                        <span>{{ number_format($periode->quantite) }} kg</span>
                    </div>
                    @endforeach
                </div>
                @endforeach
            </div>
            @endif

            @empty
            <p class="text-gray-500 text-center py-4">Aucune donnée disponible</p>
            @endforelse
        </div>
    </div>
</div>
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold mb-4">👨🌾 Top 5 Vulgarisateurs</h2>
            <div class="space-y-3">
                @foreach($meilleursVulgarisateurs as $index=>$vulgarisateur)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100">
                    <div class="flex items-center flex-1">
                        <span class="text-2xl mr-3">@if($index===0)🥇@elseif($index===1)🥈@elseif($index===2)🥉@else {{$index+1}} @endif</span>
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

    <!-- Analyse Rendements -->
    <!-- Analyse Rendements -->
<div class="bg-white rounded-lg shadow p-6 mb-8">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-semibold">📈 Analyse des Rendements par Parcelle</h2>
        <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-semibold">
            Rendement Moyen : {{ number_format($rendementMoyen,2,',',' ') }} kg/ha
        </span>
    </div>
    @if($rendementParcelles->isEmpty())
        <p class="text-gray-500 italic text-center py-4">Aucune donnée de rendement disponible pour le moment.</p>
    @else
    <div class="overflow-x-auto">
        <table class="min-w-full border border-gray-200 rounded-lg">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Parcelle</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Période</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Superficie (ha)</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Total Récolté (kg)</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Rendement (kg/ha)</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Performance</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($rendementParcelles as $parcelle)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-semibold">{{ $parcelle->nom }}</td>
                    <td class="px-6 py-4 text-gray-700">
                        <span class="bg-indigo-100 text-indigo-800 px-2 py-1 rounded text-xs font-semibold">
                            {{ $parcelle->periode }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-gray-600">{{ number_format($parcelle->superficie,2,',',' ') }} ha</td>
                    <td class="px-6 py-4 font-bold text-green-600">{{ number_format($parcelle->total_recolte,0,',',' ') }} kg</td>
                    <td class="px-6 py-4 font-semibold text-blue-600">{{ number_format($parcelle->rendement,2,',',' ') }} kg</td>
                    <td class="px-6 py-4">
                        @if($parcelle->rendement > $rendementMoyen*1.2)
                            <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold">Excellent ⭐</span>
                        @elseif($parcelle->rendement > $rendementMoyen)
                            <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-semibold">Bon 👍</span>
                        @elseif($parcelle->rendement > $rendementMoyen*0.8)
                            <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-semibold">Moyen ⚠️</span>
                        @else
                            <span class="px-2 py-1 bg-red-100 text-red-800 rounded-full text-xs font-semibold">Faible 📉</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>
    <!-- Alertes fertilisants faibles -->
    @if($fertilisantsFaibles->count() > 0)
    <div class="bg-red-50 border-l-4 border-red-500 p-6 rounded-lg mb-8">
        <h2 class="text-xl font-semibold text-red-800 mb-4">⚠️ Alertes Stock Fertilisants</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($fertilisantsFaibles as $fertilisant)
            <div class="bg-white border border-red-200 rounded-lg p-4">
                <p class="font-semibold text-gray-800">{{ $fertilisant->nom }}</p>
                <p class="text-sm text-gray-600 mb-2">{{ $fertilisant->type }}</p>
                <div class="flex items-center justify-between">
                    <span class="text-2xl font-bold text-red-600">{{ $fertilisant->quantite }} kg</span>
                    <span class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full font-semibold">Stock Faible</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Dernières productions -->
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
                        <td class="px-6 py-4">{{ $production->created_at->format('d/m/Y') }}</td>
                        <td class="px-6 py-4 font-semibold">{{ $production->parcelle->nom }}</td>
                        <td class="px-6 py-4">{{ $production->categorie->nom }}</td>
                        <td class="px-6 py-4">{{ $production->periode->nom }}</td>
                        <td class="px-6 py-4">{{ $production->utilisateur->nom }}</td>
                        <td class="px-6 py-4 font-bold text-green-600">{{ number_format($production->quantiteRecolte) }} kg</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- ===================== SCRIPTS CHART.JS ===================== -->
<script>
    // ===== Production par catégorie =====
    new Chart(document.getElementById('categoriesChart').getContext('2d'),{
        type:'doughnut',
        data:{
            labels:{!! json_encode($productionsParCategorie->pluck('nom')->toArray()) !!},
            datasets:[{
                data:{!! json_encode($productionsParCategorie->pluck('total')->toArray()) !!},
                backgroundColor:['#3B82F6','#10B981','#F59E0B','#EF4444','#8B5CF6','#EC4899','#14B8A6','#F97316','#06B6D4','#84CC16']
            }]
        }
    });

    // ===== Comparaison prévu vs récolté =====
    new Chart(document.getElementById('comparaisonChart').getContext('2d'),{
        type:'bar',
        data:{
            labels:{!! json_encode($comparaisonParcelles->pluck('nom')->toArray()) !!},
            datasets:[
                {
                    label:'Prévu',
                    data:{!! json_encode($comparaisonParcelles->pluck('prevu')->toArray()) !!},
                    backgroundColor:'rgba(59,130,246,0.7)',
                    borderColor:'#3B82F6',
                    borderWidth:2
                },
                {
                    label:'Récolté',
                    data:{!! json_encode($comparaisonParcelles->pluck('recolte')->toArray()) !!},
                    backgroundColor:'rgba(16,185,129,0.7)',
                    borderColor:'#10B981',
                    borderWidth:2
                }

            ]
        },
    options:{
        responsive:true,
        scales:{
            y:{
                min: 1000  // ← L'axe commence à 1000 au lieu de 0
            }
        }
    }
});


    // ===== Évolution annuelle par parcelle =====
    // ===== Évolution annuelle par parcelle =====
const ctxParcelle = document.getElementById('evolutionParParcelleChart').getContext('2d');

const colors = [
    '#64B5F6',  // IJENDA - bleu clair
    '#E91E63',  // RWEGURA - rose/magenta
    '#FFB74D',  // TEZA - orange clair
    '#FFF176',  // TORA - jaune
    '#4DD0E1'   // Buhoro - cyan
];

const datasets = @json($chartData).map((item, index) => ({
    label: item.label,
    data: item.data,
    fill: false,
    borderColor: colors[index % colors.length],
    backgroundColor: colors[index % colors.length],
    tension: 0.4,
    pointRadius: 3,
    pointHoverRadius: 5,
    borderWidth: 2,
    pointBackgroundColor: colors[index % colors.length],
    pointBorderColor: colors[index % colors.length]
}));

new Chart(ctxParcelle, {
    type: 'line',
    data: {
        labels: @json($annees),
        datasets: datasets
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,  // ⚠️ CRUCIAL
        plugins: {
            legend: {
                display: true,
                position: 'top',
                align: 'center',
                labels: {
                    usePointStyle: true,
                    pointStyle: 'rect',
                    padding: 10,
                    font: { size: 10 },
                    boxWidth: 12,
                    boxHeight: 8
                }
            },
            title: {
                display: true,
                text: 'Évolution annuelle de la production par parcelle',
                font: { size: 12, weight: 'normal' },
                color: '#666',
                padding: { bottom: 15, top: 5 }
            },
            tooltip: {
                mode: 'index',
                intersect: false,
                callbacks: {
                    label: function(context) {
                        return context.dataset.label + ': ' +
                               context.parsed.y.toLocaleString('fr-FR') + ' kg';
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                title: {
                    display: true,
                    text: 'Production (kg)',
                    font: { size: 10 }
                },
                ticks: {
                    callback: function(value) {
                        return value.toLocaleString('fr-FR');
                    },
                    font: { size: 9 }
                },
                grid: { color: '#e5e5e5' }
            },
            x: {
                title: {
                    display: true,
                    text: 'Années',
                    font: { size: 10 }
                },
                ticks: { font: { size: 9 } },
                grid: { display: false }
            }
        }
    }
});

</script>

</body>
</html>
