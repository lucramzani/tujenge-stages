<?php

namespace App\Services\Auth;

use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class PasswordService
{
    public function __construct(
        private readonly UserRepository $users
    ) {
    }

    public function update(User $user, string $currentPassword, string $password): User
    {
        if (! Hash::check($currentPassword, $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => 'Le mot de passe actuel est incorrect.',
            ]);
        }

        return $this->users->update($user, [
            'password' => Hash::make($password),
        ]);
    }
}
