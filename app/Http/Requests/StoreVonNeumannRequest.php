<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreVonNeumannRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'semilla_inicial' => ['required', 'string', 'regex:/^\d{4}$/'],
            'iteraciones' => ['required', 'integer', 'min:1'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'semilla_inicial.required' => 'La semilla inicial es obligatoria.',
            'semilla_inicial.regex' => 'La semilla inicial debe tener exactamente 4 digitos.',
            'iteraciones.required' => 'La cantidad de iteraciones es obligatoria.',
            'iteraciones.integer' => 'La cantidad de iteraciones debe ser un numero entero.',
            'iteraciones.min' => 'La cantidad de iteraciones debe ser al menos 1.',
        ];
    }
}
