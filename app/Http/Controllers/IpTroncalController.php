<?php

namespace App\Http\Controllers;

use App\Models\IpTroncal;
use App\Models\ProveedorTelefonia;
use Illuminate\Http\Request;

class IpTroncalController extends Controller
{
    // Listar
    public function index()
    {
        $ipTroncales = IpTroncal::with('proveedor')->get();
        return view('ip_troncales.index', compact('ipTroncales'));
    }

    // Mostrar un registro
    public function show(IpTroncal $ipTroncal)
    {
        return view('ip_troncales.show', compact('ipTroncal'));
    }

    // Formulario creación
    public function create()
    {
        $proveedores = ProveedorTelefonia::all();
        return view('ip_troncales.create', compact('proveedores'));
    }

    // Guardar
    public function store(Request $request)
    {
        $request->validate([
            'proveedor_id' => 'required|exists:proveedores_telefonias,id',
            'ip_troncal' => 'required|ip',
            'ip_troncal_secundaria' => 'nullable|ip',
        ]);

        IpTroncal::create($request->all());
        return redirect()->route('ip_troncales.index')->with('success', 'IP troncal creada correctamente.');
    }

    // Formulario edición
    public function edit(IpTroncal $ipTroncal)
    {
        $proveedores = ProveedorTelefonia::all();
        return view('ip_troncales.edit', compact('ipTroncal', 'proveedores'));
    }

    // Actualizar
    public function update(Request $request, IpTroncal $ipTroncal)
    {
        $request->validate([
            'proveedor_id' => 'required|exists:proveedores_telefonias,id',
            'ip_troncal' => 'required|ip',
            'ip_troncal_secundaria' => 'nullable|ip',
        ]);

        $ipTroncal->update($request->all());
        return redirect()->route('ip_troncales.index')->with('success', 'IP troncal actualizada correctamente.');
    }

    // Eliminar
    public function destroy(IpTroncal $ipTroncal)
    {
        $ipTroncal->delete();
        return redirect()->route('ip_troncales.index')->with('success', 'IP troncal eliminada.');
    }
}
