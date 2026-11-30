<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLibroRequest extends FormRequest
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
            'autor'  => ['required', 'string', 'min:2', 'max:255'],
            'stock'  => ['required', 'integer', 'min:0', 'max:100000'],
        ];
    }

    public function attributes(): array
    {
        return [
            'titulo' => 'título',
            'autor'  => 'autor',
            'stock'  => 'stock',
        ];
    }

    public function messages(): array
    {
        return [
            'titulo.required' => 'El :attribute del libro es obligatorio.',
            'titulo.min'      => 'El :attribute debe tener al menos :min caracteres.',
            'titulo.max'      => 'El :attribute no puede superar los :max caracteres.',
            'titulo.unique'   => 'Ya existe otro libro registrado con este :attribute.',

            'autor.required'  => 'El :attribute del libro es obligatorio.',
            'autor.min'       => 'El :attribute debe tener al menos :min caracteres.',
            'autor.max'       => 'El :attribute no puede superar los :max caracteres.',

            'stock.required'  => 'Debes indicar la cantidad en :attribute.',
            'stock.integer'   => 'El :attribute debe ser un número entero (sin decimales).',
            'stock.min'       => 'El :attribute no puede ser menor que :min.',
            'stock.max'       => 'El :attribute no puede superar los :max unidades.',
        ];
    }
}