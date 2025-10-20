
@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3">Production #{{ $production->id }}</h1>
                <div>
                    <a href="{{ route('productions.edit', $production) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Modifier
                    </a>
                    <form action="{{ route('productions.destroy', $production) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Confirmer la suppression?')">
                            <i class="fas fa-trash"></i> Supprimer
                        </button>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h6 class="text-muted">Utilisateur</h6>
                            <p class="h5">{{ $production->utilisateur->nom }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Statut</h6>
                            <p>
                                @if($production->dateRecolte)
                                    <span class="badge bg-success fs-6">Terminée</span>
                                @else
                                    <span class="badge bg-warning fs-6">En Cours</span>
                                @endif
                            </p>
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h6 class="text-muted">Parcelle</h6>
                            <p class="h5">{{ $production->parcelle->nom }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Catégorie</h6>
                            <p class="h5">{{ $production->categorie->nom }}</p>
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h6 class="text-muted">Période</h6>
                            <p class="h5">{{ $production->periode->nom }}</p>
                            <small class="text-muted">{{ $production->periode->dateDebut }} au {{ $production->periode->dateFin }}</small>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Quantité Prévue</h6>
                            <p class="h5">{{ number_format($production->quantite) }} kg</p>
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h6 class="text-muted">Date de Récolte</h6>
                            <p class="h5">{{ $production->dateRecolte ? $production->dateRecolte->format('d/m/Y') : '-' }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Quantité Récoltée</h6>
                            <p class="h5">{{ $production->quantiteRecolte ? number_format($production->quantiteRecolte) . ' kg' : '-' }}</p>
                        </div>
                    </div>

                    <hr>
                   <div class="mb-3">
                        <h6 class="text-muted">Fertilisants Utilisés</h6>
                        @if($production->fertilisants->count() > 0)
                            <div class="list-group">
                                @foreach($production->fertilisants as $fertilisant)
                                    <div class="list-group-item">
                                        <h6 class="mb-1">{{ $fertilisant->nom }}</h6>
                                        <small class="text-muted">Quantité disponible: {{ $fertilisant->quantite }}</small>
                                        @if($fertilisant->dateExpiration)
                                            <br><small class="text-danger">Expire: {{ $fertilisant->dateExpiration->format('d/m/Y') }}</small>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-muted">Aucun fertilisant utilisé</p>
                        @endif
                    </div>

                    <hr>

                    <div class="text-muted small">
                        <p>Créée le: {{ $production->created_at->format('d/m/Y H:i') }}</p>
                        <p>Modifiée le: {{ $production->updated_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
            </div>

            <div class="mt-3">
                <a href="{{ route('productions.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>
            </div>
        </div>
    </div>
</div>
@endsection