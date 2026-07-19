<?php

namespace App\Policies;

use App\Models\Offre;
use App\Models\User;

class OffrePolicy
{
    /**
     * Seule l'entreprise propriétaire de l'offre ou un admin peut la modifier/supprimer.
     */
    public function update(User $user, Offre $offre): bool
    {
        return $user->isAdmin()
            || ($user->isEntreprise() && $user->entreprise?->id === $offre->entreprise_id);
    }

    public function delete(User $user, Offre $offre): bool
    {
        return $this->update($user, $offre);
    }
}
