<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\PatrolChecklist;
use App\Models\PatrolSchedule;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PatrolChecklistController extends Controller
{
    public function index(Request $request)
    {
        $departmentId = $request->input('department_id');
        $riskLevel = $request->input('risk_level');
        $deviceType = $request->input('device_type');
        $search = $request->input('search');

        $query = PatrolChecklist::with('department');

        $currentRole = session('user_role', auth()->user()?->role ?? 'admin');
        if ($currentRole === 'opd') {
            $departmentId = auth()->user()?->department_id ?? 1;
            $query->where('department_id', $departmentId);
        } elseif ($departmentId) {
            $query->where('department_id', $departmentId);
        }

        if ($riskLevel) {
            $query->where('risk_level', $riskLevel);
        }

        if ($deviceType) {
            $query->where('device_type', $deviceType);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('employee_name', 'like', "%{$search}%")
                  ->orWhere('field_unit', 'like', "%{$search}%")
                  ->orWhere('os_name', 'like', "%{$search}%");
            });
        }

        $checklists = $query->latest()->paginate(15)->withQueryString();
        $departments = Department::orderBy('name')->get();

        // Calculate Respondent-level IF Metrics
        $statsQuery = clone $query;
        $totalRespondents = $statsQuery->count();
        $statOri = (clone $statsQuery)->where('is_os_original', true)->count();
        $statNonOri = $totalRespondents - $statOri;
        $statAv = (clone $statsQuery)->where('has_antivirus', true)->count();
        $statNonAv = $totalRespondents - $statAv;
        $statPwd = (clone $statsQuery)->where('has_login_password', true)->count();
        $statNonPwd = $totalRespondents - $statPwd;
        $statCleanDesk = (clone $statsQuery)->where('no_password_on_desk', true)->count();
        $statNonCleanDesk = $totalRespondents - $statCleanDesk;
        $statDocsClean = (clone $statsQuery)->where('desk_clean_of_secret_docs', true)->count();
        $statNonDocsClean = $totalRespondents - $statDocsClean;
        $statOsUpdated = (clone $statsQuery)->where('is_os_updated', true)->count();
        $statNonOsUpdated = $totalRespondents - $statOsUpdated;

        $selectedDeptModel = $departmentId ? Department::find($departmentId) : null;

        return view('checklists.index', compact(
            'checklists',
            'departments',
            'departmentId',
            'selectedDeptModel',
            'riskLevel',
            'deviceType',
            'search',
            'totalRespondents',
            'statOri',
            'statNonOri',
            'statAv',
            'statNonAv',
            'statPwd',
            'statNonPwd',
            'statCleanDesk',
            'statNonCleanDesk',
            'statDocsClean',
            'statNonDocsClean',
            'statOsUpdated',
            'statNonOsUpdated'
        ));
    }

    public function create(Request $request)
    {
        $departments = Department::orderBy('name')->get();
        $schedules = PatrolSchedule::orderBy('created_at', 'desc')->get();
        $selectedDeptId = $request->input('department_id');

        return view('checklists.create', compact('departments', 'schedules', 'selectedDeptId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'patrol_schedule_id' => 'nullable|exists:patrol_schedules,id',
            'employee_name' => 'required|string|max:255',
            'field_unit' => 'nullable|string|max:255',
            'device_type' => 'required|in:PC,Laptop,Server,Lainnya',
            'device_ownership' => 'required|in:Kantor,Pribadi',
            'os_name' => 'required|string|max:100',
            'has_login_password' => 'nullable|boolean',
            'is_os_original' => 'nullable|boolean',
            'is_os_updated' => 'nullable|boolean',
            'is_time_synced' => 'nullable|boolean',
            'has_antivirus' => 'nullable|boolean',
            'is_antivirus_updated' => 'nullable|boolean',
            'no_password_on_desk' => 'nullable|boolean',
            'desk_clean_of_secret_docs' => 'nullable|boolean',
            'has_cctv' => 'nullable|boolean',
            'has_apar' => 'nullable|boolean',
            'has_door_access' => 'nullable|boolean',
            'notes' => 'nullable|string',
        ]);

        // Convert checkboxes to boolean
        $boolFields = [
            'has_login_password', 'is_os_original', 'is_os_updated',
            'is_time_synced', 'has_antivirus', 'is_antivirus_updated',
            'no_password_on_desk', 'desk_clean_of_secret_docs',
            'has_cctv', 'has_apar', 'has_door_access'
        ];

        foreach ($boolFields as $field) {
            $validated[$field] = $request->boolean($field);
        }

        $checklist = PatrolChecklist::create($validated);

        return redirect()->route('checklists.index', ['department_id' => $checklist->department_id])
            ->with('success', "Data audit cyber untuk {$checklist->employee_name} berhasil ditambahkan!");
    }

    public function show(PatrolChecklist $checklist)
    {
        $checklist->load('department', 'patrolSchedule');
        return view('checklists.show', compact('checklist'));
    }

    public function edit(PatrolChecklist $checklist)
    {
        $departments = Department::orderBy('name')->get();
        $schedules = PatrolSchedule::orderBy('created_at', 'desc')->get();

        return view('checklists.edit', compact('checklist', 'departments', 'schedules'));
    }

    public function update(Request $request, PatrolChecklist $checklist)
    {
        $validated = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'patrol_schedule_id' => 'nullable|exists:patrol_schedules,id',
            'employee_name' => 'required|string|max:255',
            'field_unit' => 'nullable|string|max:255',
            'device_type' => 'required|in:PC,Laptop,Server,Lainnya',
            'device_ownership' => 'required|in:Kantor,Pribadi',
            'os_name' => 'required|string|max:100',
            'has_login_password' => 'nullable|boolean',
            'is_os_original' => 'nullable|boolean',
            'is_os_updated' => 'nullable|boolean',
            'is_time_synced' => 'nullable|boolean',
            'has_antivirus' => 'nullable|boolean',
            'is_antivirus_updated' => 'nullable|boolean',
            'no_password_on_desk' => 'nullable|boolean',
            'desk_clean_of_secret_docs' => 'nullable|boolean',
            'has_cctv' => 'nullable|boolean',
            'has_apar' => 'nullable|boolean',
            'has_door_access' => 'nullable|boolean',
            'notes' => 'nullable|string',
        ]);

        $boolFields = [
            'has_login_password', 'is_os_original', 'is_os_updated',
            'is_time_synced', 'has_antivirus', 'is_antivirus_updated',
            'no_password_on_desk', 'desk_clean_of_secret_docs',
            'has_cctv', 'has_apar', 'has_door_access'
        ];

        foreach ($boolFields as $field) {
            $validated[$field] = $request->boolean($field);
        }

        $checklist->update($validated);

        return redirect()->route('checklists.index', ['department_id' => $checklist->department_id])
            ->with('success', "Data audit untuk {$checklist->employee_name} berhasil diperbarui!");
    }

    public function destroy(PatrolChecklist $checklist)
    {
        $name = $checklist->employee_name;
        $deptId = $checklist->department_id;
        $checklist->delete();

        return redirect()->route('checklists.index', ['department_id' => $deptId])
            ->with('success', "Data audit untuk {$name} berhasil dihapus.");
    }

    public function printReport(Request $request)
    {
        $departmentId = $request->input('department_id');
        $allDepartments = Department::orderBy('name')->get();

        if ($departmentId) {
            $selectedDept = Department::with(['checklists' => function ($q) {
                $q->orderBy('employee_name');
            }])->find($departmentId);
            $departments = $selectedDept ? collect([$selectedDept]) : collect();
        } else {
            $selectedDept = null;
            $departments = Department::with(['checklists' => function ($q) {
                $q->orderBy('employee_name');
            }])->get();
        }

        return view('checklists.print', compact('departments', 'selectedDept', 'allDepartments'));
    }

    public function exportExcel(Request $request)
    {
        $departmentId = $request->input('department_id');
        $targetCode = '';

        if ($departmentId) {
            $dept = Department::find($departmentId);
            if ($dept) {
                $targetCode = $dept->code;
            }
        }

        // Build data structure for python exporter
        $departmentsData = [];
        $allDepts = Department::with(['checklists' => function ($q) {
            $q->orderBy('employee_name');
        }])->get();

        foreach ($allDepts as $d) {
            $checklistsArr = [];
            foreach ($d->checklists as $c) {
                $checklistsArr[] = [
                    'employee_name' => $c->employee_name,
                    'field_unit' => $c->field_unit,
                    'device_type' => $c->device_type,
                    'os_name' => $c->os_name,
                    'has_login_password' => (bool)$c->has_login_password,
                    'is_os_original' => (bool)$c->is_os_original,
                    'is_os_updated' => (bool)$c->is_os_updated,
                    'is_time_synced' => (bool)$c->is_time_synced,
                    'has_antivirus' => (bool)$c->has_antivirus,
                    'is_antivirus_updated' => (bool)$c->is_antivirus_updated,
                    'no_password_on_desk' => (bool)$c->no_password_on_desk,
                    'desk_clean_of_secret_docs' => (bool)$c->desk_clean_of_secret_docs,
                    'has_cctv' => (bool)$c->has_cctv,
                    'has_apar' => (bool)$c->has_apar,
                    'has_door_access' => (bool)$c->has_door_access,
                    'device_ownership' => $c->device_ownership,
                    'compliance_score' => (float)$c->compliance_score,
                    'risk_level' => $c->risk_level,
                    'notes' => $c->notes,
                ];
            }

            $departmentsData[] = [
                'name' => $d->name,
                'code' => $d->code,
                'address' => $d->address,
                'phone' => $d->phone,
                'email' => $d->email,
                'description' => $d->description,
                'checklists' => $checklistsArr
            ];
        }

        // Teams & Schedules
        $teamsData = [];
        foreach (\App\Models\Team::with('members')->get() as $t) {
            $teamsData[$t->name] = $t->members->pluck('name')->toArray();
        }

        $schedulesData = [];
        foreach (\App\Models\PatrolSchedule::with(['department', 'team'])->get() as $s) {
            $schedulesData[] = [
                'date_label' => $s->date_label,
                'day_name' => $s->day_name,
                'department_code' => $s->department->code ?? '',
                'department_name' => $s->department->name ?? '',
                'pic_team' => $s->team->name ?? 'TIM 1',
                'status' => $s->status
            ];
        }

        $payload = [
            'teams' => $teamsData,
            'schedules' => $schedulesData,
            'departments' => $departmentsData
        ];

        $tmpDir = storage_path('app/temp');
        if (!file_exists($tmpDir)) {
            mkdir($tmpDir, 0777, true);
        }

        $tmpJson = $tmpDir . '/export_' . uniqid() . '.json';
        $tmpXlsx = $tmpDir . '/export_' . uniqid() . '.xlsx';
        file_put_contents($tmpJson, json_encode($payload, JSON_UNESCAPED_UNICODE));

        // Call Python openpyxl script
        $cmd = "python " . escapeshellarg(base_path('scripts/export_excel_multisheet.py')) . " " . escapeshellarg($tmpJson) . " " . escapeshellarg($tmpXlsx) . ($targetCode ? " " . escapeshellarg($targetCode) : "");
        exec($cmd);

        @unlink($tmpJson);

        if (file_exists($tmpXlsx)) {
            $filename = $targetCode 
                ? "Form_Checklist_Patroli_Cyber_{$targetCode}_" . date('Ymd') . ".xlsx" 
                : "Form_Checklist_Patroli_Cyber_TTIS_Semua_Dinas_" . date('Ymd') . ".xlsx";

            return response()->download($tmpXlsx, $filename, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
            ])->deleteFileAfterSend(true);
        }

        return back()->with('error', 'Gagal menghasilkan file Excel.');
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $departmentId = $request->input('department_id');
        $query = PatrolChecklist::with('department');

        $currentRole = session('user_role', auth()->user()?->role ?? 'admin');
        if ($currentRole === 'opd') {
            $departmentId = auth()->user()?->department_id ?? 1;
            $query->where('department_id', $departmentId);
        } elseif ($departmentId) {
            $query->where('department_id', $departmentId);
        }

        $filename = 'rekap_patroli_cyber_ttis_' . date('Ymd_His') . '.csv';

        return new StreamedResponse(function () use ($query) {
            $handle = fopen('php://output', 'w');
            
            // UTF-8 BOM for Excel
            fputs($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($handle, [
                'ID',
                'Dinas / OPD',
                'Nama Pegawai',
                'Bidang',
                'Perangkat',
                'Kepemilikan',
                'Sistem Operasi',
                'Password Login',
                'OS Original',
                'OS Terupdate',
                'Sinkronisasi Waktu',
                'Antivirus Terinstall',
                'Antivirus Terupdate',
                'Tidak Taruh Password di Meja',
                'Meja Bersih Dokumen Rahasia',
                'Terdapat CCTV',
                'Terdapat APAR',
                'Terdapat Akses Pintu',
                'Skor Kepatuhan (%)',
                'Tingkat Risiko',
                'Catatan'
            ]);

            $query->chunk(100, function ($rows) use ($handle) {
                foreach ($rows as $r) {
                    fputcsv($handle, [
                        $r->id,
                        $r->department->name ?? '-',
                        $r->employee_name,
                        $r->field_unit ?? '-',
                        $r->device_type,
                        $r->device_ownership,
                        $r->os_name,
                        $r->has_login_password ? 'Ya' : 'Tidak',
                        $r->is_os_original ? 'Ya' : 'Tidak',
                        $r->is_os_updated ? 'Ya' : 'Tidak',
                        $r->is_time_synced ? 'Ya' : 'Tidak',
                        $r->has_antivirus ? 'Ya' : 'Tidak',
                        $r->is_antivirus_updated ? 'Ya' : 'Tidak',
                        $r->no_password_on_desk ? 'Ya' : 'Tidak',
                        $r->desk_clean_of_secret_docs ? 'Ya' : 'Tidak',
                        $r->has_cctv ? 'Ya' : 'Tidak',
                        $r->has_apar ? 'Ya' : 'Tidak',
                        $r->has_door_access ? 'Ya' : 'Tidak',
                        $r->compliance_score,
                        $r->risk_level,
                        $r->notes ?? ''
                    ]);
                }
            });

            fclose($handle);
        }, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }
}
