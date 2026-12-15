@extends('layouts.app')

@section('title', 'Llistat de Productes')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Catàleg de Productes</h1>
    <a href="{{ route('productes.create') }}" class="btn btn-success">+ Afegir Producte</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <!-- Control de flux per comprovar si hi ha productes (Pas 5.2) -->
        @if($productes->isEmpty())
            <div class="text-center py-4 text-muted">
                <p class="mb-2">Encara no hi ha productes registrats al catàleg.</p>
                <a href="{{ route('productes.create') }}" class="btn btn-primary btn-sm">Crea el primer producte</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nom</th>
                            <th>Preu</th>
                            <th>Estoc</th>
                            <th>Estat / Visibilitat</th>
                            <th class="text-end">Accions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($productes as $producte)
                            <!-- Directriu de control de flux: amaguem o marquem segons visibilitat (Pas 5.2) -->
                            @if($producte->visible)
                                <tr>
                                    <td class="fw-semibold">{{ $producte->nom }}</td>
                                    <td>{{ number_format($producte->preu, 2) }} €</td>
                                    <td>
                                        <!-- Controls per incrementar o disminuir estoc (Pas 5.1) -->
                                        <div class="d-flex align-items-center gap-1">
                                            <form action="{{ route('productes.disminuir', $producte->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-outline-secondary btn-sm px-2" {{ $producte->estoc == 0 ? 'disabled' : '' }}>-</button>
                                            </form>

                                            <span class="badge {{ $producte->estoc > 0 ? 'bg-info text-dark' : 'bg-danger' }} px-2 py-1">
                                                {{ $producte->estoc }} u.
                                            </span>

                                            <form action="{{ route('productes.incrementar', $producte->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-outline-secondary btn-sm px-2">+</button>
                                            </form>
                                        </div>
                                    </td>
                                    <td>
                                        @if($producte->estoc > 0)
                                            <span class="badge bg-success">Disponible</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Esgotat</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('productes.show', $producte->id) }}" class="btn btn-sm btn-outline-primary">
                                            Veure detall
                                        </a>
                                    </td>
                                </tr>
                            @else
                                <!-- Producte ocult al catàleg públic (Pas 5.2) -->
                                <tr class="table-secondary text-muted">
                                    <td><em>{{ $producte->nom }} (Ocult)</em></td>
                                    <td>{{ number_format($producte->preu, 2) }} €</td>
                                    <td>{{ $producte->estoc }} u.</td>
                                    <td><span class="badge bg-secondary">Amagat</span></td>
                                    <td class="text-end">
                                        <a href="{{ route('productes.show', $producte->id) }}" class="btn btn-sm btn-outline-secondary">
                                            Veure detall
                                        </a>
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection