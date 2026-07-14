<?php

namespace App\Services\Auth;

use App\Enums\UserRole;
use App\Repositories\UserRepository;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class RegistrationService
{
    public function __construct(
        private readonly UserRepository $users
    ) {
    }

    /**
     * @param array{name:string,email:string,password:string} $data
     */
    public function register(array $data): void
    {
        foreach ([
            UserRole::Admin->value,
            UserRole::Drh->value,
            UserRole::Encadreur->value,
            UserRole::Stagiaire->value,
            'chef_departement',
        ] as $roleName) {
            Role::findOrCreate($roleName, 'web');
        }

        $user = $this->users->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => UserRole::Stagiaire->value,
            'is_active' => true,
        ]);

        $user->syncRoles([UserRole::Stagiaire->value]);

        event(new Registered($user));

        Auth::login($user);
    }
}
