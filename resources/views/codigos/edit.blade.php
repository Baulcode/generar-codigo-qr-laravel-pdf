@extends('layouts.app')

@section('titulo', 'Editar código QR')

@section('contenido')
<h1 class="h3 mb-3">Editar «{{ $codigo->titulo }}»</h1>
<form method="POST" action="{{ route('codigos.update', $codigo) }}" enctype="multipart/form-data" id="form-qr">
    @csrf @method('PUT')
    <input type="hidden" name="codigo_id" value="{{ $codigo->id }}">
    @include('codigos._form', ['boton' => 'Guardar cambios'])
</form>
@endsection
