<?php

namespace App\Http\Controllers;

use App\Models\AudifonoEstado;
use Illuminate\Http\Request;

class AudifonoEstadoController extends Controller
{
    public function index()
    {
        $estados = AudifonoEstado::all();
        return view('audifonos_estados.index', compact('estados'));
    }

    public function create()
    {
        return view('audifonos_estados.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string',
        ]);

        AudifonoEstado::create($request->all());
        return redirect()->route('audifono_estados.index')->with('success', 'Estado creado exitosamente.');
    }

    public function edit(AudifonoEstado $audifonoEstado)
    {
        return view('audifonos_estados.edit', compact('audifonoEstado'));
    }

    public function update(Request $request, AudifonoEstado $audifonoEstado)
    {
        $request->validate([
            'nombre' => 'required|string',
        ]);

        $audifonoEstado->update($request->all());
        return redirect()->route('audifono_estados.index')->with('success', 'Estado actualizado correctamente.');
    }

    public function destroy(AudifonoEstado $audifonoEstado)
    {
        $audifonoEstado->delete();
        return redirect()->route('audifono_estados.index')->with('success', 'Estado eliminado.');
    }
}
