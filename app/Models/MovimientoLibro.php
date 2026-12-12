<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MovimientoLibro extends Model
{
    use HasFactory;

    protected $table = 'movimientos_libros';

    protected $fillable = [
        'libro_id',
        'user_id',
        'tipo',
        'motivo',
        'cantidad',
        'responsable',
        'observacion',
    ];

    public function libro(): BelongsTo
    {
        return $this->belongsTo(Libro::class, 'libro_id');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
