<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\ResetUserPasswordRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Enums\UserRole;
use App\Models\User;
use App\Services\Admin\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(
        private readonly UserService $userService,
    ) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', User::class);

        $filters = $request->only(['search', 'role', 'status']);
        $users = $this->userService->paginate($filters);
        $roles = UserRole::cases();
        $statusOptions = [
            'actif' => 'Actif',
            'inactif' => 'Inactif',
        ];

        return view('admin.users.index', compact('users', 'filters', 'roles', 'statusOptions'));
    }

    public function create(): View
    {
        $this->authorize('create', User::class);

        return view('admin.users.create', [
            'roles' => UserRole::cases(),
        ]);
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $this->authorize('create', User::class);

        $this->userService->create($request->validated(), (int) $request->user()->id);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Utilisateur créé avec succès.');
    }

    public function show(User $user): View
    {
        $this->authorize('view', $user);

        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user): View
    {
        $this->authorize('update', $user);

        return view('admin.users.edit', [
            'user' => $user,
            'roles' => UserRole::cases(),
        ]);
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $this->authorize('update', $user);

        $this->userService->update($user, $request->validated(), (int) $request->user()->id);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Utilisateur modifié avec succès.');
    }

    public function activer(User $user): RedirectResponse
    {
        $this->authorize('activate', $user);

        $this->userService->activate($user, (int) auth()->id());

        return redirect()
            ->route('admin.users.index')
            ->with('success', "L'utilisateur « {$user->name} » a été activé.");
    }

    public function desactiver(User $user): RedirectResponse
    {
        $this->authorize('deactivate', $user);

        $this->userService->deactivate($user, (int) auth()->id());

        return redirect()
            ->route('admin.users.index')
            ->with('success', "L'utilisateur « {$user->name} » a été désactivé.");
    }

    public function resetPassword(ResetUserPasswordRequest $request, User $user): RedirectResponse
    {
        $this->authorize('resetPassword', $user);

        $this->userService->resetPassword(
            $user,
            $request->validated()['password'],
            (int) $request->user()->id
        );

        return redirect()
            ->route('admin.users.show', $user)
            ->with('success', 'Mot de passe réinitialisé avec succès.');
    }
}
