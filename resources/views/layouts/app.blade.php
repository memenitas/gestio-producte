<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gestió de Productes')</title>
    <!-- Integració de Bootstrap 5 mitjançant CDN (Pas 6.1) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <!-- Barra de navegació superior -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('productes.index') }}">📦 Gestió de Productes</a>
            <div class="d-flex">
                <a href="{{ route('productes.index') }}" class="btn btn-outline-light btn-sm me-2">Catàleg</a>
                <a href="{{ route('productes.create') }}" class="btn btn-primary btn-sm">+ Nou Producte</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <!-- Missatges Flash d'èxit o error (Pas 6.2) -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tancar"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tancar"></button>
            </div>
        @endif

        <!-- Contingut dinàmic de cada vista -->
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>