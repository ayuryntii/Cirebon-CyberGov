<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Department;
use App\Models\Team;
use App\Models\TeamMember;
use App\Models\PatrolSchedule;
use App\Models\PatrolChecklist;
use Illuminate\Support\Facades\File;

class ExcelDataImportSeeder extends Seeder
{
    public function run(): void
    {
        $jsonPath = database_path('seeders/data_patroli.json');
        if (!File::exists($jsonPath)) {
            $this->command->error("File data_patroli.json not found!");
            return;
        }

        $data = json_decode(File::get($jsonPath), true);

        // 1. Seed Departments (Only strictly from Excel)
        $deptMap = [];
        foreach ($data['departments'] as $dept) {
            $createdDept = Department::updateOrCreate(
                ['code' => $dept['code']],
                [
                    'name' => $dept['name'],
                    'address' => $dept['address'] ?? null,
                    'phone' => $dept['phone'] ?? null,
                    'email' => $dept['email'] ?? null,
                    'head_of_department' => $dept['head_of_department'] ?? null,
                    'description' => $dept['description'] ?? null,
                ]
            );
            $deptMap[$dept['code']] = $createdDept->id;
        }

        // 2. Seed Teams & Members
        TeamMember::query()->delete();
        $teamMap = [];
        foreach ($data['teams'] as $teamName => $members) {
            $team = Team::updateOrCreate(
                ['name' => $teamName],
                [
                    'leader_name' => $members[0] ?? null,
                    'description' => "Tim Tanggap Insiden Siber Diskominfo ({$teamName})"
                ]
            );
            $teamMap[$teamName] = $team->id;

            foreach ($members as $index => $memberName) {
                TeamMember::create([
                    'team_id' => $team->id,
                    'name' => $memberName,
                    'role' => $index === 0 ? 'Ketua Tim / PIC' : 'Anggota Tim'
                ]);
            }
        }

        // 3. Seed Schedules (Replace cleanly to prevent duplicate date_label rows)
        PatrolSchedule::query()->delete();
        $scheduleMap = [];
        foreach ($data['schedules'] as $sched) {
            $rawDeptCode = $sched['department_code'];
            $mappedDeptCode = str_starts_with($rawDeptCode, 'SETDA') ? 'SETDA' : $rawDeptCode;
            $deptId = $deptMap[$mappedDeptCode] ?? null;
            $teamId = $teamMap[$sched['pic_team']] ?? null;

            if ($deptId) {
                $createdSched = PatrolSchedule::create([
                    'department_id' => $deptId,
                    'date_label' => $sched['date_label'],
                    'team_id' => $teamId,
                    'day_name' => $sched['day_name'] ?? 'Rabu',
                    'status' => $sched['status'] ?? 'Terjadwal',
                    'notes' => "Patroli Siber Rutin TTIS ke " . $rawDeptCode
                ]);
                $scheduleMap[$mappedDeptCode] = $createdSched->id;
            }
        }

        // 4. Seed Checklists (Clear existing first to avoid duplicate records)
        PatrolChecklist::query()->delete();
        foreach ($data['checklists'] as $item) {
            $deptId = $deptMap[$item['department_code']] ?? null;
            if (!$deptId) continue;

            $schedId = $scheduleMap[$item['department_code']] ?? null;

            PatrolChecklist::create([
                'department_id' => $deptId,
                'patrol_schedule_id' => $schedId,
                'employee_name' => $item['employee_name'],
                'field_unit' => $item['field_unit'],
                'device_type' => $item['device_type'],
                'device_ownership' => $item['device_ownership'],
                'os_name' => $item['os_name'],
                'has_login_password' => $item['has_login_password'],
                'is_os_original' => $item['is_os_original'],
                'is_os_updated' => $item['is_os_updated'],
                'is_time_synced' => $item['is_time_synced'],
                'has_antivirus' => $item['has_antivirus'],
                'is_antivirus_updated' => $item['is_antivirus_updated'],
                'no_password_on_desk' => $item['no_password_on_desk'],
                'desk_clean_of_secret_docs' => $item['desk_clean_of_secret_docs'],
                'has_cctv' => $item['has_cctv'],
                'has_apar' => $item['has_apar'],
                'has_door_access' => $item['has_door_access'],
                'compliance_score' => $item['compliance_score'] ?? 0,
                'risk_level' => $item['risk_level'] ?? 'Sedang',
                'notes' => $item['notes'] ?? null,
            ]);
        }
    }
}
