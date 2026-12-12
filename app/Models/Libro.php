<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Libro extends Model
{
    use HasFactory;

    protected $table = 'libros';

    protected $fillable = [
        'codigo_isbn',
        'titulo',
        'autor',
        'categoria',
        'anio_publicacion',
        'stock_total',
        'stock_disponible',
        'estado',
    ];

    public function movimientos(): HasMany
    {
        return $this->hasMany(MovimientoLibro::class, 'libro_id');
    }
}
