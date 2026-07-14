<?php

namespace App\Http\Requests\DRH;

use App\Models\Affectation;
use App\Models\DemandeStage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAffectationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Affectation::class) ?? false;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'demande_stage_id' => [
                'required',
                'integer',
                Rule::exists('demandes_stage', 'id')->where(fn ($query) => $query->where('statut', DemandeStage::STATUT_ACCEPTEE)),
                Rule::unique('affectations', 'demande_stage_id'),
            ],
            'service_id' => ['required', 'integer', Rule::exists('services', 'id')],
        ];
    }

    public function messages(): array
    {
        return [
            'demande_stage_id.required' => 'La demande de stage est obligatoire.',
            'demande_stage_id.exists' => 'La demande sélectionnée n\'est pas valide ou n\'est pas validée par le DRH.',
            'demande_stage_id.unique' => 'Cette demande a déjà été affectée.',
            'service_id.required' => 'Le département est obligatoire.',
            'service_id.exists' => 'Le département sélectionné est invalide.',
        ];
    }
}
