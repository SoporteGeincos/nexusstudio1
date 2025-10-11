<?php

namespace App\Http\Controllers;

use App\Models\Contingencia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ContingenciaController extends Controller
{
    // Mostrar lista de contingencias
    public function index()
    {
        $contingencias = Contingencia::latest()->get();
        return view('contingencias.index', compact('contingencias'));
    }

    // Formulario para crear contingencia
    public function create()
    {
        return view('contingencias.create');
    }

    // Guardar contingencia nueva
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'archivo' => 'required|file|mimes:pdf,doc,docx,xlsx',
            'descripcion' => 'nullable|string',
            // 'fecha' => 'required|date', // si en tu formulario usas fecha, activa esta línea
        ]);

        $path = $request->file('archivo')->store('contingencias', 'public');

        Contingencia::create([
            'nombre' => $request->nombre,
            'archivo' => $path,
            'tipo_archivo' => $request->file('archivo')->extension(),
            'descripcion' => $request->descripcion,
            // 'fecha' => $request->fecha, // igual, solo si lo usas en la tabla
        ]);

        return redirect()->route('contingencias.index')->with('success', 'Contingencia creada correctamente.');
    }

    // Mostrar detalle de una contingencia
    public function show(Contingencia $contingencia)
    {
        return view('contingencias.show', ['contingencia' => $contingencia]);
    }

    // Formulario para editar contingencia
    public function edit(Contingencia $contingencia)
    {
        return view('contingencias.edit', ['contingencia' => $contingencia]);
    }

    // Actualizar contingencia
    public function update(Request $request, Contingencia $contingencia)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'archivo' => 'nullable|file|mimes:pdf,doc,docx,xlsx',
            'descripcion' => 'nullable|string',
            // 'fecha' => 'required|date',
        ]);

        if ($request->hasFile('archivo')) {
            if ($contingencia->archivo && Storage::disk('public')->exists($contingencia->archivo)) {
                Storage::disk('public')->delete($contingencia->archivo);
            }

            $path = $request->file('archivo')->store('contingencias', 'public');
            $contingencia->archivo = $path;
            $contingencia->tipo_archivo = $request->file('archivo')->extension();
        }

        $contingencia->nombre = $request->nombre;
        $contingencia->descripcion = $request->descripcion;
        // $contingencia->fecha = $request->fecha;

        $contingencia->save();

        return redirect()->route('contingencias.show', $contingencia)->with('success', 'Contingencia actualizada correctamente.');
    }

    // Eliminar contingencia
    public function destroy(Contingencia $contingencia)
    {
        if ($contingencia->archivo && Storage::disk('public')->exists($contingencia->archivo)) {
            Storage::disk('public')->delete($contingencia->archivo);
        }

        $contingencia->delete();

        return redirect()->route('contingencias.index')->with('success', 'Contingencia eliminada correctamente.');
    }
}
