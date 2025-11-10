@extends('layout.app')
@section('title', 'sigma')
@section('content')
<div class="container">
    <h1>Lista de Ventas</h1>

    <a href="{{url ('/ventas/create') }} " class="btn btn-primary">Crear</a>
    <form action="{{url('/ventas')}}" method="get">
        <input type="text" name="buscar" placeholder="Buscar..." value="{{ request('buscar') }}">
        <button type="submit" class="btn btn-primary">Buscar</button>
    </form>
    
    <table class="table table-striped">
        <tr>
            <th><a href="{{ url('/ventas?ordenar=id') }}">ID</a></th>
            <th><a href="{{ url('/ventas?odernar=cliente') }}">cliente</a></th>
            <th><a href="{{ url('/ventas?ordenar=total') }}">Total</a></th>
            <th><a href="{{ url('/ventas?ordenar=fecha_venta') }}">Fecha_venta</a></th>
            <th>Accion 1</th>
            <th>Accion 2</th>
        </tr>
        @foreach($ventas as $m)
        <tr>
            <td>{{ $m->id }}</td>
            <td>{{ $m->cliente }}</td>
            <td>{{ $m->total }}</td>
            <td>{{ $m->fecha_venta }}</td>
            <td> <a href="{{url ('/ventas/'. $m->id .'/edit' ) }} " class="btn btn-secondary">Editar</a></td>
            <td>
                <form action="{{ url ('/ventas/' . $m->id) }}" method="post">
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
