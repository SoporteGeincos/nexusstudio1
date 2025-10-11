<?php

namespace App\Http\Controllers;

use App\Models\PrefijoOperador;
use App\Models\ProveedorTelefonia;
use Illuminate\Http\Request;

class PrefijoOperadorController extends Controller
{
    public function index()
    {
        $prefijos = PrefijoOperador::with('operador')->get();
        return view('prefijos_operadores.index', compact('prefijos'));
    }

    public function create()
    {
        $operadores = ProveedorTelefonia::all();
        return view('prefijos_operadores.create', compact('operadores'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'operador_id' => 'required|exists:proveedores_telefonias,id',
            'prefijo' => 'required|string|max:11',
            'ejemplo' => 'nullable|string|max:11',
        ]);


        PrefijoOperador::create($request->all());
        return redirect()->route('prefijos_operadores.index')->with('success', 'Prefijo creado correctamente.');
    }

    public function edit(PrefijoOperador $prefijos_operador)
    {
        $operadores = ProveedorTelefonia::all();
        return view('prefijos_operadores.edit', compact('prefijos_operador', 'operadores'));
    }

    public function update(Request $request, PrefijoOperador $prefijos_operador)
    {
        $request->validate([
            'operador_id' => 'required|exists:proveedores_telefonias,id',
            'prefijo' => 'required|string|max:11',
            'ejemplo' => 'nullable|string|max:11',
        ]);


        $prefijos_operador->update($request->all());
        return redirect()->route('prefijos_operadores.index')->with('success', 'Prefijo actualizado correctamente.');
    }

    public function destroy(PrefijoOperador $prefijos_operador)
    {
        $prefijos_operador->delete();
        return redirect()->route('prefijos_operadores.index')->with('success', 'Prefijo eliminado correctamente.');
    }

    public function show(PrefijoOperador $prefijos_operador)
{
    return view('prefijos_operadores.show', compact('prefijos_operador'));
}

}
