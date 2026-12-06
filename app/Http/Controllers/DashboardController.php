<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\PatrolChecklist;
use App\Models\PatrolSchedule;
use App\Models\Team;
use App\Models\WebVulnerabilityScan;
use App\Models\SecurityIssue;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function landing()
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
        $deviceStats = PatrolChecklist::selectRaw('device_type, count(*) as count')->groupBy('device_type')->pluck('count', 'device_type')->toArray();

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

    public function index()
    {
        $currentRole = session('user_role', auth()->user()?->role ?? 'admin');
        $deptId = ($currentRole === 'opd') ? (auth()->user()?->department_id ?? 1) : null;

        if ($deptId) {
            $userDept = Department::find($deptId);
            $totalDepartments = 1;
            $totalChecklists = PatrolChecklist::where('department_id', $deptId)->count();
            $avgCompliance = $totalChecklists > 0 ? round(PatrolChecklist::where('department_id', $deptId)->avg('compliance_score'), 1) : 0;
            
            $criticalCount = PatrolChecklist::where('department_id', $deptId)->where('risk_level', 'Kritis')->count();
            $vulnerableCount = PatrolChecklist::where('department_id', $deptId)->where('risk_level', 'Rentan')->count();
            $safeCount = PatrolChecklist::where('department_id', $deptId)->where('risk_level', 'Aman')->count();
            $mediumCount = PatrolChecklist::where('department_id', $deptId)->where('risk_level', 'Sedang')->count();

            $totalWebScans = WebVulnerabilityScan::where('department_id', $deptId)->count();
            $totalWebAlerts = WebVulnerabilityScan::where('department_id', $deptId)->sum('total_alerts');
            $webScansCritical = WebVulnerabilityScan::where('department_id', $deptId)->where(function($q) {
                $q->where('high_alerts', '>', 0)->orWhere('has_rdp_open', true);
            })->count();
            $webScansList = WebVulnerabilityScan::where('department_id', $deptId)->with('department')->orderBy('high_alerts', 'desc')->orderBy('medium_alerts', 'desc')->get();
            $rdpExposedCount = WebVulnerabilityScan::where('department_id', $deptId)->where('has_rdp_open', true)->count();

            $indicators = [
                'Password Login' => $totalChecklists > 0 ? round((PatrolChecklist::where('department_id', $deptId)->where('has_login_password', true)->count() / $totalChecklists) * 100, 1) : 0,
                'OS Original' => $totalChecklists > 0 ? round((PatrolChecklist::where('department_id', $deptId)->where('is_os_original', true)->count() / $totalChecklists) * 100, 1) : 0,
                'OS Terupdate' => $totalChecklists > 0 ? round((PatrolChecklist::where('department_id', $deptId)->where('is_os_updated', true)->count() / $totalChecklists) * 100, 1) : 0,
                'Sinkron Waktu' => $totalChecklists > 0 ? round((PatrolChecklist::where('department_id', $deptId)->where('is_time_synced', true)->count() / $totalChecklists) * 100, 1) : 0,
                'Antivirus Terpasang' => $totalChecklists > 0 ? round((PatrolChecklist::where('department_id', $deptId)->where('has_antivirus', true)->count() / $totalChecklists) * 100, 1) : 0,
                'Antivirus Terupdate' => $totalChecklists > 0 ? round((PatrolChecklist::where('department_id', $deptId)->where('is_antivirus_updated', true)->count() / $totalChecklists) * 100, 1) : 0,
                'Clean Desk (Password)' => $totalChecklists > 0 ? round((PatrolChecklist::where('department_id', $deptId)->where('no_password_on_desk', true)->count() / $totalChecklists) * 100, 1) : 0,
                'Clean Desk (Dokumen)' => $totalChecklists > 0 ? round((PatrolChecklist::where('department_id', $deptId)->where('desk_clean_of_secret_docs', true)->count() / $totalChecklists) * 100, 1) : 0,
                'Terdapat CCTV' => $totalChecklists > 0 ? round((PatrolChecklist::where('department_id', $deptId)->where('has_cctv', true)->count() / $totalChecklists) * 100, 1) : 0,
                'Terdapat APAR' => $totalChecklists > 0 ? round((PatrolChecklist::where('department_id', $deptId)->where('has_apar', true)->count() / $totalChecklists) * 100, 1) : 0,
                'Akses Pintu Terkontrol' => $totalChecklists > 0 ? round((PatrolChecklist::where('department_id', $deptId)->where('has_door_access', true)->count() / $totalChecklists) * 100, 1) : 0,
            ];

            $departments = Department::where('id', $deptId)->withCount('checklists')->get()->map(function ($dept) {
                $dept->avg_score = $dept->checklists_count > 0 ? round($dept->checklists()->avg('compliance_score'), 1) : 0;
                return $dept;
            });

            $osStats = PatrolChecklist::where('department_id', $deptId)->selectRaw('os_name, count(*) as count')
                ->groupBy('os_name')->pluck('count', 'os_name')->toArray();

            $deviceStats = PatrolChecklist::where('department_id', $deptId)->selectRaw('device_type, count(*) as count')
                ->groupBy('device_type')->pluck('count', 'device_type')->toArray();

            $recentChecklists = PatrolChecklist::where('department_id', $deptId)->with('department')->latest()->take(6)->get();
            $schedules = PatrolSchedule::where('department_id', $deptId)->with(['department', 'team'])->latest()->take(5)->get();
        } else {
            $totalDepartments = Department::count();
            $totalChecklists = PatrolChecklist::count();
            $avgCompliance = $totalChecklists > 0 ? round(PatrolChecklist::avg('compliance_score'), 1) : 0;
            
            $criticalCount = PatrolChecklist::where('risk_level', 'Kritis')->count();
            $vulnerableCount = PatrolChecklist::where('risk_level', 'Rentan')->count();
            $safeCount = PatrolChecklist::where('risk_level', 'Aman')->count();
            $mediumCount = PatrolChecklist::where('risk_level', 'Sedang')->count();

            $totalWebScans = WebVulnerabilityScan::count();
            $totalWebAlerts = WebVulnerabilityScan::sum('total_alerts');
            $webScansCritical = WebVulnerabilityScan::where(function($q) {
                $q->where('high_alerts', '>', 0)->orWhere('has_rdp_open', true);
            })->count();
            $webScansList = WebVulnerabilityScan::with('department')->orderBy('high_alerts', 'desc')->orderBy('medium_alerts', 'desc')->get();
            $rdpExposedCount = WebVulnerabilityScan::where('has_rdp_open', true)->count();

            $indicators = [
                'Password Login' => $totalChecklists > 0 ? round((PatrolChecklist::where('has_login_password', true)->count() / $totalChecklists) * 100, 1) : 0,
                'OS Original' => $totalChecklists > 0 ? round((PatrolChecklist::where('is_os_original', true)->count() / $totalChecklists) * 100, 1) : 0,
                'OS Terupdate' => $totalChecklists > 0 ? round((PatrolChecklist::where('is_os_updated', true)->count() / $totalChecklists) * 100, 1) : 0,
                'Sinkron Waktu' => $totalChecklists > 0 ? round((PatrolChecklist::where('is_time_synced', true)->count() / $totalChecklists) * 100, 1) : 0,
                'Antivirus Terpasang' => $totalChecklists > 0 ? round((PatrolChecklist::where('has_antivirus', true)->count() / $totalChecklists) * 100, 1) : 0,
                'Antivirus Terupdate' => $totalChecklists > 0 ? round((PatrolChecklist::where('is_antivirus_updated', true)->count() / $totalChecklists) * 100, 1) : 0,
                'Clean Desk (Password)' => $totalChecklists > 0 ? round((PatrolChecklist::where('no_password_on_desk', true)->count() / $totalChecklists) * 100, 1) : 0,
                'Clean Desk (Dokumen)' => $totalChecklists > 0 ? round((PatrolChecklist::where('desk_clean_of_secret_docs', true)->count() / $totalChecklists) * 100, 1) : 0,
                'Terdapat CCTV' => $totalChecklists > 0 ? round((PatrolChecklist::where('has_cctv', true)->count() / $totalChecklists) * 100, 1) : 0,
                'Terdapat APAR' => $totalChecklists > 0 ? round((PatrolChecklist::where('has_apar', true)->count() / $totalChecklists) * 100, 1) : 0,
                'Akses Pintu Terkontrol' => $totalChecklists > 0 ? round((PatrolChecklist::where('has_door_access', true)->count() / $totalChecklists) * 100, 1) : 0,
            ];

            $departments = Department::withCount('checklists')->get()->map(function ($dept) {
                $dept->avg_score = $dept->checklists_count > 0 ? round($dept->checklists()->avg('compliance_score'), 1) : 0;
                return $dept;
            });

            $osStats = PatrolChecklist::selectRaw('os_name, count(*) as count')
                ->groupBy('os_name')
                ->pluck('count', 'os_name')
                ->toArray();

            $deviceStats = PatrolChecklist::selectRaw('device_type, count(*) as count')
                ->groupBy('device_type')
                ->pluck('count', 'device_type')
                ->toArray();

            $recentChecklists = PatrolChecklist::with('department')->latest()->take(6)->get();
            $schedules = PatrolSchedule::with(['department', 'team'])->latest()->take(5)->get();
        }

        return view('dashboard', compact(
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
            'rdpExposedCount'
        ));
    }
}
