<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        
        $query = Department::withCount('checklists');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('head_of_department', 'like', "%{$search}%")
                  ->orWhere('it_pic_name', 'like', "%{$search}%");
            });
        }

        $departments = $query->orderBy('name')->paginate(12)->withQueryString();

        return view('departments.index', compact('departments', 'search'));
    }

    public function create()
    {
        return view('departments.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:departments,code',
            'type' => 'nullable|in:dinas,badan',
            'head_of_department' => 'nullable|string|max:255',
            'it_pic_name' => 'nullable|string|max:255',
            'it_pic_phone' => 'nullable|string|max:50',
            'it_pic_email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'description' => 'nullable|string',
        ]);
        $validated['type'] = $validated['type'] ?? 'dinas';

        $department = Department::create($validated);

        return redirect()->route('departments.index')->with('success', "Instansi {$department->name} ({$department->code}) berhasil ditambahkan!");
    }

    public function show(Department $department)
    {
        $department->load(['schedules.team', 'securityIssues']);

        $checklists = $department->checklists()->latest()->paginate(15);
        $allChecklists = $department->checklists;
        $totalDevices = $allChecklists->count();
        $avgScore = $department->average_compliance;

        $safeCount = $allChecklists->where('risk_level', 'Aman')->count();
        $mediumCount = $allChecklists->where('risk_level', 'Sedang')->count();
        $vulnerableCount = $allChecklists->where('risk_level', 'Rentan')->count();
        $criticalCount = $allChecklists->where('risk_level', 'Kritis')->count();

        return view('departments.show', compact(
            'department',
            'checklists',
            'totalDevices',
            'avgScore',
            'safeCount',
            'mediumCount',
            'vulnerableCount',
            'criticalCount'
        ));
    }

    public function edit(Department $department)
    {
        return view('departments.edit', compact('department'));
    }

    public function update(Request $request, Department $department)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:departments,code,' . $department->id,
            'type' => 'nullable|in:dinas,badan',
            'head_of_department' => 'nullable|string|max:255',
            'it_pic_name' => 'nullable|string|max:255',
            'it_pic_phone' => 'nullable|string|max:50',
            'it_pic_email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'description' => 'nullable|string',
        ]);

        $department->update($validated);

        return redirect()->route('departments.index')->with('success', "Data instansi {$department->name} berhasil diperbarui!");
    }

    public function destroy(Department $department)
    {
        $name = $department->name;
        $department->delete();

        return redirect()->route('departments.index')->with('success', "Instansi {$name} berhasil dihapus!");
    }
}
