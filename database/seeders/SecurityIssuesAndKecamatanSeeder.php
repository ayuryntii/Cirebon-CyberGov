<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Department;
use App\Models\PatrolChecklist;
use App\Models\SecurityIssue;
use App\Models\RemediationLog;
use Carbon\Carbon;

class SecurityIssuesAndKecamatanSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Update contact details and types for all visited OPDs
        $opdContacts = [
            'DINSOS' => ['type' => 'dinas', 'it_pic_name' => 'Ahmad Fathoni, S.Kom', 'it_pic_phone' => '08122334455', 'it_pic_email' => 'it.dinsos@cirebonkab.go.id'],
            'DISARPUS' => ['type' => 'dinas', 'it_pic_name' => 'Budi Santoso, S.T.', 'it_pic_phone' => '08133445566', 'it_pic_email' => 'it.disarpus@cirebonkab.go.id'],
            'DINKES' => ['type' => 'dinas', 'it_pic_name' => 'drg. Tri Wahyudi / Tim IT', 'it_pic_phone' => '08155667788', 'it_pic_email' => 'it.dinkes@cirebonkab.go.id'],
            'DPPKBP3A' => ['type' => 'dinas', 'it_pic_name' => 'Siti Nurjanah, S.Kom', 'it_pic_phone' => '08177889900', 'it_pic_email' => 'it.dppkbp3a@cirebonkab.go.id'],
            'DPMPTSP' => ['type' => 'dinas', 'it_pic_name' => 'Iqbal Kurniawan, S.Kom', 'it_pic_phone' => '08188990011', 'it_pic_email' => 'it.dpmptsp@cirebonkab.go.id'],
            'DISDIK' => ['type' => 'dinas', 'it_pic_name' => 'Rangga Wijaya, S.Pd', 'it_pic_phone' => '08199001122', 'it_pic_email' => 'it.disdik@cirebonkab.go.id'],
            'BKAD' => ['type' => 'badan', 'it_pic_name' => 'Dedi Supriadi, S.E., M.Si', 'it_pic_phone' => '08123456780', 'it_pic_email' => 'it.bkad@cirebonkab.go.id'],
            'DISDUKCAPIL' => ['type' => 'dinas', 'it_pic_name' => 'Eko Prasetyo, S.Kom', 'it_pic_phone' => '08134567890', 'it_pic_email' => 'it.disdukcapil@cirebonkab.go.id'],
            'BAPPERIDA' => ['type' => 'badan', 'it_pic_name' => 'Agus Sutrisno, S.T.', 'it_pic_phone' => '08123456781', 'it_pic_email' => 'it.bapperida@cirebonkab.go.id'],
            'BKPSDM' => ['type' => 'badan', 'it_pic_name' => 'Fajar Sidik, S.Kom', 'it_pic_phone' => '08123456782', 'it_pic_email' => 'it.bkpsdm@cirebonkab.go.id'],
            'SETDA' => ['type' => 'sekretariat', 'it_pic_name' => 'Dimas Saputra, S.Kom', 'it_pic_phone' => '08123456783', 'it_pic_email' => 'it.setda@cirebonkab.go.id'],
            'DISTAN' => ['type' => 'dinas', 'it_pic_name' => 'Rian Kurnia, S.P.', 'it_pic_phone' => '08123456784', 'it_pic_email' => 'it.pertanian@cirebonkab.go.id'],
            'BAPPENDA' => ['type' => 'badan', 'it_pic_name' => 'Ade Sujana, S.E.', 'it_pic_phone' => '08123456785', 'it_pic_email' => 'it.bappenda@cirebonkab.go.id'],
            'SETWAN' => ['type' => 'sekretariat', 'it_pic_name' => 'Sandi Permana, S.Sos', 'it_pic_phone' => '08123456786', 'it_pic_email' => 'it.setwan@cirebonkab.go.id'],
            'DINKOP UKM' => ['type' => 'dinas', 'it_pic_name' => 'Riki Firmansyah, S.E.', 'it_pic_phone' => '08123456787', 'it_pic_email' => 'it.dinkopukm@cirebonkab.go.id'],
            'DLH' => ['type' => 'dinas', 'it_pic_name' => 'Agus Budiman, S.T.', 'it_pic_phone' => '08123456788', 'it_pic_email' => 'it.dlh@cirebonkab.go.id'],
            'DKPP' => ['type' => 'dinas', 'it_pic_name' => 'Panji Nugraha, S.Pi', 'it_pic_phone' => '08123456789', 'it_pic_email' => 'it.dkpp@cirebonkab.go.id'],
            'DISPORA' => ['type' => 'dinas', 'it_pic_name' => 'Jafar Sodiq, S.Pd', 'it_pic_phone' => '08123456790', 'it_pic_email' => 'it.dispora@cirebonkab.go.id'],
            'DISDAMKAR' => ['type' => 'dinas', 'it_pic_name' => 'Arby Pratama, S.Kom', 'it_pic_phone' => '08123456791', 'it_pic_email' => 'it.disdamkar@cirebonkab.go.id'],
            'DISPERDAGIN' => ['type' => 'dinas', 'it_pic_name' => 'Ahmad Fauzi, S.E.', 'it_pic_phone' => '08123456792', 'it_pic_email' => 'it.disperdagin@cirebonkab.go.id'],
        ];

        foreach ($opdContacts as $code => $info) {
            Department::where('code', $code)->update($info);
        }

        // Delete any kecamatan records to ensure only Dinas, Badan, and Sekretariat exist
        Department::where('type', 'kecamatan')->delete();

        // 2. Clear existing security issues and remediation logs
        RemediationLog::truncate();
        SecurityIssue::truncate();

        // 3. Generate Security Issues from Checklists that have non-compliant findings
        $checklists = PatrolChecklist::with('department')->get();
        $counter = 1;
        $statuses = ['Baru', 'Diproses', 'Selesai', 'Terverifikasi'];

        foreach ($checklists as $chk) {
            $dept = $chk->department;
            if (!$dept) continue;

            $deviceDesc = "{$chk->device_type} ({$chk->os_name}) - Pegawai: {$chk->employee_name} [Bidang: {$chk->field_unit}]";
            $pic = $dept->it_pic_name ?? 'Staf IT ' . $dept->name;

            // Check 1: Antivirus Missing
            if (!$chk->has_antivirus && $counter <= 70) {
                $status = $statuses[($counter % 4)];
                $dueDate = Carbon::now()->addDays(($counter % 5) - 2);
                $issue = SecurityIssue::create([
                    'issue_code' => sprintf('ISS-2026-%03d', $counter++),
                    'department_id' => $dept->id,
                    'patrol_checklist_id' => $chk->id,
                    'category' => 'Antivirus & Proteksi',
                    'title' => "Perangkat Belum Terinstall Antivirus Standar Pemerintah",
                    'description' => "Pada saat inspeksi patroli siber TTIS, ditemukan perangkat kerja tidak memiliki perangkat lunak antivirus aktif. Hal ini berpotensi membahayakan jaringan internal Pemda dari infeksi ransomware dan malware.",
                    'device_info' => $deviceDesc,
                    'severity' => 'Kritis',
                    'status' => $status,
                    'assigned_to' => $pic,
                    'reported_by' => 'Tim Tanggap Insiden Siber (TTIS) Diskominfo',
                    'due_date' => $dueDate,
                    'resolved_at' => in_array($status, ['Selesai', 'Terverifikasi']) ? Carbon::now()->subDays(1) : null,
                    'verified_at' => ($status === 'Terverifikasi') ? Carbon::now() : null,
                    'verified_by' => ($status === 'Terverifikasi') ? 'Auditor TTIS Diskominfo' : null,
                    'verification_notes' => ($status === 'Terverifikasi') ? 'Telah diverifikasi langsung bahwa Endpoint Antivirus telah aktif dengan proteksi real-time.' : null,
                ]);

                $this->createLogsForIssue($issue, $status, $pic);
            }

            // Check 2: No Login Password
            if (!$chk->has_login_password && $counter <= 70) {
                $status = $statuses[(($counter + 1) % 4)];
                $dueDate = Carbon::now()->addDays(($counter % 6) - 1);
                $issue = SecurityIssue::create([
                    'issue_code' => sprintf('ISS-2026-%03d', $counter++),
                    'department_id' => $dept->id,
                    'patrol_checklist_id' => $chk->id,
                    'category' => 'Keamanan Meja & Password',
                    'title' => "Perangkat Kerja Tidak Menggunakan Password Login",
                    'description' => "Perangkat dapat langsung diakses tanpa otentikasi kata sandi (login bypass). Memungkinkan pihak tidak berwenang mengakses data dinas dan aplikasi internal.",
                    'device_info' => $deviceDesc,
                    'severity' => 'Tinggi',
                    'status' => $status,
                    'assigned_to' => $pic,
                    'reported_by' => 'Tim Tanggap Insiden Siber (TTIS) Diskominfo',
                    'due_date' => $dueDate,
                    'resolved_at' => in_array($status, ['Selesai', 'Terverifikasi']) ? Carbon::now()->subDays(2) : null,
                    'verified_at' => ($status === 'Terverifikasi') ? Carbon::now() : null,
                    'verified_by' => ($status === 'Terverifikasi') ? 'Auditor TTIS Diskominfo' : null,
                    'verification_notes' => ($status === 'Terverifikasi') ? 'Kebijakan password minimum 8 karakter kombinasi telah diterapkan pada akun pengguna.' : null,
                ]);

                $this->createLogsForIssue($issue, $status, $pic);
            }

            // Check 3: Non-original OS
            if (!$chk->is_os_original && $counter <= 70) {
                $status = $statuses[(($counter + 2) % 4)];
                $dueDate = Carbon::now()->addDays(($counter % 7) - 2);
                $issue = SecurityIssue::create([
                    'issue_code' => sprintf('ISS-2026-%03d', $counter++),
                    'department_id' => $dept->id,
                    'patrol_checklist_id' => $chk->id,
                    'category' => 'Sistem Operasi',
                    'title' => "Penggunaan Sistem Operasi Non-Original / Tanpa Lisensi Resmi",
                    'description' => "Ditemukan penggunaan OS tidak berlisensi resmi (bajakan/crack). Berisiko disusupi backdoor atau keylogger dari patch activator tidak resmi.",
                    'device_info' => $deviceDesc,
                    'severity' => 'Sedang',
                    'status' => $status,
                    'assigned_to' => $pic,
                    'reported_by' => 'Tim Tanggap Insiden Siber (TTIS) Diskominfo',
                    'due_date' => $dueDate,
                    'resolved_at' => in_array($status, ['Selesai', 'Terverifikasi']) ? Carbon::now()->subDays(1) : null,
                    'verified_at' => ($status === 'Terverifikasi') ? Carbon::now() : null,
                    'verified_by' => ($status === 'Terverifikasi') ? 'Auditor TTIS Diskominfo' : null,
                    'verification_notes' => ($status === 'Terverifikasi') ? 'Perangkat telah didaftarkan ke skema lisensi volume pemerintah.' : null,
                ]);

                $this->createLogsForIssue($issue, $status, $pic);
            }
        }
    }

    private function createLogsForIssue(SecurityIssue $issue, string $status, string $pic): void
    {
        // 1. Initial creation log
        RemediationLog::create([
            'security_issue_id' => $issue->id,
            'action_taken' => 'Pencatatan temuan dari inspeksi lapangan TTIS Diskominfo',
            'performed_by' => 'Tim Tanggap Insiden Siber (TTIS) Diskominfo',
            'evidence_file' => null,
            'status_after' => 'Baru',
            'notes' => 'Temuan dicatat secara otomatis dari formulir patroli siber lapangan TTIS.',
            'created_at' => Carbon::now()->subDays(7),
        ]);

        if (in_array($status, ['Diproses', 'Selesai', 'Terverifikasi'])) {
            RemediationLog::create([
                'security_issue_id' => $issue->id,
                'action_taken' => 'Disposisi penanganan teknis perangkat kerja',
                'performed_by' => $pic,
                'evidence_file' => null,
                'status_after' => 'Diproses',
                'notes' => 'Tim IT Perangkat Daerah menerima disposisi tiket dan sedang melakukan penanganan perangkat.',
                'created_at' => Carbon::now()->subDays(4),
            ]);
        }

        if (in_array($status, ['Selesai', 'Terverifikasi'])) {
            RemediationLog::create([
                'security_issue_id' => $issue->id,
                'action_taken' => 'Instalasi & konfigurasi kepatuhan siber perangkat',
                'performed_by' => $pic,
                'evidence_file' => 'bukti_remediasi_antivirus.png',
                'status_after' => 'Selesai',
                'notes' => 'Tindakan pengamanan telah selesai diaplikasikan pada perangkat target.',
                'created_at' => Carbon::now()->subDays(2),
            ]);
        }

        if ($status === 'Terverifikasi') {
            RemediationLog::create([
                'security_issue_id' => $issue->id,
                'action_taken' => 'Audit verifikasi pemenuhan standar keamanan TTIS',
                'performed_by' => 'Auditor TTIS Diskominfo',
                'evidence_file' => null,
                'status_after' => 'Terverifikasi',
                'notes' => 'Verifikasi lapangan oleh Tim TTIS Diskominfo: Perbaikan telah memenuhi standar kepatuhan BSSN.',
                'created_at' => Carbon::now()->subDays(1),
            ]);
        }
    }
}
