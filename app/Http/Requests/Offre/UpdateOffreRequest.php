<?php

namespace App\Http\Requests\Offre;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOffreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'titre' => ['sometimes', 'string', 'max:255'],
            'description' => ['sometimes', 'string'],
            'type_contrat' => ['sometimes', 'string', 'max:100'],
            'competences' => ['array'],
            'competences.*' => ['integer', 'exists:competences,id'],
        ];
    }
}
