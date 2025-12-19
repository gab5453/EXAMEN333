<?php

namespace App\Http\Controllers;

use App\Models\disfrazes;
use Illuminate\Http\Request;

class disfrazesController extends Controller
{
    // 1. Mostrar la lista de todos los alquileres
    public function index()
    {
        $registros = disfrazes::orderBy('created_at', 'desc')->get();
        return view('disfraces.index', compact('registros'));
    }

    // 2. Mostrar el formulario para crear un nuevo alquiler
    public function create()
    {
        return view('disfraces.create');
    }

    // 3. Procesar el guardado del nuevo alquiler
    public function store(Request $request)
    {
        disfrazes::create($request->all());
        return redirect()->route('disfrazes.index')->with('status', '¡Alquiler registrado!');
    }

    // 4. Mostrar el formulario para editar un alquiler existente
    public function edit($id)
    {
        $registro = disfrazes::findOrFail($id);
        return view('disfraces.edit', compact('registro'));
    }

    // 5. Procesar la actualización (Cambiar estado o corregir datos)
    public function update(Request $request, $id)
    {
        $alquiler = disfrazes::findOrFail($id);
        $alquiler->update($request->all());
        return redirect()->route('disfrazes.index')->with('status', 'Registro actualizado correctamente');
    }

    // 6. Borrar un registro (solo si es un error real)
    public function destroy($id)
    {
        $alquiler = disfrazes::findOrFail($id);
        $alquiler->delete();
        return redirect()->route('disfrazes.index')->with('status', 'Registro eliminado');
    }
}