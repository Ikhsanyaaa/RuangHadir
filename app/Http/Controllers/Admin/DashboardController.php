<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ReportingService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request, ReportingService $reporting): View
    {
        $date = $request->query('date');
        try {
            $date = $date ? Carbon::parse($date) : Carbon::today();
        } catch (\Throwable $e) {
            $date = Carbon::today();
        }

        $stats = $reporting->dashboardStats($date);
        $weekly = $reporting->weeklyTrend($date);
        $recent = $reporting->recentActivity($date, 5);
        $notCheckedIn = $reporting->notCheckedIn($date);
        $incomplete = $reporting->incompleteAttendance($date);

        return view('admin.dashboard', compact('date', 'stats', 'weekly', 'recent', 'notCheckedIn', 'incomplete'));
    }
}