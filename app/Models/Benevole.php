<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Benevole extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'phone',
        'city',
        'availability_notes',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function affectations(): HasMany
    {
        return $this->hasMany(Affectation::class);
    }

    public function disponibilites(): HasMany
    {
        return $this->hasMany(Disponibilite::class);
    }

    public function missions(): BelongsToMany
    {
        return $this->belongsToMany(Mission::class, 'affectations')
            ->withPivot(['status', 'notes'])
            ->withTimestamps();
    }

    public function competences(): BelongsToMany
    {
        return $this->belongsToMany(Competence::class, 'benevole_competence')->withTimestamps();
    }

    public function isAvailableFor(Mission $mission): bool
    {
        return $this->disponibilites()
            ->where('starts_at', '<=', $mission->starts_at)
            ->where('ends_at', '>=', $mission->ends_at)
            ->exists();
    }

    public function hasMissionConflictFor(Mission $mission): bool
    {
        return $this->missions()
            ->whereKeyNot($mission->id)
            ->where(function ($query) use ($mission) {
                $query
                    ->where('starts_at', '<', $mission->ends_at)
                    ->where('ends_at', '>', $mission->starts_at);
            })
            ->exists();
    }

    public function hasRequiredCompetencesFor(Mission $mission): bool
    {
        $requiredCompetenceIds = $mission->competences()->pluck('competences.id');

        if ($requiredCompetenceIds->isEmpty()) {
            return true;
        }

        $benevoleCompetenceIds = $this->competences()->pluck('competences.id');

        return $requiredCompetenceIds->diff($benevoleCompetenceIds)->isEmpty();
    }
}
