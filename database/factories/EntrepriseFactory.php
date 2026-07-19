<?php

namespace Database\Factories;

use App\Models\Entreprise;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Entreprise>
 */
class EntrepriseFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->entreprise(),
            'nom' => fake()->company(),
            'secteur' => fake()->randomElement(['Tech', 'Finance', 'Santé', 'E-commerce', 'Éducation']),
            'description' => fake()->catchPhrase(),
            'logo' => null,
        ];
    }
}
