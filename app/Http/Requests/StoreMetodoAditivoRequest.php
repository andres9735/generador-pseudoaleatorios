<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMetodoAditivoRequest extends FormRequest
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
            'cantidad' => ['required', 'integer', 'min:1'],
            'rango_desde' => ['nullable', 'integer'],
            'rango_hasta' => ['nullable', 'integer', 'gte:rango_desde'],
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
            'cantidad.required' => 'Debe ingresar la cantidad de números a generar.',
            'cantidad.integer' => 'La cantidad debe ser un número entero.',
            'cantidad.min' => 'La cantidad debe ser mayor o igual a 1.',
            'rango_desde.integer' => 'El valor inicial del rango debe ser un número entero.',
            'rango_hasta.integer' => 'El valor final del rango debe ser un número entero.',
            'rango_hasta.gte' => 'El valor final del rango debe ser mayor o igual al valor inicial.',
        ];
    }
}
