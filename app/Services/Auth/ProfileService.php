<?php

namespace App\Services\Auth;

use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class ProfileService
{
    public function __construct(
        private readonly UserRepository $users
    ) {
    }

    /**
     * @param array{name:string,email:string} $data
     */
    public function update(User $user, array $data): User
    {
        $emailChanged = $user->email !== $data['email'];

        $updatedUser = $this->users->update($user, $data);

        if ($emailChanged) {
            $updatedUser->forceFill([
                'email_verified_at' => null,
            ])->save();
        }

        return $updatedUser->refresh();
    }

    public function delete(User $user, string $password): void
    {
        if (! Hash::check($password, $user->password)) {
            throw ValidationException::withMessages([
                'password' => 'Le mot de passe saisi est incorrect.',
            ]);
        }

        $this->users->delete($user);
    }
}
