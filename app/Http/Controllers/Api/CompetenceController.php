<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Competence\StoreCompetenceRequest;
use App\Http\Requests\Competence\UpdateCompetenceRequest;
use App\Models\Competence;
use Illuminate\Http\JsonResponse;

class CompetenceController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Competence::orderBy('nom')->get());
    }

    public function show(Competence $competence): JsonResponse
    {
        return response()->json($competence);
    }

    public function store(StoreCompetenceRequest $request): JsonResponse
    {
        $competence = Competence::create($request->validated());

        return response()->json($competence, 201);
    }

    public function update(UpdateCompetenceRequest $request, Competence $competence): JsonResponse
    {
        $competence->update($request->validated());

        return response()->json($competence);
    }

    public function destroy(Competence $competence): JsonResponse
    {
        $competence->delete();

        return response()->json(null, 204);
    }
}
