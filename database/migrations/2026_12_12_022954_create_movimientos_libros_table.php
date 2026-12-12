<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movimientos_libros', function (Blueprint $table) {
            $table->id();
            $table->foreignId('libro_id')
                  ->constrained('libros')
                  ->onUpdate('cascade')
                  ->onDelete('restrict');
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('users')
                  ->onUpdate('cascade')
                  ->onDelete('set null');
            $table->enum('tipo', ['entrada', 'salida']);
            $table->enum('motivo', [
                'adquisicion',
                'devolucion',
                'prestamo',
                'baja'
            ]);
            $table->unsignedInteger('cantidad');
            $table->string('responsable', 150)->nullable();
            $table->text('observacion')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movimientos_libros');
    }
};
