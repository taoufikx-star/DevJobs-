<?php

namespace Database\Factories;

use App\Models\Entreprise;
use App\Models\Offre;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Offre>
 */
class OffreFactory extends Factory
{
    public function definition(): array
    {
        return [
            'entreprise_id' => Entreprise::factory(),
            'titre' => fake()->jobTitle(),
            'description' => fake()->paragraphs(3, true),
            'type_contrat' => fake()->randomElement(['CDI', 'CDD', 'Freelance', 'Stage', 'Alternance']),
        ];
    }
}
