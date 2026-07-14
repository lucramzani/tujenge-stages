<?php

namespace App\Http\Middleware;

use App\Services\Auth\DashboardResolverService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectDashboardByRole
{
    public function __construct(
        private readonly DashboardResolverService $dashboardResolver
    ) {
    }

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user) {
            return redirect()->route($this->dashboardResolver->resolve($user));
        }

        return $next($request);
    }
}
