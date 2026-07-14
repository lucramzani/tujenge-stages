<?php

namespace App\Http\Requests\Report;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReportFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array($this->user()?->role, ['admin', 'drh'], true);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'year' => ['nullable', 'integer', 'min:2020', 'max:'.(now()->year + 1)],
            'month' => ['nullable', 'integer', 'min:1', 'max:12'],
            'service_id' => ['nullable', 'integer', Rule::exists('services', 'id')],
            'universite' => ['nullable', 'string', 'max:255'],
        ];
    }
}
