<?php

namespace App\Policies;

use App\Models\Candidature;
use App\Models\User;

class CandidaturePolicy
{
    /**
     * Le statut d'une candidature n'est modifiable que par l'entreprise
     * propriétaire de l'offre concernée, ou par un admin.
     */
    public function updateStatut(User $user, Candidature $candidature): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isEntreprise()
            && $user->entreprise?->id === $candidature->offre->entreprise_id;
    }

    /**
     * Un candidat consulte ses propres candidatures, une entreprise celles
     * reçues sur ses offres, un admin voit tout (géré au niveau du contrôleur).
     */
    public function view(User $user, Candidature $candidature): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isCandidat()) {
            return $candidature->user_id === $user->id;
        }

        return $user->isEntreprise()
            && $user->entreprise?->id === $candidature->offre->entreprise_id;
    }
}
