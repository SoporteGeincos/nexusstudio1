<?php

namespace App\Http\Controllers;

use App\Models\AudifonoMarca;
use Illuminate\Http\Request;

class AudifonoMarcaController extends Controller
{
    public function index()
    {
        $marcas = AudifonoMarca::all();
        return view('audifonos_marcas.index', compact('marcas'));
    }

    public function create()
    {
        return view('audifonos_marcas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string',
            'modelo' => 'required|string',
            'estado' => 'required|string',
            'descripcion' => 'nullable|string',
        ]);

        AudifonoMarca::create($request->all());
        return redirect()->route('audifono_marcas.index')->with('success', 'Marca creada exitosamente.');
    }

    public function edit(AudifonoMarca $audifonoMarca)
    {
        return view('audifonos_marcas.edit', compact('audifonoMarca'));
    }

    public function update(Request $request, AudifonoMarca $audifonoMarca)
    {
        $request->validate([
            'nombre' => 'required|string',
            'modelo' => 'required|string',
            'estado' => 'required|string',
            'descripcion' => 'nullable|string',
        ]);

        $audifonoMarca->update($request->all());
        return redirect()->route('audifono_marcas.index')->with('success', 'Marca actualizada correctamente.');
    }

    public function destroy(AudifonoMarca $audifonoMarca)
    {
        $audifonoMarca->delete();
        return redirect()->route('audifono_marcas.index')->with('success', 'Marca eliminada.');
    }
}
