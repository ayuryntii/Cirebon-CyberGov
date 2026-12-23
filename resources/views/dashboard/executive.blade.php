@extends('layouts.app')

@section('title', 'Dashboard Eksekutif Pimpinan - Patroli Siber TTIS Diskominfo')
@section('page_heading', 'Dashboard Eksekutif &amp; Pengawasan Strategis')
@section('page_subheading', 'Ringkasan Indeks Keamanan Siber Daerah, Kepatuhan SLA, &amp; Prioritas Pembinaan OPD')

@section('content')
<div class="space-y-6">

    <!-- EXECUTIVE STRATEGIC HEADER -->
    <div class="rounded-2xl bg-slate-900 dark:bg-slate-950 text-white border border-slate-800 p-5 sm:p-6 shadow-xs">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5">
            <div class="space-y-2">
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-blue-500/20 text-blue-300 border border-blue-500/30">
                        <i class="fa-solid fa-landmark-flag mr-1"></i> Pimpinan (Kabid SPeGov / Kadis Diskominfo)
                    </span>
                    <span class="px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                        Rasio Penyelesaian SLA: {{ $slaResolutionRate }}%
                    </span>
                </div>

                <h2 class="text-xl sm:text-2xl font-extrabold text-white tracking-tight">
                    Ringkasan Eksekutif Postur Keamanan Siber Kabupaten Cirebon
                </h2>
                <p class="text-xs sm:text-sm text-slate-300 max-w-2xl leading-relaxed">
                    Pemantauan makro kesiapan keamanan informasi di {{ $totalDepartments }} OPD, efektivitas tindak lanjut SLA, pemetaan risiko wilayah, dan pelaporan resmi pimpinan.
                </p>
            </div>

            <div class="flex flex-wrap lg:flex-col items-start lg:items-end justify-between gap-3 shrink-0">
                <div class="flex items-center gap-2 px-3 py-1.5 rounded-lg bg-slate-800 border border-slate-700 text-xs text-slate-200 tabular-nums">
                    <i class="fa-regular fa-clock text-slate-400"></i>
                    <span id="dashClock" class="font-semibold">--:--:-- WIB</span>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('risk_map.index') }}"
                       class="px-3.5 py-2 rounded-lg text-xs font-semibold bg-blue-600 hover:bg-blue-700 text-white inline-flex items-center gap-1.5 transition-colors">
                        <i class="fa-solid fa-map-location-dot"></i>
                        <span>Peta Risiko Heatmap</span>
                    </a>
                    <a href="{{ route('reports.executive') }}" target="_blank"
                       class="px-3.5 py-2 rounded-lg text-xs font-semibold bg-white text-slate-900 hover:bg-slate-100 inline-flex items-center gap-1.5 transition-colors">
                        <i class="fa-solid fa-file-signature"></i>
                        <span>Laporan Resmi Kadis</span>
                    </a>
                    <a href="{{ route('checklists.export.excel') }}"
                       class="px-3.5 py-2 rounded-lg text-xs font-semibold bg-emerald-600 hover:bg-emerald-700 text-white inline-flex items-center gap-1.5 transition-colors">
                        <i class="fa-solid fa-file-excel"></i>
                        <span>Ekspor Excel</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- EXECUTIVE STRATEGIC KPI CARDS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
        <div class="rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Indeks Kepatuhan Daerah</span>
                    <h3 class="text-3xl font-extrabold {{ $avgCompliance >= 75 ? 'text-emerald-700 dark:text-emerald-400' : ($avgCompliance >= 50 ? 'text-amber-700 dark:text-amber-400' : 'text-rose-700 dark:text-rose-400') }} mt-1 tabular-nums">
                        {{ $avgCompliance }}%
                    </h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Target Minimal Daerah: 75%</p>
                </div>
                <div class="w-11 h-11 rounded-lg bg-blue-50 dark:bg-blue-950/60 border border-blue-100 dark:border-blue-800/60 text-blue-700 dark:text-blue-400 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-gauge-high"></i>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-700 flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                <span>Kategori Umum</span>
                <span class="font-semibold {{ $avgCompliance >= 75 ? 'text-emerald-700 dark:text-emerald-400' : 'text-amber-700 dark:text-amber-400' }}">
                    {{ $avgCompliance >= 75 ? 'Memenuhi Standar' : 'Butuh Pembinaan' }}
                </span>
            </div>
        </div>

        <a href="{{ route('departments.index') }}" class="rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-5 shadow-xs hover:border-blue-400 transition-colors block">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Cakupan Pengawasan</span>
                    <h3 class="text-3xl font-extrabold text-slate-900 dark:text-white mt-1 tabular-nums">{{ $totalDepartments }} OPD</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">{{ $totalChecklists }} Perangkat &bull; {{ $totalWebScans }} Portal Web</p>
                </div>
                <div class="w-11 h-11 rounded-lg bg-slate-100 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 text-slate-700 dark:text-slate-300 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-building-columns"></i>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-700 flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                <span>Tim Patroli Aktif</span>
                <span class="font-semibold text-blue-700 dark:text-blue-400">{{ $teams->count() }} Tim TTIS &rarr;</span>
            </div>
        </a>

        <a href="{{ route('issues.index') }}" class="rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-5 shadow-xs hover:border-blue-400 transition-colors block">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Efektivitas Penyelesaian SLA</span>
                    <h3 class="text-3xl font-extrabold text-emerald-700 dark:text-emerald-400 mt-1 tabular-nums">{{ $slaResolutionRate }}%</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">{{ $issueStats['Selesai'] + $issueStats['Terverifikasi'] }} dari {{ $totalIssues }} Temuan Selesai</p>
                </div>
                <div class="w-11 h-11 rounded-lg bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-100 dark:border-emerald-800/60 text-emerald-700 dark:text-emerald-400 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-chart-line"></i>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-700 flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                <span>Tunggakan Overdue</span>
                <span class="text-rose-700 dark:text-rose-400 font-semibold">{{ $issueOverdue }} Melewati SLA</span>
            </div>
        </a>

        <a href="{{ route('alerts.index') }}" class="rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-5 shadow-xs hover:border-blue-400 transition-colors block">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Eksposur Risiko Tinggi</span>
                    <h3 class="text-3xl font-extrabold text-rose-700 dark:text-rose-400 mt-1 tabular-nums">{{ $webScansCritical }} Web</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">{{ $rdpExposedCount }} Server RDP &bull; {{ $criticalCount }} Perangkat Kritis</p>
                </div>
                <div class="w-11 h-11 rounded-lg bg-rose-50 dark:bg-rose-950/50 border border-rose-100 dark:border-rose-800/60 text-rose-700 dark:text-rose-400 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-shield-exclamation"></i>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-700 flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                <span>Peringatan Dini</span>
                <span class="text-rose-700 dark:text-rose-400 font-semibold">Tinjau EWS &rarr;</span>
            </div>
        </a>
    </div>

    <!-- EXECUTIVE CHARTS ROW 1: THRESHOLD OPD BAR + SLA COMPLETION DOUGHNUT -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="p-6 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xs lg:col-span-2">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h4 class="text-base font-bold text-slate-900 dark:text-white">Perbandingan Indeks Kepatuhan Antar OPD</h4>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Kode warna: Hijau (&ge;75%), Kuning (50–74%), Merah (&lt;50%)</p>
                </div>
                <a href="{{ route('risk_map.index') }}" class="text-xs font-semibold text-blue-700 dark:text-blue-400 hover:underline">Buka Heatmap &rarr;</a>
            </div>
            <div class="h-72">
                <canvas id="execDeptIndexChart"></canvas>
            </div>
        </div>

        <div class="p-6 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xs flex flex-col justify-between">
            <div>
                <h4 class="text-base font-bold text-slate-900 dark:text-white">Realisasi Penyelesaian Temuan</h4>
                <p class="text-xs text-slate-500 dark:text-slate-400">Distribusi status penanganan temuan keamanan daerah</p>
            </div>
            <div class="h-52 relative my-auto">
                <canvas id="execSlaChart"></canvas>
            </div>
            <div class="pt-3 border-t border-slate-100 dark:border-slate-700 flex items-center justify-between text-xs">
                <span class="text-slate-500 dark:text-slate-400">Total Temuan Terdata</span>
                <span class="font-bold text-slate-900 dark:text-white tabular-nums">{{ $totalIssues }} Kasus</span>
            </div>
        </div>
    </div>

    <!-- EXECUTIVE CHART ROW 2: LOWEST WEB SECURITY SCORES -->
    <div class="p-6 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
            <div>
                <h4 class="text-base font-bold text-slate-900 dark:text-white">8 Portal Website OPD dengan Skor Keamanan Terendah (OWASP ZAP)</h4>
                <p class="text-xs text-slate-500 dark:text-slate-400">Rekomendasi prioritas instruksi perbaikan kepada kepala perangkat daerah terkait</p>
            </div>
            <a href="{{ route('web_scans.index') }}" class="text-xs font-semibold text-blue-700 dark:text-blue-400 hover:underline">Lihat Seluruh Web OPD &rarr;</a>
        </div>
        <div class="h-64">
            <canvas id="execWebLowestChart"></canvas>
        </div>
    </div>

    <!-- EXECUTIVE MATRIX: PRIORITY SUPERVISION + TOP COMPLIANCE + TEAMS SUMMARY -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="p-6 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xs">
            <div class="flex items-center justify-between mb-4">
                <h4 class="text-base font-bold text-rose-700 dark:text-rose-400">5 OPD Prioritas Pembinaan</h4>
                <span class="text-[11px] font-semibold text-slate-500 dark:text-slate-400">Skor Terendah</span>
            </div>
            <div class="space-y-3">
                @forelse($lowestDepts as $dept)
                <div class="p-3 rounded-xl bg-rose-50/50 dark:bg-rose-950/20 border border-rose-200/70 dark:border-rose-800/50 flex items-center justify-between">
                    <div>
                        <div class="font-bold text-slate-900 dark:text-white text-xs">{{ $dept->name }}</div>
                        <div class="text-[11px] text-slate-500 dark:text-slate-400">{{ $dept->checklists_count }} perangkat teruji</div>
                    </div>
                    <span class="text-sm font-extrabold text-rose-700 dark:text-rose-400 tabular-nums">{{ $dept->avg_score }}%</span>
                </div>
                @empty
                <p class="text-xs text-slate-500 text-center py-4">Belum ada data evaluasi OPD.</p>
                @endforelse
            </div>
        </div>

        <div class="p-6 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xs">
            <div class="flex items-center justify-between mb-4">
                <h4 class="text-base font-bold text-emerald-700 dark:text-emerald-400">5 OPD Kepatuhan Terbaik</h4>
                <span class="text-[11px] font-semibold text-slate-500 dark:text-slate-400">Skor Tertinggi</span>
            </div>
            <div class="space-y-3">
                @forelse($topDepts as $dept)
                <div class="p-3 rounded-xl bg-emerald-50/50 dark:bg-emerald-950/20 border border-emerald-200/70 dark:border-emerald-800/50 flex items-center justify-between">
                    <div>
                        <div class="font-bold text-slate-900 dark:text-white text-xs">{{ $dept->name }}</div>
                        <div class="text-[11px] text-slate-500 dark:text-slate-400">{{ $dept->checklists_count }} perangkat teruji</div>
                    </div>
                    <span class="text-sm font-extrabold text-emerald-700 dark:text-emerald-400 tabular-nums">{{ $dept->avg_score }}%</span>
                </div>
                @empty
                <p class="text-xs text-slate-500 text-center py-4">Belum ada data evaluasi OPD.</p>
                @endforelse
            </div>
        </div>

        <div class="p-6 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h4 class="text-base font-bold text-slate-900 dark:text-white">Kinerja Tim TTIS &amp; Ekspor</h4>
                    <a href="{{ route('teams.index') }}" class="text-xs font-semibold text-blue-700 dark:text-blue-400 hover:underline">Detail Tim</a>
                </div>
                <div class="space-y-2.5">
                    @forelse($teams as $team)
                    <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 flex items-center justify-between text-xs">
                        <div>
                            <div class="font-bold text-slate-900 dark:text-white">{{ $team->name }}</div>
                            <div class="text-[11px] text-slate-500 dark:text-slate-400">Ketua: {{ $team->leader_name }}</div>
                        </div>
                        <span class="px-2 py-0.5 rounded bg-blue-50 dark:bg-blue-950/60 text-blue-700 dark:text-blue-300 font-semibold tabular-nums">
                            {{ $team->schedules_count }} Jadwal
                        </span>
                    </div>
                    @empty
                    <p class="text-xs text-slate-500 text-center py-4">Belum ada tim terdaftar.</p>
                    @endforelse
                </div>
            </div>

            <div class="mt-5 pt-4 border-t border-slate-100 dark:border-slate-700 grid grid-cols-2 gap-2">
                <a href="{{ route('checklists.print') }}" target="_blank" class="flex items-center justify-center gap-1.5 py-2 px-3 bg-slate-100 hover:bg-slate-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-800 dark:text-slate-100 rounded-lg text-xs font-semibold transition-colors">
                    <i class="fa-solid fa-file-pdf"></i>
                    <span>Cetak PDF</span>
                </a>
                <a href="{{ route('checklists.export.csv') }}" class="flex items-center justify-center gap-1.5 py-2 px-3 bg-slate-100 hover:bg-slate-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-800 dark:text-slate-100 rounded-lg text-xs font-semibold transition-colors">
                    <i class="fa-solid fa-file-csv"></i>
                    <span>Ekspor CSV</span>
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

        function renderExecutiveCharts() {
            const deptNames = {!! json_encode($departments->pluck('code')) !!};
            const deptScores = {!! json_encode($departments->pluck('avg_score')) !!};

            DashHelpers.mountChart('execDeptIndexChart', (c) => ({
                type: 'bar',
                data: {
                    labels: deptNames,
                    datasets: [{
                        label: 'Indeks Kepatuhan (%)',
                        data: deptScores,
                        backgroundColor: deptScores.map(v => v >= 75 ? 'rgba(5, 150, 105, 0.82)' : (v >= 50 ? 'rgba(217, 119, 6, 0.82)' : 'rgba(225, 29, 72, 0.85)')),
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

            const slaLabels = {!! json_encode(array_keys($issueStats)) !!};
            const slaData = {!! json_encode(array_values($issueStats)) !!};

            DashHelpers.mountChart('execSlaChart', (c) => ({
                type: 'doughnut',
                data: {
                    labels: slaLabels,
                    datasets: [{
                        data: slaData,
                        backgroundColor: ['#e11d48', '#d97706', '#2563eb', '#059669'],
                        borderColor: c.cardBg,
                        borderWidth: 3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '64%',
                    plugins: { legend: { position: 'bottom', labels: { boxWidth: 11, color: c.textColor, font: { family: c.fontFamily, size: 11 } } } }
                }
            }));

            const lowWebLabels = {!! json_encode($lowestWebScans->map(fn($w) => $w->department->code ?? 'OPD')->values()) !!};
            const lowWebScores = {!! json_encode($lowestWebScans->pluck('security_score')->values()) !!};

            DashHelpers.mountChart('execWebLowestChart', (c) => ({
                type: 'bar',
                data: {
                    labels: lowWebLabels,
                    datasets: [{
                        label: 'Skor Keamanan Web (%)',
                        data: lowWebScores,
                        backgroundColor: lowWebScores.map(v => v >= 80 ? 'rgba(5, 150, 105, 0.82)' : (v >= 50 ? 'rgba(217, 119, 6, 0.82)' : 'rgba(225, 29, 72, 0.85)')),
                        borderRadius: 5
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: { beginAtZero: true, max: 100, ticks: { color: c.textColor, font: { family: c.fontFamily, size: 11 }, callback: v => v + '%' }, grid: { color: c.gridColor } },
                        y: { grid: { display: false }, ticks: { color: c.textColor, font: { family: c.fontFamily, size: 11, weight: '600' } } }
                    },
                    plugins: { legend: { display: false } }
                }
            }));
        }

        renderExecutiveCharts();
        window.addEventListener('themeChanged', renderExecutiveCharts);
    });
</script>
@endpush
