@extends('layouts.app')

@section('title', 'Dashboard Utama Admin - Patroli Siber TTIS Diskominfo Kab. Cirebon')
@section('page_heading', 'Dashboard Tata Kelola & Kontrol Penuh')
@section('page_subheading', 'Kendali Terpadu Patroli Siber, Verifikasi Remediasi SLA, dan Keamanan Web OPD')

@section('content')
<div class="space-y-6">

    <!-- ADMIN COMMAND HEADER -->
    <div class="rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-5 sm:p-6 shadow-xs">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5">
            <div class="space-y-2">
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-blue-50 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300 border border-blue-200 dark:border-blue-800">
                        <i class="fa-solid fa-user-shield mr-1"></i> Administrator Persandian
                    </span>
                    @if($webScansCritical > 0 || $rdpExposedCount > 0 || $issuePendingVerify > 0)
                    <span class="px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300 border border-rose-200 dark:border-rose-800 inline-flex items-center gap-1.5">
                        <i class="fa-solid fa-triangle-exclamation text-[10px]"></i>
                        <span>{{ $webScansCritical }} Web Kritis &bull; {{ $issuePendingVerify }} Menunggu Verifikasi</span>
                    </span>
                    @else
                    <span class="px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800 inline-flex items-center gap-1.5">
                        <i class="fa-solid fa-circle-check text-[10px]"></i>
                        <span>Status: Terkendali</span>
                    </span>
                    @endif
                </div>

                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                    Pusat Kendali Tata Kelola Keamanan Informasi Daerah
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 max-w-2xl leading-relaxed">
                    Pemantauan penuh seluruh OPD Kabupaten Cirebon meliputi kepatuhan 11 indikator perangkat, audit OWASP ZAP/Nmap, pengelolaan jadwal &amp; tim, serta verifikasi penutupan temuan.
                </p>
            </div>

            <div class="flex flex-wrap lg:flex-col items-start lg:items-end justify-between gap-3 shrink-0">
                <div class="flex items-center gap-2 px-3 py-1.5 rounded-lg bg-slate-50 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-700 text-xs text-slate-600 dark:text-slate-300 tabular-nums">
                    <i class="fa-regular fa-clock text-slate-400"></i>
                    <span id="dashClock" class="font-semibold">--:--:-- WIB</span>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('checklists.create') }}"
                       class="px-3.5 py-2 rounded-lg text-xs font-semibold bg-blue-700 hover:bg-blue-800 text-white inline-flex items-center gap-1.5 transition-colors">
                        <i class="fa-solid fa-plus text-xs"></i>
                        <span>Input Audit</span>
                    </a>
                    <a href="{{ route('web_scans.create') }}"
                       class="px-3.5 py-2 rounded-lg text-xs font-semibold bg-white hover:bg-slate-50 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-200 border border-slate-300 dark:border-slate-600 inline-flex items-center gap-1.5 transition-colors">
                        <i class="fa-solid fa-globe text-slate-500 dark:text-slate-300"></i>
                        <span>Scan Web</span>
                    </a>
                    <a href="{{ route('reports.executive') }}" target="_blank"
                       class="px-3.5 py-2 rounded-lg text-xs font-semibold bg-white hover:bg-slate-50 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-200 border border-slate-300 dark:border-slate-600 inline-flex items-center gap-1.5 transition-colors">
                        <i class="fa-solid fa-print text-slate-500 dark:text-slate-300"></i>
                        <span>Laporan</span>
                    </a>
                    <a href="{{ route('checklists.export.excel') }}"
                       class="px-3.5 py-2 rounded-lg text-xs font-semibold bg-emerald-700 hover:bg-emerald-800 text-white inline-flex items-center gap-1.5 transition-colors">
                        <i class="fa-solid fa-file-excel"></i>
                        <span>Excel</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- GLOBAL EARLY WARNING BANNER -->
    @if($issueCriticalOpen > 0 || $issueOverdue > 0 || $rdpExposedCount > 0)
    <div class="bg-rose-50/70 dark:bg-rose-950/30 p-4 sm:p-5 rounded-xl border border-rose-200 dark:border-rose-800/60 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-start gap-3.5">
            <div class="w-9 h-9 rounded-lg bg-rose-100 dark:bg-rose-900/50 text-rose-700 dark:text-rose-300 flex items-center justify-center text-base shrink-0 mt-0.5 border border-rose-200 dark:border-rose-800">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <div>
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="text-xs font-bold uppercase tracking-wide text-rose-800 dark:text-rose-300">Peringatan Dini &amp; SLA</span>
                    <span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-rose-100 dark:bg-rose-900/60 text-rose-800 dark:text-rose-200 border border-rose-200 dark:border-rose-800">
                        {{ $issueCriticalOpen }} Isu Kritis &bull; {{ $issueOverdue }} Lewat SLA &bull; {{ $rdpExposedCount }} Port RDP 3389
                    </span>
                </div>
                <p class="text-xs sm:text-sm font-semibold text-slate-900 dark:text-white mt-1">
                    Terdapat temuan prioritas tinggi dan pelanggaran batas waktu SLA yang memerlukan tindakan admin &amp; verifikasi penutupan.
                </p>
            </div>
        </div>

        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('alerts.index') }}" class="px-3.5 py-2 rounded-lg text-xs font-semibold bg-rose-700 hover:bg-rose-800 text-white inline-flex items-center gap-1.5 transition-colors">
                <i class="fa-solid fa-bell"></i>
                <span>Tinjau EWS</span>
            </a>
            <a href="{{ route('risk_map.index') }}" class="px-3.5 py-2 rounded-lg text-xs font-semibold bg-white hover:bg-slate-50 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 border border-slate-300 dark:border-slate-600 inline-flex items-center gap-1.5 transition-colors">
                <i class="fa-solid fa-map-location-dot"></i>
                <span>Peta Risiko</span>
            </a>
        </div>
    </div>
    @endif

    <!-- 4 ADMIN KPI CARDS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
        <a href="{{ route('departments.index') }}" class="rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-5 shadow-xs hover:border-blue-400 transition-colors block">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Dinas / OPD Terdaftar</span>
                    <h3 class="text-3xl font-extrabold text-slate-900 dark:text-white mt-1 tabular-nums">{{ $totalDepartments }}</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">{{ $teams->count() }} Tim TTIS Aktif</p>
                </div>
                <div class="w-11 h-11 rounded-lg bg-blue-50 dark:bg-blue-950/60 border border-blue-100 dark:border-blue-800/60 text-blue-700 dark:text-blue-400 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-landmark"></i>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-700 flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                <span>Kelola OPD</span>
                <span class="text-blue-700 dark:text-blue-400 font-semibold">Direktori &rarr;</span>
            </div>
        </a>

        <a href="{{ route('checklists.index') }}" class="rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-5 shadow-xs hover:border-blue-400 transition-colors block">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Perangkat &amp; Kepatuhan</span>
                    <h3 class="text-3xl font-extrabold {{ $avgCompliance >= 75 ? 'text-emerald-700 dark:text-emerald-400' : ($avgCompliance >= 50 ? 'text-amber-700 dark:text-amber-400' : 'text-rose-700 dark:text-rose-400') }} mt-1 tabular-nums">
                        {{ $avgCompliance }}%
                    </h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">{{ $totalChecklists }} Responden ({{ $deviceStats['PC'] ?? 0 }} PC, {{ $deviceStats['Laptop'] ?? 0 }} Laptop)</p>
                </div>
                <div class="w-11 h-11 rounded-lg bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-100 dark:border-emerald-800/60 text-emerald-700 dark:text-emerald-400 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-700 flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                <span>Risiko Perangkat</span>
                <span class="font-semibold tabular-nums">
                    <span class="text-emerald-700 dark:text-emerald-400">{{ $safeCount }} Aman</span> &bull;
                    <span class="text-rose-700 dark:text-rose-400">{{ $criticalCount }} Kritis</span>
                </span>
            </div>
        </a>

        <a href="{{ route('issues.index') }}" class="rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-5 shadow-xs hover:border-blue-400 transition-colors block">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Antrean Verifikasi &amp; Temuan</span>
                    <h3 class="text-3xl font-extrabold text-amber-700 dark:text-amber-400 mt-1 tabular-nums">{{ $issuePendingVerify }}</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Siap Verifikasi Admin &bull; {{ $issueNeedAction }} Proses</p>
                </div>
                <div class="w-11 h-11 rounded-lg bg-amber-50 dark:bg-amber-950/50 border border-amber-100 dark:border-amber-800/60 text-amber-700 dark:text-amber-400 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-clipboard-check"></i>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-700 flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                <span>SLA Terlambat</span>
                <span class="text-rose-700 dark:text-rose-400 font-semibold">{{ $issueOverdue }} Temuan Overdue</span>
            </div>
        </a>

        <a href="{{ route('web_scans.index') }}" class="rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-5 shadow-xs hover:border-blue-400 transition-colors block">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Kerentanan Website OPD</span>
                    <h3 class="text-3xl font-extrabold text-rose-700 dark:text-rose-400 mt-1 tabular-nums">{{ $webScansCritical }}</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">{{ $totalWebAlerts }} Alert dari {{ $totalWebScans }} Web Diuji</p>
                </div>
                <div class="w-11 h-11 rounded-lg bg-rose-50 dark:bg-rose-950/50 border border-rose-100 dark:border-rose-800/60 text-rose-700 dark:text-rose-400 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-bug"></i>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-700 flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                <span>Port Terbuka</span>
                <span class="text-rose-700 dark:text-rose-400 font-semibold">{{ $rdpExposedCount }} RDP 3389 Terbuka</span>
            </div>
        </a>
    </div>

    <!-- CHARTS ROW 1: OPD COMPLIANCE BAR + ISSUE STATUS DOUGHNUT -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="p-6 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xs lg:col-span-2">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h4 class="text-base font-bold text-slate-900 dark:text-white">Tingkat Kepatuhan per Dinas / OPD</h4>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Skor rata-rata pemenuhan 11 indikator keamanan siber</p>
                </div>
                <a href="{{ route('departments.index') }}" class="text-xs font-semibold text-blue-700 dark:text-blue-400 hover:underline flex items-center gap-1">
                    <span>Kelola Semua OPD</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>
            <div class="h-72">
                <canvas id="adminDeptChart"></canvas>
            </div>
        </div>

        <div class="p-6 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xs flex flex-col justify-between">
            <div>
                <h4 class="text-base font-bold text-slate-900 dark:text-white">Siklus Penyelesaian Temuan</h4>
                <p class="text-xs text-slate-500 dark:text-slate-400">Status penanganan isu &amp; verifikasi admin ({{ $totalIssues }} total)</p>
            </div>
            <div class="h-52 relative my-auto">
                <canvas id="adminIssueStatusChart"></canvas>
            </div>
            <div class="grid grid-cols-2 gap-2 pt-3 border-t border-slate-100 dark:border-slate-700 text-xs">
                <div class="bg-slate-50 dark:bg-slate-900/50 rounded-lg p-2 border border-slate-200/80 dark:border-slate-700 flex items-center justify-between">
                    <span class="text-slate-600 dark:text-slate-300">Menunggu Verif</span>
                    <span class="font-bold text-blue-700 dark:text-blue-400 tabular-nums">{{ $issueStats['Selesai'] }}</span>
                </div>
                <div class="bg-slate-50 dark:bg-slate-900/50 rounded-lg p-2 border border-slate-200/80 dark:border-slate-700 flex items-center justify-between">
                    <span class="text-slate-600 dark:text-slate-300">Terverifikasi</span>
                    <span class="font-bold text-emerald-700 dark:text-emerald-400 tabular-nums">{{ $issueStats['Terverifikasi'] }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- CHARTS ROW 2: 11 INDICATORS -->
    <div class="p-6 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
            <div>
                <h4 class="text-base font-bold text-slate-900 dark:text-white">Evaluasi 11 Parameter Kepatuhan Siber TTIS</h4>
                <p class="text-xs text-slate-500 dark:text-slate-400">Persentase pemenuhan standar keamanan perangkat dan lingkungan kerja seluruh OPD</p>
            </div>
            <span class="inline-flex items-center gap-1.5 bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs font-semibold px-3 py-1 rounded-lg">
                <i class="fa-solid fa-circle-check text-emerald-600 dark:text-emerald-400"></i>
                Standar TTIS Diskominfo Kab. Cirebon
            </span>
        </div>
        <div class="h-64">
            <canvas id="adminIndicatorChart"></canvas>
        </div>
    </div>

    <!-- VERIFICATION QUEUE + SCHEDULES / RECENT AUDITS -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="p-6 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xs lg:col-span-2">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h4 class="text-base font-bold text-slate-900 dark:text-white">Prioritas Penanganan &amp; Verifikasi Temuan</h4>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Temuan kritis, berlangsung, dan selesai menunggu verifikasi administrator</p>
                </div>
                <a href="{{ route('issues.index') }}" class="text-xs font-semibold text-blue-700 dark:text-blue-400 hover:underline flex items-center gap-1">
                    <span>Semua Temuan</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-slate-50 dark:bg-slate-900/60 text-slate-600 dark:text-slate-300 uppercase tracking-wider font-semibold border-b border-slate-200 dark:border-slate-700 text-[11px]">
                            <th class="py-3 px-3">Kode &amp; Judul</th>
                            <th class="py-3 px-3">OPD</th>
                            <th class="py-3 px-3 text-center">Keparahan</th>
                            <th class="py-3 px-3 text-center">Status</th>
                            <th class="py-3 px-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700/70">
                        @forelse($priorityIssues as $iss)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/30 transition-colors">
                            <td class="py-3 px-3">
                                <div class="font-semibold text-slate-900 dark:text-white">{{ $iss->title }}</div>
                                <div class="text-[11px] font-mono-it text-slate-500 dark:text-slate-400">{{ $iss->issue_code }} &bull; {{ $iss->sla_text }}</div>
                            </td>
                            <td class="py-3 px-3 text-slate-600 dark:text-slate-300 font-medium">
                                {{ $iss->department->code ?? '-' }}
                            </td>
                            <td class="py-3 px-3 text-center">
                                <span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-{{ $iss->severity_color }}-50 text-{{ $iss->severity_color }}-700 dark:bg-{{ $iss->severity_color }}-950/60 dark:text-{{ $iss->severity_color }}-300 border border-{{ $iss->severity_color }}-200 dark:border-{{ $iss->severity_color }}-800">
                                    {{ $iss->severity }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-center">
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-{{ $iss->status_color }}-50 text-{{ $iss->status_color }}-700 dark:bg-{{ $iss->status_color }}-950/60 dark:text-{{ $iss->status_color }}-300 border border-{{ $iss->status_color }}-200 dark:border-{{ $iss->status_color }}-800">
                                    {{ $iss->status }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-right">
                                <a href="{{ route('issues.show', $iss) }}" class="text-blue-700 dark:text-blue-400 hover:underline font-semibold px-2.5 py-1 rounded-md bg-slate-100 dark:bg-slate-700 text-[11px]">
                                    {{ $iss->status === 'Selesai' ? 'Verifikasi' : 'Tinjau' }}
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-6 text-slate-500 dark:text-slate-400">Belum ada temuan keamanan tercatat.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="p-6 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h4 class="text-base font-bold text-slate-900 dark:text-white">Jadwal Patroli TTIS</h4>
                    <a href="{{ route('schedules.index') }}" class="text-xs font-semibold text-blue-700 dark:text-blue-400 hover:underline">Kelola</a>
                </div>

                <div class="space-y-3">
                    @forelse($schedules as $sched)
                    <div class="p-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[11px] font-semibold text-blue-700 dark:text-blue-300 bg-blue-50 dark:bg-blue-950/60 px-2 py-0.5 rounded border border-blue-200 dark:border-blue-800">
                                {{ $sched->date_label }}
                            </span>
                            <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full {{ $sched->status === 'Selesai' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-950/60 dark:text-emerald-300 dark:border-emerald-800' : 'bg-amber-50 text-amber-700 border border-amber-200 dark:bg-amber-950/60 dark:text-amber-300 dark:border-amber-800' }}">
                                {{ $sched->status }}
                            </span>
                        </div>
                        <div class="mt-1.5 font-bold text-slate-900 dark:text-white text-xs">{{ $sched->department->name ?? '-' }}</div>
                        <div class="mt-1 text-[11px] text-slate-500 dark:text-slate-400">
                            <i class="fa-solid fa-users mr-1"></i> {{ $sched->team->name ?? 'Tim TTIS' }}
                        </div>
                    </div>
                    @empty
                    <p class="text-xs text-slate-500 dark:text-slate-400 text-center py-4">Belum ada jadwal patroli.</p>
                    @endforelse
                </div>
            </div>

            <div class="mt-5 pt-4 border-t border-slate-100 dark:border-slate-700 grid grid-cols-2 gap-2">
                <a href="{{ route('departments.create') }}" class="flex items-center justify-center gap-1.5 py-2 px-3 bg-blue-700 hover:bg-blue-800 text-white rounded-lg text-xs font-semibold transition-colors">
                    <i class="fa-solid fa-plus"></i>
                    <span>Tambah OPD</span>
                </a>
                <a href="{{ route('teams.index') }}" class="flex items-center justify-center gap-1.5 py-2 px-3 bg-slate-100 hover:bg-slate-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-200 rounded-lg text-xs font-semibold transition-colors">
                    <i class="fa-solid fa-users-gear"></i>
                    <span>Tim TTIS</span>
                </a>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
@include('dashboard.partials.chart-helpers')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        DashHelpers.startClock('dashClock');

        function renderAdminCharts() {
            const deptNames = {!! json_encode($departments->pluck('code')) !!};
            const deptScores = {!! json_encode($departments->pluck('avg_score')) !!};

            DashHelpers.mountChart('adminDeptChart', (c) => ({
                type: 'bar',
                data: {
                    labels: deptNames,
                    datasets: [{
                        label: 'Skor Kepatuhan (%)',
                        data: deptScores,
                        backgroundColor: 'rgba(29, 78, 216, 0.82)',
                        borderColor: '#1d4ed8',
                        borderWidth: 1,
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: { beginAtZero: true, max: 100, ticks: { color: c.textColor, font: { family: c.fontFamily, size: 11 }, callback: v => v + '%' }, grid: { color: c.gridColor } },
                        x: { ticks: { color: c.textColor, font: { family: c.fontFamily, size: 11, weight: '600' } }, grid: { display: false } }
                    },
                    plugins: { legend: { display: false } }
                }
            }));

            const issueLabels = {!! json_encode(array_keys($issueStats)) !!};
            const issueCounts = {!! json_encode(array_values($issueStats)) !!};

            DashHelpers.mountChart('adminIssueStatusChart', (c) => ({
                type: 'doughnut',
                data: {
                    labels: issueLabels,
                    datasets: [{
                        data: issueCounts,
                        backgroundColor: ['#e11d48', '#d97706', '#2563eb', '#059669'],
                        borderColor: c.cardBg,
                        borderWidth: 3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '64%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { boxWidth: 11, color: c.textColor, font: { family: c.fontFamily, size: 11 } }
                        }
                    }
                }
            }));

            const indLabels = {!! json_encode(array_keys($indicators)) !!};
            const indData = {!! json_encode(array_values($indicators)) !!};

            DashHelpers.mountChart('adminIndicatorChart', (c) => ({
                type: 'bar',
                data: {
                    labels: indLabels,
                    datasets: [{
                        label: '% Terpenuhi',
                        data: indData,
                        backgroundColor: indData.map(v => v >= 75 ? 'rgba(5, 150, 105, 0.82)' : (v >= 50 ? 'rgba(217, 119, 6, 0.82)' : 'rgba(225, 29, 72, 0.82)')),
                        borderColor: indData.map(v => v >= 75 ? '#059669' : (v >= 50 ? '#d97706' : '#e11d48')),
                        borderWidth: 1,
                        borderRadius: 5
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: { beginAtZero: true, max: 100, ticks: { color: c.textColor, font: { family: c.fontFamily, size: 11 }, callback: v => v + '%' }, grid: { color: c.gridColor } },
                        y: { grid: { display: false }, ticks: { color: c.textColor, font: { family: c.fontFamily, size: 11 } } }
                    },
                    plugins: { legend: { display: false } }
                }
            }));
        }

        renderAdminCharts();
        window.addEventListener('themeChanged', renderAdminCharts);
    });
</script>
@endpush
