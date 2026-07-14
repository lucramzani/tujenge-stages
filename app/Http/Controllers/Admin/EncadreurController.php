<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreEncadreurRequest;
use App\Http\Requests\Admin\UpdateEncadreurRequest;
use App\Models\Encadreur;
use App\Models\Service;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class EncadreurController extends Controller
{
    public function __construct(
        private readonly ActivityLogService $activityLogService,
    ) {}

    public function index(Request $request): View
    {
        $query = Encadreur::with(['user', 'service']);

        if ($search = $request->get('search')) {
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($serviceId = $request->get('service_id')) {
            $query->where('service_id', $serviceId);
        }

        $encadreurs = $query->orderBy('created_at', 'desc')->paginate(10);
        $services = Service::orderBy('nom')->pluck('nom', 'id');

        return view('admin.encadreurs.index', compact('encadreurs', 'services'));
    }

    public function create(): View
    {
        $services = Service::orderBy('nom')->pluck('nom', 'id');

        return view('admin.encadreurs.create', compact('services'));
    }

    public function store(StoreEncadreurRequest $request): RedirectResponse
    {
        $user = \App\Models\User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'encadreur',
        ]);

        $encadreur = Encadreur::create([
            'user_id' => $user->id,
            'service_id' => $request->service_id,
            'specialite' => $request->specialite,
            'capacite_max' => $request->capacite_max,
        ]);

        $this->activityLogService->logEncadreurCreation(
            $encadreur->id,
            auth()->id(),
            $user->name
        );

        return redirect()
            ->route('admin.encadreurs.index')
            ->with('success', 'Encadreur ajouté avec succès.');
    }

    public function edit(Encadreur $encadreur): View
    {
        $services = Service::orderBy('nom')->pluck('nom', 'id');

        return view('admin.encadreurs.edit', compact('encadreur', 'services'));
    }

    public function update(UpdateEncadreurRequest $request, Encadreur $encadreur): RedirectResponse
    {
        $user = $encadreur->user;
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        if ($request->filled('password')) {
            $user->update(['password' => Hash::make($request->password)]);
        }

        $encadreur->update([
            'service_id' => $request->service_id,
            'specialite' => $request->specialite,
            'capacite_max' => $request->capacite_max,
        ]);

        $this->activityLogService->logEncadreurUpdate(
            $encadreur->id,
            auth()->id(),
            $user->name
        );

        return redirect()
            ->route('admin.encadreurs.index')
            ->with('success', 'Encadreur modifié avec succès.');
    }

    public function destroy(Encadreur $encadreur): RedirectResponse
    {
        $user = $encadreur->user;
        $name = $user?->name ?? 'Encadreur';

        $encadreur->delete();

        if ($user) {
            $user->update([
                'is_active' => false,
            ]);
        }

        $this->activityLogService->logBlockedDeletion(
            auth()->id() ?? 0,
            "encadreur « {$name} »",
            'Le compte associé a été désactivé et le profil encadreur archivé.'
        );

        return redirect()
            ->route('admin.encadreurs.index')
            ->with('success', 'Encadreur supprimé avec succès.');
    }
}
