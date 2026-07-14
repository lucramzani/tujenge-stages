<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\UpdatePasswordRequest;
use App\Services\Auth\PasswordService;
use Illuminate\Http\RedirectResponse;

class PasswordController extends Controller
{
    public function __construct(
        private readonly PasswordService $passwordService
    ) {
    }

    /**
     * Update the user's password.
     */
    public function update(UpdatePasswordRequest $request): RedirectResponse
    {
        $this->authorize('changePassword', $request->user());

        $validated = $request->validated();

        $this->passwordService->update(
            $request->user(),
            $validated['current_password'],
            $validated['password']
        );

        return back()->with('status', 'password-updated');
    }
}
