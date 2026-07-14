<?php

namespace App\Services\Admin;

use App\Models\User;
use App\Repositories\UserRepository;
use App\Services\ActivityLogService;
use Illuminate\Database\DatabaseManager;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class UserService
{
    public function __construct(
        private readonly UserRepository $users,
        private readonly ActivityLogService $activityLogs,
        private readonly DatabaseManager $db,
    ) {
    }

    public function paginate(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        return $this->users->paginate($filters, $perPage);
    }

    /**
     * @param array{name:string,email:string,password:string,role:string} $data
     */
    public function create(array $data, int $actorId): User
    {
        return $this->db->transaction(function () use ($data, $actorId): User {
            $this->ensureEncadreurNameIsAvailable($data['name'], $data['role']);

            $user = $this->users->create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => $data['role'],
                'is_active' => true,
            ]);

            $user->syncRoles([$data['role']]);

            $this->activityLogs->logUserCreation(
                $user->id,
                $actorId,
                $user->name,
                $user->roleLabel(),
            );

            return $user->refresh();
        });
    }

    /**
     * @param array{name:string,email:string,role:string,password?:string|null} $data
     */
    public function update(User $user, array $data, int $actorId): User
    {
        return $this->db->transaction(function () use ($user, $data, $actorId): User {
            $this->ensureEncadreurNameIsAvailable(
                $data['name'],
                $data['role'],
                $user->id
            );

            $payload = [
                'name' => $data['name'],
                'email' => $data['email'],
                'role' => $data['role'],
            ];

            if (! empty($data['password'])) {
                $payload['password'] = Hash::make($data['password']);
            }

            $updatedUser = $this->users->update($user, $payload);
            $updatedUser->syncRoles([$data['role']]);

            $this->activityLogs->logUserUpdate(
                $updatedUser->id,
                $actorId,
                $updatedUser->name
            );

            return $updatedUser;
        });
    }

    public function activate(User $user, int $actorId): User
    {
        return $this->db->transaction(function () use ($user, $actorId): User {
            if ($user->id === $actorId) {
                throw ValidationException::withMessages([
                    'user' => "Vous ne pouvez pas activer votre propre compte depuis l'administration.",
                ]);
            }

            $this->ensureEncadreurNameIsAvailable($user->name, $user->role, $user->id);

            $updatedUser = $this->users->setActive($user, true);

            $this->activityLogs->logUserActivation(
                $updatedUser->id,
                $actorId,
                $updatedUser->name,
                'activer'
            );

            return $updatedUser;
        });
    }

    public function deactivate(User $user, int $actorId): User
    {
        return $this->db->transaction(function () use ($user, $actorId): User {
            if ($user->id === $actorId) {
                throw ValidationException::withMessages([
                    'user' => 'Vous ne pouvez pas désactiver votre propre compte.',
                ]);
            }

            $updatedUser = $this->users->setActive($user, false);

            $this->activityLogs->logUserActivation(
                $updatedUser->id,
                $actorId,
                $updatedUser->name,
                'desactiver'
            );

            return $updatedUser;
        });
    }

    public function resetPassword(User $user, string $password, int $actorId): User
    {
        return $this->db->transaction(function () use ($user, $password, $actorId): User {
            if ($user->id === $actorId) {
                throw ValidationException::withMessages([
                    'user' => 'Utilisez la page profil pour modifier votre propre mot de passe.',
                ]);
            }

            $updatedUser = $this->users->resetPassword(
                $user,
                Hash::make($password)
            );

            $updatedUser->forceFill([
                'remember_token' => Str::random(60),
            ])->save();

            $this->activityLogs->logUserPasswordReset(
                $updatedUser->id,
                $actorId,
                $updatedUser->name
            );

            return $updatedUser;
        });
    }

    private function ensureEncadreurNameIsAvailable(string $name, string $role, ?int $exceptId = null): void
    {
        if ($role !== User::ROLE_ENCADREUR) {
            return;
        }

        if (! $this->users->hasActiveEncadreurWithSameName($name, $exceptId)) {
            return;
        }

        throw ValidationException::withMessages([
            'name' => 'Un encadreur actif porte déjà ce nom.',
        ]);
    }
}
