@extends('layout.app')
@section('title', 'create')
@section('content')
<h1>Crear Mueble</h1>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ url('/muebles') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Nombre</label>
        <input type="text" name="nombre" id="nombre" class="form-control" value="{{ old('nombre') }}">
    </div>
    
    <div class="mb-3">
        <label>Tipo</label>
        <input type="text" name="tipo" id="tipo" class="form-control" value="{{ old('tipo') }}">
    </div>
    <div class="mb-3">
        <label>Material</label>
        <input type="text" name="material" id="material" class="form-control" value="{{ old('material') }}">
    </div>
    <div class="mb-3">
        <label>Precio</label>
        <input type="number" step="0.01" name="precio" id="precio" class="form-control" value="{{ old('precio') }}">
    </div>
    <div class="mb-3">
        <label>Stock</label>
        <input type="number" name="stock" id="stock" class="form-control" value="{{('stock')}}">
    </div>
    <button type="submit" class="btn btn-primary">Guardar</button>
    <a href="{{ url('/muebles') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection