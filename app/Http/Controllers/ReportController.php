<?php

namespace App\Http\Controllers;

use App\Services\WorkshopReportService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __construct(
        private readonly WorkshopReportService $reportService
    ) {
    }

    public function index(Request $request): View
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $startDate = $validated['start_date'] ?? now()->startOfMonth()->toDateString();
        $endDate = $validated['end_date'] ?? now()->toDateString();

        $summary = $this->reportService->generateSummary($startDate, $endDate);

        return view('reports.index', $summary);
    }
}
