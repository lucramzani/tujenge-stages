<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Accès refusé</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50">
    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="max-w-lg w-full rounded-3xl bg-white p-8 shadow-sm ring-1 ring-slate-200">
            <div class="inline-flex rounded-full bg-rose-50 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-rose-700 ring-1 ring-rose-200">
                403
            </div>
            <h1 class="mt-6 text-2xl font-bold text-slate-900">Accès refusé</h1>
            <p class="mt-3 text-sm leading-6 text-slate-600">
                Vous n’êtes pas autorisé à accéder à cette ressource. Si vous pensez que c’est une erreur, contactez l’administrateur du système.
            </p>
            <div class="mt-8 flex gap-3">
                <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                    Retour
                </a>
            </div>
        </div>
    </div>
</body>
</html>
