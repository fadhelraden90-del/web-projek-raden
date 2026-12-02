<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Institution;
use App\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $today = Carbon::today();

        $stats = [
            'total' => Visit::count(),
            'today' => Visit::whereDate('visit_date', $today)->count(),
            'month' => Visit::whereYear('visit_date', $today->year)
                ->whereMonth('visit_date', $today->month)
                ->count(),
            'visiting' => Visit::stillVisiting()->count(),
        ];

        $purposeBreakdown = Visit::query()
            ->selectRaw('purpose, COUNT(*) as total')
            ->groupBy('purpose')
            ->orderByDesc('total')
            ->get();

        $recentVisits = Visit::with(['guest.institution', 'employee'])
            ->latest('visit_date')
            ->latest('check_in')
            ->limit(8)
            ->get();

        $counts = [
            'institutions' => Institution::count(),
            'employees' => Employee::active()->count(),
        ];

        return view('dashboard', compact('stats', 'purposeBreakdown', 'recentVisits', 'counts'));
    }
}
