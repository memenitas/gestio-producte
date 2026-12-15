@extends('layouts.app')

@section('title', 'Detall del Producte: ' . $producte->nom)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h2 class="h5 mb-0">{{ $producte->nom }}</h2>
                @if($producte->visible)
                    <span class="badge bg-success">Visible al catàleg</span>
                @else
                    <span class="badge bg-secondary">Producte ocult</span>
                @endif
            </div>
            <div class="card-body">
                <p class="text-muted mb-4">
                    {{ $producte->descripcio ?: 'Aquest producte no té descripció detallada.' }}
                </p>

                <ul class="list-group mb-4">
                    <li class="list-group-item d-flex justify-content-between">
                        <strong>Preu unitari:</strong>
                        <span>{{ number_format($producte->preu, 2) }} €</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <strong>Estoc disponible:</strong>
                        <span class="badge {{ $producte->estoc > 0 ? 'bg-info text-dark' : 'bg-danger' }}">
                            {{ $producte->estoc }} unitats
                        </span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <strong>Data d'alta:</strong>
                        <span>{{ $producte->created_at->format('d/m/Y H:i') }}</span>
                    </li>
                </ul>

                <div class="d-flex justify-content-between align-items-center">
                    <a href="{{ route('productes.index') }}" class="btn btn-outline-secondary">← Tornar al llistat</a>

                    <!-- Gestió ràpida d'estoc també des del detall (Pas 5.1) -->
                    <div>
                        <form action="{{ route('productes.disminuir', $producte->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-warning btn-sm" {{ $producte->estoc == 0 ? 'disabled' : '' }}>- Reduir estoc</button>
                        </form>
                        <form action="{{ route('productes.incrementar', $producte->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success btn-sm">+ Afegir estoc</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection