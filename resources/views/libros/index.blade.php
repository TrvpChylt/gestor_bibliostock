@extends('layouts.app')

@section('title', 'Catálogo de libros — Gestor de Biblioteca')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Catálogo de libros</h1>
            <p class="text-sm text-slate-500 mt-0.5">
                Total registrados: <span class="font-semibold text-slate-700">{{ $libros->count() }}</span>
            </p>
        </div>

        <a href="{{ route('libros.create') }}"
           class="inline-flex items-center justify-center rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800 transition">
            + Agregar libro
        </a>
    </div>

    @if ($libros->isEmpty())
        <div class="bg-white rounded-xl border border-stone-200 shadow-sm p-10 text-center">
            <p class="text-slate-600 font-medium">Aún no hay libros registrados en la biblioteca.</p>
            <p class="text-sm text-slate-400 mt-1">Comienza agregando el primer ejemplar al catálogo.</p>
            <a href="{{ route('libros.create') }}"
               class="mt-4 inline-flex items-center rounded-lg bg-amber-500 px-4 py-2 text-sm font-semibold text-slate-950 hover:bg-amber-400 transition">
                Crear primer libro
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($libros as $libro)
                <article class="bg-white rounded-xl border border-stone-200 shadow-xl overflow-hidden flex flex-col justify-between hover:shadow-md transition">
                    <div class="relative h-44 bg-gradient-to-br from-slate-800 via-slate-900 to-stone-900 text-stone-100 flex">
                        
                        <div class="w-4 bg-amber-500/90 border-r border-amber-300/30 shrink-0"></div>

                        {{-- Portada --}}
                        <div class="flex-1 p-5 flex flex-col justify-between">
                            <div class="flex items-center justify-between gap-2">
                                <span class="inline-flex items-center rounded-md bg-white/10 px-2.5 py-0.5 text-[11px] font-medium text-amber-300">
                                    {{ $libro->categoria }}
                                </span>
                            </div>

                            <div>
                                <p class="text-[11px] uppercase tracking-widest text-stone-400 mb-1">Ejemplar</p>
                                <h2 class="text-base font-bold leading-snug line-clamp-2 text-white">
                                    {{ $libro->titulo }}
                                </h2>
                            </div>
                        </div>
                    </div>

                    {{-- Parte inferior: información del libro y acciones --}}
                    <div class="p-4 flex-1 flex flex-col justify-between bg-white">
                        <div class="space-y-2 text-sm">
                            <div>
                                <span class="text-xs uppercase tracking-wider text-slate-400 block">Título</span>
                                <p class="font-semibold text-slate-900">{{ $libro->titulo }}</p>
                            </div>

                            <div>
                                <span class="text-xs uppercase tracking-wider text-slate-400 block">Autor</span>
                                <p class="text-slate-700">{{ $libro->autor }}</p>
                            </div>

                            <div class="flex items-center justify-between pt-1 text-xs text-slate-500">
                                <span>Categoría: <strong class="text-slate-700">{{ $libro->categoria }}</strong></span>
                                <span>Año: <strong class="text-slate-700">{{ $libro->anio_publicacion }}</strong></span>
                            </div>

                            <div class="pt-1">
                                @if ($libro->stock > 0)
                                    <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700 border border-emerald-200">
                                        {{ $libro->stock }} en stock
                                    </span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-medium text-amber-800 border border-amber-200">
                                        Sin stock
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-end gap-2">
                            @if (auth()->check() && auth()->user()->isAdmin())
                                <a href="{{ route('libros.edit', $libro) }}"
                                class="rounded-md border border-stone-300 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-stone-100 transition">
                                    Editar
                                </a>

                                <form action="{{ route('libros.destroy', $libro) }}"
                                    method="POST"
                                    class="inline"
                                    onsubmit="return confirm('¿Eliminar este libro?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="rounded-md border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-medium text-rose-700 hover:bg-rose-100 transition">
                                        Eliminar
                                    </button>
                                </form>
                            @else
                                @if ((int) session('comprado_libro_id') === $libro->id)
                                    <button type="button"
                                            disabled
                                            class="rounded-md bg-emerald-600 px-3.5 py-1.5 text-xs font-semibold text-white cursor-default">
                                        Comprado
                                    </button>
                                @elseif ($libro->stock > 0)
                                    <form action="{{ route('libros.comprar', $libro) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit"
                                                class="rounded-md bg-amber-500 px-3.5 py-1.5 text-xs font-semibold text-slate-950 hover:bg-amber-400 transition">
                                            Disponible
                                        </button>
                                    </form>
                                @endif
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
@endsection