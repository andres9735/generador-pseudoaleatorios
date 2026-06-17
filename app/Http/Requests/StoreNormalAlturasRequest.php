<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreNormalAlturasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'semillas' => ['required', 'string'],
            'k' => ['required', 'integer', 'min:1'],
            'modulo' => ['required', 'integer', 'min:2'],
            'cantidad_alturas' => ['required', 'integer', 'min:1'],
            'media' => ['required', 'numeric'],
            'desvio' => ['required', 'numeric', 'gt:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'semillas.required' => 'Debe ingresar las semillas iniciales.',
            'k.required' => 'Debe ingresar el valor de k.',
            'k.integer' => 'El valor de k debe ser un número entero.',
            'k.min' => 'El valor de k debe ser mayor o igual a 1.',
            'modulo.required' => 'Debe ingresar el módulo.',
            'modulo.integer' => 'El módulo debe ser un número entero.',
            'modulo.min' => 'El módulo debe ser mayor o igual a 2.',
            'cantidad_alturas.required' => 'Debe ingresar la cantidad de alturas a generar.',
            'cantidad_alturas.integer' => 'La cantidad de alturas debe ser un número entero.',
            'cantidad_alturas.min' => 'La cantidad de alturas debe ser mayor o igual a 1.',
            'media.required' => 'Debe ingresar la media.',
            'media.numeric' => 'La media debe ser un número válido.',
            'desvio.required' => 'Debe ingresar el desvío estándar.',
            'desvio.numeric' => 'El desvío estándar debe ser un número válido.',
            'desvio.gt' => 'El desvío estándar debe ser mayor que 0.',
        ];
    }
}
