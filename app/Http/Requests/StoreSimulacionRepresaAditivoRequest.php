<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSimulacionRepresaAditivoRequest extends FormRequest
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

            'dias' => ['required', 'integer', 'min:1'],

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

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $semillasTexto = $this->input('semillas');
            $k = $this->input('k');
            $modulo = $this->input('modulo');

            if (!$semillasTexto || !$k || !$modulo) {
                return;
            }

            $semillas = array_map('trim', explode(',', $semillasTexto));
            $semillas = array_filter($semillas, function ($valor) {
                return $valor !== '';
            });

            foreach ($semillas as $semilla) {
                if (!preg_match('/^\d+$/', $semilla)) {
                    $validator->errors()->add(
                        'semillas',
                        'Las semillas deben ser números enteros no negativos separados por coma.'
                    );

                    return;
                }
            }

            $cantidadEsperada = ((int) $k) + 1;

            if (count($semillas) !== $cantidadEsperada) {
                $validator->errors()->add(
                    'semillas',
                    'Debe ingresar exactamente ' . $cantidadEsperada . ' semillas iniciales porque el método aditivo requiere k + 1 valores.'
                );

                return;
            }

            foreach ($semillas as $semilla) {
                if ((int) $semilla >= (int) $modulo) {
                    $validator->errors()->add(
                        'semillas',
                        'Cada semilla debe ser menor que el módulo.'
                    );

                    return;
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'semillas.required' => 'Debe ingresar las semillas iniciales.',
            'semillas.string' => 'Las semillas deben ingresarse separadas por coma.',

            'k.required' => 'Debe ingresar el valor de k.',
            'k.integer' => 'El valor de k debe ser un número entero.',
            'k.min' => 'El valor de k debe ser mayor o igual a 1.',

            'modulo.required' => 'Debe ingresar el módulo.',
            'modulo.integer' => 'El módulo debe ser un número entero.',
            'modulo.min' => 'El módulo debe ser mayor o igual a 2.',

            'dias.required' => 'Debe ingresar la cantidad de días a simular.',
            'dias.integer' => 'La cantidad de días debe ser un número entero.',
            'dias.min' => 'La cantidad de días debe ser mayor o igual a 1.',

            'caudal_inicial.required' => 'Debe ingresar el caudal inicial.',
            'caudal_inicial.numeric' => 'El caudal inicial debe ser numérico.',
            'caudal_inicial.min' => 'El caudal inicial no puede ser negativo.',

            'capacidad_maxima.required' => 'Debe ingresar la capacidad máxima de la represa.',
            'capacidad_maxima.numeric' => 'La capacidad máxima debe ser numérica.',
            'capacidad_maxima.gt' => 'La capacidad máxima debe ser mayor que el caudal inicial.',

            'alerta_roja.required' => 'Debe ingresar el valor de alerta roja.',
            'alerta_roja.numeric' => 'La alerta roja debe ser numérica.',
            'alerta_roja.min' => 'La alerta roja no puede ser negativa.',
            'alerta_roja.lt' => 'La alerta roja debe ser menor que la capacidad máxima.',

            'escurrimiento_por_compuerta.required' => 'Debe ingresar el escurrimiento por compuerta.',
            'escurrimiento_por_compuerta.numeric' => 'El escurrimiento por compuerta debe ser numérico.',
            'escurrimiento_por_compuerta.gt' => 'El escurrimiento por compuerta debe ser mayor que 0.',

            'capacidad_turbina.required' => 'Debe ingresar la capacidad aprovechable de la turbina.',
            'capacidad_turbina.numeric' => 'La capacidad aprovechable de la turbina debe ser numérica.',
            'capacidad_turbina.min' => 'La capacidad aprovechable de la turbina no puede ser negativa.',

            'umbral_compuerta_1.required' => 'Debe ingresar el umbral de la compuerta 1.',
            'umbral_compuerta_1.numeric' => 'El umbral de la compuerta 1 debe ser numérico.',
            'umbral_compuerta_1.min' => 'El umbral de la compuerta 1 no puede ser negativo.',

            'umbral_compuerta_2.required' => 'Debe ingresar el umbral de la compuerta 2.',
            'umbral_compuerta_2.numeric' => 'El umbral de la compuerta 2 debe ser numérico.',
            'umbral_compuerta_2.gt' => 'El umbral de la compuerta 2 debe ser mayor que el de la compuerta 1.',

            'umbral_compuerta_3.required' => 'Debe ingresar el umbral de la compuerta 3.',
            'umbral_compuerta_3.numeric' => 'El umbral de la compuerta 3 debe ser numérico.',
            'umbral_compuerta_3.gt' => 'El umbral de la compuerta 3 debe ser mayor que el de la compuerta 2.',

            'umbral_compuerta_4.required' => 'Debe ingresar el umbral de la compuerta 4.',
            'umbral_compuerta_4.numeric' => 'El umbral de la compuerta 4 debe ser numérico.',
            'umbral_compuerta_4.gt' => 'El umbral de la compuerta 4 debe ser mayor que el de la compuerta 3.',
        ];
    }
}
