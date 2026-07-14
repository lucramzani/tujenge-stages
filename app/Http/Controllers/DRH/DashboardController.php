<?php

namespace App\Http\Controllers\DRH;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly DashboardService $dashboardService
    ) {
    }

    public function index(): View
    {
        return view('drh.dashboard', $this->dashboardService->drh());
    }
}
