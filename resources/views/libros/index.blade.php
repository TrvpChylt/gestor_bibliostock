<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Control de Biblioteca - Existencias y Movimientos</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800">
    <div class="max-w-7xl mx-auto p-6 space-y-8">

        <!-- Encabezado -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 bg-white p-6 rounded-xl shadow-sm">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Control de Biblioteca</h1>
                <p class="text-sm text-slate-500">Gestión de existencia, entradas y salidas de libros</p>
            </div>
            <a href="{{ route('libros.create') }}"
               class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg text-center">
                + Registrar libro
            </a>
        </div>

        <!-- Mensajes de éxito o error -->
        @if (session('success'))
            <div class="bg-emerald-100 border border-emerald-300 text-emerald-800 px-4 py-3 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded-lg">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded-lg">
                <p class="font-semibold mb-1">Revisa los siguientes datos:</p>
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Buscador -->
        <form action="{{ route('libros.index') }}" method="GET" class="flex gap-2">
            <input type="text" name="buscar" value="{{ $buscar ?? '' }}"
                   placeholder="Buscar por título, autor o ISBN..."
                   class="w-full md:w-96 bg-white border border-slate-300 rounded-lg px-4 py-2">
            <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white px-4 py-2 rounded-lg">
                Buscar
            </button>
            @if (!empty($buscar))
                <a href="{{ route('libros.index') }}" class="bg-slate-200 hover:bg-slate-300 px-4 py-2 rounded-lg">
                    Limpiar
                </a>
            @endif
        </form>

        <!-- Existencia de libros -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200">
                <h2 class="text-lg font-bold">Existencia de Libros</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 text-slate-600 text-sm border-b">
                            <th class="py-3 px-4">ISBN</th>
                            <th class="py-3 px-4">Título</th>
                            <th class="py-3 px-4">Autor</th>
                            <th class="py-3 px-4">Categoría</th>
                            <th class="py-3 px-4">Disponible</th>
                            <th class="py-3 px-4">Total</th>
                            <th class="py-3 px-4">Estado</th>
                            <th class="py-3 px-4">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 text-sm">
                        @forelse ($libros as $libro)
                            <tr>
                                <td class="py-3 px-4 font-mono">{{ $libro->codigo_isbn }}</td>
                                <td class="py-3 px-4 font-semibold">{{ $libro->titulo }}</td>
                                <td class="py-3 px-4">{{ $libro->autor }}</td>
                                <td class="py-3 px-4">{{ $libro->categoria }}</td>
                                <td class="py-3 px-4">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $libro->stock_disponible > 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                        {{ $libro->stock_disponible }}
                                    </span>
                                </td>
                                <td class="py-3 px-4">{{ $libro->stock_total }}</td>
                                <td class="py-3 px-4 capitalize">{{ $libro->estado }}</td>
                                <td class="py-3 px-4 flex items-center gap-2">
                                    <a href="{{ route('libros.edit', $libro) }}"
                                       class="bg-amber-500 hover:bg-amber-600 text-white px-3 py-1 rounded text-xs font-medium">
                                        Editar
                                    </a>
                                    <form action="{{ route('libros.destroy', $libro) }}" method="POST"
                                          onsubmit="return confirm('¿Deseas eliminar este libro?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-xs font-medium">
                                            Eliminar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-6 px-4 text-center text-slate-500">
                                    No hay libros registrados todavía.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Registrar Entrada o Salida -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h2 class="text-lg font-bold mb-4">Registrar Entrada o Salida de Libros</h2>
            <form action="{{ route('libros.movimientos.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-6 gap-4">
                @csrf

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-1">Libro</label>
                    <select name="libro_id" required class="w-full border border-slate-300 rounded-lg px-3 py-2 bg-white">
                        <option value="">Selecciona un libro...</option>
                        @foreach ($libros as $item)
                            <option value="{{ $item->id }}" {{ old('libro_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->titulo }} (Disp: {{ $item->stock_disponible }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Tipo</label>
                    <select name="tipo" required class="w-full border border-slate-300 rounded-lg px-3 py-2 bg-white">
                        <option value="entrada" {{ old('tipo') == 'entrada' ? 'selected' : '' }}>Entrada (+)</option>
                        <option value="salida" {{ old('tipo') == 'salida' ? 'selected' : '' }}>Salida (-)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Motivo</label>
                    <select name="motivo" required class="w-full border border-slate-300 rounded-lg px-3 py-2 bg-white">
                        <option value="adquisicion" {{ old('motivo') == 'adquisicion' ? 'selected' : '' }}>Adquisición</option>
                        <option value="devolucion" {{ old('motivo') == 'devolucion' ? 'selected' : '' }}>Devolución</option>
                        <option value="prestamo" {{ old('motivo') == 'prestamo' ? 'selected' : '' }}>Préstamo</option>
                        <option value="baja" {{ old('motivo') == 'baja' ? 'selected' : '' }}>Baja</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Cantidad</label>
                    <input type="number" name="cantidad" min="1" value="{{ old('cantidad', 1) }}" required
                           class="w-full border border-slate-300 rounded-lg px-3 py-2">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Responsable / Lector</label>
                    <input type="text" name="responsable" value="{{ old('responsable') }}"
                           placeholder="Opcional"
                           class="w-full border border-slate-300 rounded-lg px-3 py-2">
                </div>

                <div class="md:col-span-4">
                    <label class="block text-sm font-medium mb-1">Observación</label>
                    <input type="text" name="observacion" value="{{ old('observacion') }}"
                           placeholder="Detalle del préstamo, compra, devolución o baja..."
                           class="w-full border border-slate-300 rounded-lg px-3 py-2">
                </div>

                <div class="md:col-span-2 flex items-end">
                    <button type="submit"
                            class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2 px-4 rounded-lg">
                        Guardar movimiento
                    </button>
                </div>
            </form>
        </div>

        <!-- Historial de movimientos -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200">
                <h2 class="text-lg font-bold">Historial Reciente de Entradas y Salidas</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 text-slate-600 text-sm border-b">
                            <th class="py-3 px-4">Fecha</th>
                            <th class="py-3 px-4">Libro</th>
                            <th class="py-3 px-4">Tipo</th>
                            <th class="py-3 px-4">Motivo</th>
                            <th class="py-3 px-4">Cantidad</th>
                            <th class="py-3 px-4">Responsable</th>
                            <th class="py-3 px-4">Observación</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 text-sm">
                        @forelse ($movimientos as $mov)
                            <tr>
                                <td class="py-3 px-4 text-slate-500">{{ $mov->created_at?->format('d/m/Y H:i') }}</td>
                                <td class="py-3 px-4 font-medium">{{ $mov->libro->titulo ?? 'Libro' }}</td>
                                <td class="py-3 px-4">
                                    <span class="px-2 py-0.5 rounded text-xs font-semibold uppercase {{ $mov->tipo === 'entrada' ? 'bg-blue-100 text-blue-800' : 'bg-orange-100 text-orange-800' }}">
                                        {{ $mov->tipo }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 capitalize">{{ $mov->motivo }}</td>
                                <td class="py-3 px-4 font-bold">{{ $mov->cantidad }}</td>
                                <td class="py-3 px-4">{{ $mov->responsable ?? '-' }}</td>
                                <td class="py-3 px-4">{{ $mov->observacion ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-6 px-4 text-center text-slate-500">
                                    Aún no hay movimientos registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</body>
</html>
