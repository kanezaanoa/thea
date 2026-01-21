@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-md-6 offset-md-3">
            <h1 class="h3 mb-4">Modifier la Parcelle</h1>

            <form action="{{ route('parcelles.update', $parcelle) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="card">
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Nom *</label>
                            <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror" required value="{{ $parcelle->nom }}">
                            @error('nom')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Longitude</label>
                            <input type="text" name="longitude" class="form-control @error('longitude') is-invalid @enderror" value="{{ $parcelle->longitude }}">
                            @error('longitude')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Superficie</label>
                            <input type="text" name="superficie" class="form-control @error('superficie') is-invalid @enderror" value="{{ $parcelle->superficie }}">
                            @error('superficie')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Colline</label>
                            <input type="text" name="colline" class="form-control @error('colline') is-invalid @enderror" value="{{ $parcelle->colline }}">
                            @error('colline')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
                        <a href="{{ route('parcelles.index') }}" class="btn btn-secondary">Annuler</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection