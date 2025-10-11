<?php

namespace App\Http\Controllers;

use App\Models\Vlan;
use App\Models\MigracionOficina;
use Illuminate\Http\Request;

class VlanController extends Controller
{
    public function index()
    {
        $vlans = Vlan::with('oficina')->get();
        return view('vlans.index', compact('vlans'));
    }

    public function create()
    {
        $oficinas = MigracionOficina::all();
        return view('vlans.create', compact('oficinas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'vlan' => 'required|integer',
            'oficina_id' => 'required|exists:migracion_oficinas,id',
            'ip' => 'required|ip',
            'dhcp' => 'required|in:si,no',
        ]);

        Vlan::create($request->all());

        return redirect()->route('vlans.index')->with('success', 'VLAN creada correctamente.');
    }

    public function show(Vlan $vlan)
    {
        return view('vlans.show', compact('vlan'));
    }

    public function edit(Vlan $vlan)
    {
        $oficinas = MigracionOficina::all();
        return view('vlans.edit', compact('vlan', 'oficinas'));
    }

    public function update(Request $request, Vlan $vlan)
    {
        $request->validate([
            'vlan' => 'required|integer',
            'oficina_id' => 'required|exists:migracion_oficinas,id',
            'ip' => 'required|ip',
            'dhcp' => 'required|in:si,no',
        ]);

        $vlan->update($request->all());

        return redirect()->route('vlans.index')->with('success', 'VLAN actualizada correctamente.');
    }

    public function destroy(Vlan $vlan)
    {
        $vlan->delete();
        return redirect()->route('vlans.index')->with('success', 'VLAN eliminada correctamente.');
    }
}
