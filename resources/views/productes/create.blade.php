@extends('layouts.app')

@section('title', 'Afegir Nou Producte')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h2 class="h5 mb-0">Afegir Nou Producte</h2>
            </div>
            <div class="card-body">
                <!-- Mostra errors de validació de Laravel si n'hi ha (Pas 4.2) -->
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Formulari Blade amb protecció CSRF (Pas 4.1) -->
                <form action="{{ route('productes.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="nom" class="form-label">Nom del producte *</label>
                        <input type="text" name="nom" id="nom" class="form-control @error('nom') is-invalid @enderror" value="{{ old('nom') }}" placeholder="Ex: Teclat Mecànic RGB">
                    </div>

                    <div class="mb-3">
                        <label for="descripcio" class="form-label">Descripció</label>
                        <textarea name="descripcio" id="descripcio" rows="3" class="form-control" placeholder="Característiques principals del producte...">{{ old('descripcio') }}</textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="preu" class="form-label">Preu (€) *</label>
                            <input type="number" step="0.01" name="preu" id="preu" class="form-control @error('preu') is-invalid @enderror" value="{{ old('preu') }}" placeholder="0.00">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="estoc" class="form-label">Estoc inicial *</label>
                            <input type="number" name="estoc" id="estoc" class="form-control @error('estoc') is-invalid @enderror" value="{{ old('estoc', 1) }}">
                        </div>
                    </div>

                    <!-- Checkbox per controlar si el producte es mostra visible al catàleg (Pas 5.2) -->
                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="visible" id="visible" value="1" {{ old('visible', true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="visible">
                            Producte visible al catàleg públic
                        </label>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('productes.index') }}" class="btn btn-secondary">Cancel·lar</a>
                        <button type="submit" class="btn btn-success">Desar Producte</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection