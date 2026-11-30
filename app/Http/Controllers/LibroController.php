<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLibroRequest;
use App\Http\Requests\UpdateLibroRequest;
use App\Models\Libro;

class LibroController extends Controller
{
    public function index()
    {
        $libros = Libro::latest()->paginate(10);

        return view('libros.index', compact('libros'));
    }

    // Crear un nuevo libro
    public function create()
    {
        return view('libros.create');
    }

    // Guardar un nuevo libro
    public function store(StoreLibroRequest $request)
    {
        Libro::create($request->validated());

        return redirect()
            ->route('libros.index')
            ->with('success', 'Libro creado correctamente.');
    }

    // Editar un libro existente
    public function edit(Libro $libro)
    {
        return view('libros.edit', compact('libro'));
    }

    // Actualizar un libro existente
    public function update(UpdateLibroRequest $request, Libro $libro)
    {
        $libro->update($request->validated());

        return redirect()
            ->route('libros.index')
            ->with('success', 'Libro actualizado correctamente.');
    }

    // Eliminar un libro existente
    public function destroy(Libro $libro)
    {
        $libro->delete();

        return redirect()
            ->route('libros.index')
            ->with('success', 'Libro eliminado correctamente.');
    }
}