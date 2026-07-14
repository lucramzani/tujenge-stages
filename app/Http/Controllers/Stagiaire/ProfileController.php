<?php

namespace App\Http\Controllers\Stagiaire;

use App\Http\Controllers\Controller;
use App\Http\Requests\Stagiaire\StoreStagiaireProfileRequest;
use App\Http\Requests\Stagiaire\UpdateStagiaireProfileRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(Request $request): View
    {
        $stagiaire = $request->user()->stagiaire;

        if (! $stagiaire) {
            return view('stagiaire.profil.index', [
                'stagiaire' => null,
            ]);
        }

        return view('stagiaire.profil.index', [
            'stagiaire' => $stagiaire->load('user'),
        ]);
    }

    public function create(Request $request): View|RedirectResponse
    {
        if ($request->user()->stagiaire) {
            return redirect()->route('stagiaire.profil.edit');
        }

        return view('stagiaire.profil.create');
    }

    public function store(StoreStagiaireProfileRequest $request): RedirectResponse
    {
        $user = $request->user();
        $photoPath = $request->file('photo')?->store('stagiaires/photos', 'public');

        try {
            DB::transaction(function () use ($user, $request, $photoPath): void {
                $user->stagiaire()->create([
                    'telephone' => (string) $request->string('telephone'),
                    'adresse' => (string) $request->string('adresse'),
                    'universite' => (string) $request->string('universite'),
                    'faculte' => (string) $request->string('faculte'),
                    'filiere' => (string) $request->string('filiere'),
                    'promotion' => (string) $request->string('promotion'),
                    'date_naissance' => $request->date('date_naissance'),
                    'sexe' => (string) $request->string('sexe'),
                    'photo' => $photoPath,
                ]);
            });
        } catch (\Throwable $throwable) {
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }

            throw $throwable;
        }

        return redirect()
            ->route('stagiaire.profil.index')
            ->with('status', 'Profil stagiaire cree avec succes.');
    }

    public function edit(Request $request): View|RedirectResponse
    {
        $stagiaire = $request->user()->stagiaire;

        if (! $stagiaire) {
            return redirect()->route('stagiaire.profil.create');
        }

        return view('stagiaire.profil.edit', [
            'stagiaire' => $stagiaire,
        ]);
    }

    public function update(UpdateStagiaireProfileRequest $request): RedirectResponse
    {
        $stagiaire = $request->user()->stagiaire;

        if (! $stagiaire) {
            return redirect()->route('stagiaire.profil.create');
        }

        $photoPath = $stagiaire->photo;

        if ($request->hasFile('photo')) {
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }

            $photoPath = $request->file('photo')->store('stagiaires/photos', 'public');
        }

        try {
            $stagiaire->update([
                'telephone' => (string) $request->string('telephone'),
                'adresse' => (string) $request->string('adresse'),
                'universite' => (string) $request->string('universite'),
                'faculte' => (string) $request->string('faculte'),
                'filiere' => (string) $request->string('filiere'),
                'promotion' => (string) $request->string('promotion'),
                'date_naissance' => $request->date('date_naissance'),
                'sexe' => (string) $request->string('sexe'),
                'photo' => $photoPath,
            ]);
        } catch (\Throwable $throwable) {
            if ($request->hasFile('photo') && $photoPath) {
                Storage::disk('public')->delete($photoPath);
            }

            throw $throwable;
        }

        return redirect()
            ->route('stagiaire.profil.index')
            ->with('status', 'Profil stagiaire mis a jour avec succes.');
    }
}
