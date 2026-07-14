<?php

namespace App\Http\Requests\Encadreur;

use App\Models\Affectation;
use Illuminate\Foundation\Http\FormRequest;

class StoreStageObservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Affectation|null $stage */
        $stage = $this->route('affectation');

        return $stage ? ($this->user()?->can('addObservation', $stage) ?? false) : false;
    }

    public function rules(): array
    {
        return [
            'contenu' => ['required', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'contenu.required' => 'Le contenu de l’observation est obligatoire.',
        ];
    }
}
