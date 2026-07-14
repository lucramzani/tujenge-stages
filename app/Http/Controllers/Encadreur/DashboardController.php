<?php

namespace App\Http\Controllers\Encadreur;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly DashboardService $dashboardService
    ) {
    }

    public function index(Request $request): View
    {
        return view('encadreur.dashboard', $this->dashboardService->encadreur($request->user()));
    }
}
