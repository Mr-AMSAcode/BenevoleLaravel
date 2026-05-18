<?php

namespace Database\Seeders;

use App\Models\Benevole;
use App\Models\Competence;
use App\Models\Mission;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $competences = collect([
            'Accueil public',
            'Premiers secours',
            'Logistique',
            'Conduite',
            'Animation communautaire',
            'Mediation',
        ])->map(fn (string $name) => Competence::query()->firstOrCreate(['name' => $name]));

        $admin = User::factory()->admin()->create([
            'name' => 'Administration Benevoles Pro',
            'email' => 'admin@benevoles.test',
        ]);

        $admin->benevole()->create([
            'phone' => '+237 672797009',
            'city' => 'douala',
            'availability_notes' => 'Disponible pour la coordination generale et le suivi des equipes.',
            'is_active' => true,
        ]);

        $benevoles = Benevole::factory()->count(4)->create();

        $missionDefinitions = [
            [
                'title' => 'Distribution solidaire a Dakar',
                'description' => 'Coordonner l accueil des familles et la distribution alimentaire avec une equipe de terrain locale.',
                'location' => 'Dakar',
                'required_volunteers' => 6,
                'status' => 'open',
            ],
            [
                'title' => 'Collecte de dons a Bruxelles',
                'description' => 'Organiser l accueil des donateurs, le tri des dons et la circulation du public sur site.',
                'location' => 'Bruxelles',
                'required_volunteers' => 4,
                'status' => 'open',
            ],
            [
                'title' => 'Appui sanitaire communautaire a Abidjan',
                'description' => 'Soutenir une operation de sensibilisation avec orientation, premiers secours et gestion des flux.',
                'location' => 'Abidjan',
                'required_volunteers' => 5,
                'status' => 'open',
            ],
            [
                'title' => 'Distribution de repas solidaires a Marseille',
                'description' => 'Participer au chargement, a la distribution et au contact avec les beneficiaires sur plusieurs points de passage.',
                'location' => 'Marseille',
                'required_volunteers' => 5,
                'status' => 'draft',
            ],
        ];

        $baseDate = now()->addWeek()->startOfDay()->setHour(9);

        $missions = collect($missionDefinitions)->values()->map(function (array $definition, int $index) {
            return Mission::query()->create([
                ...$definition,
                'starts_at' => $baseDate = now()->addWeek()->addDays($index)->setTime(9, 0),
                'ends_at' => now()->addWeek()->addDays($index)->setTime(13, 0),
            ]);
        });

        $firstBenevole = $benevoles->first();

        if ($firstBenevole) {
            $firstBenevole->competences()->sync($competences->take(3)->pluck('id'));

            $firstMission = $missions->first();

            if ($firstMission) {
                $firstMission->competences()->sync($competences->take(2)->pluck('id'));
                $firstBenevole->disponibilites()->create([
                    'starts_at' => $firstMission->starts_at->copy()->subHour(),
                    'ends_at' => $firstMission->ends_at->copy()->addHour(),
                    'notes' => 'Disponible pour cette mission de demonstration.',
                ]);
            }

            $missions->get(1)?->competences()->sync($competences->slice(2, 2)->pluck('id'));

            $missions->first()?->affectations()->create([
                'benevole_id' => $firstBenevole->id,
                'status' => 'assigned',
            ]);
        }
    }
}
