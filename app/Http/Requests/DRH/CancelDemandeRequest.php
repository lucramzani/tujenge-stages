<?php

namespace App\Http\Requests\DRH;

use Illuminate\Foundation\Http\FormRequest;

class CancelDemandeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'drh';
    }

    public function rules(): array
    {
        return [
            'motif' => ['required', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'motif.required' => 'Le motif d\'annulation est obligatoire.',
            'motif.max' => 'Le motif ne doit pas dépasser 1000 caractères.',
        ];
    }
}
