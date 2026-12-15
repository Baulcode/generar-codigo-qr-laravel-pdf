@extends('layouts.app')

@section('titulo', $codigo->titulo)

@section('contenido')
<div class="row g-4">
    <div class="col-md-5">
        <div class="card card-body text-center">
            <img class="qr-preview mx-auto" src="{{ $imagen }}" alt="QR {{ $codigo->titulo }}" style="max-width:{{ $codigo->tamano }}px">
        </div>
    </div>
    <div class="col-md-7">
        <h1 class="h3">{{ $codigo->titulo }}</h1>
        <p><span class="badge text-bg-secondary">{{ $codigo->nombreTipo() }}</span></p>
        <dl class="row small">
            <dt class="col-sm-4">Contenido</dt><dd class="col-sm-8 text-break"><code>{{ $codigo->contenido }}</code></dd>
            <dt class="col-sm-4">Tamaño</dt><dd class="col-sm-8">{{ $codigo->tamano }} px</dd>
            <dt class="col-sm-4">Colores</dt>
            <dd class="col-sm-8">
                <span class="d-inline-block border rounded align-middle" style="width:1rem;height:1rem;background:{{ $codigo->color_qr }}"></span> {{ $codigo->color_qr }}
                sobre
                <span class="d-inline-block border rounded align-middle" style="width:1rem;height:1rem;background:{{ $codigo->color_fondo }}"></span> {{ $codigo->color_fondo }}
            </dd>
            <dt class="col-sm-4">Margen</dt><dd class="col-sm-8">{{ $codigo->margen }} px</dd>
            <dt class="col-sm-4">Logo</dt><dd class="col-sm-8">{{ $codigo->logo ? 'Sí' : 'No' }}</dd>
        </dl>

        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-outline-secondary" href="{{ route('codigos.png', $codigo) }}"><i class="bi bi-filetype-png"></i> Descargar PNG</a>
            <a class="btn btn-outline-secondary" href="{{ route('codigos.svg', $codigo) }}"><i class="bi bi-filetype-svg"></i> Descargar SVG</a>
            <a class="btn btn-danger" href="{{ route('codigos.pdf', $codigo) }}"><i class="bi bi-file-earmark-pdf"></i> Descargar PDF</a>
            <a class="btn btn-primary" href="{{ route('codigos.edit', $codigo) }}"><i class="bi bi-pencil"></i> Editar</a>
            <a class="btn btn-link" href="{{ route('codigos.index') }}">Volver al listado</a>
        </div>
    </div>
</div>
@endsection
