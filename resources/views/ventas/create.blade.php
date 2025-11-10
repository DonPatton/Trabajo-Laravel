@extends('layout.app')
@section('title', 'create')
@section('content')
<h1>Iniciar Venta</h1>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ url('/ventas') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>cliente</label>
        <input type="text" name="cliente" id="cliente" class="form-control" value="{{ old('cliente') }}">
    </div>

    <div class="mb-3">
        <label>Fecha</label>
        <input type="date" name="fecha_venta" id="fecha_venta" class="form-control" value="{{ old('fecha_venta') }}">
    </div>

    <h4>Lista de Muebles</h4>
    @foreach($muebles as $mueble)
        <div class="mb-3">
            <label>
                <input type="checkbox" name="muebles[{{ $loop->index }}][id]" value="{{ $mueble->id }}">
                {{ $mueble->nombre }} (Precio: ${{ $mueble->precio }})
            </label>
            <input type="number" name="muebles[{{ $loop->index }}][cantidad]" min="1" value="1" style="width: 60px;">
        </div>
    @endforeach
    <button type="submit" class="btn btn-primary">Guardar</button>
    <a href="{{ url('/ventas') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection