<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SecurityIssue;
use App\Models\PatrolSchedule;
use App\Models\Department;
use Carbon\Carbon;

class AlertController extends Controller
{
    public function index()
    {
        // 1. Critical Unresolved Issues
        $criticalIssues = SecurityIssue::with('department')
            ->where('severity', 'Kritis')
            ->whereIn('status', ['Baru', 'Diproses'])
            ->orderBy('due_date', 'asc')
            ->get();

        // 2. Overdue Issues (SLA breached)
        $overdueIssues = SecurityIssue::with('department')
            ->overdue()
            ->orderBy('due_date', 'asc')
            ->get();

        // 3. New Unassigned / Need Action issues
        $needActionIssues = SecurityIssue::with('department')
            ->where('status', 'Baru')
            ->orderBy('created_at', 'desc')
            ->get();

        // 4. Upcoming Schedules
        $upcomingSchedules = PatrolSchedule::with(['department', 'team'])
            ->where('status', 'Terjadwal')
            ->get();

        // SLA Performance metrics
        $totalResolved = SecurityIssue::whereIn('status', ['Selesai', 'Terverifikasi'])->count();
        $totalAll = SecurityIssue::count();
        $slaRate = $totalAll > 0 ? round(($totalResolved / $totalAll) * 100, 1) : 0;

        return view('alerts.index', compact(
            'criticalIssues',
            'overdueIssues',
            'needActionIssues',
            'upcomingSchedules',
            'slaRate'
        ));
    }
}
