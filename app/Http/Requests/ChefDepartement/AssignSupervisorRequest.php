<?php

namespace App\Http\Requests\ChefDepartement;

use App\Models\Affectation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AssignSupervisorRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Affectation|null $stage */
        $stage = $this->route('affectation');

        return $stage ? ($this->user()?->can('assignSupervisor', $stage) ?? false) : false;
    }

    public function rules(): array
    {
        /** @var Affectation|null $stage */
        $stage = $this->route('affectation');

        return [
            'encadreur_id' => [
                'required',
                'integer',
                Rule::exists('encadreurs', 'id')->where(fn ($query) => $stage ? $query->where('service_id', $stage->service_id) : $query),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'encadreur_id.required' => 'L’encadreur est obligatoire.',
            'encadreur_id.exists' => 'L’encadreur sélectionné doit appartenir au même département.',
        ];
    }
}
