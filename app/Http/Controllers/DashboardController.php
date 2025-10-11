<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Audifono;
use App\Models\AudifonoMarca;
use App\Models\AudifonoEstado;
use App\Models\IpTroncal;
use App\Models\Manual;
use App\Models\MigracionOficina;
use App\Models\ProveedorInternet;
use App\Models\PrefijoOperador;

class DashboardController extends Controller
{
    public function index()
    {
        // DEBUG: imprime algo en el navegador
        // return 'Controlador funciona';

        return view('dashboard', [
            'totalAudifonos' => Audifono::count(),
            'totalMarcas' => AudifonoMarca::count(),
            'totalEstados' => AudifonoEstado::count(),
            'totalIpTroncales' => IpTroncal::count(),
            'totalManuales' => Manual::count(),
            'totalMigraciones' => MigracionOficina::count(),
            'totalPrefijos' => PrefijoOperador::count(),
            'totalProveedores' => ProveedorInternet::count(),
        ]);
    }
}
