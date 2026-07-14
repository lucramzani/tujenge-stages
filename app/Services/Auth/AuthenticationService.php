<?php

namespace App\Services\Auth;

use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthenticationService
{
    public function __construct(
        private readonly UserRepository $users
    ) {
    }

    /**
     * @param array{email:string,password:string} $credentials
     */
    public function authenticate(array $credentials, bool $remember, string $ipAddress): void
    {
        $this->ensureIsNotRateLimited($credentials['email'], $ipAddress);

        $user = $this->users->findByEmail($credentials['email']);

        if (
            ! $user
            || ! $user->isActive()
            || ! Hash::check($credentials['password'], $user->password)
        ) {
            RateLimiter::hit($this->throttleKey($credentials['email'], $ipAddress));

            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }

        Auth::login($user, $remember);

        RateLimiter::clear($this->throttleKey($credentials['email'], $ipAddress));
    }

    public function logout(): void
    {
        Auth::guard('web')->logout();
    }

    private function ensureIsNotRateLimited(string $email, string $ipAddress): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey($email, $ipAddress), 5)) {
            return;
        }

        $seconds = RateLimiter::availableIn($this->throttleKey($email, $ipAddress));

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    private function throttleKey(string $email, string $ipAddress): string
    {
        return Str::transliterate(Str::lower($email).'|'.$ipAddress);
    }
}
