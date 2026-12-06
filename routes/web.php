<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\PatrolChecklistController;
use App\Http\Controllers\PatrolScheduleController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\SecurityIssueController;
use App\Http\Controllers\RiskMapController;
use App\Http\Controllers\AlertController;
use App\Http\Controllers\ExecutiveReportController;
use App\Http\Controllers\WebVulnerabilityController;
use App\Http\Controllers\AuthController;

// Authentication (Login, Logout, Quick Role Switching)
Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthController::class, 'login'])->name('login.post');
Route::post('logout', [AuthController::class, 'logout'])->name('logout');
Route::get('login/quick/{role}', [AuthController::class, 'quickLogin'])->name('login.quick');

// Halaman Dashboard Awal (Landing Publik Sebelum Login)
Route::get('/', [DashboardController::class, 'landing'])->name('landing');

// Dashboard Sesuai Login Hak Akses (Internal)
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Role Switcher Simulation (Header dropdown)
Route::get('switch-role/{role}', function ($role) {
    $validRoles = [
        'admin' => 'Administrator (Persandian Diskominfo)',
        'auditor' => 'Petugas Patroli (Teknis Diskominfo)',
        'opd' => 'Penanggung Jawab Perbaikan (Kontak IT OPD)',
        'executive' => 'Pimpinan (Kepala Bidang / Kepala Dinas)'
    ];

    if (array_key_exists($role, $validRoles)) {
        session([
            'user_role' => $role,
            'user_role_name' => $validRoles[$role]
        ]);
        
        // Also sync with Auth user if logged in
        $targetUser = \App\Models\User::where('role', $role)->first();
        if ($targetUser) {
            \Illuminate\Support\Facades\Auth::login($targetUser);
        }
    }

    return back()->with('success', 'Peran aktif berhasil diubah menjadi: ' . ($validRoles[$role] ?? 'Administrator'));
})->name('switch.role');

// Patroli & Penilaian Kerentanan Web OPD
Route::get('web-scans/create', [WebVulnerabilityController::class, 'create'])->name('web_scans.create')->middleware('role:admin,auditor');
Route::post('web-scans', [WebVulnerabilityController::class, 'store'])->name('web_scans.store')->middleware('role:admin,auditor');
Route::resource('web-scans', WebVulnerabilityController::class)->except(['create', 'store'])->names('web_scans');

// Peta Risiko (Risk Map & Visual Heatmap) - Khusus Admin & Executive
Route::get('risk-map', [RiskMapController::class, 'index'])->name('risk_map.index')->middleware('role:admin,executive');

// Dasbor Peringatan Dini (Alerts Dashboard & SLA Tracker) - Admin, Auditor, Executive
Route::get('alerts', [AlertController::class, 'index'])->name('alerts.index')->middleware('role:admin,auditor,executive');

// Laporan Eksekutif Resmi TTIS Diskominfo - Khusus Admin & Executive
Route::get('executive-report', [ExecutiveReportController::class, 'index'])->name('reports.executive')->middleware('role:admin,executive');

// Manajemen Masalah Keamanan & Pelacakan Perbaikan
Route::get('issues', [SecurityIssueController::class, 'index'])->name('issues.index');
Route::get('issues/create', [SecurityIssueController::class, 'create'])->name('issues.create')->middleware('role:admin,auditor');
Route::post('issues', [SecurityIssueController::class, 'store'])->name('issues.store')->middleware('role:admin,auditor');
Route::get('issues/{issue}', [SecurityIssueController::class, 'show'])->name('issues.show');
Route::post('issues/{issue}/remediation', [SecurityIssueController::class, 'addRemediation'])->name('issues.remediation');
Route::post('issues/{issue}/verify', [SecurityIssueController::class, 'verify'])->name('issues.verify')->middleware('role:admin');

// Export & Print Checklists
Route::get('checklists/export/excel', [PatrolChecklistController::class, 'exportExcel'])->name('checklists.export.excel')->middleware('role:admin,executive');
Route::get('checklists/export/csv', [PatrolChecklistController::class, 'exportCsv'])->name('checklists.export.csv')->middleware('role:admin,executive');
Route::get('checklists/print', [PatrolChecklistController::class, 'printReport'])->name('checklists.print');
Route::get('checklists/export/print', [PatrolChecklistController::class, 'printReport']);

// Checklists Form & Action Protections
Route::get('checklists/create', [PatrolChecklistController::class, 'create'])->name('checklists.create')->middleware('role:admin,auditor');
Route::post('checklists', [PatrolChecklistController::class, 'store'])->name('checklists.store')->middleware('role:admin,auditor');
Route::get('checklists/{checklist}/edit', [PatrolChecklistController::class, 'edit'])->name('checklists.edit')->middleware('role:admin,auditor');
Route::put('checklists/{checklist}', [PatrolChecklistController::class, 'update'])->name('checklists.update')->middleware('role:admin,auditor');
Route::delete('checklists/{checklist}', [PatrolChecklistController::class, 'destroy'])->name('checklists.destroy')->middleware('role:admin');
Route::resource('checklists', PatrolChecklistController::class)->except(['create', 'store', 'edit', 'update', 'destroy']);

// Departments CRUD Protections
Route::get('departments/create', [DepartmentController::class, 'create'])->name('departments.create')->middleware('role:admin');
Route::post('departments', [DepartmentController::class, 'store'])->name('departments.store')->middleware('role:admin');
Route::get('departments/{department}/edit', [DepartmentController::class, 'edit'])->name('departments.edit')->middleware('role:admin');
Route::put('departments/{department}', [DepartmentController::class, 'update'])->name('departments.update')->middleware('role:admin');
Route::delete('departments/{department}', [DepartmentController::class, 'destroy'])->name('departments.destroy')->middleware('role:admin');
Route::resource('departments', DepartmentController::class)->except(['create', 'store', 'edit', 'update', 'destroy'])->middleware('role:admin,auditor,executive');

// Schedules - Admin & Auditor only
Route::get('schedules', [PatrolScheduleController::class, 'index'])->name('schedules.index')->middleware('role:admin,auditor');
Route::post('schedules', [PatrolScheduleController::class, 'store'])->name('schedules.store')->middleware('role:admin');
Route::put('schedules/{schedule}', [PatrolScheduleController::class, 'update'])->name('schedules.update')->middleware('role:admin');
Route::delete('schedules/{schedule}', [PatrolScheduleController::class, 'destroy'])->name('schedules.destroy')->middleware('role:admin');

// Teams & Members - Admin & Executive only
Route::get('teams', [TeamController::class, 'index'])->name('teams.index')->middleware('role:admin,executive');
Route::post('teams', [TeamController::class, 'store'])->name('teams.store')->middleware('role:admin');
Route::put('teams/{team}', [TeamController::class, 'update'])->name('teams.update')->middleware('role:admin');
Route::delete('teams/{team}', [TeamController::class, 'destroy'])->name('teams.destroy')->middleware('role:admin');
Route::post('teams/{team}/members', [TeamController::class, 'addMember'])->name('teams.members.store')->middleware('role:admin');
Route::delete('team-members/{member}', [TeamController::class, 'deleteMember'])->name('teams.members.destroy')->middleware('role:admin');
