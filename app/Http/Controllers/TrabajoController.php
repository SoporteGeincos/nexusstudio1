<?php

namespace App\Http\Controllers;

use App\Models\Trabajo;
use Illuminate\Http\Request;

class TrabajoController extends Controller
{
    /**
     * Display a listing of the trabajos.
     */
    public function index()
    {
        $trabajos = Trabajo::latest()->get();
        return view('galeria.page', compact('trabajos'));
    }

    /**
     * Show marketplace page where students can create/list trabajos.
     */
    public function create()
    {
        // If accessed as marketplace listing, use listing logic
        if (request()->is('trabajos/market')) {
            $query = Trabajo::query();

        // filtros
        if ($categoria = request('categoria')) {
            $query->where('categoria_id', $categoria);
        }

        if ($min = request('min_price')) {
            $query->where('precio', '>=', (float) $min);
        }

        if ($max = request('max_price')) {
            $query->where('precio', '<=', (float) $max);
        }

        // sorting
        $sort = request('sort', 'latest');
        if ($sort === 'price_asc') {
            $query->orderBy('precio', 'asc');
        } elseif ($sort === 'price_desc') {
            $query->orderBy('precio', 'desc');
        } elseif ($sort === 'popular') {
            // order by average rating (join)
            $query->withAvg('comentarios', 'valoracion')->orderByDesc('comentarios_avg_valoracion');
        } else {
            $query->latest();
        }

            $trabajos = $query->paginate(12)->withQueryString();
            $categorias = \App\Models\Categoria::orderBy('nombre')->get();
            return view('trabajos.market', compact('trabajos', 'categorias'));
        }

        // Otherwise render the dedicated create page
        $categorias = \App\Models\Categoria::orderBy('nombre')->get();
        return view('trabajos.create', compact('categorias'));
    }

    /**
     * Show detalle de un trabajo
     */
    public function show(Trabajo $trabajo)
    {
        $trabajo->load(['comentarios.user']);
        return view('trabajos.show', compact('trabajo'));
    }

    /**
     * Store a newly created trabajo (optional helper).
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'imagen' => 'nullable|image|max:2048',
            // permitir archivos ofimáticos y pdfs (max 10MB)
            'archivo' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,zip,rar,txt|max:10240',
            'precio' => 'nullable|numeric|min:0',
            'disponible' => 'nullable|boolean',
        ]);

        if ($request->hasFile('imagen')) {
            $path = $request->file('imagen')->store('trabajos', 'public');
            $data['imagen_path'] = $path;
        }

        if ($request->hasFile('archivo')) {
            $filePath = $request->file('archivo')->store('trabajos/archivos', 'public');
            $data['archivo_path'] = $filePath;
        }

        Trabajo::create([
            'titulo' => $data['titulo'],
            'descripcion' => $data['descripcion'] ?? null,
            'imagen_path' => $data['imagen_path'] ?? null,
            'precio' => $data['precio'] ?? null,
            'disponible' => $data['disponible'] ?? true,
            'archivo_path' => $data['archivo_path'] ?? null,
        ]);

        return back()->with('success', 'Trabajo creado.');
    }

    /**
     * Simple purchase simulation: mark trabajo as not disponible.
     */
    public function comprar(Request $request, Trabajo $trabajo)
    {
        if (! $trabajo->disponible) {
            return back()->with('error', 'Trabajo no disponible.');
        }

        $trabajo->update(['disponible' => false]);

        return back()->with('success', 'Compra simulada. ¡Gracias!');
    }
}
