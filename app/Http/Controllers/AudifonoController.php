<?php

namespace App\Http\Controllers;

use App\Models\Audifono;
use App\Models\AudifonoMarca;
use App\Models\AudifonoEstado;
use App\Models\MigracionOficina;
use Illuminate\Http\Request;
use App\Exports\AudifonosExport;
use Maatwebsite\Excel\Facades\Excel;


class AudifonoController extends Controller
{
    // Listar audífonos
    public function index()
    {
        $audifonos = Audifono::with(['marca', 'estado', 'oficina'])
            ->orderBy('oficina_id') // ordenar por FK
            ->orderBy('codigo')
            ->get();

        return view('audifonos.index', compact('audifonos'));
    }

    // Formulario de creación
    public function create()
    {
        $marcas = AudifonoMarca::all();
        $estados = AudifonoEstado::all();
        $oficinas = MigracionOficina::all(); // traemos las oficinas para el select

        return view('audifonos.create', compact('marcas', 'estados', 'oficinas'));
    }

    // Guardar nuevo audífono
    public function store(Request $request)
    {
        $request->validate([
            'codigo' => 'required|string|unique:audifonos,codigo',
            'oficina_id' => 'required|exists:migracion_oficinas,id',
            'audifono_marca_id' => 'required|exists:audifono_marca,id',
            'audifono_estado_id' => 'required|exists:audifono_estado,id',
        ]);

        Audifono::create($request->only([
            'codigo', 
            'oficina_id', 
            'audifono_marca_id', 
            'audifono_estado_id'
        ]));

        return redirect()->route('audifonos.index')
                         ->with('success', 'Audífono creado correctamente.');
    }

    // Formulario de edición
    public function edit(Audifono $audifono)
    {
        $marcas = AudifonoMarca::all();
        $estados = AudifonoEstado::all();
        $oficinas = MigracionOficina::all();

        return view('audifonos.edit', compact('audifono', 'marcas', 'estados', 'oficinas'));
    }

    // Actualizar audífono
    public function update(Request $request, Audifono $audifono)
    {
        $request->validate([
            'codigo' => "required|string|unique:audifonos,codigo,{$audifono->id}",
            'oficina_id' => 'required|exists:migracion_oficinas,id',
            'audifono_marca_id' => 'required|exists:audifono_marca,id',
            'audifono_estado_id' => 'required|exists:audifono_estado,id',
        ]);

        $audifono->update($request->only([
            'codigo', 
            'oficina_id', 
            'audifono_marca_id', 
            'audifono_estado_id'
        ]));

        return redirect()->route('audifonos.index')
                         ->with('success', 'Audífono actualizado correctamente.');
    }

    // Eliminar audífono
    public function destroy(Audifono $audifono)
    {
        $audifono->delete();

        return redirect()->route('audifonos.index')
                         ->with('success', 'Audífono eliminado correctamente.');
    }


    

public function export()
{
    return Excel::download(new AudifonosExport, 'audifonos.xlsx');
}

}
