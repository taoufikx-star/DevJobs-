<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Entreprise\StoreEntrepriseRequest;
use App\Http\Requests\Entreprise\UpdateEntrepriseRequest;
use App\Models\Entreprise;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EntrepriseController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Entreprise::with('user')->paginate(15));
    }

    public function show(Entreprise $entreprise): JsonResponse
    {
        return response()->json($entreprise->load(['user', 'offres']));
    }

    /**
     * Création du profil entreprise pour l'utilisateur authentifié.
     */
    public function store(StoreEntrepriseRequest $request): JsonResponse
    {
        $user = $request->user();

        if ($user->entreprise) {
            return response()->json([
                'message' => 'Un profil entreprise existe déjà pour ce compte.',
            ], 422);
        }

        $entreprise = Entreprise::create([
            ...$request->validated(),
            'user_id' => $user->id,
        ]);

        return response()->json($entreprise, 201);
    }

    public function update(UpdateEntrepriseRequest $request, Entreprise $entreprise): JsonResponse
    {
        $this->authorize('update', $entreprise);

        $entreprise->update($request->validated());

        return response()->json($entreprise);
    }

    public function destroy(Entreprise $entreprise): JsonResponse
    {
        $this->authorize('delete', $entreprise);

        $entreprise->delete();

        return response()->json(null, 204);
    }
}
