<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use App\Models\MovimientoLibro;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class LibroController extends Controller
{
    public function __construct(private AuditService $audit)
    {
    }

    public function index(Request $request)
    {
        $buscar = $request->input('buscar');

        $libros = Libro::when($buscar, function ($query, $buscar) {
                $query->where('titulo', 'ilike', "%{$buscar}%")
                      ->orWhere('autor', 'ilike', "%{$buscar}%")
                      ->orWhere('codigo_isbn', 'ilike', "%{$buscar}%");
            })
            ->orderBy('titulo')
            ->get();

        $movimientos = MovimientoLibro::with(['libro', 'usuario'])
            ->latest()
            ->take(15)
            ->get();

        $this->audit->logRead('libros', 'Consulta del catálogo, existencias e historial de movimientos', [
            'buscar' => $buscar,
        ], $request);

        return view('libros.index', compact('libros', 'movimientos', 'buscar'));
    }

    public function create()
    {
        return view('libros.create');
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'codigo_isbn'      => ['required', 'string', 'max:30', 'unique:libros,codigo_isbn'],
            'titulo'           => ['required', 'string', 'max:200'],
            'autor'            => ['required', 'string', 'max:150'],
            'categoria'        => ['required', 'string', 'max:80'],
            'anio_publicacion' => ['nullable', 'integer', 'min:1000', 'max:' . date('Y')],
            'stock_inicial'    => ['required', 'integer', 'min:0'],
        ]);

        $libroCreado = null;

        DB::transaction(function () use ($datos, &$libroCreado) {
            $libro = Libro::create([
                'codigo_isbn'      => $datos['codigo_isbn'],
                'titulo'           => $datos['titulo'],
                'autor'            => $datos['autor'],
                'categoria'        => $datos['categoria'],
                'anio_publicacion' => $datos['anio_publicacion'] ?? null,
                'stock_total'      => $datos['stock_inicial'],
                'stock_disponible' => $datos['stock_inicial'],
                'estado'           => 'activo',
            ]);

            if ($datos['stock_inicial'] > 0) {
                MovimientoLibro::create([
                    'libro_id'    => $libro->id,
                    'user_id'     => Auth::id(),
                    'tipo'        => 'entrada',
                    'motivo'      => 'adquisicion',
                    'cantidad'    => $datos['stock_inicial'],
                    'responsable' => Auth::user()->name ?? 'Bibliotecólogo',
                    'observacion' => 'Stock inicial al registrar el libro',
                ]);
            }

            $libroCreado = $libro;
        });

        $this->audit->log('CREATE', 'libros', 'Registro de nuevo libro y existencia inicial', [
            'libro_id'      => $libroCreado?->id,
            'codigo_isbn'   => $datos['codigo_isbn'],
            'titulo'        => $datos['titulo'],
            'stock_inicial' => $datos['stock_inicial'],
        ], $request);

        return redirect()->route('libros.index')
            ->with('success', 'Libro registrado y existencia inicial guardada.');
    }

    public function edit(Libro $libro)
    {
        return view('libros.edit', compact('libro'));
    }

    public function update(Request $request, Libro $libro)
    {
        $datos = $request->validate([
            'codigo_isbn'      => ['required', 'string', 'max:30', 'unique:libros,codigo_isbn,' . $libro->id],
            'titulo'           => ['required', 'string', 'max:200'],
            'autor'            => ['required', 'string', 'max:150'],
            'categoria'        => ['required', 'string', 'max:80'],
            'anio_publicacion' => ['nullable', 'integer', 'min:1000', 'max:' . date('Y')],
            'estado'           => ['required', 'in:activo,inactivo'],
        ]);

        $libro->update($datos);

        $this->audit->log('UPDATE', 'libros', 'Actualización de datos o estado del libro', [
            'libro_id' => $libro->id,
            'titulo'   => $libro->titulo,
            'estado'   => $libro->estado,
        ], $request);

        return redirect()->route('libros.index')
            ->with('success', 'Datos del libro actualizados.');
    }

    public function destroy(Request $request, Libro $libro)
    {
        try {
            $libroId = $libro->id;
            $titulo = $libro->titulo;
            $codigoIsbn = $libro->codigo_isbn;

            $libro->delete();

            $this->audit->log('DELETE', 'libros', 'Eliminación de libro', [
                'libro_id'    => $libroId,
                'codigo_isbn' => $codigoIsbn,
                'titulo'      => $titulo,
            ], $request);

            return redirect()->route('libros.index')
                ->with('success', 'Libro eliminado correctamente.');
        } catch (\Throwable $e) {
            return redirect()->route('libros.index')
                ->with('error', 'No se puede eliminar el libro porque tiene movimientos registrados. Puedes marcarlo como inactivo.');
        }
    }

    public function registrarMovimiento(Request $request)
    {
        $datos = $request->validate([
            'libro_id'    => ['required', 'exists:libros,id'],
            'tipo'        => ['required', 'in:entrada,salida'],
            'motivo'      => ['required', 'in:adquisicion,devolucion,prestamo,baja'],
            'cantidad'    => ['required', 'integer', 'min:1'],
            'responsable' => ['nullable', 'string', 'max:150'],
            'observacion' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            DB::transaction(function () use ($datos) {
                $libro = Libro::lockForUpdate()->findOrFail($datos['libro_id']);
                $cantidad = (int) $datos['cantidad'];

                if ($datos['tipo'] === 'entrada') {
                    $libro->stock_disponible += $cantidad;

                    if (in_array($datos['motivo'], ['adquisicion', 'devolucion'])) {
                        if ($datos['motivo'] === 'adquisicion') {
                            $libro->stock_total += $cantidad;
                        } elseif ($libro->stock_disponible > $libro->stock_total) {
                            $libro->stock_total = $libro->stock_disponible;
                        }
                    }
                } else {
                    if ($cantidad > $libro->stock_disponible) {
                        throw new \DomainException(
                            "Existencia insuficiente. Solo hay {$libro->stock_disponible} ejemplar(es) disponible(s)."
                        );
                    }

                    $libro->stock_disponible -= $cantidad;

                    if ($datos['motivo'] === 'baja') {
                        $libro->stock_total = max(0, $libro->stock_total - $cantidad);
                    }
                }

                $libro->save();

                MovimientoLibro::create([
                    'libro_id'    => $libro->id,
                    'user_id'     => Auth::id(),
                    'tipo'        => $datos['tipo'],
                    'motivo'      => $datos['motivo'],
                    'cantidad'    => $cantidad,
                    'responsable' => $datos['responsable'] ?? null,
                    'observacion' => $datos['observacion'] ?? null,
                ]);
            });

            $this->audit->log('CREATE', 'movimientos_libros', 'Registro de movimiento de libro y actualización de existencias', [
                'libro_id' => (int) $datos['libro_id'],
                'tipo'     => $datos['tipo'],
                'motivo'   => $datos['motivo'],
                'cantidad' => (int) $datos['cantidad'],
            ], $request);

            return redirect()->route('libros.index')
                ->with('success', 'Movimiento registrado y existencia actualizada.');
        } catch (\DomainException $e) {
            return back()->withInput()->withErrors(['cantidad' => $e->getMessage()]);
        }
    }

    public function exportarReporte(Request $request)
    {
        $libros = Libro::orderBy('titulo')->get();
        $nombreArchivo = 'reporte_inventario_' . now()->format('Ymd_His') . '.csv';
        $rutaRelativa = 'reportes/' . $nombreArchivo;

        $lineas = ["codigo_isbn,titulo,autor,categoria,stock_total,stock_disponible,estado"];
        foreach ($libros as $libro) {
            $lineas[] = sprintf(
                '"%s","%s","%s","%s",%d,%d,"%s"',
                str_replace('"', '""', $libro->codigo_isbn),
                str_replace('"', '""', $libro->titulo),
                str_replace('"', '""', $libro->autor),
                str_replace('"', '""', $libro->categoria),
                $libro->stock_total,
                $libro->stock_disponible,
                $libro->estado
            );
        }

        Storage::disk('local')->put($rutaRelativa, implode("\n", $lineas));

        $this->audit->logDownload('reportes', 'Descarga de reporte de existencias de libros', [
            'archivo' => $nombreArchivo,
            'disco'   => 'local',
        ], $request);

        return Storage::disk('local')->download($rutaRelativa, $nombreArchivo);
    }
}
