<?php

namespace App\Http\Requests\Encadreur;

use App\Models\Affectation;
use Illuminate\Foundation\Http\FormRequest;

class StartStageRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Affectation|null $stage */
        $stage = $this->route('affectation');

        return $stage ? ($this->user()?->can('start', $stage) ?? false) : false;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [];
    }
}
