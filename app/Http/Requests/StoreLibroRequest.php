<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLibroRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'titulo' => is_string($this->titulo) ? preg_replace('/\s+/', ' ', trim($this->titulo)) : $this->titulo,
            'autor'  => is_string($this->autor) ? preg_replace('/\s+/', ' ', trim($this->autor)) : $this->autor,
            'stock'  => $this->stock === '' ? null : $this->stock,
            'categoria' => is_string($this->categoria) ? preg_replace('/\s+/', ' ', trim($this->categoria)) : $this->categoria,
            'anio_publicacion' => $this->anio_publicacion === '' ? null : $this->anio_publicacion,
        ]);
    }

    public function rules(): array
    {
        $libroId = is_object($this->route('libro'))
            ? $this->route('libro')->id
            : $this->route('libro');

        return [
            'titulo' => [
                'required',
                'string',
                'min:2',
                'max:255',
                Rule::unique('libros', 'titulo')->ignore($libroId),
            ],
            'autor'  => [
                'required',
                'string',
                'min:2',
                'max:255',
                'regex:/^(?=.*\p{L})[\p{L}\s.\'-]+$/u',
            ],
            'stock'  => [
                'required', 
                'integer', 
                'min:0', 
                'max:100000'
            ],
            'categoria' => [
                'required', 
                'string', 
                'min:2', 
                'max:50'
            ],
            'anio_publicacion' => [
                'required', 
                'integer', 
                'min:1000', 
                'max:2023'
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'titulo' => 'título',
            'autor'  => 'autor',
            'stock'  => 'stock',
            'categoria' => 'categoría',
            'anio_publicacion' => 'año de publicación',
        ];
    }

    public function messages(): array
    {
        return [
            'titulo.required' => 'El :attribute del libro es obligatorio.',
            'titulo.min'      => 'El :attribute debe tener al menos :min caracteres.',
            'titulo.max'      => 'El :attribute no puede superar los :max caracteres.',
            'titulo.unique'   => 'Ya existe un libro registrado con este :attribute.',

            'autor.required'  => 'El :attribute del libro es obligatorio.',
            'autor.min'       => 'El :attribute debe tener al menos :min caracteres.',
            'autor.max'       => 'El :attribute no puede superar los :max caracteres.',

            'stock.required'  => 'Debes indicar la cantidad en :attribute.',
            'stock.integer'   => 'El :attribute debe ser un número entero (sin decimales).',
            'stock.min'       => 'El :attribute no puede ser menor que :min.',
            'stock.max'       => 'El :attribute no puede superar los :max unidades.',

            'categoria.required'        => 'Debes seleccionar una :attribute.',
            'categoria.in'              => 'La :attribute seleccionada no es válida.',

            'anio_publicacion.required' => 'El :attribute es obligatorio.',
            'anio_publicacion.integer'  => 'El :attribute debe ser un número entero.',
            'anio_publicacion.min'      => 'El :attribute no puede ser menor que :min.',
            'anio_publicacion.max'      => 'El :attribute no puede ser mayor que el año actual (:max).',
        ];
    }
}

