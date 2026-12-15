@extends('layouts.app')

@section('titulo', 'Mis códigos QR')

@section('contenido')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 mb-0">Mis códigos QR</h1>
    <form method="GET" action="{{ route('codigos.index') }}" class="d-flex gap-2" role="search">
        <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Buscar por título, contenido o tipo">
        <button class="btn btn-outline-secondary"><i class="bi bi-search"></i></button>
    </form>
</div>

@if ($codigos->isEmpty())
    <div class="card card-body text-center text-muted py-5">
        @if (request('q'))
            No hay códigos QR que coincidan con «{{ request('q') }}».
        @else
            Todavía no has creado ningún código QR. <a href="{{ route('codigos.create') }}">Crea el primero</a>.
        @endif
    </div>
@else
    {{-- Formulario para la hoja A4 con varios QR --}}
    <form id="form-pdf-multiple" method="POST" action="{{ route('codigos.pdf-multiple') }}">
        @csrf
        <div class="card mb-3">
            <div class="card-body d-flex flex-wrap align-items-center gap-2 py-2">
                <div class="form-check me-2">
                    <input class="form-check-input" type="checkbox" id="marcar-todos">
                    <label class="form-check-label" for="marcar-todos">Seleccionar todos</label>
                </div>
                <label for="columnas" class="small text-muted ms-auto">Columnas</label>
                <select name="columnas" id="columnas" class="form-select form-select-sm w-auto">
                    <option value="2">2</option>
                    <option value="3" selected>3</option>
                    <option value="4">4</option>
                </select>
                <button class="btn btn-danger btn-sm"><i class="bi bi-file-earmark-pdf"></i> PDF con los seleccionados (A4)</button>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:40px"></th>
                        <th>QR</th>
                        <th>Título</th>
                        <th>Tipo</th>
                        <th class="d-none d-md-table-cell">Contenido</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($codigos as $codigo)
                    <tr>
                        <td><input class="form-check-input seleccion" type="checkbox" name="ids[]" value="{{ $codigo->id }}" form="form-pdf-multiple" aria-label="Seleccionar {{ $codigo->titulo }}"></td>
                        <td><img class="qr-mini" src="{{ route('codigos.imagen', $codigo) }}" alt="QR {{ $codigo->titulo }}" loading="lazy"></td>
                        <td><a href="{{ route('codigos.show', $codigo) }}" class="fw-semibold text-decoration-none">{{ $codigo->titulo }}</a></td>
                        <td><span class="badge text-bg-secondary">{{ $codigo->nombreTipo() }}</span></td>
                        <td class="d-none d-md-table-cell small text-muted text-break">{{ \Illuminate\Support\Str::limit($codigo->contenido, 60) }}</td>
                        <td class="text-end text-nowrap">
                            <div class="btn-group btn-group-sm">
                                <a class="btn btn-outline-secondary" href="{{ route('codigos.png', $codigo) }}" title="Descargar PNG">PNG</a>
                                <a class="btn btn-outline-secondary" href="{{ route('codigos.svg', $codigo) }}" title="Descargar SVG">SVG</a>
                                <a class="btn btn-outline-danger" href="{{ route('codigos.pdf', $codigo) }}" title="Descargar PDF">PDF</a>
                                <a class="btn btn-outline-primary" href="{{ route('codigos.edit', $codigo) }}" title="Editar"><i class="bi bi-pencil"></i></a>
                            </div>
                            <form method="POST" action="{{ route('codigos.destroy', $codigo) }}" class="d-inline" onsubmit="return confirm('¿Eliminar este código QR?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="Eliminar"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $codigos->links() }}</div>
@endif
@endsection

@push('scripts')
<script>
    document.getElementById('marcar-todos')?.addEventListener('change', e => {
        document.querySelectorAll('.seleccion').forEach(c => c.checked = e.target.checked);
    });
</script>
@endpush
