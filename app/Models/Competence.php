<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Competence extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    public function benevoles(): BelongsToMany
    {
        return $this->belongsToMany(Benevole::class, 'benevole_competence')->withTimestamps();
    }

    public function missions(): BelongsToMany
    {
        return $this->belongsToMany(Mission::class, 'competence_mission')->withTimestamps();
    }
}
