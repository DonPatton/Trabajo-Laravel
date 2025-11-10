@extends('layout.app')
@section('title', 'sigma')
@section('content')
<div class="container">
    <h1>Lista de Muebles</h1>

    <a href="{{url ('/muebles/create') }} " class="btn btn-primary">Crear</a>
    <form action="{{url('/muebles')}}" method="get">
        <input type="text" name="buscar" placeholder="Buscar..." value="{{ request('buscar') }}">
        <button type="submit" class="btn btn-primary">Buscar</button>
    </form>
    
    <table class="table table-striped">
        <tr>
            <th><a href="{{ url('/muebles?ordenar=id') }}">ID</a></th>
            <th><a href="{{ url('/muebles?odernar=nombre') }}">Nombre</a></th>
            <th><a href="{{ url('/muebles?ordenar=tipo') }}">Tipo</a></th>
            <th><a href="{{ url('/muebles?ordenar=material') }}">Material</a></th>
            <th><a href="{{ url('/muebles?ordenar=precio') }}">Precio</a></th>
            <th><a href="{{ url('/muebles?ordenar=stock') }}">Stock</a></th>
            <th>Accion 1</th>
            <th>Accion 2</th>
        </tr>
        @foreach($muebles as $m)
        <tr>
            <td>{{ $m->id }}</td>
            <td>{{ $m->nombre }}</td>
            <td>{{ $m->tipo }}</td>
            <td>{{ $m->material }}</td>
            <td>{{ $m->precio }}</td>
            <td>{{ $m->stock }}</td>
            <td> <a href="{{url ('/muebles/'. $m->id .'/edit' ) }} " class="btn btn-secondary">Editar</a></td>
            <td>
                <form action="{{ url ('/muebles/' . $m->id) }}" method="post">
                    @csrf
                    @method('delete')
                    <button type="submit" class="btn btn-danger">Borrar</button>
                </form>
                
            </td>
            
            
        </tr>
        @endforeach
    </table>
</div>
@endsection
