@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3">Gestion des Parcelles</h1>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('parcelles.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Nouvelle Parcelle
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Superficie</th>
                        <th>Colline</th>
                        <th>Productions</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($parcelles as $parcelle)
                        <tr>
                            <td>#{{ $parcelle->id }}</td>
                            <td>{{ $parcelle->nom }}</td>
                            <td>{{ $parcelle->superficie ?? '-' }}</td>
                            <td>{{ $parcelle->colline ?? '-' }}</td>
                            <td>
                                <span class="badge bg-info">{{ $parcelle->productions_count }}</span>
                            </td>
                            <td>
                                <a href="{{ route('parcelles.edit', $parcelle) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('parcelles.destroy', $parcelle) }}" method="POST" style="display:inline;">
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
                            <td colspan="6" class="text-center py-4">Aucune parcelle trouvée</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $parcelles->links() }}
    </div>
</div>
@endsection