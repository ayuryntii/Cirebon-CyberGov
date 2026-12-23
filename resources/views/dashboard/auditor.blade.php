@extends('layouts.app')

@section('title', 'Dashboard Operasional Patroli - Auditor Teknis TTIS')
@section('page_heading', 'Dashboard Operasional Patroli TTIS')
@section('page_subheading', 'Antrean Inspeksi Lapangan, Pengujian Kerentanan Web, &amp; Pencatatan Temuan')

@section('content')
<div class="space-y-6">

    <!-- AUDITOR WORKSPACE HEADER -->
    <div class="rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-5 sm:p-6 shadow-xs">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5">
            <div class="space-y-2">
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-sky-50 text-sky-700 dark:bg-sky-950/60 dark:text-sky-300 border border-sky-200 dark:border-sky-800">
                        <i class="fa-solid fa-user-check mr-1"></i> Petugas Patroli / Auditor Teknis TTIS
                    </span>
                    <span class="px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-amber-50 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300 border border-amber-200 dark:border-amber-800">
                        {{ $pendingSchedulesCount }} Jadwal Aktif &bull; {{ $issueNeedAction }} Temuan Berjalan
                    </span>
                </div>

                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                    Meja Kerja Inspeksi Lapangan &amp; Pengujian Siber
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 max-w-2xl leading-relaxed">
                    Kelola jadwal kunjungan OPD, input hasil checklist 11 indikator perangkat pegawai, unggah temuan pemindaian OWASP ZAP / Nmap, serta pantau tindak lanjut teknis di lapangan.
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
                        <i class="fa-solid fa-circle-plus text-xs"></i>
                        <span>Input Audit Lapangan</span>
                    </a>
                    <a href="{{ route('web_scans.create') }}"
                       class="px-3.5 py-2 rounded-lg text-xs font-semibold bg-white hover:bg-slate-50 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-200 border border-slate-300 dark:border-slate-600 inline-flex items-center gap-1.5 transition-colors">
                        <i class="fa-solid fa-magnifying-glass-chart text-slate-500 dark:text-slate-300"></i>
                        <span>Input Scan Web</span>
                    </a>
                    <a href="{{ route('checklists.print') }}" target="_blank"
                       class="px-3.5 py-2 rounded-lg text-xs font-semibold bg-white hover:bg-slate-50 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-200 border border-slate-300 dark:border-slate-600 inline-flex items-center gap-1.5 transition-colors">
                        <i class="fa-solid fa-file-pdf text-slate-500 dark:text-slate-300"></i>
                        <span>Berita Acara</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- TECHNICAL EWS ALERT BANNER (AUDITOR ROUTES ONLY) -->
    @if($issueCriticalOpen > 0 || $rdpExposedCount > 0)
    <div class="bg-amber-50/70 dark:bg-amber-950/30 p-4 sm:p-5 rounded-xl border border-amber-200 dark:border-amber-800/60 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-start gap-3.5">
            <div class="w-9 h-9 rounded-lg bg-amber-100 dark:bg-amber-900/50 text-amber-700 dark:text-amber-300 flex items-center justify-center text-base shrink-0 mt-0.5 border border-amber-200 dark:border-amber-800">
                <i class="fa-solid fa-radar"></i>
            </div>
            <div>
                <span class="text-xs font-bold uppercase tracking-wide text-amber-800 dark:text-amber-300">Prioritas Inspeksi Teknis</span>
                <p class="text-xs sm:text-sm font-semibold text-slate-900 dark:text-white mt-0.5">
                    Ditemukan {{ $webScansCritical }} website berstatus kritis, {{ $rdpExposedCount }} port RDP 3389 terbuka, dan {{ $issueCriticalOpen }} isu kritis aktif untuk divalidasi ulang.
                </p>
            </div>
        </div>

        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('alerts.index') }}" class="px-3.5 py-2 rounded-lg text-xs font-semibold bg-amber-700 hover:bg-amber-800 text-white inline-flex items-center gap-1.5 transition-colors">
                <i class="fa-solid fa-bell"></i>
                <span>Pantau EWS</span>
            </a>
            <a href="{{ route('web_scans.index') }}" class="px-3.5 py-2 rounded-lg text-xs font-semibold bg-white hover:bg-slate-50 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 border border-slate-300 dark:border-slate-600 inline-flex items-center gap-1.5 transition-colors">
                <i class="fa-solid fa-globe"></i>
                <span>Daftar Scan Web</span>
            </a>
        </div>
    </div>
    @endif

    <!-- 4 AUDITOR OPERATIONAL KPI CARDS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
        <a href="{{ route('schedules.index') }}" class="rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-5 shadow-xs hover:border-blue-400 transition-colors block">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Jadwal Patroli Berjalan</span>
                    <h3 class="text-3xl font-extrabold text-blue-700 dark:text-blue-400 mt-1 tabular-nums">{{ $pendingSchedulesCount }}</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">{{ $completedSchedulesCount }} Jadwal Selesai</p>
                </div>
                <div class="w-11 h-11 rounded-lg bg-blue-50 dark:bg-blue-950/60 border border-blue-100 dark:border-blue-800/60 text-blue-700 dark:text-blue-400 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-calendar-check"></i>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-700 flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                <span>Agenda Kunjungan</span>
                <span class="text-blue-700 dark:text-blue-400 font-semibold">Lihat Jadwal &rarr;</span>
            </div>
        </a>

        <a href="{{ route('checklists.index') }}" class="rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-5 shadow-xs hover:border-blue-400 transition-colors block">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Total Perangkat Diaudit</span>
                    <h3 class="text-3xl font-extrabold text-slate-900 dark:text-white mt-1 tabular-nums">{{ $totalChecklists }}</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Rata-rata Kepatuhan {{ $avgCompliance }}%</p>
                </div>
                <div class="w-11 h-11 rounded-lg bg-slate-100 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 text-slate-700 dark:text-slate-300 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-laptop-code"></i>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-700 flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                <span>Rentan / Kritis</span>
                <span class="text-rose-700 dark:text-rose-400 font-semibold">{{ $vulnerableCount + $criticalCount }} Perangkat</span>
            </div>
        </a>

        <a href="{{ route('web_scans.index') }}" class="rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-5 shadow-xs hover:border-blue-400 transition-colors block">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Pengujian Web OWASP/Nmap</span>
                    <h3 class="text-3xl font-extrabold text-rose-700 dark:text-rose-400 mt-1 tabular-nums">{{ $totalWebScans }}</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">{{ $webScansCritical }} Web Kritis &bull; {{ $totalWebAlerts }} Alerts</p>
                </div>
                <div class="w-11 h-11 rounded-lg bg-rose-50 dark:bg-rose-950/50 border border-rose-100 dark:border-rose-800/60 text-rose-700 dark:text-rose-400 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-shield-virus"></i>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-700 flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                <span>Tanpa Header CSP</span>
                <span class="font-semibold text-amber-700 dark:text-amber-400">{{ $webScansList->where('has_csp_header', false)->count() }} Website</span>
            </div>
        </a>

        <a href="{{ route('issues.index') }}" class="rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-5 shadow-xs hover:border-blue-400 transition-colors block">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Temuan Aktif Lapangan</span>
                    <h3 class="text-3xl font-extrabold text-amber-700 dark:text-amber-400 mt-1 tabular-nums">{{ $issueNeedAction }}</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">{{ $issueStats['Baru'] }} Baru &bull; {{ $issueStats['Diproses'] }} Diproses</p>
                </div>
                <div class="w-11 h-11 rounded-lg bg-amber-50 dark:bg-amber-950/50 border border-amber-100 dark:border-amber-800/60 text-amber-700 dark:text-amber-400 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-wrench"></i>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-700 flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                <span>Catat Temuan</span>
                <span class="text-blue-700 dark:text-blue-400 font-semibold">Buka Daftar &rarr;</span>
            </div>
        </a>
    </div>

    <!-- AUDITOR CHARTS: WEAKEST INDICATORS + WEB ALERTS BY OPD + DEVICE/OS MIX -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="p-6 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xs lg:col-span-2">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h4 class="text-base font-bold text-slate-900 dark:text-white">Peta Temuan Alert Web (OWASP ZAP) per OPD</h4>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Perbandingan jumlah alert High &amp; Medium untuk fokus inspeksi lanjutan</p>
                </div>
                <a href="{{ route('web_scans.index') }}" class="text-xs font-semibold text-blue-700 dark:text-blue-400 hover:underline">Lihat Detail &rarr;</a>
            </div>
            <div class="h-72">
                <canvas id="auditorWebAlertsChart"></canvas>
            </div>
        </div>

        <div class="p-6 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xs flex flex-col justify-between">
            <div>
                <h4 class="text-base font-bold text-slate-900 dark:text-white">Sebaran OS Perangkat Lapangan</h4>
                <p class="text-xs text-slate-500 dark:text-slate-400">Inventarisasi sistem operasi perangkat OPD</p>
            </div>
            <div class="h-52 relative my-auto">
                <canvas id="auditorOsChart"></canvas>
            </div>
            <div class="grid grid-cols-2 gap-2 pt-3 border-t border-slate-100 dark:border-slate-700 text-xs">
                <div class="bg-slate-50 dark:bg-slate-900/50 rounded-lg p-2 border border-slate-200/80 dark:border-slate-700 text-center">
                    <span class="text-slate-500 dark:text-slate-400 block">PC Desktop</span>
                    <span class="font-bold text-slate-900 dark:text-white tabular-nums">{{ $deviceStats['PC'] ?? 0 }}</span>
                </div>
                <div class="bg-slate-50 dark:bg-slate-900/50 rounded-lg p-2 border border-slate-200/80 dark:border-slate-700 text-center">
                    <span class="text-slate-500 dark:text-slate-400 block">Laptop</span>
                    <span class="font-bold text-slate-900 dark:text-white tabular-nums">{{ $deviceStats['Laptop'] ?? 0 }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="p-6 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
            <div>
                <h4 class="text-base font-bold text-slate-900 dark:text-white">11 Indikator Audit Lapangan (Urutan Celah Terlemah)</h4>
                <p class="text-xs text-slate-500 dark:text-slate-400">Parameter diurutkan dari tingkat kepatuhan terendah sebagai panduan pengecekan auditor di lapangan</p>
            </div>
            <a href="{{ route('checklists.create') }}" class="text-xs font-semibold text-blue-700 dark:text-blue-400 hover:underline">+ Input Checklist Baru</a>
        </div>
        <div class="h-64">
            <canvas id="auditorWeakestIndicatorsChart"></canvas>
        </div>
    </div>

    <!-- AUDITOR OPERATIONAL TABLES: RECENT AUDITS (WITH EDIT) + PATROL SCHEDULE -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="p-6 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xs lg:col-span-2">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h4 class="text-base font-bold text-slate-900 dark:text-white">Data Audit Perangkat Terbaru</h4>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Klik Detail atau Edit untuk memperbarui hasil pemeriksaan lapangan</p>
                </div>
                <a href="{{ route('checklists.index') }}" class="text-xs font-semibold text-blue-700 dark:text-blue-400 hover:underline">Lihat Semua &rarr;</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-slate-50 dark:bg-slate-900/60 text-slate-600 dark:text-slate-300 uppercase tracking-wider font-semibold border-b border-slate-200 dark:border-slate-700 text-[11px]">
                            <th class="py-3 px-3">Pegawai &amp; OPD</th>
                            <th class="py-3 px-3">Perangkat</th>
                            <th class="py-3 px-3 text-center">Skor</th>
                            <th class="py-3 px-3 text-center">Risiko</th>
                            <th class="py-3 px-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700/70">
                        @forelse($recentChecklists as $chk)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/30 transition-colors">
                            <td class="py-3 px-3">
                                <div class="font-semibold text-slate-900 dark:text-white">{{ $chk->employee_name }}</div>
                                <div class="text-[11px] text-slate-500 dark:text-slate-400">{{ $chk->department->name ?? '-' }}</div>
                            </td>
                            <td class="py-3 px-3 text-slate-700 dark:text-slate-300">
                                {{ $chk->device_type }} &bull; {{ $chk->os_name }}
                            </td>
                            <td class="py-3 px-3 text-center font-bold tabular-nums">{{ $chk->compliance_score }}%</td>
                            <td class="py-3 px-3 text-center">
                                <span class="px-2 py-0.5 text-[11px] font-semibold rounded-full {{ $chk->risk_level === 'Aman' ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300' : ($chk->risk_level === 'Kritis' ? 'bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300' : 'bg-amber-50 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300') }}">
                                    {{ $chk->risk_level }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-right space-x-1">
                                <a href="{{ route('checklists.edit', $chk) }}" class="text-amber-700 dark:text-amber-400 hover:underline font-semibold px-2 py-1 rounded bg-amber-50 dark:bg-amber-950/50 text-[11px]">Edit</a>
                                <a href="{{ route('checklists.show', $chk) }}" class="text-blue-700 dark:text-blue-400 hover:underline font-semibold px-2 py-1 rounded bg-slate-100 dark:bg-slate-700 text-[11px]">Detail</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-6 text-slate-500 dark:text-slate-400">Belum ada data audit.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="p-6 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h4 class="text-base font-bold text-slate-900 dark:text-white">Jadwal Tugas Lapangan</h4>
                    <a href="{{ route('schedules.index') }}" class="text-xs font-semibold text-blue-700 dark:text-blue-400 hover:underline">Semua</a>
                </div>
                <div class="space-y-3">
                    @forelse($schedules as $sched)
                    <div class="p-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-semibold text-blue-700 dark:text-blue-300">{{ $sched->date_label }} ({{ $sched->day_name }})</span>
                            <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full {{ $sched->status === 'Selesai' ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300' : 'bg-amber-50 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300' }}">
                                {{ $sched->status }}
                            </span>
                        </div>
                        <div class="font-bold text-slate-900 dark:text-white text-xs mt-1">{{ $sched->department->name ?? '-' }}</div>
                        <div class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">{{ $sched->team->name ?? 'Tim TTIS' }}</div>
                    </div>
                    @empty
                    <p class="text-xs text-slate-500 dark:text-slate-400 text-center py-4">Belum ada jadwal tugas.</p>
                    @endforelse
                </div>
            </div>

            <div class="mt-5 pt-4 border-t border-slate-100 dark:border-slate-700">
                <a href="{{ route('issues.create') }}" class="w-full flex items-center justify-center gap-2 py-2.5 px-4 bg-blue-700 hover:bg-blue-800 text-white rounded-lg text-xs font-semibold transition-colors">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span>Catat Temuan Masalah Baru</span>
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

        function renderAuditorCharts() {
            const topScans = {!! json_encode($webScansList->take(10)->map(fn($s) => [
                'code' => $s->department->code ?? 'OPD',
                'high' => (int) $s->high_alerts,
                'medium' => (int) $s->medium_alerts,
            ])->values()) !!};

            DashHelpers.mountChart('auditorWebAlertsChart', (c) => ({
                type: 'bar',
                data: {
                    labels: topScans.map(s => s.code),
                    datasets: [
                        { label: 'High Alerts', data: topScans.map(s => s.high), backgroundColor: 'rgba(225, 29, 72, 0.85)', borderRadius: 4 },
                        { label: 'Medium Alerts', data: topScans.map(s => s.medium), backgroundColor: 'rgba(217, 119, 6, 0.8)', borderRadius: 4 }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: { stacked: true, ticks: { color: c.textColor, font: { family: c.fontFamily, size: 11, weight: '600' } }, grid: { display: false } },
                        y: { stacked: true, beginAtZero: true, ticks: { color: c.textColor, font: { family: c.fontFamily, size: 11 } }, grid: { color: c.gridColor } }
                    },
                    plugins: {
                        legend: { position: 'top', labels: { boxWidth: 11, color: c.textColor, font: { family: c.fontFamily, size: 11 } } }
                    }
                }
            }));

            const osLabels = {!! json_encode(array_keys($osStats)) !!};
            const osData = {!! json_encode(array_values($osStats)) !!};

            DashHelpers.mountChart('auditorOsChart', (c) => ({
                type: 'doughnut',
                data: {
                    labels: osLabels,
                    datasets: [{
                        data: osData,
                        backgroundColor: ['#0284c7', '#64748b', '#059669', '#d97706'],
                        borderColor: c.cardBg,
                        borderWidth: 3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '65%',
                    plugins: { legend: { position: 'bottom', labels: { boxWidth: 11, color: c.textColor, font: { family: c.fontFamily, size: 11 } } } }
                }
            }));

            @php
                $sortedWeakest = collect($indicators)->sort()->toArray();
            @endphp
            const weakLabels = {!! json_encode(array_keys($sortedWeakest)) !!};
            const weakData = {!! json_encode(array_values($sortedWeakest)) !!};

            DashHelpers.mountChart('auditorWeakestIndicatorsChart', (c) => ({
                type: 'bar',
                data: {
                    labels: weakLabels,
                    datasets: [{
                        label: '% Terpenuhi',
                        data: weakData,
                        backgroundColor: weakData.map(v => v >= 75 ? 'rgba(5, 150, 105, 0.8)' : (v >= 50 ? 'rgba(217, 119, 6, 0.82)' : 'rgba(225, 29, 72, 0.85)')),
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

        renderAuditorCharts();
        window.addEventListener('themeChanged', renderAuditorCharts);
    });
</script>
@endpush
