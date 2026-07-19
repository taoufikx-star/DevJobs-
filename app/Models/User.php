<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['prenom', 'nom', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isEntreprise(): bool
    {
        return $this->role === 'entreprise';
    }

    public function isCandidat(): bool
    {
        return $this->role === 'candidat';
    }

    /**
     * Profil entreprise associé (si role = entreprise).
     */
    public function entreprise(): HasOne
    {
        return $this->hasOne(Entreprise::class);
    }

    /**
     * Compétences renseignées par le candidat.
     */
    public function competences(): BelongsToMany
    {
        return $this->belongsToMany(Competence::class, 'user_competence');
    }

    /**
     * Candidatures soumises par le candidat.
     */
    public function candidatures(): HasMany
    {
        return $this->hasMany(Candidature::class);
    }
}
