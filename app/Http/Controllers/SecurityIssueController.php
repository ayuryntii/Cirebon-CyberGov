<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SecurityIssue;
use App\Models\Department;
use App\Models\PatrolChecklist;
use App\Models\RemediationLog;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class SecurityIssueController extends Controller
{
    public function index(Request $request)
    {
        $query = SecurityIssue::with(['department', 'patrolChecklist'])->latest();

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter severity
        if ($request->filled('severity')) {
            $query->where('severity', $request->severity);
        }

        // Filter category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Filter department & role scoping
        $currentRole = session('user_role', auth()->user()?->role ?? 'admin');
        if ($currentRole === 'opd') {
            $deptId = auth()->user()?->department_id ?? 1;
            $query->where('department_id', $deptId);
        } elseif ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        // Filter overdue
        if ($request->filled('overdue') && $request->overdue == '1') {
            $query->whereNotIn('status', ['Selesai', 'Terverifikasi'])
                  ->whereNotNull('due_date')
                  ->where('due_date', '<', Carbon::today());
        }

        // Search keyword
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('issue_code', 'like', "%{$s}%")
                  ->orWhere('title', 'like', "%{$s}%")
                  ->orWhere('description', 'like', "%{$s}%")
                  ->orWhere('device_info', 'like', "%{$s}%")
                  ->orWhere('assigned_to', 'like', "%{$s}%")
                  ->orWhereHas('department', function ($dq) use ($s) {
                      $dq->where('name', 'like', "%{$s}%")->orWhere('code', 'like', "%{$s}%");
                  });
            });
        }

        $issues = $query->paginate(15)->withQueryString();

        // Statistics
        $totalIssues = SecurityIssue::count();
        $criticalCount = SecurityIssue::where('severity', 'Kritis')->whereIn('status', ['Baru', 'Diproses'])->count();
        $overdueCount = SecurityIssue::overdue()->count();
        $needActionCount = SecurityIssue::needAction()->count();
        $resolvedCount = SecurityIssue::whereIn('status', ['Selesai', 'Terverifikasi'])->count();

        $departments = Department::orderBy('name')->get();
        $categories = [
            'Sistem Operasi',
            'Antivirus & Proteksi',
            'Keamanan Meja & Password',
            'Keamanan Fisik & Fasilitas'
        ];

        return view('issues.index', compact(
            'issues',
            'totalIssues',
            'criticalCount',
            'overdueCount',
            'needActionCount',
            'resolvedCount',
            'departments',
            'categories'
        ));
    }

    public function show($id)
    {
        $issue = SecurityIssue::with(['department', 'patrolChecklist', 'remediationLogs'])->findOrFail($id);
        return view('issues.show', compact('issue'));
    }

    public function create()
    {
        $departments = Department::orderBy('name')->get();
        $checklists = PatrolChecklist::with('department')->latest()->take(50)->get();
        return view('issues.create', compact('departments', 'checklists'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'patrol_checklist_id' => 'nullable|exists:patrol_checklists,id',
            'category' => 'required|string',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'device_info' => 'nullable|string|max:255',
            'severity' => 'required|in:Kritis,Tinggi,Sedang,Rendah',
            'assigned_to' => 'nullable|string|max:255',
            'due_date' => 'nullable|date',
        ]);

        $count = SecurityIssue::count() + 1;
        $validated['issue_code'] = sprintf('ISS-2026-%03d', $count);
        $validated['status'] = 'Baru';
        $validated['reported_by'] = session('user_role_name', 'Tim Patroli TTIS Diskominfo');

        $issue = SecurityIssue::create($validated);

        RemediationLog::create([
            'security_issue_id' => $issue->id,
            'action_taken' => 'Temuan masalah cyber dicatatkan ke sistem oleh ' . $validated['reported_by'],
            'performed_by' => $validated['reported_by'],
            'status_after' => 'Baru',
            'notes' => 'Tiket perbaikan diterbitkan dengan tenggat waktu ' . ($issue->due_date ? $issue->due_date->format('d/m/Y') : '-'),
        ]);

        return redirect()->route('issues.show', $issue->id)->with('success', "Temuan {$issue->issue_code} berhasil dibuat.");
    }

    public function addRemediation(Request $request, $id)
    {
        $issue = SecurityIssue::findOrFail($id);

        $request->validate([
            'action_taken' => 'required|string',
            'performed_by' => 'required|string|max:255',
            'status_after' => 'required|in:Diproses,Selesai',
            'evidence_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx,txt|max:5120',
            'notes' => 'nullable|string',
        ]);

        $filePath = null;
        if ($request->hasFile('evidence_file')) {
            $filePath = $request->file('evidence_file')->store('evidence', 'public');
        }

        RemediationLog::create([
            'security_issue_id' => $issue->id,
            'action_taken' => $request->action_taken,
            'performed_by' => $request->performed_by,
            'evidence_file' => $filePath,
            'status_after' => $request->status_after,
            'notes' => $request->notes,
        ]);

        $issue->status = $request->status_after;
        if ($request->status_after === 'Selesai') {
            $issue->resolved_at = Carbon::now();
        }
        $issue->save();

        return redirect()->route('issues.show', $issue->id)->with('success', 'Catatan tindakan perbaikan berhasil disimpan.');
    }

    public function verify(Request $request, $id)
    {
        $issue = SecurityIssue::findOrFail($id);

        $request->validate([
            'verification_notes' => 'required|string',
            'verified_by' => 'required|string|max:255',
        ]);

        $issue->status = 'Terverifikasi';
        $issue->verified_at = Carbon::now();
        $issue->verified_by = $request->verified_by;
        $issue->verification_notes = $request->verification_notes;
        $issue->save();

        RemediationLog::create([
            'security_issue_id' => $issue->id,
            'action_taken' => 'Auditor TTIS Diskominfo telah memverifikasi perbaikan dan menyatakan temuan tuntas.',
            'performed_by' => $request->verified_by,
            'status_after' => 'Terverifikasi',
            'notes' => $request->verification_notes,
        ]);

        return redirect()->route('issues.show', $issue->id)->with('success', "Temuan {$issue->issue_code} berhasil diverifikasi resmi oleh TTIS Diskominfo.");
    }
}
