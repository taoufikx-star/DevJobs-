<?php

namespace Database\Seeders;

use App\Models\Competence;
use App\Models\Entreprise;
use App\Models\Offre;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin de démonstration
        User::factory()->admin()->create([
            'prenom' => 'Admin',
            'nom' => 'DevJobs',
            'email' => 'admin@devjobs.test',
        ]);

        // Référentiel de compétences techniques
        $competences = collect([
            'PHP', 'Laravel', 'JavaScript', 'TypeScript', 'React', 'Vue.js',
            'Node.js', 'MySQL', 'PostgreSQL', 'Docker', 'Git', 'API REST',
        ])->map(fn (string $nom) => Competence::firstOrCreate(['nom' => $nom]));

        // Entreprises avec quelques offres et compétences requises
        Entreprise::factory()
            ->count(5)
            ->create()
            ->each(function (Entreprise $entreprise) use ($competences) {
                Offre::factory()
                    ->count(rand(1, 3))
                    ->for($entreprise)
                    ->create()
                    ->each(function (Offre $offre) use ($competences) {
                        $offre->competences()->attach(
                            $competences->random(rand(2, 4))->pluck('id')
                        );
                    });
            });

        // Candidats avec quelques compétences renseignées
        User::factory()
            ->count(10)
            ->candidat()
            ->create()
            ->each(function (User $candidat) use ($competences) {
                $candidat->competences()->attach(
                    $competences->random(rand(1, 3))->pluck('id')
                );
            });
    }
}
