<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureStagiaireProfileCompleted
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $stagiaire = $user?->stagiaire;

        if (! $user || $user->role !== 'stagiaire') {
            abort(403, 'Acces non autorise.');
        }

        if (! $stagiaire || ! $stagiaire->isComplete()) {
            return redirect()
                ->route($stagiaire ? 'stagiaire.profil.edit' : 'stagiaire.profil.create')
                ->with('warning', 'Complete ton profil stagiaire avant de soumettre une demande de stage.');
        }

        return $next($request);
    }
}
