
@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <h1 class="h3 mb-4">Créer une Nouvelle Production</h1>

            <form action="{{ route('productions.store') }}" method="POST">
                @csrf
                
                <div class="card">
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Utilisateur *</label>
                            <select name="id_utilisateur" class="form-select @error('id_utilisateur') is-invalid @enderror" required>
                                <option value="">Sélectionner</option>
                                @foreach($utilisateurs as $user)
                                    <option value="{{ $user->id }}">{{ $user->nom }}</option>
                                @endforeach
                            </select>
                            @error('id_utilisateur')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Période *</label>
                            <select name="id_periode" class="form-select @error('id_periode') is-invalid @enderror" required>
                                <option value="">Sélectionner</option>
                                @foreach($periodes as $periode)
                                    <option value="{{ $periode->id }}">{{ $periode->nom }} ({{ $periode->dateDebut }} - {{ $periode->dateFin }})</option>
                                @endforeach
                            </select>
                            @error('id_periode')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Parcelle *</label>
                            <select name="id_parcelle" class="form-select @error('id_parcelle') is-invalid @enderror" required>
                                <option value="">Sélectionner</option>
                                @foreach($parcelles as $parcelle)
                                    <option value="{{ $parcelle->id }}">{{ $parcelle->nom }}</option>
                                @endforeach
                            </select>
                            @error('id_parcelle')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Catégorie *</label>
                            <select name="id_categorie" class="form-select @error('id_categorie') is-invalid @enderror" required>
                                <option value="">Sélectionner</option>
                                @foreach($categories as $categorie)
                                    <option value="{{ $categorie->id }}">{{ $categorie->nom }}</option>
                                @endforeach
                            </select>
                            @error('id_categorie')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Quantité Prévue (kg) *</label>
                            <input type="number" name="quantite" class="form-control @error('quantite') is-invalid @enderror" required min="1" value="{{ old('quantite') }}">
                            @error('quantite')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Date de Récolte</label>
                            <input type="date" name="dateRecolte" class="form-control @error('dateRecolte') is-invalid @enderror" value="{{ old('dateRecolte') }}">
                            @error('dateRecolte')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Quantité Récoltée (kg)</label>
                            <input type="number" name="quantiteRecolte" class="form-control @error('quantiteRecolte') is-invalid @enderror" min="0" value="{{ old('quantiteRecolte') }}">
                            @error('quantiteRecolte')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Fertilisants</label>
                            <select name="fertilisants[]" class="form-select" multiple>
                                @foreach($fertilisants as $fertilisant)
                                    <option value="{{ $fertilisant->id }}">{{ $fertilisant->nom }}</option>
                                @endforeach
                            </select>
                            <small class="text-muted">Maintenez Ctrl/Cmd pour sélectionner plusieurs</small>
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Créer la Production</button>
                        <a href="{{ route('productions.index') }}" class="btn btn-secondary">Annuler</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
