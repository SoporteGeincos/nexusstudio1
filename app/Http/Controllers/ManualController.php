<?php

namespace App\Http\Controllers;

use App\Models\Manual;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ManualController extends Controller
{
    // Mostrar lista de manuales
    public function index()
    {
        $manuales = Manual::latest()->get();
        return view('manuales.index', compact('manuales'));
    }

    // Formulario para crear manual
    public function create()
    {
        return view('manuales.create');
    }

    // Guardar manual nuevo
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'archivo' => 'required|file|mimes:pdf,doc,docx,xlsx',
            'descripcion' => 'nullable|string',
        ]);

        $path = $request->file('archivo')->store('manuales', 'public');

        Manual::create([
            'nombre' => $request->nombre,
            'archivo' => $path,
            'tipo_archivo' => $request->file('archivo')->extension(),
            'descripcion' => $request->descripcion,
        ]);

        return redirect()->route('manuales.index')->with('success', 'Manual creado correctamente.');
    }

    // Mostrar detalle de un manual
    public function show(Manual $manuale)
    {
        return view('manuales.show', ['manual' => $manuale]);
    }

    // Formulario para editar manual
    public function edit(Manual $manuale)
    {
        return view('manuales.edit', ['manual' => $manuale]);
    }

    // Actualizar manual
    public function update(Request $request, Manual $manuale)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'archivo' => 'nullable|file|mimes:pdf,doc,docx,xlsx',
            'descripcion' => 'nullable|string',
        ]);

        if ($request->hasFile('archivo')) {
            if ($manuale->archivo && Storage::disk('public')->exists($manuale->archivo)) {
                Storage::disk('public')->delete($manuale->archivo);
            }

            $path = $request->file('archivo')->store('manuales', 'public');
            $manuale->archivo = $path;
            $manuale->tipo_archivo = $request->file('archivo')->extension();
        }

        $manuale->nombre = $request->nombre;
        $manuale->descripcion = $request->descripcion;
        $manuale->save();

        return redirect()->route('manuales.show', $manuale)->with('success', 'Manual actualizado correctamente.');
    }

    // Eliminar manual
    public function destroy(Manual $manuale)
    {
        if ($manuale->archivo && Storage::disk('public')->exists($manuale->archivo)) {
            Storage::disk('public')->delete($manuale->archivo);
        }

        $manuale->delete();

        return redirect()->route('manuales.index')->with('success', 'Manual eliminado correctamente.');
    }
}
