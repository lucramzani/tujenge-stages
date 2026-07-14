@php
    $isEdit = $isEdit ?? false;
    $selectedRole = old('role', $user->role ?? '');
@endphp

<div class="space-y-6">
    <div>
        <x-input-label for="name" :value="__('Nom complet')" />
        <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', $user->name ?? '')" required autofocus />
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="email" :value="__('Email')" />
        <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', $user->email ?? '')" required />
        <x-input-error :messages="$errors->get('email')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="role" :value="__('Rôle')" />
        <select id="role" name="role" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
            <option value="">Sélectionner un rôle</option>
            @foreach ($roles as $role)
                <option value="{{ $role->value }}" @selected($selectedRole === $role->value)>
                    {{ $role->label() }}
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('role')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="password" :value="$isEdit ? __('Nouveau mot de passe (facultatif)') : __('Mot de passe')" />
        <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" {{ $isEdit ? '' : 'required' }} />
        <x-input-error :messages="$errors->get('password')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="password_confirmation" :value="$isEdit ? __('Confirmer le nouveau mot de passe') : __('Confirmer le mot de passe')" />
        <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" {{ $isEdit ? '' : 'required' }} />
        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
    </div>
</div>
