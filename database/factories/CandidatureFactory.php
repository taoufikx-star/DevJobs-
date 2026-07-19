<?php

namespace Database\Factories;

use App\Models\Candidature;
use App\Models\Offre;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Candidature>
 */
class CandidatureFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->candidat(),
            'offre_id' => Offre::factory(),
            'statut' => 'en_attente',
        ];
    }
}
