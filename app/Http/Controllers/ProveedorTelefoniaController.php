<?php

namespace App\Http\Controllers;

use App\Models\ProveedorTelefonia;
use Illuminate\Http\Request;

class ProveedorTelefoniaController extends Controller
{
    public function index()
    {
        $proveedores = ProveedorTelefonia::all();
        return view('proveedores.index', compact('proveedores'));
    }

    public function create()
    {
        return view('proveedores.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'contacto' => 'required|string|max:255',
            'celular' => 'required|string|max:20',
            'correo' => 'required|email|max:255',
        ]);

        // Procesar listas
        $data = $request->all();
        $data['celulares_alternos'] = $request->celulares_alternos 
            ? json_encode(array_filter($request->celulares_alternos)) 
            : null;

        $data['correos_alternos'] = $request->correos_alternos 
            ? json_encode(array_filter($request->correos_alternos)) 
            : null;

        ProveedorTelefonia::create($data);

        return redirect()->route('proveedores.index')->with('success', 'Proveedor creado correctamente.');
    }

    public function show(ProveedorTelefonia $proveedore)
    {
        return view('proveedores.show', compact('proveedore'));
    }

    public function edit(ProveedorTelefonia $proveedore)
    {
        // Decodificar listas para mostrarlas en inputs dinámicos
        $proveedore->celulares_alternos = $proveedore->celulares_alternos 
            ? json_decode($proveedore->celulares_alternos, true) 
            : [];

        $proveedore->correos_alternos = $proveedore->correos_alternos 
            ? json_decode($proveedore->correos_alternos, true) 
            : [];

        return view('proveedores.edit', compact('proveedore'));
    }

    public function update(Request $request, ProveedorTelefonia $proveedore)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'contacto' => 'required|string|max:255',
            'celular' => 'required|string|max:20',
            'correo' => 'required|email|max:255',
        ]);

        $data = $request->all();
        $data['celulares_alternos'] = $request->celulares_alternos 
            ? json_encode(array_filter($request->celulares_alternos)) 
            : null;

        $data['correos_alternos'] = $request->correos_alternos 
            ? json_encode(array_filter($request->correos_alternos)) 
            : null;

        $proveedore->update($data);

        return redirect()->route('proveedores.index')->with('success', 'Proveedor actualizado correctamente.');
    }

    public function destroy(ProveedorTelefonia $proveedore)
    {
        $proveedore->delete();
        return redirect()->route('proveedores.index')->with('success', 'Proveedor eliminado correctamente.');
    }

    
}
