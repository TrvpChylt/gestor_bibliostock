<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Libro</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800">
    <div class="max-w-2xl mx-auto p-6">
        <div class="bg-white p-6 rounded-xl shadow-sm space-y-6">
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-bold">Registrar Nuevo Libro</h1>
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

            <form action="{{ route('libros.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium mb-1">Código ISBN</label>
                    <input type="text" name="codigo_isbn" value="{{ old('codigo_isbn') }}" required
                           class="w-full border border-slate-300 rounded-lg px-3 py-2">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Título</label>
                    <input type="text" name="titulo" value="{{ old('titulo') }}" required
                           class="w-full border border-slate-300 rounded-lg px-3 py-2">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Autor</label>
                    <input type="text" name="autor" value="{{ old('autor') }}" required
                           class="w-full border border-slate-300 rounded-lg px-3 py-2">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Categoría</label>
                        <input type="text" name="categoria" value="{{ old('categoria') }}" required
                               class="w-full border border-slate-300 rounded-lg px-3 py-2">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Año de publicación</label>
                        <input type="number" name="anio_publicacion" value="{{ old('anio_publicacion') }}"
                               class="w-full border border-slate-300 rounded-lg px-3 py-2">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Stock inicial</label>
                    <input type="number" name="stock_inicial" min="0" value="{{ old('stock_inicial', 0) }}" required
                           class="w-full border border-slate-300 rounded-lg px-3 py-2">
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <a href="{{ route('libros.index') }}" class="px-4 py-2 rounded-lg bg-slate-200 hover:bg-slate-300">
                        Cancelar
                    </a>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold">
                        Guardar libro
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
