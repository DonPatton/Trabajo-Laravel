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

    <h1>Editar Venta</h1>
    <!-- Formulario de edición -->
    <form action="{{ url('/ventas/'.$venta->id) }}" method="POST">
        @csrf
        @method('PUT') <!-- PUT para actualizar -->

        <div class="mb-3">
            <label for="cliente" class="form-label">cliente</label>
            <input type="text" name="cliente" id="cliente" class="form-control" value="{{ old('cliente', $venta->cliente) }}"> <!-- old busca si hay un valor invalido que fue enviado,
                                                                                                                                 si asi rellena con el valor, pero no existe ese valor, rellena con el campo cliente-->
        </div>

        <div class="mb-3">
            <label for="fecha_venta" class="form-label">Fecha</label>
            <input type="text" name="fecha_venta" id="fecha_venta" class="form-control" value="{{ old('fecha_venta', $venta->fecha_venta) }}">
        </div>

        <h4>Lista de Muebles</h4>
        @foreach($muebles as $mueble)
            <div class="mb-3">
                <label>
                    <input type="checkbox" 
                           name="muebles[{{ $loop->index }}][id]" 
                           value="{{ $mueble->id }}"
                           {{ $venta->muebles->contains($mueble->id) ? 'checked' : '' }}>
                    {{ $mueble->nombre }} (Precio: ${{ $mueble->precio }})
                </label>

                <input type="number" 
                       name="muebles[{{ $loop->index }}][cantidad]" 
                       value="{{ $venta->muebles->contains($mueble->id) ? $venta->muebles->find($mueble->id)->pivot->cantidad : 1 }}"
                       min="1" style="width:60px;">
            </div>
        @endforeach


        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="{{ url('/ventas') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection