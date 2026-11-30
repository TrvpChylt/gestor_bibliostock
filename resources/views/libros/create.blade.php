@extends('layouts.app')

@section('title', 'Nuevo libro — Gestor de Biblioteca')

@section('content')
    <div class="max-w-xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('libros.index') }}" class="text-sm text-slate-500 hover:text-slate-800">
                ← Volver al catálogo
            </a>
            <h1 class="text-2xl font-bold text-slate-900 mt-2">Registrar nuevo libro</h1>
            <p class="text-sm text-slate-500">Completa los datos básicos del ejemplar.</p>
        </div>

        <div class="bg-white rounded-xl border border-stone-200 shadow-sm p-6">
            <form action="{{ route('libros.store') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="titulo" class="block text-sm font-medium text-slate-700 mb-1">Título Del Libro</label>
                    <input 
                        type="text"
                        id="titulo"
                        name="titulo"
                        value="{{ old('titulo', $libro->titulo ?? '') }}"
                        required
                        class="w-full rounded-lg border border-stone-300 px-3.5 py-2 text-sm text-slate-900 focus:border-slate-800 focus:outline-none">
                        @error('titulo')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                </div>

                <div>
                    <label for="autor" class="block text-sm font-medium text-slate-700 mb-1">Autor</label>
                    <input type="text"
                        id="autor"
                        name="autor"
                        value="{{ old('autor', $libro->autor ?? '') }}"
                        required
                        class="w-full rounded-lg border px-3.5 py-2 text-sm text-slate-900 focus:outline-none @error('autor') border-rose-400 bg-rose-50/40 focus:border-rose-500 @else border-stone-300 focus:border-slate-800 @enderror">
                    @error('autor')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="categoria" class="block text-sm font-medium text-slate-700 mb-1">Categoría</label>
                    <select id="categoria"
                            name="categoria"
                            required
                            class="w-full rounded-lg border px-3.5 py-2 text-sm text-slate-900 bg-white focus:outline-none @error('categoria') border-rose-400 bg-rose-50/40 focus:border-rose-500 @else border-stone-300 focus:border-slate-800 @enderror">
                        <option value="">Selecciona una categoría</option>
                        @foreach (\App\Models\Libro::CATEGORIAS as $categoria)
                            <option value="{{ $categoria }}" {{ old('categoria', $libro->categoria ?? '') === $categoria ? 'selected' : '' }}>
                                {{ $categoria }}
                            </option>
                        @endforeach
                    </select>
                    @error('categoria')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="anio_publicacion" class="block text-sm font-medium text-slate-700 mb-1">Año de publicación</label>
                    <input type="number"
                        id="anio_publicacion"
                        name="anio_publicacion"
                        value="{{ old('anio_publicacion', $libro->anio_publicacion ?? '') }}"
                        min="1000"
                        max="{{ now()->year }}"
                        required
                        class="w-full rounded-lg border px-3.5 py-2 text-sm text-slate-900 focus:outline-none @error('anio_publicacion') border-rose-400 bg-rose-50/40 focus:border-rose-500 @else border-stone-300 focus:border-slate-800 @enderror">
                    @error('anio_publicacion')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="stock" class="block text-sm font-medium text-slate-700 mb-1">Stock inicial</label>
                    <input type="number"
                           id="stock"
                           name="stock"
                           value="{{ old('stock', $libro->stock ?? 0) }}"
                           min="0"
                           required
                           class="w-full rounded-lg border border-stone-300 px-3.5 py-2 text-sm text-slate-900 focus:border-slate-800 focus:outline-none">
                        @error('stock')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                </div>

                <div class="pt-2 flex items-center justify-end gap-3">
                    <a href="{{ route('libros.index') }}"
                       class="rounded-lg border border-stone-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-stone-50 transition">
                        Cancelar
                    </a>
                    <button type="submit"
                            class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800 transition">
                        Guardar libro
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection