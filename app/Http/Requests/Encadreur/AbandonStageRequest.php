<?php

namespace App\Http\Requests\Encadreur;

use App\Models\Affectation;
use Illuminate\Foundation\Http\FormRequest;

class AbandonStageRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Affectation|null $stage */
        $stage = $this->route('affectation');

        return $stage ? ($this->user()?->can('abandon', $stage) ?? false) : false;
    }

    public function rules(): array
    {
        return [
            'motif_fin' => ['required', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'motif_fin.required' => 'Le motif est obligatoire pour déclarer un abandon.',
        ];
    }
}
