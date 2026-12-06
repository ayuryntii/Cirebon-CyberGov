<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\PatrolSchedule;
use App\Models\Team;
use Illuminate\Http\Request;

class PatrolScheduleController extends Controller
{
    public function index()
    {
        $schedules = PatrolSchedule::with(['department', 'team'])->orderBy('scheduled_date', 'asc')->get();
        $departments = Department::orderBy('name')->get();
        $teams = Team::orderBy('name')->get();

        return view('schedules.index', compact('schedules', 'departments', 'teams'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'team_id' => 'nullable|exists:teams,id',
            'date_label' => 'required|string|max:100',
            'day_name' => 'required|string|max:50',
            'scheduled_date' => 'nullable|date',
            'status' => 'required|in:Terjadwal,Sedang Berlangsung,Selesai,Dibatalkan',
            'notes' => 'nullable|string',
        ]);

        PatrolSchedule::create($validated);

        return redirect()->route('schedules.index')->with('success', 'Jadwal patroli cyber berhasil ditambahkan!');
    }

    public function update(Request $request, PatrolSchedule $schedule)
    {
        $validated = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'team_id' => 'nullable|exists:teams,id',
            'date_label' => 'required|string|max:100',
            'day_name' => 'required|string|max:50',
            'scheduled_date' => 'nullable|date',
            'status' => 'required|in:Terjadwal,Sedang Berlangsung,Selesai,Dibatalkan',
            'notes' => 'nullable|string',
        ]);

        $schedule->update($validated);

        return redirect()->route('schedules.index')->with('success', 'Jadwal patroli cyber berhasil diperbarui!');
    }

    public function destroy(PatrolSchedule $schedule)
    {
        $schedule->delete();
        return redirect()->route('schedules.index')->with('success', 'Jadwal patroli berhasil dihapus.');
    }
}
