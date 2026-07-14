<?php

namespace App\Repositories;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class UserRepository
{
    public function findByEmail(string $email): ?User
    {
        return User::query()->where('email', $email)->first();
    }

    public function paginate(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = User::query();

        if (! empty($filters['search'])) {
            $search = mb_strtolower(trim((string) $filters['search']));

            $query->where(function ($builder) use ($search) {
                $builder
                    ->whereRaw('LOWER(name) like ?', ["%{$search}%"])
                    ->orWhereRaw('LOWER(email) like ?', ["%{$search}%"])
                    ->orWhereRaw('LOWER(role) like ?', ["%{$search}%"]);
            });
        }

        if (! empty($filters['role'])) {
            $query->where('role', $filters['role']);
        }

        if (! empty($filters['status'])) {
            match ($filters['status']) {
                'actif' => $query->where('is_active', true),
                'inactif' => $query->where('is_active', false),
                default => null,
            };
        }

        return $query
            ->orderByDesc('created_at')
            ->paginate($perPage);
    }

    public function create(array $data): User
    {
        return User::create($data);
    }

    public function update(User $user, array $data): User
    {
        $user->fill($data);
        $user->save();

        return $user->refresh();
    }

    public function setActive(User $user, bool $active): User
    {
        $user->update(['is_active' => $active]);

        return $user->refresh();
    }

    public function resetPassword(User $user, string $password): User
    {
        $user->update([
            'password' => $password,
            'remember_token' => null,
        ]);

        return $user->refresh();
    }

    public function hasActiveEncadreurWithSameName(string $name, ?int $exceptId = null): bool
    {
        return User::query()
            ->where('role', User::ROLE_ENCADREUR)
            ->where('is_active', true)
            ->whereRaw('LOWER(name) = ?', [mb_strtolower(trim($name))])
            ->when($exceptId !== null, fn ($query) => $query->where('id', '!=', $exceptId))
            ->exists();
    }

    /**
     * @return Collection<int, User>
     */
    public function activeByRole(string $role): Collection
    {
        return User::query()
            ->where('role', $role)
            ->where('is_active', true)
            ->get();
    }
}
