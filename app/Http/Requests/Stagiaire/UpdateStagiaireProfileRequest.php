<?php

namespace App\Http\Requests\Stagiaire;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStagiaireProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'stagiaire';
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'telephone' => ['required', 'string', 'max:30'],
            'adresse' => ['required', 'string', 'max:255'],
            'universite' => ['required', 'string', 'max:255'],
            'faculte' => ['required', 'string', 'max:255'],
            'filiere' => ['required', 'string', 'max:255'],
            'promotion' => ['required', 'string', 'max:255'],
            'date_naissance' => ['required', 'date', 'before:today'],
            'sexe' => ['required', 'in:homme,femme,autre'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }
}
