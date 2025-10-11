<?php

namespace App\Http\Controllers;

use App\Models\MigracionOficina;
use Illuminate\Http\Request;

class MigracionOficinaController extends Controller
{
    public function index()
    {
        $oficinas = MigracionOficina::all();
        return view('migracion_oficinas.index', compact('oficinas'));
    }

    public function create()
    {
        return view('migracion_oficinas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'estado' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'piso' => 'required|integer',
        ]);

        MigracionOficina::create($request->all());
        return redirect()->route('migracion_oficinas.index')->with('success', 'Oficina creada');
    }

    public function edit(MigracionOficina $migracionOficina)
    {
        return view('migracion_oficinas.edit', compact('migracionOficina'));
    }

    public function update(Request $request, MigracionOficina $migracionOficina)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'estado' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'piso' => 'required|integer',
        ]);

        $migracionOficina->update($request->all());
        return redirect()->route('migracion_oficinas.index')->with('success', 'Oficina actualizada');
    }

    public function destroy(MigracionOficina $migracionOficina)
    {
        $migracionOficina->delete();
        return redirect()->route('migracion_oficinas.index')->with('success', 'Oficina eliminada');
    }
}
