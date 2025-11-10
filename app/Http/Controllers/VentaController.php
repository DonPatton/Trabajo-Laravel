<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use App\Models\Mueble;
use Illuminate\Http\Request;

class VentaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Crea la consulta
        $query = Venta::query();

        // Si el usuario envía algo en 'buscar' y no está vacío
        if ($request->filled('buscar')) {
            $buscar = $request->input('buscar'); //busca el parametro de la url que diga "buscar"
            $query->where('cliente', 'like', "%{$buscar}%")
                  ->orWhere('total', 'like', "%{$buscar}%")
                  ->orWhere('fecha_venta', 'like', "%{$buscar}%");
        }

        // Ejecutamos consulta
        $orden = $request->input('ordenar', 'id'); //busca el parametro, por defecto usa id
        $ventas = $query->orderBy($orden)->get();

        // Pasamos los datos a la vista
        return view('ventas.index', compact('ventas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $muebles = Mueble::all();

        return view('ventas.create', compact('muebles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validar los datos
        $request->validate([
            'cliente' => 'required|string|max:255',
            'fecha_venta' => 'required|date',
            'muebles.*.id' => 'nullable|exists:muebles,id',
            'muebles.*.cantidad' => 'nullable|integer|min:1',

        ]);

        // Quedarse solo con los que tienen id (checkbox marcado)
        $mueblesSeleccionados = array_filter($request->muebles, function ($item) {
            return isset($item['id']);  // isset($item['id']) devuelve true solo si el checkbox fue marcado
        });

        // Reindexar para evitar huecos en los indices
        $mueblesSeleccionados = array_values($mueblesSeleccionados);

        $total = 0;

        foreach ($mueblesSeleccionados as $item) { //item son los elementos del array multidemencional
            $mueble = Mueble::find($item['id']); //nusca en la tabla/modelo muebles el siguiente registro con este ID
            $subtotal = $mueble->precio * $item['cantidad'];
            $total += $subtotal;
        }

        // Crear en la base de datos
        $venta = Venta::create([ 
            'cliente' => $request->cliente,
            'fecha_venta' => $request->fecha_venta,
            'total' => $total,
        ]);

        foreach ($mueblesSeleccionados as $item) {
            $mueble = Mueble::find($item['id']); 
            $venta->muebles()->attach($mueble->id, [ //Muebles() = todos los muebles de esa venta, es la relacion de todos los muebles respecto a una venta
            'cantidad' => $item['cantidad'],
            'precio_unitario' => $mueble->precio,
        ]);
}


        // Redirigir a la lista con mensaje
        return redirect('/ventas')->with('success', 'venta realizada');
    }



    /**
     * Display the specified resource.
     */
    public function show(Venta $venta)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Venta $venta)
    {
        $muebles = Mueble::all();
        
        return view('ventas.edit', compact('venta', 'muebles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Venta $venta) //$venta = Venta::findOrFail(3), porque la ruta se encarga de enviar el id para venta;
    {
        // Validar los datos
        $request->validate([
            'cliente' => 'required|string|max:255',
            'fecha_venta' => 'required|date',
            'muebles.*.id' => 'nullable|exists:muebles,id',
            'muebles.*.cantidad' => 'nullable|integer|min:1',
            
        ]);

        // Quedarse solo con los que tienen id (checkbox marcado)
        $mueblesSeleccionados = array_filter($request->muebles, function ($item) {
            return isset($item['id']);  // isset($item['id']) devuelve true solo si el checkbox fue marcado
        });

        // Reindexar para evitar huecos en los indices
        $mueblesSeleccionados = array_values($mueblesSeleccionados);

        $total = 0;

        foreach ($mueblesSeleccionados as $item) { //item son los elementos del array multidemencional
            $mueble = Mueble::find($item['id']); //nusca en la tabla/modelo muebles el siguiente registro con este ID
            $subtotal = $mueble->precio * $item['cantidad'];
            $total += $subtotal;
        }

        // modificar en la base de datos
        $venta->update([ 
            'cliente' => $request->cliente,
            'fecha_venta' => $request->fecha_venta,
            'total' => $total,
        ]);

        $venta->muebles()->detach(); // eliminamos relaciones anteriores
        foreach ($mueblesSeleccionados as $item) {
            $mueble = Mueble::find($item['id']);
            $venta->muebles()->attach($mueble->id, [ // creamos la relación nuevamente con los datos nuevos
                'cantidad' => $item['cantidad'],
                'precio_unitario' => $mueble->precio,
        ]);
    }

        return redirect('/ventas')->with('success', 'venta actualizada correctamente');
       
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Venta $venta)
    {
        $venta->delete();
        return redirect('/ventas')->with('success', 'venta elinada correctamente');
    }
}
