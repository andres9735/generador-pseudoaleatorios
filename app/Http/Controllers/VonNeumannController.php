<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVonNeumannRequest;
use App\Services\VonNeumannRandomnessTestsService;
use App\Services\VonNeumannService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class VonNeumannController extends Controller
{
    public function index(): View
    {
        return view('von-neumann.index', [
            'formData' => [
                'semilla_inicial' => '',
                'iteraciones' => '',
            ],
            'resultados' => [],
            'ejecucion' => null,
            'testsAleatoriedad' => null,
        ]);
    }

    public function store(
        StoreVonNeumannRequest $request,
        VonNeumannService $vonNeumannService,
        VonNeumannRandomnessTestsService $randomnessTestsService
    ): View|RedirectResponse {
        $formData = $request->validated();
        $resultado = $vonNeumannService->generate(
            $formData['semilla_inicial'],
            (int) $formData['iteraciones']
        );
        $testsAleatoriedad = $randomnessTestsService->analyze($resultado['ejecucion']);

        return view('von-neumann.index', [
            'formData' => $formData,
            'resultados' => $resultado['resultados'],
            'ejecucion' => $resultado['ejecucion'],
            'testsAleatoriedad' => $testsAleatoriedad,
        ]);
    }
}
