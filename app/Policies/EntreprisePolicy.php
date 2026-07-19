<?php

namespace App\Policies;

use App\Models\Entreprise;
use App\Models\User;

class EntreprisePolicy
{
    /**
     * Seul le propriétaire du profil entreprise ou un admin peut modifier/supprimer.
     */
    public function update(User $user, Entreprise $entreprise): bool
    {
        return $user->isAdmin() || $entreprise->user_id === $user->id;
    }

    public function delete(User $user, Entreprise $entreprise): bool
    {
        return $this->update($user, $entreprise);
    }
}
