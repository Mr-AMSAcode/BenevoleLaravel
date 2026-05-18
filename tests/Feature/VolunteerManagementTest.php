<?php

namespace Tests\Feature;

use App\Models\Benevole;
use App\Models\Competence;
use App\Models\Mission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VolunteerManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_coordinator_can_create_a_benevole_account(): void
    {
        $competence = Competence::query()->create(['name' => 'Accueil public']);

        $manager = User::factory()->coordinator()->create();
        $manager->benevole()->create([
            'is_active' => true,
        ]);

        $response = $this->actingAs($manager)->post(route('benevoles.store'), [
            'name' => 'Claire Martin',
            'email' => 'claire@example.com',
            'password' => 'password123',
            'role' => 'benevole',
            'phone' => '0611223344',
            'city' => 'Lyon',
            'availability_notes' => 'Disponible le week-end',
            'is_active' => '1',
            'competence_ids' => [$competence->id],
        ]);

        $response->assertRedirect(route('benevoles.index'));

        $user = User::query()->where('email', 'claire@example.com')->first();

        $this->assertNotNull($user);
        $this->assertSame('benevole', $user->role);
        $this->assertNotNull($user->benevole);
        $this->assertSame('Lyon', $user->benevole->city);
        $this->assertCount(1, $user->benevole->competences);
    }

    public function test_coordinator_can_filter_benevoles(): void
    {
        $competence = Competence::query()->create(['name' => 'Logistique']);

        $manager = User::factory()->coordinator()->create();
        $manager->benevole()->create(['is_active' => true]);

        $matchingUser = User::factory()->create([
            'name' => 'Claire Martin',
            'email' => 'claire@example.com',
            'role' => 'benevole',
        ]);
        $matchingBenevole = $matchingUser->benevole()->create([
            'city' => 'Lyon',
            'phone' => '0600000001',
            'is_active' => true,
        ]);
        $matchingBenevole->competences()->sync([$competence->id]);

        $otherUser = User::factory()->create([
            'name' => 'Paul Bernard',
            'email' => 'paul@example.com',
            'role' => 'coordinateur',
        ]);
        $otherUser->benevole()->create([
            'city' => 'Paris',
            'phone' => '0600000002',
            'is_active' => false,
        ]);

        $response = $this->actingAs($manager)->get(route('benevoles.index', [
            'search' => 'Claire',
            'city' => 'Lyon',
            'active' => '1',
            'competence_id' => $competence->id,
        ]));

        $response->assertOk();
        $response->assertSee('Claire Martin');
        $response->assertDontSee('Paul Bernard');
    }

    public function test_coordinator_can_sort_and_paginate_benevoles(): void
    {
        $manager = User::factory()->coordinator()->create();
        $manager->benevole()->create(['is_active' => true]);

        foreach (range(1, 12) as $index) {
            $user = User::factory()->create([
                'name' => sprintf('Benevole %02d', 13 - $index),
                'email' => "benevole{$index}@example.com",
                'role' => 'benevole',
            ]);

            $user->benevole()->create([
                'city' => $index % 2 === 0 ? 'Lyon' : 'Paris',
                'is_active' => true,
            ]);
        }

        $response = $this->actingAs($manager)->get(route('benevoles.index', [
            'sort' => 'name',
            'direction' => 'asc',
            'page' => 2,
        ]));

        $response->assertOk();
        $response->assertSee('Benevole 10');
        $response->assertSee('page=2', false);
    }

    public function test_coordinator_can_create_a_mission_and_assign_a_benevole(): void
    {
        $manager = User::factory()->coordinator()->create();
        $manager->benevole()->create([
            'is_active' => true,
        ]);

        $benevole = Benevole::factory()->create();

        $response = $this->actingAs($manager)->post(route('missions.store'), [
            'title' => 'Collecte alimentaire',
            'description' => 'Tenir un stand de collecte.',
            'location' => 'Paris 12e',
            'starts_at' => '2030-05-01 10:00:00',
            'ends_at' => '2030-05-01 14:00:00',
            'required_volunteers' => 1,
            'status' => 'open',
        ]);

        $mission = Mission::query()->where('title', 'Collecte alimentaire')->firstOrFail();

        $response->assertRedirect(route('missions.show', $mission));

        $benevole->disponibilites()->create([
            'starts_at' => '2030-05-01 08:00:00',
            'ends_at' => '2030-05-01 18:00:00',
            'notes' => 'Disponible sur toute la plage utile',
        ]);

        $assignResponse = $this->actingAs($manager)->post(route('missions.affectations.store', $mission), [
            'benevole_id' => $benevole->id,
            'notes' => 'A confirmer la veille',
        ]);

        $assignResponse->assertRedirect(route('missions.show', $mission));

        $this->assertCount(1, $mission->fresh()->affectations);
        $this->assertSame('full', $mission->fresh()->status);
    }

    public function test_coordinator_can_filter_missions(): void
    {
        $competence = Competence::query()->create(['name' => 'Accueil']);

        $manager = User::factory()->coordinator()->create();
        $manager->benevole()->create(['is_active' => true]);

        $matchingMission = Mission::query()->create([
            'title' => 'Collecte alimentaire',
            'description' => 'Accueil du public et orientation.',
            'location' => 'Lyon Part-Dieu',
            'starts_at' => '2030-06-10 09:00:00',
            'ends_at' => '2030-06-10 12:00:00',
            'required_volunteers' => 3,
            'status' => 'open',
        ]);
        $matchingMission->competences()->sync([$competence->id]);

        Mission::query()->create([
            'title' => 'Inventaire materiel',
            'description' => 'Controle interne',
            'location' => 'Paris',
            'starts_at' => '2030-06-11 09:00:00',
            'ends_at' => '2030-06-11 12:00:00',
            'required_volunteers' => 2,
            'status' => 'draft',
        ]);

        $response = $this->actingAs($manager)->get(route('missions.index', [
            'search' => 'Collecte',
            'status' => 'open',
            'location' => 'Lyon',
            'competence_id' => $competence->id,
        ]));

        $response->assertOk();
        $response->assertSee('Collecte alimentaire');
        $response->assertDontSee('Inventaire materiel');
    }

    public function test_coordinator_can_sort_and_paginate_missions(): void
    {
        $manager = User::factory()->coordinator()->create();
        $manager->benevole()->create(['is_active' => true]);

        foreach (range(1, 11) as $index) {
            Mission::query()->create([
                'title' => sprintf('Mission %02d', 12 - $index),
                'description' => 'Description',
                'location' => $index % 2 === 0 ? 'Lyon' : 'Paris',
                'starts_at' => now()->addDays($index),
                'ends_at' => now()->addDays($index)->addHours(2),
                'required_volunteers' => $index,
                'status' => $index % 2 === 0 ? 'open' : 'draft',
            ]);
        }

        $response = $this->actingAs($manager)->get(route('missions.index', [
            'sort' => 'title',
            'direction' => 'asc',
            'page' => 2,
        ]));

        $response->assertOk();
        $response->assertSee('Mission 10');
        $response->assertSee('page=2', false);
    }

    public function test_regular_benevole_can_not_access_benevole_management_screens(): void
    {
        $user = User::factory()->create();
        $user->benevole()->create([
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->get(route('benevoles.index'));

        $response->assertForbidden();
    }
}
