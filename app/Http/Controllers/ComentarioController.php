<?php

namespace App\Http\Controllers;

use App\Models\Comentario;
use App\Models\Trabajo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ComentarioController extends Controller
{
    public function store(Request $request, Trabajo $trabajo)
    {
        $data = $request->validate([
            'comentario' => 'required|string|max:2000',
            'valoracion' => 'nullable|integer|min:1|max:5',
        ]);

        $data['user_id'] = Auth::id();
        $data['trabajo_id'] = $trabajo->id;

        Comentario::create($data);

        return back()->with('success', 'Comentario agregado.');
    }
}
