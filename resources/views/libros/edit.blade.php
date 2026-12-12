<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Libro</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800">
    <div class="max-w-2xl mx-auto p-6">
        <div class="bg-white p-6 rounded-xl shadow-sm space-y-6">
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-bold">Editar Libro</h1>
                <a href="{{ route('libros.index') }}" class="text-sm text-blue-600 hover:underline">
                    ← Volver al listado
                </a>
            </div>

            @if ($errors->any())
                <div class="bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded-lg text-sm">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('libros.update', $libro) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-medium mb-1">Código ISBN</label>
                    <input type="text" name="codigo_isbn" value="{{ old('codigo_isbn', $libro->codigo_isbn) }}" required
                           class="w-full border border-slate-300 rounded-lg px-3 py-2">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Título</label>
                    <input type="text" name="titulo" value="{{ old('titulo', $libro->titulo) }}" required
                           class="w-full border border-slate-300 rounded-lg px-3 py-2">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Autor</label>
                    <input type="text" name="autor" value="{{ old('autor', $libro->autor) }}" required
                           class="w-full border border-slate-300 rounded-lg px-3 py-2">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Categoría</label>
                        <input type="text" name="categoria" value="{{ old('categoria', $libro->categoria) }}" required
                               class="w-full border border-slate-300 rounded-lg px-3 py-2">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Año de publicación</label>
                        <input type="number" name="anio_publicacion" value="{{ old('anio_publicacion', $libro->anio_publicacion) }}"
                               class="w-full border border-slate-300 rounded-lg px-3 py-2">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Estado</label>
                        <select name="estado" class="w-full border border-slate-300 rounded-lg px-3 py-2 bg-white">
                            <option value="activo" {{ old('estado', $libro->estado) == 'activo' ? 'selected' : '' }}>Activo</option>
                            <option value="inactivo" {{ old('estado', $libro->estado) == 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                        </select>
                    </div>
                </div>

                <div class="text-sm text-slate-500 bg-slate-50 p-3 rounded-lg">
                    Existencia actual: <strong>{{ $libro->stock_disponible }}</strong> disponible(s) de
                    <strong>{{ $libro->stock_total }}</strong> total(es). Las entradas y salidas se gestionan desde la pantalla principal.
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <a href="{{ route('libros.index') }}" class="px-4 py-2 rounded-lg bg-slate-200 hover:bg-slate-300">
                        Cancelar
                    </a>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold">
                        Actualizar libro
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
