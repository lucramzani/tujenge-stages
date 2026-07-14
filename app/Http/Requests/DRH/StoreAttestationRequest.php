<?php

namespace App\Http\Requests\DRH;

use App\Models\Affectation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAttestationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'drh';
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'affectation_id' => [
                'required',
                'integer',
                Rule::exists('affectations', 'id')->where(fn ($query) => $query->where('statut', Affectation::STATUT_TERMINE)),
                Rule::unique('attestations', 'affectation_id'),
            ],
        ];
    }
}
