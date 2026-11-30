<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLibroRequest;
use App\Http\Requests\UpdateLibroRequest;
use App\Models\Libro;
use Illuminate\Support\Facades\DB;

class LibroController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user && $user->isAdmin()) {
            $libros = Libro::latest()->paginate(10);
        } else {
            // El comprador solo ve libros con stock disponible
            $libros = Libro::where('stock', '>', 0)->latest()->paginate(10);
        }

        return view('libros.index', compact('libros'));
    }

    public function create()
    {
        return view('libros.create');
    }

    public function store(StoreLibroRequest $request)
    {
        Libro::create($request->validated());

        return redirect()
            ->route('libros.index')
            ->with('success', 'Libro creado correctamente.');
    }

    public function edit(Libro $libro)
    {
        return view('libros.edit', compact('libro'));
    }

    public function update(UpdateLibroRequest $request, Libro $libro)
    {
        $libro->update($request->validated());

        return redirect()
            ->route('libros.index')
            ->with('success', 'Libro actualizado correctamente.');
    }

    public function destroy(Libro $libro)
    {
        $libro->delete();

        return redirect()
            ->route('libros.index')
            ->with('success', 'Libro eliminado correctamente.');
    }

    public function comprar(Libro $libro)
    {
        $comprado = false;

        DB::transaction(function () use ($libro, &$comprado) {
            $item = Libro::whereKey($libro->id)->lockForUpdate()->first();

            if ($item && $item->stock > 0) {
                $item->decrement('stock');
                $comprado = true;
            }
        });

        if (! $comprado) {
            return redirect()
                ->route('libros.index')
                ->with('error', 'Este libro ya no tiene stock disponible.');
        }

        return redirect()
            ->route('libros.index')
            ->with('comprado_libro_id', $libro->id)
            ->with('success', 'Libro comprado correctamente.');
    }
}