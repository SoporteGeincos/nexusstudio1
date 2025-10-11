<?php

namespace App\Http\Controllers;

use App\Models\ProveedorInternet;
use Illuminate\Http\Request;

class ProveedorInternetController extends Controller
{
    public function index()
    {
        $proveedores = ProveedorInternet::latest()->get();
        return view('proveedores_internets.index', compact('proveedores'));
    }

    public function create()
    {
        return view('proveedores_internets.create');
    }

    public function store(Request $request)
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

        ProveedorInternet::create($data);

        return redirect()->route('proveedores_internets.index')->with('success', 'Proveedor creado correctamente.');
    }

    public function show(ProveedorInternet $proveedorInternet)
    {
        // Decodificar listas para mostrar
        $proveedorInternet->celulares_alternos = $proveedorInternet->celulares_alternos
            ? json_decode($proveedorInternet->celulares_alternos, true)
            : [];

        $proveedorInternet->correos_alternos = $proveedorInternet->correos_alternos
            ? json_decode($proveedorInternet->correos_alternos, true)
            : [];

        return view('proveedores_internets.show', compact('proveedorInternet'));
    }

    public function edit(ProveedorInternet $proveedorInternet)
    {
        // Decodificar listas para inputs dinámicos
        $proveedorInternet->celulares_alternos = $proveedorInternet->celulares_alternos
            ? json_decode($proveedorInternet->celulares_alternos, true)
            : [];

        $proveedorInternet->correos_alternos = $proveedorInternet->correos_alternos
            ? json_decode($proveedorInternet->correos_alternos, true)
            : [];

        return view('proveedores_internets.edit', compact('proveedorInternet'));
    }

    public function update(Request $request, ProveedorInternet $proveedorInternet)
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

        $proveedorInternet->update($data);

        return redirect()->route('proveedores_internets.index')->with('success', 'Proveedor actualizado correctamente.');
    }

    public function destroy(ProveedorInternet $proveedorInternet)
    {
        $proveedorInternet->delete();
        return redirect()->route('proveedores_internets.index')->with('success', 'Proveedor eliminado correctamente.');
    }
}
