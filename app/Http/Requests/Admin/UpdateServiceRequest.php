<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $serviceId = $this->route('service');

        return [
            'nom' => ['required', 'string', 'max:255', 'unique:services,nom,'.$serviceId],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom du service est obligatoire.',
            'nom.unique' => 'Ce nom de service existe déjà.',
            'description.max' => 'La description ne peut pas dépasser 1000 caractères.',
        ];
    }
}