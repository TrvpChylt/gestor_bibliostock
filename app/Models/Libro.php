<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Libro extends Model
{
    protected $table = 'libros';

    protected $fillable = [
        'titulo',
        'autor',
        'stock',
        'categoria',
        'anio_publicacion',
    ];

    public const CATEGORIAS = [
        'Literatura',
        'Ciencia',
        'Historia',
        'Tecnología',
    ];
}
