<?php

namespace App\Http\Requests\Stagiaire;

use App\Models\Affectation;
use Illuminate\Foundation\Http\FormRequest;

class StoreDailyNoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Affectation|null $stage */
        $stage = $this->route('affectation');

        return $stage ? ($this->user()?->can('createDailyNote', $stage) ?? false) : false;
    }

    public function rules(): array
    {
        return [
            'contenu' => ['required', 'string', 'max:4000'],
        ];
    }

    public function messages(): array
    {
        return [
            'contenu.required' => 'La note du jour est obligatoire.',
        ];
    }
}
