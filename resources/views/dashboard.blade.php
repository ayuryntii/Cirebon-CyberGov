@extends('layouts.app')

@section('title', 'Dashboard Patroli Siber TTIS - Diskominfo Kab. Cirebon')
@section('page_heading', 'Dashboard Patroli Siber TTIS')
@section('page_subheading', 'Rekapitulasi Kepatuhan Keamanan Informasi & Kerentanan Website OPD')

@section('content')
<div class="space-y-6">

    <!-- TOP SUMMARY HEADER -->
    <div class="rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-5 sm:p-6 shadow-xs">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5">
            <!-- Left: Title & Threat Status -->
            <div class="space-y-2">
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-blue-50 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300 border border-blue-200 dark:border-blue-800">
                        TTIS Diskominfo Kab. Cirebon
                    </span>

                    @if($webScansCritical > 0 || $rdpExposedCount > 0)
                    <span class="px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300 border border-rose-200 dark:border-rose-800 inline-flex items-center gap-1.5">
                        <i class="fa-solid fa-triangle-exclamation text-[10px]"></i>
                        <span>Status: Perlu Perhatian ({{ $webScansCritical }} Web Kritis)</span>
                    </span>
                    @else
                    <span class="px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800 inline-flex items-center gap-1.5">
                        <i class="fa-solid fa-circle-check text-[10px]"></i>
                        <span>Status: Terkendali</span>
                    </span>
                    @endif
                </div>

                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                    Pusat Monitoring Patroli Siber &amp; Keamanan Informasi
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 max-w-2xl leading-relaxed">
                    Pemantauan terpadu kepatuhan 11 parameter perangkat pegawai serta hasil audit celah keamanan web dinas (<em>OWASP ZAP &amp; Nmap</em>) pada seluruh OPD.
                </p>
            </div>

            <!-- Right: Clock & Quick Actions -->
            <div class="flex flex-wrap lg:flex-col items-start lg:items-end justify-between gap-3 shrink-0">
                <div class="flex items-center gap-2 px-3 py-1.5 rounded-lg bg-slate-50 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-700 text-xs text-slate-600 dark:text-slate-300 tabular-nums">
                    <i class="fa-regular fa-clock text-slate-400"></i>
                    <span id="dashClock" class="font-semibold">--:--:-- WIB</span>
                </div>

                <div class="flex items-center gap-2">
                    <a href="{{ route('checklists.create') }}"
                       class="px-3.5 py-2 rounded-lg text-xs font-semibold bg-blue-700 hover:bg-blue-800 text-white inline-flex items-center gap-2 transition-colors">
                        <i class="fa-solid fa-plus text-xs"></i>
                        <span>Input Audit Baru</span>
                    </a>
                    <a href="{{ route('reports.executive') }}" target="_blank"
                       class="px-3.5 py-2 rounded-lg text-xs font-semibold bg-white hover:bg-slate-50 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-200 border border-slate-300 dark:border-slate-600 inline-flex items-center gap-2 transition-colors">
                        <i class="fa-solid fa-print text-slate-500 dark:text-slate-300"></i>
                        <span>Cetak Laporan</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- EARLY WARNING NOTIFICATION BANNER -->
    @php
        $dashCritical = \App\Models\SecurityIssue::where('severity', 'Kritis')->whereIn('status', ['Baru', 'Diproses'])->count();
        $dashOverdue = \App\Models\SecurityIssue::overdue()->count();
        $dashNeedAction = \App\Models\SecurityIssue::needAction()->count();
    @endphp
    @if($dashCritical > 0 || $dashOverdue > 0 || $rdpExposedCount > 0)
    <div class="bg-rose-50/70 dark:bg-rose-950/30 p-4 sm:p-5 rounded-xl border border-rose-200 dark:border-rose-800/60 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-start gap-3.5">
            <div class="w-9 h-9 rounded-lg bg-rose-100 dark:bg-rose-900/50 text-rose-700 dark:text-rose-300 flex items-center justify-center text-base shrink-0 mt-0.5 border border-rose-200 dark:border-rose-800">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <div>
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="text-xs font-bold uppercase tracking-wide text-rose-800 dark:text-rose-300">
                        Peringatan Dini Keamanan
                    </span>
                    <span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-rose-100 dark:bg-rose-900/60 text-rose-800 dark:text-rose-200 border border-rose-200 dark:border-rose-800">
                        {{ $dashCritical }} Insiden Kritis &bull; {{ $rdpExposedCount }} Port RDP 3389 Terbuka
                    </span>
                </div>
                <p class="text-xs sm:text-sm font-semibold text-slate-900 dark:text-white mt-1">
                    Terdeteksi temuan kerentanan prioritas tinggi yang memerlukan tindak lanjut dari OPD terkait.
                </p>
                <p class="text-xs text-slate-600 dark:text-slate-400 mt-0.5">
                    Segera lakukan pembatasan port sensitif dan lengkapi konfigurasi security headers aplikasi dinas.
                </p>
            </div>
        </div>

        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('alerts.index') }}" class="px-3.5 py-2 rounded-lg text-xs font-semibold bg-rose-700 hover:bg-rose-800 text-white inline-flex items-center gap-1.5 transition-colors">
                <i class="fa-solid fa-bell"></i>
                <span>Tinjau Peringatan</span>
            </a>
            <a href="{{ route('risk_map.index') }}" class="px-3.5 py-2 rounded-lg text-xs font-semibold bg-white hover:bg-slate-50 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 border border-slate-300 dark:border-slate-600 inline-flex items-center gap-1.5 transition-colors">
                <i class="fa-solid fa-map-location-dot text-slate-500 dark:text-slate-300"></i>
                <span>Peta Risiko</span>
            </a>
        </div>
    </div>
    @endif

    <!-- 4 CORE KPI METRIC CARDS GRID -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">

        <!-- CARD 1: OPD SASARAN -->
        <div class="rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Dinas / OPD Sasaran</span>
                    <h3 class="text-3xl font-extrabold text-slate-900 dark:text-white mt-1 tracking-tight tabular-nums">{{ $totalDepartments }}</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Instansi Pemerintah Daerah</p>
                </div>
                <div class="w-11 h-11 rounded-lg bg-blue-50 dark:bg-blue-950/60 border border-blue-100 dark:border-blue-800/60 text-blue-700 dark:text-blue-400 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-landmark"></i>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-700 flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                <span>Cakupan Patroli</span>
                <span class="text-blue-700 dark:text-blue-400 font-semibold">Terdata</span>
            </div>
        </div>

        <!-- CARD 2: RESPONDEN & PERANGKAT -->
        <div class="rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Pegawai &amp; Perangkat</span>
                    <h3 class="text-3xl font-extrabold text-slate-900 dark:text-white mt-1 tracking-tight tabular-nums">{{ $totalChecklists }}</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                        {{ $deviceStats['PC'] ?? 0 }} PC &bull; {{ $deviceStats['Laptop'] ?? 0 }} Laptop
                    </p>
                </div>
                <div class="w-11 h-11 rounded-lg bg-slate-100 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 text-slate-700 dark:text-slate-300 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-desktop"></i>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-700 flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                <span>Responden Teruji</span>
                <span class="text-slate-700 dark:text-slate-200 font-semibold">Terverifikasi TTIS</span>
            </div>
        </div>

        <!-- CARD 3: RATA-RATA KEPATUHAN -->
        <div class="rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Rata-Rata Kepatuhan</span>
                    <h3 class="text-3xl font-extrabold {{ $avgCompliance >= 75 ? 'text-emerald-700 dark:text-emerald-400' : ($avgCompliance >= 50 ? 'text-amber-700 dark:text-amber-400' : 'text-rose-700 dark:text-rose-400') }} mt-1 tracking-tight tabular-nums">
                        {{ $avgCompliance }}%
                    </h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">11 Indikator Kepatuhan</p>
                </div>
                <div class="w-11 h-11 rounded-lg bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-100 dark:border-emerald-800/60 text-emerald-700 dark:text-emerald-400 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-700 flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                <span>Kondisi Umum</span>
                <span class="{{ $avgCompliance >= 75 ? 'text-emerald-700 dark:text-emerald-400' : 'text-amber-700 dark:text-amber-400' }} font-semibold">
                    {{ $avgCompliance >= 75 ? 'Memenuhi Standar' : 'Perlu Peningkatan' }}
                </span>
            </div>
        </div>

        <!-- CARD 4: STATUS RISIKO -->
        <div class="rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Status Risiko Perangkat</span>
                    <div class="flex items-center gap-1.5 mt-1 font-extrabold tabular-nums">
                        <span class="text-2xl text-emerald-700 dark:text-emerald-400" title="Aman">{{ $safeCount }}</span>
                        <span class="text-slate-300 dark:text-slate-600 text-sm">/</span>
                        <span class="text-2xl text-amber-700 dark:text-amber-400" title="Rentan">{{ $vulnerableCount }}</span>
                        <span class="text-slate-300 dark:text-slate-600 text-sm">/</span>
                        <span class="text-2xl text-rose-700 dark:text-rose-400" title="Kritis">{{ $criticalCount }}</span>
                    </div>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                        <span class="text-emerald-700 dark:text-emerald-400 font-semibold">Aman</span> &bull;
                        <span class="text-amber-700 dark:text-amber-400 font-semibold">Rentan</span> &bull;
                        <span class="text-rose-700 dark:text-rose-400 font-semibold">Kritis</span>
                    </p>
                </div>
                <div class="w-11 h-11 rounded-lg bg-rose-50 dark:bg-rose-950/50 border border-rose-100 dark:border-rose-800/60 text-rose-700 dark:text-rose-400 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-700 flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                <span>Perangkat Kritis</span>
                <span class="text-rose-700 dark:text-rose-400 font-semibold">{{ $criticalCount }} Unit Butuh Tindak Lanjut</span>
            </div>
        </div>

    </div>

    <!-- STANDAR EVALUASI KERENTANAN -->
    <div class="rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-5 sm:p-6 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-slate-100 dark:border-slate-700 gap-3">
            <div>
                <span class="text-[11px] font-semibold uppercase tracking-wider text-blue-700 dark:text-blue-400">Standar Penilaian Otomatis</span>
                <h3 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white mt-0.5">
                    Klasifikasi Penilaian Kerentanan &amp; Rekomendasi Wajib
                </h3>
            </div>
            <span class="px-3 py-1 rounded-lg text-xs font-semibold bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-200 self-start sm:self-auto">
                Ambang Batas Kritis: &lt; 50%
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-5">

            <!-- RULE 1: KRITIS / DARURAT -->
            <div class="p-4 rounded-xl bg-rose-50/50 dark:bg-rose-950/20 border border-rose-200/80 dark:border-rose-800/60 flex flex-col justify-between">
                <div class="space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <span class="px-2 py-0.5 rounded text-[11px] font-mono-it font-semibold bg-rose-100 dark:bg-rose-900/50 text-rose-800 dark:text-rose-300">
                            SKOR &lt; 50%
                        </span>
                        <span class="text-xs font-bold text-rose-700 dark:text-rose-400">Kritis / Darurat</span>
                    </div>
                    <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                        <strong class="text-slate-900 dark:text-white block mb-1">Rekomendasi Wajib:</strong>
                        Tutup port RDP 3389 dari akses publik, pasang header Content Security Policy (CSP), aktifkan anti-clickjacking, dan amankan cookie sesi.
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-rose-200/60 dark:border-rose-800/40 text-xs text-rose-700 dark:text-rose-400 flex items-center justify-between">
                    <span>Deteksi Saat Ini</span>
                    <span class="font-bold">{{ $webScansCritical }} Website</span>
                </div>
            </div>

            <!-- RULE 2: SEDANG / WASPADA -->
            <div class="p-4 rounded-xl bg-amber-50/50 dark:bg-amber-950/20 border border-amber-200/80 dark:border-amber-800/60 flex flex-col justify-between">
                <div class="space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <span class="px-2 py-0.5 rounded text-[11px] font-mono-it font-semibold bg-amber-100 dark:bg-amber-900/50 text-amber-800 dark:text-amber-300">
                            50% &le; SKOR &lt; 80%
                        </span>
                        <span class="text-xs font-bold text-amber-700 dark:text-amber-400">Sedang / Waspada</span>
                    </div>
                    <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                        <strong class="text-slate-900 dark:text-white block mb-1">Rekomendasi Wajib:</strong>
                        Lengkapi security header sekunder (HSTS, X-Content-Type-Options: nosniff), bersihkan komentar debug, dan validasi sertifikat SSL berkala.
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-amber-200/60 dark:border-amber-800/40 text-xs text-amber-700 dark:text-amber-400 flex items-center justify-between">
                    <span>Kategori</span>
                    <span class="font-bold">Perlu Peningkatan</span>
                </div>
            </div>

            <!-- RULE 3: AMAN / BAIK -->
            <div class="p-4 rounded-xl bg-emerald-50/50 dark:bg-emerald-950/20 border border-emerald-200/80 dark:border-emerald-800/60 flex flex-col justify-between">
                <div class="space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <span class="px-2 py-0.5 rounded text-[11px] font-mono-it font-semibold bg-emerald-100 dark:bg-emerald-900/50 text-emerald-800 dark:text-emerald-300">
                            SKOR &ge; 80%
                        </span>
                        <span class="text-xs font-bold text-emerald-700 dark:text-emerald-400">Aman / Memenuhi</span>
                    </div>
                    <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                        <strong class="text-slate-900 dark:text-white block mb-1">Rekomendasi Wajib:</strong>
                        Pertahankan konfigurasi hardening keamanan web dan jadwalkan pemindaian berkala setiap bulan untuk mendeteksi celah baru.
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-emerald-200/60 dark:border-emerald-800/40 text-xs text-emerald-700 dark:text-emerald-400 flex items-center justify-between">
                    <span>Kategori</span>
                    <span class="font-bold">Standar Terpenuhi</span>
                </div>
            </div>

        </div>
    </div>

    <!-- OWASP ZAP & NMAP WEB VULNERABILITY SECTION -->
    <div class="rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-5 sm:p-6 shadow-xs">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-5 border-b border-slate-100 dark:border-slate-700">
            <div>
                <div class="flex items-center gap-2 mb-1.5 flex-wrap">
                    <span class="px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-slate-100 text-slate-700 dark:bg-slate-700 dark:text-slate-200">
                        OWASP ZAP 2.17.0 &amp; Nmap
                    </span>
                    @if($webScansCritical > 0)
                    <span class="px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300 border border-rose-200 dark:border-rose-800">
                        {{ $webScansCritical }} Web Status Kritis
                    </span>
                    @endif
                </div>

                <h3 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white">
                    Evaluasi Kerentanan &amp; Port Terbuka Website OPD
                </h3>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                    Rekapitulasi inspeksi teknis website dinas mencakup celah aplikasi web (<em>OWASP ZAP</em>) dan port server publik (<em>Nmap</em>).
                </p>
            </div>

            <div class="flex items-center gap-2.5 shrink-0">
                <a href="{{ route('web_scans.create') }}"
                   class="px-3.5 py-2 rounded-lg text-xs font-semibold bg-white hover:bg-slate-50 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-200 border border-slate-300 dark:border-slate-600 inline-flex items-center gap-1.5 transition-colors">
                    <i class="fa-solid fa-plus text-slate-500 dark:text-slate-300"></i>
                    <span>Input Hasil Scan</span>
                </a>
                <a href="{{ route('web_scans.index') }}"
                   class="px-4 py-2 rounded-lg text-xs font-semibold bg-blue-700 hover:bg-blue-800 text-white inline-flex items-center gap-2 transition-colors">
                    <span>Portal Kerentanan</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>
        </div>

        <!-- 4 ZAP ALERT METRICS CARDS -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 my-5">
            <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700">
                <div class="text-xs font-medium text-slate-500 dark:text-slate-400">Total Alert Terdeteksi</div>
                <div class="text-2xl font-extrabold text-slate-900 dark:text-white mt-1 tabular-nums">{{ $totalWebAlerts }}</div>
                <div class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">Dari {{ $totalWebScans }} Web Dinas Diuji</div>
            </div>

            <div class="p-4 rounded-xl bg-rose-50/50 dark:bg-rose-950/20 border border-rose-200/80 dark:border-rose-800/60">
                <div class="text-xs font-medium text-rose-700 dark:text-rose-300">Kategori Kritis (High)</div>
                <div class="text-2xl font-extrabold text-rose-700 dark:text-rose-400 mt-1 tabular-nums">{{ $webScansCritical }} OPD</div>
                <div class="text-[11px] text-rose-600/80 dark:text-rose-300/80 mt-0.5">Perlu Tindakan Mendesak</div>
            </div>

            <div class="p-4 rounded-xl bg-amber-50/50 dark:bg-amber-950/20 border border-amber-200/80 dark:border-amber-800/60">
                <div class="text-xs font-medium text-amber-700 dark:text-amber-300">Port 3389 RDP Terbuka</div>
                <div class="text-2xl font-extrabold text-amber-700 dark:text-amber-400 mt-1 tabular-nums">{{ $rdpExposedCount }} Server</div>
                <div class="text-[11px] text-amber-600/80 dark:text-amber-300/80 mt-0.5">Wajib Firewall / VPN</div>
            </div>

            <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700">
                <div class="text-xs font-medium text-slate-500 dark:text-slate-400">Tanpa Header CSP</div>
                <div class="text-2xl font-extrabold text-slate-900 dark:text-white mt-1 tabular-nums">
                    {{ $webScansList->where('has_csp_header', false)->count() }} Web
                </div>
                <div class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">Rentan Serangan XSS</div>
            </div>
        </div>

        <!-- Sample List of Inspected Websites -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3">
            @foreach($webScansList->take(4) as $wScan)
                <a href="{{ route('web_scans.show', $wScan->id) }}" class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-900/50 border {{ $wScan->risk_level === 'Kritis' ? 'border-rose-200 dark:border-rose-800/60' : 'border-slate-200 dark:border-slate-700' }} hover:border-blue-400 dark:hover:border-blue-500 transition-colors block">
                    <div class="flex items-center justify-between text-xs mb-1.5">
                        <span class="font-bold text-slate-900 dark:text-white truncate max-w-[140px]" title="{{ $wScan->department ? $wScan->department->name : 'N/A' }}">
                            {{ $wScan->department ? $wScan->department->code : 'OPD' }}
                        </span>
                        <span class="px-2 py-0.5 rounded text-[10px] font-semibold {{ $wScan->risk_level === 'Kritis' ? 'bg-rose-100 text-rose-800 dark:bg-rose-900/60 dark:text-rose-200' : ($wScan->risk_level === 'Sedang' ? 'bg-amber-100 text-amber-800 dark:bg-amber-900/60 dark:text-amber-200' : 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/60 dark:text-emerald-200') }}">
                            {{ $wScan->risk_level }}
                        </span>
                    </div>
                    <div class="text-[11px] font-mono-it text-blue-700 dark:text-blue-400 truncate mb-2">
                        {{ $wScan->web_url }}
                    </div>
                    <div class="flex items-center justify-between text-[11px] text-slate-500 dark:text-slate-400 pt-2 border-t border-slate-200/70 dark:border-slate-700">
                        <span class="flex items-center gap-2 font-medium tabular-nums">
                            <span title="High Alert" class="text-rose-700 dark:text-rose-400 font-semibold">H:{{ $wScan->high_alerts }}</span>
                            <span title="Medium Alert" class="text-amber-700 dark:text-amber-400 font-semibold">M:{{ $wScan->medium_alerts }}</span>
                            <span title="Low Alert" class="text-slate-600 dark:text-slate-300 font-semibold">L:{{ $wScan->low_alerts }}</span>
                        </span>
                        @if($wScan->has_rdp_open)
                            <span class="text-rose-700 dark:text-rose-400 font-semibold inline-flex items-center gap-1">
                                <i class="fa-solid fa-lock-open text-[9px]"></i> RDP 3389
                            </span>
                        @else
                            <span class="text-emerald-700 dark:text-emerald-400 font-medium inline-flex items-center gap-1">
                                <i class="fa-solid fa-lock text-[9px]"></i> Aman
                            </span>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
    </div>

    <!-- CHARTS ROW 1: KEPATUHAN PER OPD & SISTEM OPERASI -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Skor Kepatuhan per OPD -->
        <div class="p-6 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xs lg:col-span-2">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h4 class="text-base font-bold text-slate-900 dark:text-white">
                        Tingkat Kepatuhan per Dinas / OPD
                    </h4>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Skor rata-rata pemenuhan 11 indikator keamanan siber</p>
                </div>
                <a href="{{ route('departments.index') }}" class="text-xs font-semibold text-blue-700 dark:text-blue-400 hover:underline flex items-center gap-1">
                    <span>Lihat Semua OPD</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>
            <div class="h-72">
                <canvas id="deptComplianceChart"></canvas>
            </div>
        </div>

        <!-- Distribusi Sistem Operasi & Perangkat -->
        <div class="p-6 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xs flex flex-col justify-between">
            <div>
                <h4 class="text-base font-bold text-slate-900 dark:text-white">
                    Distribusi Sistem Operasi
                </h4>
                <p class="text-xs text-slate-500 dark:text-slate-400">Sebaran OS pada perangkat pegawai dinas</p>
            </div>
            <div class="h-56 relative my-auto">
                <canvas id="osPieChart"></canvas>
            </div>
            <div class="grid grid-cols-3 gap-2 text-center pt-3 border-t border-slate-100 dark:border-slate-700 text-xs">
                @foreach($osStats as $os => $cnt)
                    <div class="bg-slate-50 dark:bg-slate-900/50 rounded-lg p-2 border border-slate-200/80 dark:border-slate-700">
                        <span class="font-semibold text-slate-600 dark:text-slate-300 block truncate">{{ $os ?: 'Lainnya' }}</span>
                        <div class="text-slate-900 dark:text-white font-bold text-sm mt-0.5 tabular-nums">{{ $cnt }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- CHARTS ROW 2: 11 SECURITY INDICATORS PERFORMANCE -->
    <div class="p-6 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
            <div>
                <h4 class="text-base font-bold text-slate-900 dark:text-white">
                    Evaluasi 11 Parameter Kepatuhan Siber TTIS
                </h4>
                <p class="text-xs text-slate-500 dark:text-slate-400">Tingkat pemenuhan standar keamanan perangkat dan lingkungan kerja pegawai</p>
            </div>
            <span class="inline-flex items-center gap-1.5 bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs font-semibold px-3 py-1 rounded-lg self-start sm:self-auto">
                <i class="fa-solid fa-circle-check text-emerald-600 dark:text-emerald-400"></i>
                Standar TTIS Diskominfo Kab. Cirebon
            </span>
        </div>
        <div class="h-64">
            <canvas id="indicatorBarChart"></canvas>
        </div>
    </div>

    <!-- DATA TABLES ROW: RECENT AUDITS & PATROL SCHEDULES -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Audits Table -->
        <div class="p-6 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xs lg:col-span-2">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h4 class="text-base font-bold text-slate-900 dark:text-white">
                        Hasil Audit Lapangan Terkini
                    </h4>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Pemeriksaan perangkat terbaru di OPD</p>
                </div>
                <a href="{{ route('checklists.index') }}" class="text-xs font-semibold text-blue-700 dark:text-blue-400 hover:underline flex items-center gap-1">
                    <span>Lihat Semua Responden</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-slate-50 dark:bg-slate-900/60 text-slate-600 dark:text-slate-300 uppercase tracking-wider font-semibold border-b border-slate-200 dark:border-slate-700 text-[11px]">
                            <th class="py-3 px-3">Pegawai &amp; OPD</th>
                            <th class="py-3 px-3">Bidang</th>
                            <th class="py-3 px-3">Perangkat / OS</th>
                            <th class="py-3 px-3 text-center">Kepatuhan</th>
                            <th class="py-3 px-3 text-center">Status</th>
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
                                <td class="py-3 px-3 text-slate-600 dark:text-slate-300">
                                    {{ $chk->field_unit ?: '-' }}
                                </td>
                                <td class="py-3 px-3 text-slate-700 dark:text-slate-300">
                                    <span class="inline-flex items-center gap-1.5 font-medium text-slate-800 dark:text-slate-200">
                                        <i class="fa-solid {{ $chk->device_type === 'Laptop' ? 'fa-laptop' : 'fa-desktop' }} text-slate-400"></i>
                                        {{ $chk->device_type }}
                                    </span>
                                    <div class="text-[11px] text-slate-500 dark:text-slate-400">{{ $chk->os_name }} ({{ $chk->device_ownership }})</div>
                                </td>
                                <td class="py-3 px-3 text-center font-bold text-sm tabular-nums">
                                    <span class="{{ $chk->compliance_score >= 80 ? 'text-emerald-700 dark:text-emerald-400' : ($chk->compliance_score >= 60 ? 'text-amber-700 dark:text-amber-400' : 'text-rose-700 dark:text-rose-400') }}">
                                        {{ $chk->compliance_score }}%
                                    </span>
                                </td>
                                <td class="py-3 px-3 text-center">
                                    @php
                                        $badgeColor = match($chk->risk_level) {
                                            'Aman' => 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/60 dark:text-emerald-300 dark:border-emerald-800',
                                            'Sedang' => 'bg-blue-50 text-blue-700 border-blue-200 dark:bg-blue-950/60 dark:text-blue-300 dark:border-blue-800',
                                            'Rentan' => 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-950/60 dark:text-amber-300 dark:border-amber-800',
                                            'Kritis' => 'bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-950/60 dark:text-rose-300 dark:border-rose-800',
                                            default => 'bg-slate-100 text-slate-700 border-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:border-slate-600'
                                        };
                                    @endphp
                                    <span class="inline-block px-2.5 py-0.5 text-[11px] font-semibold rounded-full border {{ $badgeColor }}">
                                        {{ $chk->risk_level }}
                                    </span>
                                </td>
                                <td class="py-3 px-3 text-right">
                                    <a href="{{ route('checklists.show', $chk) }}" class="text-blue-700 dark:text-blue-400 hover:underline font-semibold px-2.5 py-1 rounded-md bg-slate-100 dark:bg-slate-700 text-[11px]">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-6 text-slate-500 dark:text-slate-400">Belum ada data audit yang tersimpan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Patrol Schedules & Team Widget -->
        <div class="p-6 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h4 class="text-base font-bold text-slate-900 dark:text-white">
                        Jadwal Patroli TTIS
                    </h4>
                    <a href="{{ route('schedules.index') }}" class="text-xs font-semibold text-blue-700 dark:text-blue-400 hover:underline">
                        Kelola
                    </a>
                </div>

                <div class="space-y-3">
                    @forelse($schedules as $sched)
                        <div class="p-3.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[11px] font-semibold text-blue-700 dark:text-blue-300 bg-blue-50 dark:bg-blue-950/60 px-2 py-0.5 rounded border border-blue-200 dark:border-blue-800">
                                    {{ $sched->date_label }} ({{ $sched->day_name }})
                                </span>
                                <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full {{ $sched->status === 'Selesai' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-950/60 dark:text-emerald-300 dark:border-emerald-800' : 'bg-amber-50 text-amber-700 border border-amber-200 dark:bg-amber-950/60 dark:text-amber-300 dark:border-amber-800' }}">
                                    {{ $sched->status }}
                                </span>
                            </div>
                            <div class="mt-2 font-bold text-slate-900 dark:text-white text-sm">
                                {{ $sched->department->name ?? '-' }}
                            </div>
                            <div class="mt-1 flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                                <span><i class="fa-solid fa-users text-slate-400 mr-1"></i> {{ $sched->team->name ?? 'Tim TTIS' }}</span>
                                <span class="tabular-nums">{{ $sched->department->checklists_count ?? $sched->department->checklists()->count() }} responden</span>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500 dark:text-slate-400 text-center py-4">Belum ada jadwal patroli.</p>
                    @endforelse
                </div>
            </div>

            <!-- Quick Action Button -->
            <div class="mt-6 pt-4 border-t border-slate-100 dark:border-slate-700">
                <a href="{{ route('departments.create') }}" class="w-full flex items-center justify-center gap-2 py-2.5 px-4 bg-blue-700 hover:bg-blue-800 text-white rounded-lg text-xs font-semibold transition-colors">
                    <i class="fa-solid fa-plus"></i>
                    <span>Tambah Dinas Sasaran</span>
                </a>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Live Clock
        function updateDashTime() {
            const now = new Date();
            const timeStr = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false }) + ' WIB';
            const el = document.getElementById('dashClock');
            if (el) el.textContent = timeStr;
        }
        setInterval(updateDashTime, 1000);
        updateDashTime();

        let chartDept, chartOs, chartInd;

        function getChartColors() {
            const isDark = document.documentElement.classList.contains('dark');
            return {
                gridColor: isDark ? 'rgba(51, 65, 85, 0.5)' : 'rgba(226, 232, 240, 0.8)',
                textColor: isDark ? '#94a3b8' : '#475569',
                cardBg: isDark ? '#1e293b' : '#ffffff',
                fontFamily: 'Plus Jakarta Sans, sans-serif'
            };
        }

        function initCharts() {
            const colors = getChartColors();

            // 1. Department Compliance Bar Chart
            const deptNames = {!! json_encode($departments->pluck('code')) !!};
            const deptScores = {!! json_encode($departments->pluck('avg_score')) !!};

            if (chartDept) chartDept.destroy();
            const ctxDept = document.getElementById('deptComplianceChart').getContext('2d');
            chartDept = new Chart(ctxDept, {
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
                        y: {
                            beginAtZero: true,
                            max: 100,
                            ticks: {
                                color: colors.textColor,
                                font: { family: colors.fontFamily, size: 11 },
                                callback: function(value) { return value + '%'; }
                            },
                            grid: { color: colors.gridColor }
                        },
                        x: {
                            ticks: {
                                color: colors.textColor,
                                font: { family: colors.fontFamily, size: 11, weight: '600' }
                            },
                            grid: { display: false }
                        }
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function(context) { return ' Skor Kepatuhan: ' + context.parsed.y + '%'; }
                            }
                        }
                    }
                }
            });

            // 2. OS Doughnut Chart
            const osLabels = {!! json_encode(array_keys($osStats)) !!};
            const osData = {!! json_encode(array_values($osStats)) !!};

            if (chartOs) chartOs.destroy();
            const ctxOs = document.getElementById('osPieChart').getContext('2d');
            chartOs = new Chart(ctxOs, {
                type: 'doughnut',
                data: {
                    labels: osLabels,
                    datasets: [{
                        data: osData,
                        backgroundColor: [
                            '#1d4ed8',
                            '#64748b',
                            '#059669',
                            '#d97706'
                        ],
                        borderColor: colors.cardBg,
                        borderWidth: 3,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                boxWidth: 12,
                                color: colors.textColor,
                                font: { family: colors.fontFamily, size: 11 }
                            }
                        }
                    },
                    cutout: '66%'
                }
            });

            // 3. Indicator Performance Horizontal Bar Chart
            const indLabels = {!! json_encode(array_keys($indicators)) !!};
            const indData = {!! json_encode(array_values($indicators)) !!};

            if (chartInd) chartInd.destroy();
            const ctxInd = document.getElementById('indicatorBarChart').getContext('2d');
            chartInd = new Chart(ctxInd, {
                type: 'bar',
                data: {
                    labels: indLabels,
                    datasets: [{
                        label: '% Terpenuhi (Ya)',
                        data: indData,
                        backgroundColor: indData.map(val => val >= 75 ? 'rgba(5, 150, 105, 0.82)' : (val >= 50 ? 'rgba(217, 119, 6, 0.82)' : 'rgba(225, 29, 72, 0.82)')),
                        borderColor: indData.map(val => val >= 75 ? '#059669' : (val >= 50 ? '#d97706' : '#e11d48')),
                        borderWidth: 1,
                        borderRadius: 5
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            beginAtZero: true,
                            max: 100,
                            ticks: {
                                color: colors.textColor,
                                font: { family: colors.fontFamily, size: 11 },
                                callback: function(value) { return value + '%'; }
                            },
                            grid: { color: colors.gridColor }
                        },
                        y: {
                            grid: { display: false },
                            ticks: {
                                color: colors.textColor,
                                font: { family: colors.fontFamily, size: 11, weight: '500' }
                            }
                        }
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function(context) { return ' Terpenuhi: ' + context.parsed.x + '%'; }
                            }
                        }
                    }
                }
            });
        }

        initCharts();
        window.addEventListener('themeChanged', initCharts);
    });
</script>
@endpush
