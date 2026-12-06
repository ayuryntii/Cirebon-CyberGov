<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;
use App\Models\SecurityIssue;
use App\Models\PatrolChecklist;
use App\Models\PatrolSchedule;
use App\Models\WebVulnerabilityScan;

class ExecutiveReportController extends Controller
{
    public function index()
    {
        $departments = Department::withCount(['checklists', 'securityIssues'])->orderBy('name')->get();
        $totalDevices = PatrolChecklist::count();
        $totalIssues = SecurityIssue::count();
        $criticalIssues = SecurityIssue::where('severity', 'Kritis')->count();
        $verifiedIssues = SecurityIssue::where('status', 'Terverifikasi')->count();
        $needActionCount = SecurityIssue::needAction()->count();

        $avgScore = round(PatrolChecklist::avg('compliance_score') ?? 0, 1);

        $issuesByCategory = SecurityIssue::selectRaw('category, count(*) as count')
            ->groupBy('category')
            ->orderBy('count', 'desc')
            ->get();

        $issuesBySeverity = SecurityIssue::selectRaw('severity, count(*) as count')
            ->groupBy('severity')
            ->get()
            ->pluck('count', 'severity');

        $auditedDepts = Department::whereHas('checklists')
            ->with(['checklists', 'securityIssues'])
            ->get()
            ->map(function ($dept) {
                $checklists = $dept->checklists;
                $dept->total_respondents = $checklists->count();

                $met = 0;
                $unmet = 0;
                foreach ($checklists as $c) {
                    $items = [
                        $c->has_login_password,
                        $c->is_os_original,
                        $c->is_os_updated,
                        $c->is_time_synced,
                        $c->has_antivirus,
                        $c->is_antivirus_updated,
                        $c->no_password_on_desk,
                        $c->desk_clean_of_secret_docs,
                        $c->has_cctv,
                        $c->has_apar,
                        $c->has_door_access,
                    ];
                    $met += count(array_filter($items));
                    $unmet += count(array_filter($items, fn($x) => !$x));
                }
                $dept->findings_met = $met;
                $dept->findings_unmet = $unmet;
                $totalItems = $met + $unmet;
                $dept->average_compliance = $totalItems > 0 ? round(($met / $totalItems) * 100, 1) : 0;
                $dept->web_scan = WebVulnerabilityScan::where('department_id', $dept->id)->latest('scan_date')->first();

                return $dept;
            });

        $totalWebAlerts = WebVulnerabilityScan::sum('total_alerts');
        $criticalWebCount = WebVulnerabilityScan::where(function($q) {
            $q->where('high_alerts', '>', 0)->orWhere('has_rdp_open', true);
        })->count();

        return view('reports.executive', compact(
            'departments',
            'auditedDepts',
            'totalDevices',
            'totalIssues',
            'criticalIssues',
            'verifiedIssues',
            'needActionCount',
            'avgScore',
            'issuesByCategory',
            'issuesBySeverity',
            'totalWebAlerts',
            'criticalWebCount'
        ));
    }
}
