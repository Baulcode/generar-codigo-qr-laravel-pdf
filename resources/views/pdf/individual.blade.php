<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>{{ $codigo->titulo }}</title>
    <style>
        @page { margin: 2cm; }
        body { font-family: DejaVu Sans, sans-serif; color: #222; text-align: center; }
        h1 { font-size: 22pt; margin: 1cm 0 .8cm; }
        .qr { width: 10cm; height: 10cm; }
        .contenido { margin-top: .8cm; font-size: 10pt; color: #555; word-wrap: break-word; }
        .pie { position: fixed; bottom: 0; left: 0; right: 0; font-size: 8pt; color: #999; }
    </style>
</head>
<body>
    <h1>{{ $codigo->titulo }}</h1>
    <img class="qr" src="{{ $imagen }}" alt="QR">
    <p class="contenido">{{ $codigo->nombreTipo() }} · {{ $codigo->contenido }}</p>
    <div class="pie">Generado el {{ now()->format('d/m/Y H:i') }}</div>
</body>
</html>
