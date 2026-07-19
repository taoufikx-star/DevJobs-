<?php

namespace App\Http\Requests\Offre;

use Illuminate\Foundation\Http\FormRequest;

class StoreOffreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'titre' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'type_contrat' => ['required', 'string', 'max:100'],
            'competences' => ['array'],
            'competences.*' => ['integer', 'exists:competences,id'],
        ];
    }
}
