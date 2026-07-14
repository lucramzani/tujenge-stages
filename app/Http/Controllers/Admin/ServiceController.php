<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreServiceRequest;
use App\Http\Requests\Admin\UpdateServiceRequest;
use App\Models\Service;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function __construct(
        private readonly ActivityLogService $activityLogService,
    ) {}

    public function index(Request $request): View
    {
        $query = Service::query();

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $services = $query->withCount('encadreurs')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.services.index', compact('services'));
    }

    public function create(): View
    {
        return view('admin.services.create');
    }

    public function store(StoreServiceRequest $request): RedirectResponse
    {
        $service = Service::create($request->validated());

        $this->activityLogService->logServiceCreation(
            $service->id,
            auth()->id(),
            $service->nom
        );

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Service créé avec succès.');
    }

    public function edit(Service $service): View
    {
        return view('admin.services.edit', compact('service'));
    }

    public function update(UpdateServiceRequest $request, Service $service): RedirectResponse
    {
        $service->update($request->validated());

        $this->activityLogService->logServiceUpdate(
            $service->id,
            auth()->id(),
            $service->nom
        );

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Service modifié avec succès.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $this->activityLogService->logBlockedDeletion(
            auth()->id() ?? 0,
            "service « {$service->nom} »",
            'Suppression physique désactivée.'
        );

        return redirect()
            ->route('admin.services.index')
            ->with('error', 'La suppression physique des services est désactivée. Cette action est protégée.');
    }
}
