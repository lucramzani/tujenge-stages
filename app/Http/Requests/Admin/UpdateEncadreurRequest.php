<?php

namespace App\Http\Requests\Admin;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEncadreurRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $encadreur = $this->route('encadreur');
        $userId = $encadreur->user_id;

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users', 'name')
                    ->ignore($userId)
                    ->where(fn ($query) => $query
                        ->where('role', User::ROLE_ENCADREUR)
                        ->where('is_active', true)),
            ],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,'.$userId],
            'password' => ['nullable', 'string', 'min:8'],
            'service_id' => ['required', 'exists:services,id'],
            'specialite' => ['nullable', 'string', 'max:255'],
            'capacite_max' => ['required', 'integer', 'min:1', 'max:50'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Le nom est obligatoire.',
            'name.unique' => 'Un encadreur actif porte déjà ce nom.',
            'email.required' => 'L\'email est obligatoire.',
            'email.unique' => 'Cet email est déjà utilisé.',
            'service_id.required' => 'Le service est obligatoire.',
            'service_id.exists' => 'Le service sélectionné est invalide.',
            'capacite_max.required' => 'La capacité maximale est obligatoire.',
            'capacite_max.min' => 'La capacité minimale est de 1.',
            'capacite_max.max' => 'La capacité maximale est de 50.',
        ];
    }
}
