<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\TeamMember;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index()
    {
        $teams = Team::with('members')->withCount('schedules')->get();
        return view('teams.index', compact('teams'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:teams,name',
            'leader_name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        Team::create($validated);

        return redirect()->route('teams.index')->with('success', 'Tim patroli cyber berhasil ditambahkan!');
    }

    public function update(Request $request, Team $team)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:teams,name,' . $team->id,
            'leader_name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $team->update($validated);

        return redirect()->route('teams.index')->with('success', 'Informasi tim berhasil diperbarui!');
    }

    public function destroy(Team $team)
    {
        $team->delete();
        return redirect()->route('teams.index')->with('success', 'Tim patroli cyber berhasil dihapus.');
    }

    public function addMember(Request $request, Team $team)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:50',
        ]);

        $team->members()->create($validated);

        return redirect()->route('teams.index')->with('success', "Anggota {$validated['name']} berhasil ditambahkan ke {$team->name}!");
    }

    public function deleteMember(TeamMember $member)
    {
        $name = $member->name;
        $member->delete();

        return redirect()->route('teams.index')->with('success', "Anggota {$name} berhasil dihapus.");
    }
}
