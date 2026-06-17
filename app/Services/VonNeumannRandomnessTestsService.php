<?php

namespace App\Services;

use App\Models\EjecucionGenerador;
use Illuminate\Support\Collection;

class VonNeumannRandomnessTestsService
{
    private const CHI_SQUARE_INTERVALS = 10;
    private const CHI_SQUARE_CRITICAL_VALUE = 16.919;
    private const CHI_SQUARE_ALPHA = 0.05;
    private const CHI_SQUARE_DEGREES_OF_FREEDOM = 9;
    private const RUNS_REQUIRED_BITS = 20000;
    private const RUNS_BITS_PER_VALUE = 16;
    private const LONG_RUN_LIMIT = 26;

    private const RUNS_ACCEPTANCE_INTERVALS = [
        1 => ['min' => 2343, 'max' => 2657],
        2 => ['min' => 1135, 'max' => 1365],
        3 => ['min' => 542, 'max' => 708],
        4 => ['min' => 251, 'max' => 373],
        5 => ['min' => 111, 'max' => 201],
        6 => ['min' => 111, 'max' => 201],
    ];

    /**
     * @return array<string, mixed>
     */
    public function analyze(EjecucionGenerador $ejecucion): array
    {
        $numeros = $ejecucion->numerosGenerados()
            ->orderBy('iteracion')
            ->get();

        return [
            'chi_cuadrado' => $this->chiSquare($numeros),
            'rachas' => $this->runs($numeros),
        ];
    }

    /**
     * @param  Collection<int, \App\Models\NumeroGenerado>  $numeros
     * @return array<string, mixed>
     */
    private function chiSquare(Collection $numeros): array
    {
        $n = $numeros->count();
        $expected = $n / self::CHI_SQUARE_INTERVALS;
        $intervals = [];

        for ($index = 0; $index < self::CHI_SQUARE_INTERVALS; $index++) {
            $from = $index / self::CHI_SQUARE_INTERVALS;
            $to = ($index + 1) / self::CHI_SQUARE_INTERVALS;

            $intervals[$index] = [
                'label' => sprintf('[%.1f, %.1f%s', $from, $to, $index === 9 ? ']' : ')'),
                'from' => $from,
                'to' => $to,
                'observed' => 0,
                'expected' => $expected,
                'contribution' => 0.0,
            ];
        }

        foreach ($numeros as $numero) {
            $ri = (float) $numero->valor_normalizado;
            $intervalIndex = min((int) floor($ri * self::CHI_SQUARE_INTERVALS), self::CHI_SQUARE_INTERVALS - 1);
            $intervals[$intervalIndex]['observed']++;
        }

        $statistic = 0.0;
        $maxObserved = max(1, ...array_column($intervals, 'observed'));

        foreach ($intervals as $index => $interval) {
            $contribution = $expected > 0
                ? (($interval['observed'] - $expected) ** 2) / $expected
                : 0.0;

            $intervals[$index]['contribution'] = $contribution;
            $intervals[$index]['bar_percentage'] = ($interval['observed'] / $maxObserved) * 100;
            $statistic += $contribution;
        }

        return [
            'n' => $n,
            'intervals' => array_values($intervals),
            'expected' => $expected,
            'statistic' => $statistic,
            'critical_value' => self::CHI_SQUARE_CRITICAL_VALUE,
            'alpha' => self::CHI_SQUARE_ALPHA,
            'degrees_of_freedom' => self::CHI_SQUARE_DEGREES_OF_FREEDOM,
            'passed' => $statistic <= self::CHI_SQUARE_CRITICAL_VALUE,
        ];
    }

    /**
     * @param  Collection<int, \App\Models\NumeroGenerado>  $numeros
     * @return array<string, mixed>
     */
    private function runs(Collection $numeros): array
    {
        $bits = $this->binarySequenceFromValues($numeros);
        $availableBits = strlen($bits);
        $hasEnoughBits = $availableBits >= self::RUNS_REQUIRED_BITS;
        $sequence = $hasEnoughBits ? substr($bits, 0, self::RUNS_REQUIRED_BITS) : $bits;
        $runs = $this->countRuns($sequence);
        $longRunFails = $runs['longest_run'] >= self::LONG_RUN_LIMIT;
        $intervalsPass = true;

        foreach (self::RUNS_ACCEPTANCE_INTERVALS as $length => $interval) {
            foreach (['0', '1'] as $bit) {
                $count = $runs['counts'][$bit][$length];

                if ($count <= $interval['min'] || $count >= $interval['max']) {
                    $intervalsPass = false;
                }
            }
        }

        return [
            'available_bits' => $availableBits,
            'tested_bits' => strlen($sequence),
            'required_bits' => self::RUNS_REQUIRED_BITS,
            'bits_per_value' => self::RUNS_BITS_PER_VALUE,
            'is_conclusive' => $hasEnoughBits,
            'counts' => $runs['counts'],
            'acceptance_intervals' => self::RUNS_ACCEPTANCE_INTERVALS,
            'longest_run' => $runs['longest_run'],
            'long_run_limit' => self::LONG_RUN_LIMIT,
            'long_run_passed' => ! $longRunFails,
            'intervals_passed' => $intervalsPass,
            'passed' => $hasEnoughBits && $intervalsPass && ! $longRunFails,
        ];
    }

    /**
     * @param  Collection<int, \App\Models\NumeroGenerado>  $numeros
     */
    private function binarySequenceFromValues(Collection $numeros): string
    {
        return $numeros
            ->map(fn ($numero): string => str_pad(decbin((int) $numero->valor_entero), self::RUNS_BITS_PER_VALUE, '0', STR_PAD_LEFT))
            ->implode('');
    }

    /**
     * @return array{counts: array<string, array<int, int>>, longest_run: int}
     */
    private function countRuns(string $bits): array
    {
        $counts = [
            '0' => array_fill(1, 6, 0),
            '1' => array_fill(1, 6, 0),
        ];
        $longestRun = 0;
        $length = strlen($bits);

        if ($length === 0) {
            return [
                'counts' => $counts,
                'longest_run' => $longestRun,
            ];
        }

        $currentBit = $bits[0];
        $currentLength = 1;

        for ($index = 1; $index < $length; $index++) {
            if ($bits[$index] === $currentBit) {
                $currentLength++;
                continue;
            }

            $groupedLength = min($currentLength, 6);
            $counts[$currentBit][$groupedLength]++;
            $longestRun = max($longestRun, $currentLength);
            $currentBit = $bits[$index];
            $currentLength = 1;
        }

        $groupedLength = min($currentLength, 6);
        $counts[$currentBit][$groupedLength]++;
        $longestRun = max($longestRun, $currentLength);

        return [
            'counts' => $counts,
            'longest_run' => $longestRun,
        ];
    }
}
