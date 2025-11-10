@extends('layout.app')
@section('title', 'edit')
@section('content')
<div class="container">
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <h1>Editar Mueble</h1>
    <!-- Formulario de edición -->
    <form action="{{ url('/muebles/'.$mueble->id) }}" method="POST">
        @csrf
        @method('PUT') <!-- PUT para actualizar -->

        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" name="nombre" id="nombre" class="form-control" value="{{ old('nombre', $mueble->nombre) }}">
        </div>

        <div class="mb-3">
            <label for="tipo" class="form-label">Tipo</label>
            <input type="text" name="tipo" id="tipo" class="form-control" value="{{ old('tipo', $mueble->tipo) }}">
        </div>

        <div class="mb-3">
            <label for="material" class="form-label">Material</label>
            <input type="text" name="material" id="material" class="form-control" value="{{ old('material', $mueble->material) }}">
        </div>

        <div class="mb-3">
            <label for="precio" class="form-label">Precio</label>
            <input type="number" step="0.01" name="precio" id="precio" class="form-control" value="{{ old('precio', $mueble->precio) }}">
        </div>

        <div class="mb-3">
            <label for="stock" class="form-label">Stock</label>
            <input type="number" name="stock" id="stock" class="form-control" value="{{ old('stock', $mueble->stock) }}">
        </div>

        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="{{ url('/muebles') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection