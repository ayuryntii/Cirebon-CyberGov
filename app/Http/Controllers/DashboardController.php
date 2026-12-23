<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\PatrolChecklist;
use App\Models\PatrolSchedule;
use App\Models\SecurityIssue;
use App\Models\Team;
use App\Models\WebVulnerabilityScan;
use Illuminate\View\View;

class DashboardController extends Controller
{
    private const INDICATOR_COLUMNS = [
        'Password Login' => 'has_login_password',
        'OS Original' => 'is_os_original',
        'OS Terupdate' => 'is_os_updated',
        'Sinkron Waktu' => 'is_time_synced',
        'Antivirus Terpasang' => 'has_antivirus',
        'Antivirus Terupdate' => 'is_antivirus_updated',
        'Clean Desk (Password)' => 'no_password_on_desk',
        'Clean Desk (Dokumen)' => 'desk_clean_of_secret_docs',
        'Terdapat CCTV' => 'has_cctv',
        'Terdapat APAR' => 'has_apar',
        'Akses Pintu Terkontrol' => 'has_door_access',
    ];

    public function landing(): View
    {
        $totalDepartments = Department::count();
        $totalChecklists = PatrolChecklist::count();
        $totalSchedules = PatrolSchedule::count();
        $completedSchedules = PatrolSchedule::where('status', 'Selesai')->count();
        $avgCompliance = $totalChecklists > 0 ? round(PatrolChecklist::avg('compliance_score'), 1) : 0;

        $schedules = PatrolSchedule::with(['department', 'team'])->orderBy('id', 'asc')->get();
        $teams = Team::with('members')->get();

        $safeCount = PatrolChecklist::where('risk_level', 'Aman')->count();
        $mediumCount = PatrolChecklist::where('risk_level', 'Sedang')->count();
        $vulnerableCount = PatrolChecklist::where('risk_level', 'Rentan')->count();
        $criticalCount = PatrolChecklist::where('risk_level', 'Kritis')->count();

        $totalWebScans = WebVulnerabilityScan::count();
        $totalWebAlerts = WebVulnerabilityScan::sum('total_alerts');
        $webScansCritical = WebVulnerabilityScan::where('risk_level', 'Kritis')->count();
        $rdpExposedCount = WebVulnerabilityScan::where('has_rdp_open', true)->count();
        $deviceStats = PatrolChecklist::selectRaw('device_type, count(*) as count')
            ->groupBy('device_type')
            ->pluck('count', 'device_type')
            ->toArray();

        return view('landing', compact(
            'totalDepartments',
            'totalChecklists',
            'totalSchedules',
            'completedSchedules',
            'avgCompliance',
            'schedules',
            'teams',
            'safeCount',
            'mediumCount',
            'vulnerableCount',
            'criticalCount',
            'totalWebScans',
            'totalWebAlerts',
            'webScansCritical',
            'rdpExposedCount',
            'deviceStats'
        ));
    }

    public function index(): View
    {
        $user = auth()->user();
        $currentRole = $user?->role ?? 'opd';
        $deptId = ($currentRole === 'opd') ? ($user?->department_id ?? 1) : null;
        $userDept = $deptId ? Department::find($deptId) : null;

        $checklistQuery = fn () => PatrolChecklist::when($deptId, fn ($q) => $q->where('department_id', $deptId));
        $webScanQuery = fn () => WebVulnerabilityScan::when($deptId, fn ($q) => $q->where('department_id', $deptId));
        $issueQuery = fn () => SecurityIssue::when($deptId, fn ($q) => $q->where('department_id', $deptId));

        $totalDepartments = $deptId ? 1 : Department::count();
        $totalChecklists = $checklistQuery()->count();
        $avgCompliance = $totalChecklists > 0 ? round($checklistQuery()->avg('compliance_score'), 1) : 0;

        $criticalCount = $checklistQuery()->where('risk_level', 'Kritis')->count();
        $vulnerableCount = $checklistQuery()->where('risk_level', 'Rentan')->count();
        $mediumCount = $checklistQuery()->where('risk_level', 'Sedang')->count();
        $safeCount = $checklistQuery()->where('risk_level', 'Aman')->count();

        $totalWebScans = $webScanQuery()->count();
        $totalWebAlerts = $webScanQuery()->sum('total_alerts');
        $webScansCritical = $webScanQuery()->where(function ($q) {
            $q->where('high_alerts', '>', 0)->orWhere('has_rdp_open', true);
        })->count();
        $rdpExposedCount = $webScanQuery()->where('has_rdp_open', true)->count();
        $webScansList = $webScanQuery()
            ->with('department')
            ->orderBy('high_alerts', 'desc')
            ->orderBy('medium_alerts', 'desc')
            ->get();

        $indicators = $this->computeIndicators($checklistQuery, $totalChecklists);

        $departments = Department::when($deptId, fn ($q) => $q->where('id', $deptId))
            ->withCount('checklists')
            ->get()
            ->map(function ($dept) {
                $dept->avg_score = $dept->checklists_count > 0
                    ? round($dept->checklists()->avg('compliance_score'), 1)
                    : 0;
                return $dept;
            });

        $osStats = $checklistQuery()
            ->selectRaw('os_name, count(*) as count')
            ->groupBy('os_name')
            ->pluck('count', 'os_name')
            ->toArray();

        $deviceStats = $checklistQuery()
            ->selectRaw('device_type, count(*) as count')
            ->groupBy('device_type')
            ->pluck('count', 'device_type')
            ->toArray();

        $recentChecklists = $checklistQuery()->with('department')->latest()->take(6)->get();
        $schedules = PatrolSchedule::when($deptId, fn ($q) => $q->where('department_id', $deptId))
            ->with(['department', 'team'])
            ->orderByRaw("CASE WHEN status = 'Selesai' THEN 1 ELSE 0 END ASC")
            ->latest()
            ->take(5)
            ->get();

        $issueStats = [
            'Baru' => $issueQuery()->where('status', 'Baru')->count(),
            'Diproses' => $issueQuery()->where('status', 'Diproses')->count(),
            'Selesai' => $issueQuery()->where('status', 'Selesai')->count(),
            'Terverifikasi' => $issueQuery()->where('status', 'Terverifikasi')->count(),
        ];
        $totalIssues = array_sum($issueStats);
        $issueNeedAction = $issueStats['Baru'] + $issueStats['Diproses'];
        $issuePendingVerify = $issueStats['Selesai'];
        $issueCriticalOpen = $issueQuery()->where('severity', 'Kritis')->whereIn('status', ['Baru', 'Diproses'])->count();
        $issueOverdue = $issueQuery()->overdue()->count();
        $slaResolutionRate = $totalIssues > 0
            ? round((($issueStats['Selesai'] + $issueStats['Terverifikasi']) / $totalIssues) * 100, 1)
            : 100.0;

        $priorityIssues = $issueQuery()
            ->with('department')
            ->orderByRaw("CASE status WHEN 'Baru' THEN 1 WHEN 'Diproses' THEN 2 WHEN 'Selesai' THEN 3 ELSE 4 END ASC")
            ->orderByRaw("CASE severity WHEN 'Kritis' THEN 1 WHEN 'Tinggi' THEN 2 WHEN 'Sedang' THEN 3 ELSE 4 END ASC")
            ->take(6)
            ->get();

        $pendingSchedulesCount = PatrolSchedule::where('status', '!=', 'Selesai')->count();
        $completedSchedulesCount = PatrolSchedule::where('status', 'Selesai')->count();
        $teams = Team::withCount(['members', 'schedules'])->get();

        $auditedDepartments = $departments->filter(fn ($d) => $d->checklists_count > 0);
        $lowestDepts = $auditedDepartments->sortBy('avg_score')->take(5)->values();
        $topDepts = $auditedDepartments->sortByDesc('avg_score')->take(5)->values();
        $lowestWebScans = $webScansList->sortBy('security_score')->take(8)->values();

        $viewName = in_array($currentRole, ['admin', 'auditor', 'opd', 'executive'], true)
            ? "dashboard.{$currentRole}"
            : 'dashboard.opd';

        return view($viewName, compact(
            'currentRole',
            'userDept',
            'totalDepartments',
            'totalChecklists',
            'avgCompliance',
            'criticalCount',
            'vulnerableCount',
            'safeCount',
            'mediumCount',
            'indicators',
            'departments',
            'osStats',
            'deviceStats',
            'recentChecklists',
            'schedules',
            'totalWebScans',
            'totalWebAlerts',
            'webScansCritical',
            'webScansList',
            'rdpExposedCount',
            'issueStats',
            'totalIssues',
            'issueNeedAction',
            'issuePendingVerify',
            'issueCriticalOpen',
            'issueOverdue',
            'slaResolutionRate',
            'priorityIssues',
            'pendingSchedulesCount',
            'completedSchedulesCount',
            'teams',
            'lowestDepts',
            'topDepts',
            'lowestWebScans'
        ));
    }

    private function computeIndicators(callable $checklistQuery, int $totalChecklists): array
    {
        $indicators = [];
        foreach (self::INDICATOR_COLUMNS as $label => $column) {
            if ($totalChecklists === 0) {
                $indicators[$label] = 0;
                continue;
            }
            $passed = $checklistQuery()->where($column, true)->count();
            $indicators[$label] = round(($passed / $totalChecklists) * 100, 1);
        }
        return $indicators;
    }
}
