@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 class="h3 mb-3">Dashboard - Gestion de la Production du Thé (OTB)</h1>
        </div>
    </div>

    <!-- Cartes de Statistiques -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title">Productions Totales</h5>
                    <h2>{{ $totalProductions }}</h2>
                    <small>Nombre total de productions</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">Quantité Prévue</h5>
                    <h2>{{ number_format($totalQuantitePrevu) }} kg</h2>
                    <small>Quantité totale prévue</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5 class="card-title">Quantité Récoltée</h5>
                    <h2>{{ number_format($totalQuantiteRecolte) }} kg</h2>
                    <small>Quantité totale collectée</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5 class="card-title">Taux de Réussite</h5>
                    <h2>{{ $tauxReussite }}%</h2>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-success" style="width: {{ $tauxReussite }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistiques Secondaires -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">En Cours</h5>
                    <h3 class="text-primary">{{ $productionsEnCours }}</h3>
                    <small class="text-muted">Productions non terminées</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">Terminées</h5>
                    <h3 class="text-success">{{ $productionsTerminees }}</h3>
                    <small class="text-muted">Productions terminées</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">Ce Mois-ci</h5>
                    <h3 class="text-info">{{ $productionsMois }}</h3>
                    <small class="text-muted">Productions ce mois</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">Période Actuelle</h5>
                    <h3 class="text-warning">{{ $periodeActuelle?->nom ?? 'Aucune' }}</h3>
                    <small class="text-muted">Période en cours</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Graphiques -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Productions par Catégorie</h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Catégorie</th>
                                <th class="text-end">Nombre</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($produPartCategorie as $item)
                                <tr>
                                    <td>{{ $item->nom }}</td>
                                    <td class="text-end">
                                        <span class="badge bg-primary">{{ $item->total }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Production par Parcelle</h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Parcelle</th>
                                <th class="text-end">Quantité Récoltée (kg)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($produParParcelle as $item)
                                <tr>
                                    <td>{{ $item->nom }}</td>
                                    <td class="text-end">
                                        <strong>{{ number_format($item->total ?? 0) }}</strong>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions Rapides -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Actions Rapides</h5>
                </div>
                <div class="card-body">
                    <a href="{{ route('productions.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Nouvelle Production
                    </a>
                    <a href="{{ route('productions.index') }}" class="btn btn-secondary">
                        <i class="fas fa-list"></i> Voir Toutes les Productions
                    </a>
                    <a href="{{ route('parcelles.index') }}" class="btn btn-info">
                        <i class="fas fa-map"></i> Gérer les Parcelles
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

