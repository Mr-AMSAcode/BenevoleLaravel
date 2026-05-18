<?php

namespace Tests\Feature;

use App\Models\Benevole;
use App\Models\Competence;
use App\Models\Mission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DisponibiliteManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_benevole_can_create_a_disponibilite(): void
    {
        $user = User::factory()->create();
        $user->benevole()->create([
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->post(route('disponibilites.store'), [
            'starts_at' => '2030-05-01 08:00:00',
            'ends_at' => '2030-05-01 12:00:00',
            'notes' => 'Disponible le matin',
        ]);

        $response->assertRedirect(route('disponibilites.index'));
        $this->assertCount(1, $user->benevole->fresh()->disponibilites);
    }

    public function test_assignment_is_blocked_when_benevole_is_not_available(): void
    {
        $manager = User::factory()->coordinator()->create();
        $manager->benevole()->create([
            'is_active' => true,
        ]);

        $benevole = Benevole::factory()->create();
        $mission = Mission::factory()->create([
            'starts_at' => '2030-05-01 10:00:00',
            'ends_at' => '2030-05-01 14:00:00',
            'required_volunteers' => 1,
            'status' => 'open',
        ]);

        $response = $this->actingAs($manager)
            ->from(route('missions.show', $mission))
            ->post(route('missions.affectations.store', $mission), [
                'benevole_id' => $benevole->id,
                'notes' => 'Tentative sans creneau',
            ]);

        $response->assertRedirect(route('missions.show', $mission));
        $response->assertSessionHasErrors('benevole_id');
        $this->assertCount(0, $mission->fresh()->affectations);
    }

    public function test_assignment_is_allowed_when_benevole_has_matching_availability(): void
    {
        $manager = User::factory()->coordinator()->create();
        $manager->benevole()->create([
            'is_active' => true,
        ]);

        $competence = Competence::query()->create(['name' => 'Logistique']);
        $benevole = Benevole::factory()->create();
        $benevole->competences()->sync([$competence->id]);
        $benevole->disponibilites()->create([
            'starts_at' => '2030-05-01 08:00:00',
            'ends_at' => '2030-05-01 18:00:00',
            'notes' => 'Disponible toute la journee',
        ]);

        $mission = Mission::factory()->create([
            'starts_at' => '2030-05-01 10:00:00',
            'ends_at' => '2030-05-01 14:00:00',
            'required_volunteers' => 1,
            'status' => 'open',
        ]);
        $mission->competences()->sync([$competence->id]);

        $response = $this->actingAs($manager)->post(route('missions.affectations.store', $mission), [
            'benevole_id' => $benevole->id,
            'notes' => 'OK',
        ]);

        $response->assertRedirect(route('missions.show', $mission));
        $this->assertCount(1, $mission->fresh()->affectations);
        $this->assertSame('full', $mission->fresh()->status);
    }

    public function test_assignment_is_blocked_when_benevole_has_an_overlapping_mission(): void
    {
        $manager = User::factory()->coordinator()->create();
        $manager->benevole()->create([
            'is_active' => true,
        ]);

        $competence = Competence::query()->create(['name' => 'Conduite']);
        $benevole = Benevole::factory()->create();
        $benevole->competences()->sync([$competence->id]);
        $benevole->disponibilites()->create([
            'starts_at' => '2030-05-01 08:00:00',
            'ends_at' => '2030-05-01 18:00:00',
            'notes' => 'Disponible toute la journee',
        ]);

        $existingMission = Mission::factory()->create([
            'starts_at' => '2030-05-01 10:00:00',
            'ends_at' => '2030-05-01 14:00:00',
            'required_volunteers' => 1,
            'status' => 'full',
        ]);

        $existingMission->affectations()->create([
            'benevole_id' => $benevole->id,
            'status' => 'assigned',
        ]);

        $newMission = Mission::factory()->create([
            'starts_at' => '2030-05-01 13:00:00',
            'ends_at' => '2030-05-01 16:00:00',
            'required_volunteers' => 1,
            'status' => 'open',
        ]);
        $newMission->competences()->sync([$competence->id]);

        $response = $this->actingAs($manager)
            ->from(route('missions.show', $newMission))
            ->post(route('missions.affectations.store', $newMission), [
                'benevole_id' => $benevole->id,
                'notes' => 'Doit etre refusee',
            ]);

        $response->assertRedirect(route('missions.show', $newMission));
        $response->assertSessionHasErrors('benevole_id');
        $this->assertCount(0, $newMission->fresh()->affectations);
    }

    public function test_assignment_is_blocked_when_benevole_lacks_required_competences(): void
    {
        $manager = User::factory()->coordinator()->create();
        $manager->benevole()->create([
            'is_active' => true,
        ]);

        $requiredCompetence = Competence::query()->create(['name' => 'Premiers secours']);
        $benevole = Benevole::factory()->create();
        $benevole->disponibilites()->create([
            'starts_at' => '2030-05-01 08:00:00',
            'ends_at' => '2030-05-01 18:00:00',
            'notes' => 'Disponible',
        ]);

        $mission = Mission::factory()->create([
            'starts_at' => '2030-05-01 10:00:00',
            'ends_at' => '2030-05-01 14:00:00',
            'required_volunteers' => 1,
            'status' => 'open',
        ]);
        $mission->competences()->sync([$requiredCompetence->id]);

        $response = $this->actingAs($manager)
            ->from(route('missions.show', $mission))
            ->post(route('missions.affectations.store', $mission), [
                'benevole_id' => $benevole->id,
                'notes' => 'Doit etre refusee',
            ]);

        $response->assertRedirect(route('missions.show', $mission));
        $response->assertSessionHasErrors('benevole_id');
        $this->assertCount(0, $mission->fresh()->affectations);
    }
}
