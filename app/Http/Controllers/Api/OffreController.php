<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Offre\StoreOffreRequest;
use App\Http\Requests\Offre\UpdateOffreRequest;
use App\Models\Offre;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OffreController extends Controller
{
    /**
     * Liste publique des offres.
     */
    public function index(): JsonResponse
    {
        $offres = Offre::with(['entreprise', 'competences'])
            ->latest()
            ->paginate(15);

        return response()->json($offres);
    }

    public function show(Offre $offre): JsonResponse
    {
        return response()->json($offre->load(['entreprise', 'competences']));
    }

    /**
     * Recherche multi-critères : titre, compétence, entreprise.
     */
    public function search(Request $request): JsonResponse
    {
        $query = Offre::query()->with(['entreprise', 'competences']);

        if ($titre = $request->query('titre')) {
            $query->where('titre', 'like', "%{$titre}%");
        }

        if ($competence = $request->query('competence')) {
            $query->whereHas('competences', function ($q) use ($competence) {
                $q->where('nom', 'like', "%{$competence}%");
            });
        }

        if ($entreprise = $request->query('entreprise')) {
            $query->whereHas('entreprise', function ($q) use ($entreprise) {
                $q->where('nom', 'like', "%{$entreprise}%");
            });
        }

        return response()->json($query->latest()->paginate(15));
    }

    /**
     * Création d'une offre par l'entreprise authentifiée (ou un admin).
     */
    public function store(StoreOffreRequest $request): JsonResponse
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            $entrepriseId = $request->integer('entreprise_id');
        } else {
            $entrepriseId = $user->entreprise?->id;
        }

        if (! $entrepriseId) {
            return response()->json([
                'message' => 'Aucun profil entreprise associé à ce compte.',
            ], 422);
        }

        $offre = Offre::create([
            ...$request->validated(),
            'entreprise_id' => $entrepriseId,
        ]);

        $offre->competences()->sync($request->input('competences', []));

        return response()->json($offre->load(['entreprise', 'competences']), 201);
    }

    public function update(UpdateOffreRequest $request, Offre $offre): JsonResponse
    {
        $this->authorize('update', $offre);

        $offre->update($request->validated());

        if ($request->has('competences')) {
            $offre->competences()->sync($request->input('competences', []));
        }

        return response()->json($offre->load(['entreprise', 'competences']));
    }

    public function destroy(Offre $offre): JsonResponse
    {
        $this->authorize('delete', $offre);

        $offre->delete();

        return response()->json(null, 204);
    }
}
