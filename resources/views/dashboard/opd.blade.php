@extends('layouts.app')

@section('title', 'Dashboard Instansi OPD - Patroli Siber TTIS')
@section('page_heading', 'Dashboard Keamanan Instansi: ' . ($userDept->name ?? 'OPD'))
@section('page_subheading', 'Pemantauan Kepatuhan Perangkat, Status Website, &amp; Tugas Perbaikan (Remediasi) OPD')

@section('content')
@php
    $latestWebScan = $webScansList->first();
@endphp
<div class="space-y-6">

    <!-- OPD AGENCY HEADER -->
    <div class="rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-5 sm:p-6 shadow-xs">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5">
            <div class="space-y-2">
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800">
                        <i class="fa-solid fa-building-user mr-1"></i> PIC IT Instansi: {{ $userDept->code ?? 'OPD' }}
                    </span>
                    @if($issueNeedAction > 0 || $rdpExposedCount > 0)
                    <span class="px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300 border border-rose-200 dark:border-rose-800">
                        {{ $issueNeedAction }} Tugas Perbaikan Aktif
                    </span>
                    @else
                    <span class="px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800">
                        Tidak Ada Tunggakan Perbaikan
                    </span>
                    @endif
                </div>

                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                    {{ $userDept->name ?? 'Portal Keamanan Siber Instansi' }}
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 max-w-2xl leading-relaxed">
                    Seluruh metrik di bawah khusus menampilkan hasil audit perangkat, pemindaian web dinas, dan daftar tindak lanjut perbaikan untuk instansi Anda.
                </p>
            </div>

            <div class="flex flex-wrap lg:flex-col items-start lg:items-end justify-between gap-3 shrink-0">
                <div class="flex items-center gap-2 px-3 py-1.5 rounded-lg bg-slate-50 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-700 text-xs text-slate-600 dark:text-slate-300 tabular-nums">
                    <i class="fa-regular fa-clock text-slate-400"></i>
                    <span id="dashClock" class="font-semibold">--:--:-- WIB</span>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('issues.index') }}"
                       class="px-3.5 py-2 rounded-lg text-xs font-semibold bg-blue-700 hover:bg-blue-800 text-white inline-flex items-center gap-1.5 transition-colors">
                        <i class="fa-solid fa-screwdriver-wrench text-xs"></i>
                        <span>Lapor Perbaikan Masalah</span>
                    </a>
                    <a href="{{ route('checklists.print') }}" target="_blank"
                       class="px-3.5 py-2 rounded-lg text-xs font-semibold bg-white hover:bg-slate-50 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-200 border border-slate-300 dark:border-slate-600 inline-flex items-center gap-1.5 transition-colors">
                        <i class="fa-solid fa-file-pdf text-slate-500 dark:text-slate-300"></i>
                        <span>Cetak Berita Acara</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- OPD-SCOPED ACTION BANNER (STRICTLY OPD ROUTES) -->
    @if($issueCriticalOpen > 0 || $issueOverdue > 0 || $rdpExposedCount > 0)
    <div class="bg-rose-50/70 dark:bg-rose-950/30 p-4 sm:p-5 rounded-xl border border-rose-200 dark:border-rose-800/60 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-start gap-3.5">
            <div class="w-9 h-9 rounded-lg bg-rose-100 dark:bg-rose-900/50 text-rose-700 dark:text-rose-300 flex items-center justify-center text-base shrink-0 mt-0.5 border border-rose-200 dark:border-rose-800">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <div>
                <span class="text-xs font-bold uppercase tracking-wide text-rose-800 dark:text-rose-300">Tindak Lanjut Mendesak Instansi</span>
                <p class="text-xs sm:text-sm font-semibold text-slate-900 dark:text-white mt-0.5">
                    Instansi Anda memiliki {{ $issueCriticalOpen }} temuan kritis, {{ $issueOverdue }} melewati batas SLA, dan {{ $rdpExposedCount }} temuan port RDP terbuka. Segera laporkan progres perbaikan agar diverifikasi TTIS.
                </p>
            </div>
        </div>

        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('issues.index') }}" class="px-3.5 py-2 rounded-lg text-xs font-semibold bg-rose-700 hover:bg-rose-800 text-white inline-flex items-center gap-1.5 transition-colors">
                <i class="fa-solid fa-wrench"></i>
                <span>Tindak Lanjut</span>
            </a>
            <a href="{{ route('web_scans.index') }}" class="px-3.5 py-2 rounded-lg text-xs font-semibold bg-white hover:bg-slate-50 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 border border-slate-300 dark:border-slate-600 inline-flex items-center gap-1.5 transition-colors">
                <i class="fa-solid fa-globe"></i>
                <span>Cek Web Instansi</span>
            </a>
        </div>
    </div>
    @endif

    <!-- 4 OPD KPI CARDS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
        <div class="rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Skor Kepatuhan Instansi</span>
                    <h3 class="text-3xl font-extrabold {{ $avgCompliance >= 75 ? 'text-emerald-700 dark:text-emerald-400' : ($avgCompliance >= 50 ? 'text-amber-700 dark:text-amber-400' : 'text-rose-700 dark:text-rose-400') }} mt-1 tabular-nums">
                        {{ $avgCompliance }}%
                    </h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Standar Minimal &ge; 75%</p>
                </div>
                <div class="w-11 h-11 rounded-lg bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-100 dark:border-emerald-800/60 text-emerald-700 dark:text-emerald-400 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-700 flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                <span>Status Kepatuhan</span>
                <span class="font-semibold {{ $avgCompliance >= 75 ? 'text-emerald-700 dark:text-emerald-400' : 'text-amber-700 dark:text-amber-400' }}">
                    {{ $avgCompliance >= 75 ? 'Memenuhi' : 'Perlu Perbaikan' }}
                </span>
            </div>
        </div>

        <a href="{{ route('checklists.index') }}" class="rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-5 shadow-xs hover:border-blue-400 transition-colors block">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Perangkat Pegawai Teruji</span>
                    <h3 class="text-3xl font-extrabold text-slate-900 dark:text-white mt-1 tabular-nums">{{ $totalChecklists }}</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">{{ $deviceStats['PC'] ?? 0 }} PC &bull; {{ $deviceStats['Laptop'] ?? 0 }} Laptop</p>
                </div>
                <div class="w-11 h-11 rounded-lg bg-blue-50 dark:bg-blue-950/60 border border-blue-100 dark:border-blue-800/60 text-blue-700 dark:text-blue-400 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-desktop"></i>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-700 flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                <span>Aman / Kritis</span>
                <span class="font-semibold tabular-nums">
                    <span class="text-emerald-700 dark:text-emerald-400">{{ $safeCount }}</span> /
                    <span class="text-rose-700 dark:text-rose-400">{{ $criticalCount }}</span>
                </span>
            </div>
        </a>

        <a href="{{ route('web_scans.index') }}" class="rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-5 shadow-xs hover:border-blue-400 transition-colors block">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Skor Keamanan Web OPD</span>
                    <h3 class="text-3xl font-extrabold {{ ($latestWebScan?->security_score ?? 0) >= 80 ? 'text-emerald-700 dark:text-emerald-400' : (($latestWebScan?->security_score ?? 0) >= 50 ? 'text-amber-700 dark:text-amber-400' : 'text-rose-700 dark:text-rose-400') }} mt-1 tabular-nums">
                        {{ $latestWebScan ? number_format($latestWebScan->security_score, 1) . '%' : 'N/A' }}
                    </h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">{{ $totalWebAlerts }} Alert OWASP ZAP</p>
                </div>
                <div class="w-11 h-11 rounded-lg bg-slate-100 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 text-slate-700 dark:text-slate-300 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-globe"></i>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-700 flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                <span>Header CSP &amp; RDP</span>
                <span class="font-semibold {{ ($latestWebScan?->has_rdp_open ?? false) ? 'text-rose-700 dark:text-rose-400' : 'text-emerald-700 dark:text-emerald-400' }}">
                    {{ ($latestWebScan?->has_rdp_open ?? false) ? 'RDP Terbuka!' : 'Port Aman' }}
                </span>
            </div>
        </a>

        <a href="{{ route('issues.index') }}" class="rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-5 shadow-xs hover:border-blue-400 transition-colors block">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Tugas Perbaikan Instansi</span>
                    <h3 class="text-3xl font-extrabold text-amber-700 dark:text-amber-400 mt-1 tabular-nums">{{ $issueNeedAction }}</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">{{ $issueStats['Selesai'] + $issueStats['Terverifikasi'] }} Sudah Ditangani</p>
                </div>
                <div class="w-11 h-11 rounded-lg bg-amber-50 dark:bg-amber-950/50 border border-amber-100 dark:border-amber-800/60 text-amber-700 dark:text-amber-400 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-list-check"></i>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-700 flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                <span>Melewati Batas Waktu</span>
                <span class="text-rose-700 dark:text-rose-400 font-semibold">{{ $issueOverdue }} Overdue</span>
            </div>
        </a>
    </div>

    <!-- OPD CHARTS: 11 INDICATORS FOR MY AGENCY + RISK BREAKDOWN -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="p-6 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xs lg:col-span-2">
            <div class="mb-4">
                <h4 class="text-base font-bold text-slate-900 dark:text-white">Capaian 11 Parameter Keamanan Instansi Anda</h4>
                <p class="text-xs text-slate-500 dark:text-slate-400">Indikator dengan batang merah/kuning menjadi prioritas pembinaan internal OPD</p>
            </div>
            <div class="h-72">
                <canvas id="opdIndicatorChart"></canvas>
            </div>
        </div>

        <div class="p-6 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xs flex flex-col justify-between">
            <div>
                <h4 class="text-base font-bold text-slate-900 dark:text-white">Proporsi Risiko Perangkat</h4>
                <p class="text-xs text-slate-500 dark:text-slate-400">Distribusi kategori keamanan endpoint di {{ $userDept->code ?? 'OPD' }}</p>
            </div>
            <div class="h-52 relative my-auto">
                <canvas id="opdRiskChart"></canvas>
            </div>
            <div class="grid grid-cols-2 gap-2 pt-3 border-t border-slate-100 dark:border-slate-700 text-xs">
                <div class="bg-emerald-50/60 dark:bg-emerald-950/30 rounded-lg p-2 text-center border border-emerald-200/70 dark:border-emerald-800/50">
                    <span class="text-emerald-700 dark:text-emerald-300 font-semibold block">Aman</span>
                    <span class="font-bold text-slate-900 dark:text-white tabular-nums">{{ $safeCount }}</span>
                </div>
                <div class="bg-rose-50/60 dark:bg-rose-950/30 rounded-lg p-2 text-center border border-rose-200/70 dark:border-rose-800/50">
                    <span class="text-rose-700 dark:text-rose-300 font-semibold block">Rentan / Kritis</span>
                    <span class="font-bold text-slate-900 dark:text-white tabular-nums">{{ $vulnerableCount + $criticalCount }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- OPD REMEDIATION TASKS + WEB SCAN DETAILS -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="p-6 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xs lg:col-span-2">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h4 class="text-base font-bold text-slate-900 dark:text-white">Daftar Tugas Perbaikan &amp; SLA Instansi</h4>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Klik tombol Lapor / Detail untuk mengirim bukti perbaikan ke tim TTIS Diskominfo</p>
                </div>
                <a href="{{ route('issues.index') }}" class="text-xs font-semibold text-blue-700 dark:text-blue-400 hover:underline">Lihat Semua &rarr;</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-slate-50 dark:bg-slate-900/60 text-slate-600 dark:text-slate-300 uppercase tracking-wider font-semibold border-b border-slate-200 dark:border-slate-700 text-[11px]">
                            <th class="py-3 px-3">Temuan &amp; Batas SLA</th>
                            <th class="py-3 px-3 text-center">Keparahan</th>
                            <th class="py-3 px-3 text-center">Status</th>
                            <th class="py-3 px-3 text-right">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700/70">
                        @forelse($priorityIssues as $iss)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/30 transition-colors">
                            <td class="py-3 px-3">
                                <div class="font-semibold text-slate-900 dark:text-white">{{ $iss->title }}</div>
                                <div class="text-[11px] font-mono-it text-slate-500 dark:text-slate-400">{{ $iss->issue_code }} &bull; {{ $iss->sla_text }}</div>
                            </td>
                            <td class="py-3 px-3 text-center">
                                <span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-{{ $iss->severity_color }}-50 text-{{ $iss->severity_color }}-700 dark:bg-{{ $iss->severity_color }}-950/60 dark:text-{{ $iss->severity_color }}-300">
                                    {{ $iss->severity }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-center">
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-{{ $iss->status_color }}-50 text-{{ $iss->status_color }}-700 dark:bg-{{ $iss->status_color }}-950/60 dark:text-{{ $iss->status_color }}-300">
                                    {{ $iss->status }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-right">
                                <a href="{{ route('issues.show', $iss) }}" class="text-white font-semibold px-2.5 py-1 rounded-md bg-blue-700 hover:bg-blue-800 text-[11px]">
                                    {{ in_array($iss->status, ['Baru', 'Diproses']) ? 'Lapor Perbaikan' : 'Detail' }}
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-6 text-slate-500 dark:text-slate-400">Tidak ada tugas perbaikan terbuka untuk instansi Anda.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="p-6 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h4 class="text-base font-bold text-slate-900 dark:text-white">Website &amp; Port Instansi</h4>
                    <a href="{{ route('web_scans.index') }}" class="text-xs font-semibold text-blue-700 dark:text-blue-400 hover:underline">Detail</a>
                </div>

                @forelse($webScansList->take(2) as $wScan)
                <a href="{{ route('web_scans.show', $wScan->id) }}" class="block p-4 rounded-xl border {{ $wScan->risk_level === 'Kritis' ? 'border-rose-200 bg-rose-50/40 dark:border-rose-800/60 dark:bg-rose-950/20' : 'border-slate-200 bg-slate-50 dark:border-slate-700 dark:bg-slate-900/50' }} hover:border-blue-400 transition-colors mb-3">
                    <div class="flex items-center justify-between mb-1.5">
                        <span class="text-xs font-bold text-slate-900 dark:text-white">Skor: {{ number_format($wScan->security_score, 1) }}%</span>
                        <span class="px-2 py-0.5 rounded text-[10px] font-semibold {{ $wScan->risk_level === 'Kritis' ? 'bg-rose-100 text-rose-800 dark:bg-rose-900/60 dark:text-rose-200' : 'bg-amber-100 text-amber-800 dark:bg-amber-900/60 dark:text-amber-200' }}">{{ $wScan->risk_level }}</span>
                    </div>
                    <div class="text-[11px] font-mono-it text-blue-700 dark:text-blue-400 truncate mb-2">{{ $wScan->web_url }}</div>
                    <div class="text-[11px] text-slate-600 dark:text-slate-300 space-y-1">
                        <div>High: <strong class="text-rose-700 dark:text-rose-400">{{ $wScan->high_alerts }}</strong> &bull; Medium: <strong class="text-amber-700 dark:text-amber-400">{{ $wScan->medium_alerts }}</strong></div>
                        <div>CSP Header: <strong>{{ $wScan->has_csp_header ? 'Terpasang' : 'Belum Ada' }}</strong></div>
                        <div>RDP 3389: <strong class="{{ $wScan->has_rdp_open ? 'text-rose-700 dark:text-rose-400' : 'text-emerald-700 dark:text-emerald-400' }}">{{ $wScan->has_rdp_open ? 'Terbuka Publik' : 'Tertutup' }}</strong></div>
                    </div>
                </a>
                @empty
                <p class="text-xs text-slate-500 dark:text-slate-400 text-center py-4">Belum ada hasil pemindaian web untuk instansi ini.</p>
                @endforelse
            </div>

            <div class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-700">
                <a href="{{ route('checklists.index') }}" class="w-full flex items-center justify-center gap-2 py-2.5 px-4 bg-slate-100 hover:bg-slate-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-800 dark:text-slate-100 rounded-lg text-xs font-semibold transition-colors">
                    <i class="fa-solid fa-laptop"></i>
                    <span>Lihat Semua Perangkat Pegawai ({{ $totalChecklists }})</span>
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

        function renderOpdCharts() {
            const indLabels = {!! json_encode(array_keys($indicators)) !!};
            const indData = {!! json_encode(array_values($indicators)) !!};

            DashHelpers.mountChart('opdIndicatorChart', (c) => ({
                type: 'bar',
                data: {
                    labels: indLabels,
                    datasets: [{
                        label: '% Terpenuhi',
                        data: indData,
                        backgroundColor: indData.map(v => v >= 75 ? 'rgba(5, 150, 105, 0.82)' : (v >= 50 ? 'rgba(217, 119, 6, 0.82)' : 'rgba(225, 29, 72, 0.85)')),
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

            DashHelpers.mountChart('opdRiskChart', (c) => ({
                type: 'doughnut',
                data: {
                    labels: ['Aman', 'Sedang', 'Rentan', 'Kritis'],
                    datasets: [{
                        data: [{{ $safeCount }}, {{ $mediumCount }}, {{ $vulnerableCount }}, {{ $criticalCount }}],
                        backgroundColor: ['#059669', '#0284c7', '#d97706', '#e11d48'],
                        borderColor: c.cardBg,
                        borderWidth: 3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '64%',
                    plugins: {
                        legend: { position: 'bottom', labels: { boxWidth: 11, color: c.textColor, font: { family: c.fontFamily, size: 11 } } }
                    }
                }
            }));
        }

        renderOpdCharts();
        window.addEventListener('themeChanged', renderOpdCharts);
    });
</script>
@endpush
