<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titulo', 'Generador de códigos QR') · Laravel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f5f6f8; }
        .qr-mini { width: 72px; height: 72px; object-fit: contain; background: #fff; border: 1px solid #e3e5e8; border-radius: .375rem; }
        .qr-preview { max-width: 100%; height: auto; background: #fff; }
        .form-control-color { width: 4rem; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand bg-white border-bottom mb-4">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="{{ route('codigos.index') }}"><i class="bi bi-qr-code"></i> Códigos QR</a>
        <a class="btn btn-primary btn-sm" href="{{ route('codigos.create') }}"><i class="bi bi-plus-lg"></i> Nuevo QR</a>
    </div>
</nav>

<main class="container pb-5">
    @if (session('ok'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('ok') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('contenido')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
