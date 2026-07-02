<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSimulacionRepresaVonNeumannRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'semilla_inicial' => ['required', 'integer', 'between:1000,9999'],
            'dias' => ['required', 'integer', 'min:1', 'max:365'],

            'caudal_inicial' => ['required', 'numeric', 'min:0'],
            'capacidad_maxima' => ['required', 'numeric', 'gt:caudal_inicial'],
            'alerta_roja' => ['required', 'numeric', 'min:0', 'lt:capacidad_maxima'],

            'escurrimiento_por_compuerta' => ['required', 'numeric', 'gt:0'],
            'capacidad_turbina' => ['required', 'numeric', 'min:0'],

            'umbral_compuerta_1' => ['required', 'numeric', 'min:0'],
            'umbral_compuerta_2' => ['required', 'numeric', 'gt:umbral_compuerta_1'],
            'umbral_compuerta_3' => ['required', 'numeric', 'gt:umbral_compuerta_2'],
            'umbral_compuerta_4' => ['required', 'numeric', 'gt:umbral_compuerta_3'],
        ];
    }

    public function messages(): array
    {
        return [
            'semilla_inicial.required' => 'Debe ingresar la semilla inicial.',
            'semilla_inicial.integer' => 'La semilla inicial debe ser un numero entero.',
            'semilla_inicial.between' => 'La semilla inicial debe estar entre 1000 y 9999.',

            'dias.required' => 'Debe ingresar la cantidad de dias a simular.',
            'dias.integer' => 'La cantidad de dias debe ser un numero entero.',
            'dias.min' => 'La cantidad de dias debe ser mayor o igual a 1.',
            'dias.max' => 'La cantidad de dias no puede superar 365.',

            'caudal_inicial.required' => 'Debe ingresar el caudal inicial.',
            'caudal_inicial.numeric' => 'El caudal inicial debe ser numerico.',
            'caudal_inicial.min' => 'El caudal inicial no puede ser negativo.',

            'capacidad_maxima.required' => 'Debe ingresar la capacidad maxima de la represa.',
            'capacidad_maxima.numeric' => 'La capacidad maxima debe ser numerica.',
            'capacidad_maxima.gt' => 'La capacidad maxima debe ser mayor que el caudal inicial.',

            'alerta_roja.required' => 'Debe ingresar el valor de alerta roja.',
            'alerta_roja.numeric' => 'La alerta roja debe ser numerica.',
            'alerta_roja.min' => 'La alerta roja no puede ser negativa.',
            'alerta_roja.lt' => 'La alerta roja debe ser menor que la capacidad maxima.',

            'escurrimiento_por_compuerta.required' => 'Debe ingresar el escurrimiento por compuerta.',
            'escurrimiento_por_compuerta.numeric' => 'El escurrimiento por compuerta debe ser numerico.',
            'escurrimiento_por_compuerta.gt' => 'El escurrimiento por compuerta debe ser mayor que 0.',

            'capacidad_turbina.required' => 'Debe ingresar la capacidad aprovechable de la turbina.',
            'capacidad_turbina.numeric' => 'La capacidad aprovechable de la turbina debe ser numerica.',
            'capacidad_turbina.min' => 'La capacidad aprovechable de la turbina no puede ser negativa.',

            'umbral_compuerta_1.required' => 'Debe ingresar el umbral de la compuerta 1.',
            'umbral_compuerta_1.numeric' => 'El umbral de la compuerta 1 debe ser numerico.',
            'umbral_compuerta_1.min' => 'El umbral de la compuerta 1 no puede ser negativo.',

            'umbral_compuerta_2.required' => 'Debe ingresar el umbral de la compuerta 2.',
            'umbral_compuerta_2.numeric' => 'El umbral de la compuerta 2 debe ser numerico.',
            'umbral_compuerta_2.gt' => 'El umbral de la compuerta 2 debe ser mayor que el de la compuerta 1.',

            'umbral_compuerta_3.required' => 'Debe ingresar el umbral de la compuerta 3.',
            'umbral_compuerta_3.numeric' => 'El umbral de la compuerta 3 debe ser numerico.',
            'umbral_compuerta_3.gt' => 'El umbral de la compuerta 3 debe ser mayor que el de la compuerta 2.',

            'umbral_compuerta_4.required' => 'Debe ingresar el umbral de la compuerta 4.',
            'umbral_compuerta_4.numeric' => 'El umbral de la compuerta 4 debe ser numerico.',
            'umbral_compuerta_4.gt' => 'El umbral de la compuerta 4 debe ser mayor que el de la compuerta 3.',
        ];
    }
}
