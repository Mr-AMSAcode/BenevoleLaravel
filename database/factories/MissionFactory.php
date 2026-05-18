<?php

namespace Database\Factories;

use App\Models\Mission;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Mission>
 */
class MissionFactory extends Factory
{
    protected $model = Mission::class;

    public function definition(): array
    {
        $startsAt = fake()->dateTimeBetween('+1 day', '+1 month');
        $endsAt = (clone $startsAt)->modify('+4 hours');

        $missions = [
            [
                'title' => 'Distribution solidaire a Dakar',
                'description' => 'Coordonner l accueil des familles, la distribution alimentaire et l orientation des beneficiaires dans le quartier de Grand Yoff.',
                'location' => 'Dakar',
            ],
            [
                'title' => 'Appui sanitaire communautaire a Abidjan',
                'description' => 'Soutenir une journee de prevention avec accueil, premiers secours et circulation du public dans une commune d Abidjan.',
                'location' => 'Abidjan',
            ],
            [
                'title' => 'Renfort logistique pour forum jeunesse a Casablanca',
                'description' => 'Mettre en place le site, orienter les participants et accompagner les intervenants pendant le forum.',
                'location' => 'Casablanca',
            ],
            [
                'title' => 'Collecte de dons a Bruxelles',
                'description' => 'Tenir un point de collecte, accueillir les donateurs et assurer le tri initial du materiel recu.',
                'location' => 'Bruxelles',
            ],
            [
                'title' => 'Distribution de repas solidaires a Marseille',
                'description' => 'Participer a la preparation, au chargement et a la distribution de repas dans plusieurs points de la ville.',
                'location' => 'Marseille',
            ],
            [
                'title' => 'Accueil benevoles pour evenement culturel a Lisbonne',
                'description' => 'Prendre en charge l accueil du public, l information des visiteurs et la coordination des acces.',
                'location' => 'Lisbonne',
            ],
        ];

        $mission = fake()->randomElement($missions);

        return [
            'title' => $mission['title'],
            'description' => $mission['description'],
            'location' => $mission['location'],
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'required_volunteers' => fake()->numberBetween(2, 8),
            'status' => 'open',
        ];
    }
}
