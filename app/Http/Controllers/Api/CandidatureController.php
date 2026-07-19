<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Candidature\UpdateCandidatureStatutRequest;
use App\Models\Candidature;
use App\Models\Offre;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CandidatureController extends Controller
{
    /**
     * Le candidat postule à une offre (une seule fois par offre).
     */
    public function store(Request $request, Offre $offre): JsonResponse
    {
        $user = $request->user();

        if (! $user->isCandidat()) {
            return response()->json([
                'message' => 'Seul un candidat peut postuler à une offre.',
            ], 403);
        }

        if (Candidature::where('user_id', $user->id)->where('offre_id', $offre->id)->exists()) {
            return response()->json([
                'message' => 'Vous avez déjà postulé à cette offre.',
            ], 409);
        }

        $candidature = Candidature::create([
            'user_id' => $user->id,
            'offre_id' => $offre->id,
        ]);

        return response()->json($candidature->load('offre'), 201);
    }

    /**
     * Candidat : ses propres candidatures. Entreprise : celles reçues sur ses offres. Admin : toutes.
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $query = Candidature::with(['offre.entreprise', 'user']);

        if ($user->isCandidat()) {
            $query->where('user_id', $user->id);
        } elseif ($user->isEntreprise()) {
            $entrepriseId = $user->entreprise?->id;
            $query->whereHas('offre', function ($q) use ($entrepriseId) {
                $q->where('entreprise_id', $entrepriseId);
            });
        }
        // admin : pas de filtre, voit tout

        return response()->json($query->latest()->paginate(15));
    }

    /**
     * Changement du statut par l'entreprise propriétaire de l'offre ou un admin.
     */
    public function updateStatut(UpdateCandidatureStatutRequest $request, Candidature $candidature): JsonResponse
    {
        $this->authorize('updateStatut', $candidature);

        $candidature->update(['statut' => $request->validated('statut')]);

        return response()->json($candidature->load(['offre', 'user']));
    }
}
