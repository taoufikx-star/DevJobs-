<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCompetencesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'competences' => ['required', 'array'],
            'competences.*' => ['integer', 'exists:competences,id'],
        ];
    }
}
