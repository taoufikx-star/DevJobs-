<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\UpdateCompetencesRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Models\Candidature;
use App\Models\Offre;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(User::with('entreprise')->paginate(15));
    }

    public function show(User $user): JsonResponse
    {
        return response()->json($user->load(['entreprise', 'competences']));
    }

    public function update(UpdateUserRequest $request, User $user): JsonResponse
    {
        $user->update($request->validated());

        return response()->json($user);
    }

    public function destroy(User $user): JsonResponse
    {
        $user->delete();

        return response()->json(null, 204);
    }

    /**
     * Le candidat renseigne/met à jour ses compétences.
     */
    public function updateCompetences(UpdateCompetencesRequest $request): JsonResponse
    {
        $user = $request->user();

        if (! $user->isCandidat()) {
            return response()->json([
                'message' => 'Seul un candidat peut renseigner des compétences.',
            ], 403);
        }

        $user->competences()->sync($request->validated('competences'));

        return response()->json($user->load('competences'));
    }

    /**
     * Statistiques globales pour l'admin.
     */
    public function stats(): JsonResponse
    {
        return response()->json([
            'utilisateurs' => User::count(),
            'candidats' => User::where('role', 'candidat')->count(),
            'entreprises' => User::where('role', 'entreprise')->count(),
            'offres' => Offre::count(),
            'candidatures' => Candidature::count(),
            'candidatures_en_attente' => Candidature::where('statut', 'en_attente')->count(),
            'candidatures_acceptees' => Candidature::where('statut', 'acceptee')->count(),
            'candidatures_refusees' => Candidature::where('statut', 'refusee')->count(),
        ]);
    }
}
