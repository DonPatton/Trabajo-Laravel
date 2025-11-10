<?php

namespace App\Http\Controllers;

use App\Models\Mueble;
use Illuminate\Http\Request;

class MuebleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    //public function index()
    //{
        //
    //    $muebles = Mueble::all();                 // 1. Pedir todos los muebles al modelo
    //    return view('muebles.index', compact('muebles')); // 2. Mandar esos datos a la vista

    //}

    public function index(Request $request)
    {
        // Crea la consulta
        $query = Mueble::query();

        // Si el usuario envía algo en 'buscar' y no está vacío
        if ($request->filled('buscar')) {
            $buscar = $request->input('buscar');
            $query->where('nombre', 'like', "%{$buscar}%")
                  ->orWhere('tipo', 'like', "%{$buscar}%")
                  ->orWhere('material', 'like', "%{$buscar}%");
        }

        // Ejecutamos consulta
        $orden = $request->input('ordenar', 'id');
        $muebles = $query->orderBy($orden)->get();

        // Pasamos los datos a la vista
        return view('muebles.index', compact('muebles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('muebles.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validar los datos
        $request->validate([
            'nombre' => 'required|string|max:255',
            'tipo' => 'required|string|max:255',
            'material' => 'required|string|max:255',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        // Crear en la base de datos
        Mueble::create($request->all());

        // Redirigir a la lista con mensaje
        return redirect('/muebles')->with('success', 'Mueble creado correctamente');
    }



    /**
     * Display the specified resource.
     */
    public function show(Mueble $mueble)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Mueble $mueble)
    {
        return view('muebles.edit', compact('mueble'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Mueble $mueble)
    {
        // Validar los datos
        $request->validate([
            'nombre' => 'required|string|max:255',
            'tipo' => 'required|string|max:255',
            'material' => 'required|string|max:255',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        $mueble->update($request->all());

        return redirect('/muebles')->with('success', 'Mueble actualizado correctamente');
       
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Mueble $mueble)
    {
        $mueble->delete();
        return redirect('/muebles')->with('success', 'Mueble eliminado correctamente');
    }
}
