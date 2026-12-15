@extends('layouts.app')

@section('titulo', 'Nuevo código QR')

@section('contenido')
<h1 class="h3 mb-3">Nuevo código QR</h1>
<form method="POST" action="{{ route('codigos.store') }}" enctype="multipart/form-data" id="form-qr">
    @csrf
    @include('codigos._form', ['boton' => 'Guardar código QR'])
</form>
@endsection
