<?php

namespace App\Http\Requests\DRH;

use Illuminate\Foundation\Http\FormRequest;

class TransmitDemandeToPcaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'drh';
    }

    public function rules(): array
    {
        return [];
    }
}
