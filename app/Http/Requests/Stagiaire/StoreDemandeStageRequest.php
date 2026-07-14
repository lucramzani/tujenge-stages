<?php

namespace App\Http\Requests\Stagiaire;

use Illuminate\Foundation\Http\FormRequest;

class StoreDemandeStageRequest extends FormRequest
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
            'date_debut' => ['required', 'date', 'after_or_equal:today'],
            'date_fin' => ['required', 'date', 'after_or_equal:date_debut'],
            'lettre' => ['required', 'file', 'mimetypes:application/pdf', 'mimes:pdf', 'max:5120'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'lettre' => 'lettre de recommandation',
            'date_debut' => 'date de début de stage',
        ];
    }

    public function messages(): array
    {
        return [
            'date_debut.after_or_equal' => 'La date de début de stage ne peut pas être dans le passé.',
            'lettre.required' => 'La lettre de recommandation est obligatoire.',
            'lettre.mimetypes' => 'La lettre doit être au format PDF.',
            'lettre.mimes' => 'La lettre doit être au format PDF.',
            'lettre.max' => 'La lettre ne doit pas dépasser 5 Mo.',
        ];
    }
}
