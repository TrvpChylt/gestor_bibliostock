<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LibroController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');

        $libros = Libro::query()
            ->when($buscar, function ($query, $buscar) {
                $query->where('titulo', 'ilike', "%{$buscar}%")
                      ->orWhere('autor', 'ilike', "%{$buscar}%");
            })
            ->orderBy('titulo')
            ->get();

        return view('libros.index', compact('libros', 'buscar'));
    }

    public function create()
    {
        return view('libros.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'titulo' => ['required', 'string', 'max:255'],
            'autor' => ['required', 'string', 'max:255'],
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        Libro::create($datos);

        return redirect()
            ->route('libros.index')
            ->with('status', 'Libro agregado correctamente.');
    }

    public function destroy(Libro $libro): RedirectResponse
    {
        $libro->delete();

        return redirect()
            ->route('libros.index')
            ->with('status', 'Libro eliminado correctamente.');
    }
}