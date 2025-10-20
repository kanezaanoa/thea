@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3">Gestion des Productions</h1>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('productions.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Nouvelle Production
            </a>
        </div>
    </div>

    <!-- Filtres -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Filtres</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Parcelle</label>
                    <select name="parcelle" class="form-select">
                        <option value="">Toutes</option>
                        @foreach($productions->unique('id_parcelle') as $prod)
                            <option value="{{ $prod->id_parcelle }}">{{ $prod->parcelle->nom }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Période</label>
                    <select name="periode" class="form-select">
                        <option value="">Toutes</option>
                        @foreach($productions->unique('id_periode') as $prod)
                            <option value="{{ $prod->id_periode }}">{{ $prod->periode->nom }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Catégorie</label>
                    <select name="categorie" class="form-select">
                        <option value="">Toutes</option>
                        @foreach($productions->unique('id_categorie') as $prod)
                            <option value="{{ $prod->id_categorie }}">{{ $prod->categorie->nom }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Statut</label>
                    <select name="statut" class="form-select">
                        <option value="">Tous</option>
                        <option value="en_cours">En Cours</option>
                        <option value="terminees">Terminées</option>
                    </select>
                </div>
                <div class="col-md-12">
                    <button type="submit" class="btn btn-primary">Filtrer</button>
                    <a href="{{ route('productions.index') }}" class="btn btn-secondary">Réinitialiser</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Tableau -->
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Utilisateur</th>
                        <th>Parcelle</th>
                        <th>Catégorie</th>
                        <th>Quantité Prévue</th>
                        <th>Quantité Récoltée</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($productions as $production)
                        <tr>
                            <td>#{{ $production->id }}</td>
                            <td>{{ $production->utilisateur->nom }}</td>
                            <td>{{ $production->parcelle->nom }}</td>
                            <td>{{ $production->categorie->nom }}</td>
                            <td>{{ number_format($production->quantite) }} kg</td>
                            <td>{{ $production->quantiteRecolte ? number_format($production->quantiteRecolte) . ' kg' : '-' }}</td>
                            <td>
                                @if($production->dateRecolte)
                                    <span class="badge bg-success">Terminée</span>
                                @else
                                    <span class="badge bg-warning">En Cours</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('productions.show', $production) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('productions.edit', $production) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('productions.destroy', $production) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Confirmer?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">Aucune production trouvée</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $productions->links() }}
    </div>
</div>
@endsection
