<?php

namespace App\Exports;

use App\Models\Audifono;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AudifonosExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        // Trae todos los audífonos con relaciones necesarias
        return Audifono::with(['marca', 'estado', 'oficina'])->get()->map(function($a) {
            return [
                'Código' => $a->codigo,
                'Modelo' => $a->marca?->modelo ?? 'Sin modelo',
                'Marca' => $a->marca?->nombre ?? 'Sin marca',
                'Oficina' => $a->oficina?->nombre ?? 'Sin oficina',
                'Piso' => $a->oficina?->piso ?? 'N/A',
                'Estado' => $a->estado?->nombre ?? 'Sin estado',
            ];
        });
    }

    public function headings(): array
    {
        return ['Código', 'Modelo', 'Marca', 'Oficina', 'Piso', 'Estado'];
    }
}
