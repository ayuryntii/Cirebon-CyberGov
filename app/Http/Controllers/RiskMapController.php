<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;
use App\Models\SecurityIssue;
use App\Models\PatrolChecklist;
use Illuminate\Support\Facades\DB;

class RiskMapController extends Controller
{
    public function index(Request $request)
    {
        $allDepartments = Department::withCount([
            'checklists',
            'securityIssues as total_issues',
            'securityIssues as critical_issues' => function ($q) {
                $q->where('severity', 'Kritis')->whereIn('status', ['Baru', 'Diproses']);
            },
            'securityIssues as unresolved_issues' => function ($q) {
                $q->whereIn('status', ['Baru', 'Diproses']);
            },
            'securityIssues as verified_issues' => function ($q) {
                $q->where('status', 'Terverifikasi');
            }
        ])->with('checklists')->orderBy('name')->get();

        // Calculate Category Compliance for each department with checklists
        $matrixData = [];
        foreach ($allDepartments as $dept) {
            $checklists = $dept->checklists;
            $count = $checklists->count();

            if ($count > 0) {
                // Category 1: Password & Meja
                $passValid = $checklists->where('has_login_password', true)->count() +
                             $checklists->where('no_password_on_desk', true)->count() +
                             $checklists->where('desk_clean_of_secret_docs', true)->count();
                $passPct = round(($passValid / ($count * 3)) * 100);

                // Category 2: Antivirus
                $avValid = $checklists->where('has_antivirus', true)->count() +
                           $checklists->where('is_antivirus_updated', true)->count();
                $avPct = round(($avValid / ($count * 2)) * 100);

                // Category 3: Sistem Operasi
                $osValid = $checklists->where('is_os_original', true)->count() +
                           $checklists->where('is_os_updated', true)->count() +
                           $checklists->where('is_time_synced', true)->count();
                $osPct = round(($osValid / ($count * 3)) * 100);

                // Category 4: Fasilitas Fisik
                $phyValid = $checklists->where('has_cctv', true)->count() +
                            $checklists->where('has_apar', true)->count() +
                            $checklists->where('has_door_access', true)->count();
                $phyPct = round(($phyValid / ($count * 3)) * 100);

                $avgScore = round(($passPct + $avPct + $osPct + $phyPct) / 4);

                if ($avgScore >= 80 && $dept->critical_issues == 0) {
                    $riskLabel = 'Aman';
                    $riskColor = 'emerald';
                } elseif ($avgScore >= 60 && $dept->critical_issues <= 1) {
                    $riskLabel = 'Sedang';
                    $riskColor = 'sky';
                } elseif ($avgScore >= 40) {
                    $riskLabel = 'Rentan';
                    $riskColor = 'amber';
                } else {
                    $riskLabel = 'Kritis';
                    $riskColor = 'rose';
                }
            } else {
                $passPct = null;
                $avPct = null;
                $osPct = null;
                $phyPct = null;
                $avgScore = null;
                $riskLabel = 'Belum Diaudit';
                $riskColor = 'slate';
            }

            $matrixData[] = [
                'department' => $dept,
                'device_count' => $count,
                'pass_score' => $passPct,
                'av_score' => $avPct,
                'os_score' => $osPct,
                'phy_score' => $phyPct,
                'overall_score' => $avgScore,
                'risk_label' => $riskLabel,
                'risk_color' => $riskColor,
                'unresolved_issues' => $dept->unresolved_issues,
                'critical_issues' => $dept->critical_issues,
            ];
        }

        // Top Vulnerable Hotspots
        $hotspots = collect($matrixData)
            ->filter(fn($d) => $d['device_count'] > 0)
            ->sortBy('overall_score')
            ->values();

        // High Level Stats
        $totalAudited = collect($matrixData)->where('device_count', '>', 0)->count();
        $totalSafe = collect($matrixData)->where('risk_label', 'Aman')->count();
        $totalModerate = collect($matrixData)->where('risk_label', 'Sedang')->count();
        $totalVulnerable = collect($matrixData)->where('risk_label', 'Rentan')->count();
        $totalCritical = collect($matrixData)->where('risk_label', 'Kritis')->count();

        return view('risk_map.index', compact(
            'matrixData',
            'hotspots',
            'totalAudited',
            'totalSafe',
            'totalModerate',
            'totalVulnerable',
            'totalCritical'
        ));
    }
}
