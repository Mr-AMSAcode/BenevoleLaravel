<?php

namespace Database\Factories;

use App\Models\Benevole;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Benevole>
 */
class BenevoleFactory extends Factory
{
    protected $model = Benevole::class;

    public function definition(): array
    {
        $cities = ['Dakar', 'Abidjan', 'Casablanca', 'Nairobi', 'Paris', 'Lyon', 'Bruxelles', 'Lisbonne', 'Marseille', 'Lille'];
        $notes = [
            'Disponible pour les actions de terrain en fin de semaine.',
            'A l aise sur les evenements communautaires et l accueil public.',
            'Peut intervenir sur la logistique et le montage rapide.',
            'Souhaite etre mobilise sur des actions solidaires locales.',
        ];

        return [
            'user_id' => User::factory(),
            'phone' => fake()->e164PhoneNumber(),
            'city' => fake()->randomElement($cities),
            'availability_notes' => fake()->randomElement($notes),
            'is_active' => true,
        ];
    }
}
