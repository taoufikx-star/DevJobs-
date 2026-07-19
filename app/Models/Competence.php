<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['nom'])]
class Competence extends Model
{
    use HasFactory;

    public function offres(): BelongsToMany
    {
        return $this->belongsToMany(Offre::class, 'offre_competence');
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_competence');
    }
}
