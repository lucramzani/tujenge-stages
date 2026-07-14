<?php

namespace App\Http\Requests\Encadreur;

use App\Models\Affectation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAffectationOutcomeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'statut' => ['required', 'string', Rule::in([
                Affectation::STATUT_TERMINE,
                Affectation::STATUT_ABANDONNE,
                Affectation::STATUT_AUTRE,
            ])],
            'motif_fin' => ['nullable', 'string', 'max:2000', 'required_if:statut,'.Affectation::STATUT_ABANDONNE.','.Affectation::STATUT_AUTRE],
        ];
    }

    public function messages(): array
    {
        return [
            'motif_fin.required_if' => 'Le motif est obligatoire pour une interruption du stage.',
        ];
    }
}
