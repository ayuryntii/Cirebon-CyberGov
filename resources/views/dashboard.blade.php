@extends('layouts.app')

@section('title', 'Dashboard Patroli Cyber TTIS - Security Operation Center')
@section('page_heading', 'Dashboard Patroli Cyber TTIS')
@section('page_subheading', 'Security Operations Center (SOC) & Rekapitulasi Kepatuhan Keamanan Informasi OPD')

@section('content')
<div class="space-y-6">

    <!-- TOP CYBER COMMAND & SOC STATUS HEADER -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#0c1427] via-[#0a1020] to-[#080d1a] border border-cyan-500/30 p-5 sm:p-6 shadow-2xl">
        <!-- Glowing Ambient Lights -->
        <div class="absolute -right-16 -top-16 w-64 h-64 bg-cyan-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -left-16 -bottom-16 w-64 h-64 bg-blue-600/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute inset-x-0 top-0 h-[1px] bg-gradient-to-r from-transparent via-cyan-400/60 to-transparent"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
            <!-- Left: SOC Identity & Threat Condition -->
            <div class="flex items-start gap-4">
                <div class="relative">
                    <div class="w-13 h-13 rounded-2xl bg-gradient-to-br from-cyan-500/20 to-blue-600/30 border border-cyan-400/40 text-cyan-300 flex items-center justify-center text-2xl shadow-lg shadow-cyan-500/20 shrink-0">
                        <i class="fa-solid fa-shield-halved animate-pulse"></i>
                    </div>
                    <span class="absolute -top-1 -right-1 flex h-3 w-3">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-cyan-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-cyan-500"></span>
                    </span>
                </div>
                <div>
                    <div class="flex items-center gap-2.5 flex-wrap">
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-mono-it font-extrabold bg-cyan-950/90 text-cyan-400 border border-cyan-800/80 uppercase tracking-widest flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-cyan-400 animate-ping"></span>
                            <span>SOC KABUPATEN CIREBON ACTIVE</span>
                        </span>
                        
                        @if($webScansCritical > 0 || $rdpExposedCount > 0)
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-mono-it font-extrabold bg-rose-950/80 text-rose-400 border border-rose-800/80 uppercase tracking-widest flex items-center gap-1.5">
                            <i class="fa-solid fa-triangle-exclamation text-[10px]"></i>
                            <span>THREAT LEVEL: ELEVATED ({{ $webScansCritical }} WEB KRITIS)</span>
                        </span>
                        @else
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-mono-it font-extrabold bg-emerald-950/80 text-emerald-400 border border-emerald-800/80 uppercase tracking-widest flex items-center gap-1.5">
                            <i class="fa-solid fa-circle-check text-[10px]"></i>
                            <span>THREAT LEVEL: NORMAL</span>
                        </span>
                        @endif
                    </div>

                    <h2 class="text-xl sm:text-2xl font-black text-white mt-1.5 tracking-tight flex items-center gap-2">
                        <span>Pusat Kendali Patroli Cyber &amp; Keamanan Informasi</span>
                    </h2>
                    <p class="text-xs text-slate-400 mt-1 max-w-2xl leading-relaxed">
                        Pemantauan terpadu kepatuhan 11 parameter perangkat pegawai dan hasil audit celah keamanan web dinas (*OWASP ZAP &amp; Nmap*) pada seluruh Organisasi Perangkat Daerah.
                    </p>
                </div>
            </div>

            <!-- Right: Live Clock & Quick Action Hub -->
            <div class="flex flex-wrap lg:flex-col items-start lg:items-end justify-between gap-3 shrink-0">
                <div class="flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-slate-900/90 border border-slate-800 text-xs font-mono-it text-slate-300 shadow-inner">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span class="text-slate-400">SOC TIME:</span>
                    <span id="dashClock" class="text-cyan-400 font-bold">--:--:-- WIB</span>
                </div>

                <div class="flex items-center gap-2">
                    <a href="{{ route('checklists.create') }}" 
                       class="px-3.5 py-2 rounded-xl text-xs font-bold font-mono-it bg-gradient-to-r from-blue-600 to-cyan-500 hover:from-blue-500 hover:to-cyan-400 text-white shadow-lg shadow-cyan-500/25 flex items-center gap-2 transition-all hover:scale-[1.02] active:scale-[0.98]">
                        <i class="fa-solid fa-plus-circle text-xs"></i>
                        <span>Input Audit Baru</span>
                    </a>
                    <a href="{{ route('reports.executive') }}" target="_blank"
                       class="px-3.5 py-2 rounded-xl text-xs font-bold font-mono-it bg-slate-800/90 hover:bg-slate-700 text-slate-200 border border-slate-700/80 flex items-center gap-2 transition-all hover:scale-[1.02]">
                        <i class="fa-solid fa-file-signature text-cyan-400"></i>
                        <span>Cetak Laporan</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- EARLY WARNING SYSTEM NOTIFICATION BANNER -->
    @php
        $dashCritical = \App\Models\SecurityIssue::where('severity', 'Kritis')->whereIn('status', ['Baru', 'Diproses'])->count();
        $dashOverdue = \App\Models\SecurityIssue::overdue()->count();
        $dashNeedAction = \App\Models\SecurityIssue::needAction()->count();
    @endphp
    @if($dashCritical > 0 || $dashOverdue > 0 || $rdpExposedCount > 0)
    <div class="bg-gradient-to-r from-rose-950/30 via-slate-900/80 to-amber-950/20 p-4 sm:p-5 rounded-2xl border border-rose-900/60 shadow-lg flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-start gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-rose-950/80 text-rose-400 flex items-center justify-center text-lg shrink-0 mt-0.5 border border-rose-800 shadow-inner">
                <i class="fa-solid fa-triangle-exclamation animate-bounce"></i>
            </div>
            <div>
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="text-[11px] font-mono-it font-bold uppercase tracking-wider text-rose-400">
                        EARLY WARNING ALERT &bull; TTIS CYBER SECURITY
                    </span>
                    <span class="px-2 py-0.5 rounded text-[10px] font-mono-it font-extrabold bg-rose-900/60 text-rose-300 border border-rose-700">
                        {{ $dashCritical }} Insiden Kritis &bull; {{ $rdpExposedCount }} Port RDP 3389 Terbuka
                    </span>
                </div>
                <h4 class="text-xs sm:text-sm font-bold text-white mt-1">
                    Terdeteksi temuan kerentanan prioritas tinggi yang memerlukan tindakan remediasi cepat dari OPD terkait.
                </h4>
                <p class="text-[11px] text-slate-400 mt-0.5">
                    Segera lakukan isolasi port sensitif dan lengkapi security headers aplikasi dinas.
                </p>
            </div>
        </div>

        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('alerts.index') }}" class="px-3.5 py-2 rounded-xl text-xs font-bold font-mono-it bg-rose-600 hover:bg-rose-500 text-white shadow-md shadow-rose-600/30 flex items-center gap-1.5 transition-all">
                <i class="fa-solid fa-bell"></i>
                <span>Tinjau Peringatan</span>
            </a>
            <a href="{{ route('risk_map.index') }}" class="px-3.5 py-2 rounded-xl text-xs font-bold font-mono-it bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 flex items-center gap-1.5 transition-all">
                <i class="fa-solid fa-map-location-dot text-cyan-400"></i>
                <span>Peta Risiko</span>
            </a>
        </div>
    </div>
    @endif

    <!-- 4 CORE KPI METRIC CARDS GRID -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
        
        <!-- CARD 1: OPD SASARAN -->
        <div class="relative overflow-hidden rounded-2xl bg-[#0c1220] border border-slate-800 hover:border-blue-500/50 p-5 shadow-lg transition-all duration-300 hover:-translate-y-1 group">
            <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-blue-500 to-cyan-500 opacity-80"></div>
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-mono-it font-bold uppercase tracking-wider text-slate-400">Dinas / OPD Sasaran</span>
                    <h3 class="text-3xl font-black font-mono-it text-white mt-1.5 tracking-tight">{{ $totalDepartments }}</h3>
                    <p class="text-xs text-blue-400 font-semibold mt-1 flex items-center gap-1.5">
                        <i class="fa-solid fa-building-shield text-[11px]"></i>
                        <span>31 Instansi Kabupaten</span>
                    </p>
                </div>
                <div class="w-13 h-13 rounded-2xl bg-blue-600/10 border border-blue-500/30 text-blue-400 flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-landmark-flag"></i>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-800/80 flex items-center justify-between text-[11px] text-slate-400 font-mono-it">
                <span>Cakupan Patroli</span>
                <span class="text-blue-400 font-bold">100% Terdata</span>
            </div>
        </div>

        <!-- CARD 2: RESPONDEN & PERANGKAT -->
        <div class="relative overflow-hidden rounded-2xl bg-[#0c1220] border border-slate-800 hover:border-cyan-500/50 p-5 shadow-lg transition-all duration-300 hover:-translate-y-1 group">
            <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-cyan-500 to-teal-500 opacity-80"></div>
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-mono-it font-bold uppercase tracking-wider text-slate-400">Pegawai &amp; Perangkat</span>
                    <h3 class="text-3xl font-black font-mono-it text-cyan-400 mt-1.5 tracking-tight">{{ $totalChecklists }}</h3>
                    <p class="text-xs text-slate-400 font-semibold mt-1 flex items-center gap-1.5 font-mono-it">
                        <i class="fa-solid fa-desktop text-cyan-400 text-[11px]"></i>
                        <span>{{ $deviceStats['PC'] ?? 0 }} PC &bull; {{ $deviceStats['Laptop'] ?? 0 }} Laptop</span>
                    </p>
                </div>
                <div class="w-13 h-13 rounded-2xl bg-cyan-600/10 border border-cyan-500/30 text-cyan-400 flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-users-viewfinder"></i>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-800/80 flex items-center justify-between text-[11px] text-slate-400 font-mono-it">
                <span>Responden Teruji</span>
                <span class="text-cyan-400 font-bold">Terverifikasi TTIS</span>
            </div>
        </div>

        <!-- CARD 3: RATA-RATA KEPATUHAN -->
        <div class="relative overflow-hidden rounded-2xl bg-[#0c1220] border border-slate-800 hover:border-emerald-500/50 p-5 shadow-lg transition-all duration-300 hover:-translate-y-1 group">
            <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-emerald-500 to-cyan-500 opacity-80"></div>
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-mono-it font-bold uppercase tracking-wider text-slate-400">Rata-Rata Kepatuhan</span>
                    <h3 class="text-3xl font-black font-mono-it {{ $avgCompliance >= 75 ? 'text-emerald-400' : ($avgCompliance >= 50 ? 'text-amber-400' : 'text-rose-400') }} mt-1.5 tracking-tight">
                        {{ $avgCompliance }}%
                    </h3>
                    <p class="text-xs text-slate-400 font-semibold mt-1 flex items-center gap-1.5">
                        <i class="fa-solid fa-chart-pie text-emerald-400 text-[11px]"></i>
                        <span>11 Indikator Kepatuhan</span>
                    </p>
                </div>
                <div class="w-13 h-13 rounded-2xl bg-emerald-600/10 border border-emerald-500/30 text-emerald-400 flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-shield-virus"></i>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-800/80 flex items-center justify-between text-[11px] text-slate-400 font-mono-it">
                <span>Kondisi Umum</span>
                <span class="{{ $avgCompliance >= 75 ? 'text-emerald-400' : 'text-amber-400' }} font-bold">
                    {{ $avgCompliance >= 75 ? 'Memenuhi Standar' : 'Perlu Peningkatan' }}
                </span>
            </div>
        </div>

        <!-- CARD 4: STATUS RISIKO -->
        <div class="relative overflow-hidden rounded-2xl bg-[#0c1220] border border-slate-800 hover:border-rose-500/50 p-5 shadow-lg transition-all duration-300 hover:-translate-y-1 group">
            <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-rose-500 to-amber-500 opacity-80"></div>
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-mono-it font-bold uppercase tracking-wider text-slate-400">Status Risiko Perangkat</span>
                    <div class="flex items-center gap-1.5 mt-1.5 font-mono-it font-black">
                        <span class="text-2xl text-emerald-400" title="Aman">{{ $safeCount }}</span>
                        <span class="text-slate-400 text-sm">/</span>
                        <span class="text-2xl text-amber-400" title="Rentan">{{ $vulnerableCount }}</span>
                        <span class="text-slate-400 text-sm">/</span>
                        <span class="text-2xl text-rose-400" title="Kritis">{{ $criticalCount }}</span>
                    </div>
                    <p class="text-[11px] text-slate-400 font-medium mt-1">
                        <span class="text-emerald-400 font-bold">Aman</span> &bull; 
                        <span class="text-amber-400 font-bold">Rentan</span> &bull; 
                        <span class="text-rose-400 font-bold">Kritis</span>
                    </p>
                </div>
                <div class="w-13 h-13 rounded-2xl bg-rose-600/10 border border-rose-500/30 text-rose-400 flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-radiation"></i>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-800/80 flex items-center justify-between text-[11px] text-slate-400 font-mono-it">
                <span>Perangkat Kritis</span>
                <span class="text-rose-400 font-bold">{{ $criticalCount }} Unit Butuh Hardening</span>
            </div>
        </div>

    </div>

    <!-- LOGIKA & RUMUS IF EVALUASI KERENTANAN SIBER TTIS (INTERACTIVE RULES) -->
    <div class="rounded-3xl bg-[#0c1220] border border-slate-800 p-5 sm:p-6 shadow-xl">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-slate-800 gap-3">
            <div>
                <span class="text-[10px] font-mono-it font-extrabold uppercase tracking-widest text-cyan-400">STANDAR PENILAIAN OTOMATIS</span>
                <h3 class="text-base sm:text-lg font-black text-white flex items-center gap-2 mt-0.5">
                    <i class="fa-solid fa-code-branch text-cyan-400"></i>
                    <span>Logika &amp; Rumus IF Penilaian Kerentanan &amp; Rekomendasi Wajib</span>
                </h3>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-mono-it font-bold bg-slate-900 text-slate-300 border border-slate-700 self-start sm:self-auto">
                Ambang Batas Kritis: &lt; 50%
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-5">
            
            <!-- RULE 1: KRITIS / DARURAT -->
            <div class="p-4 rounded-2xl bg-rose-950/20 border border-rose-900/60 relative overflow-hidden flex flex-col justify-between">
                <div class="space-y-2.5">
                    <div class="flex items-center justify-between">
                        <span class="px-2.5 py-0.5 rounded text-[10px] font-mono-it font-extrabold bg-rose-900/60 text-rose-300 border border-rose-700">
                            IF (SKOR &lt; 50%)
                        </span>
                        <span class="text-xs font-mono-it font-bold text-rose-400 flex items-center gap-1">
                            <i class="fa-solid fa-circle-dot animate-pulse"></i> KRITIS / DARURAT
                        </span>
                    </div>
                    <div class="text-xs text-slate-300 leading-relaxed">
                        <strong class="text-white block mb-1">Rekomendasi Wajib:</strong>
                        Segera tutup port RDP 3389 dari internet publik, pasang header Content Security Policy (CSP), aktifkan anti-clickjacking, dan amankan session cookie.
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-rose-900/40 text-[11px] font-mono-it text-rose-400 flex items-center justify-between">
                    <span>Status Deteksi:</span>
                    <span class="font-bold">{{ $webScansCritical }} Website Masuk Kategori Ini</span>
                </div>
            </div>

            <!-- RULE 2: SEDANG / WASPADA -->
            <div class="p-4 rounded-2xl bg-amber-950/20 border border-amber-900/60 relative overflow-hidden flex flex-col justify-between">
                <div class="space-y-2.5">
                    <div class="flex items-center justify-between">
                        <span class="px-2.5 py-0.5 rounded text-[10px] font-mono-it font-extrabold bg-amber-900/60 text-amber-300 border border-amber-700">
                            IF (50% &le; SKOR &lt; 80%)
                        </span>
                        <span class="text-xs font-mono-it font-bold text-amber-400 flex items-center gap-1">
                            <i class="fa-solid fa-triangle-exclamation"></i> SEDANG / WASPADA
                        </span>
                    </div>
                    <div class="text-xs text-slate-300 leading-relaxed">
                        <strong class="text-white block mb-1">Rekomendasi Wajib:</strong>
                        Lengkapi security header sekunder (HSTS, X-Content-Type-Options: nosniff), bersihkan komentar debug, dan lakukan validasi sertifikat SSL secara berkala.
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-amber-900/40 text-[11px] font-mono-it text-amber-400 flex items-center justify-between">
                    <span>Status Deteksi:</span>
                    <span class="font-bold">Kategori Perlu Peningkatan</span>
                </div>
            </div>

            <!-- RULE 3: AMAN / BAIK -->
            <div class="p-4 rounded-2xl bg-emerald-950/20 border border-emerald-900/60 relative overflow-hidden flex flex-col justify-between">
                <div class="space-y-2.5">
                    <div class="flex items-center justify-between">
                        <span class="px-2.5 py-0.5 rounded text-[10px] font-mono-it font-extrabold bg-emerald-900/60 text-emerald-300 border border-emerald-700">
                            IF (SKOR &ge; 80%)
                        </span>
                        <span class="text-xs font-mono-it font-bold text-emerald-400 flex items-center gap-1">
                            <i class="fa-solid fa-circle-check"></i> AMAN / MEMENUHI
                        </span>
                    </div>
                    <div class="text-xs text-slate-300 leading-relaxed">
                        <strong class="text-white block mb-1">Rekomendasi Wajib:</strong>
                        Pertahankan hardening keamanan web dan jadwalkan pemindaian penetrasi (pentest) berkala setiap bulan untuk mendeteksi celah baru.
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-emerald-900/40 text-[11px] font-mono-it text-emerald-400 flex items-center justify-between">
                    <span>Status Deteksi:</span>
                    <span class="font-bold">Telah Hardening Standar</span>
                </div>
            </div>

        </div>
    </div>

    <!-- DEDICATED OWASP ZAP & NMAP WEB VULNERABILITY COMMAND CENTER -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#0c1322] via-[#090e1a] to-[#070b14] border border-cyan-500/30 p-5 sm:p-7 shadow-2xl">
        <div class="absolute -right-20 -bottom-20 w-80 h-80 bg-cyan-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -left-20 -top-20 w-80 h-80 bg-blue-600/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-5 border-b border-slate-800 relative z-10">
            <div>
                <div class="flex items-center gap-2 mb-1.5 flex-wrap">
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-mono-it font-black bg-cyan-500/20 text-cyan-300 border border-cyan-500/40 uppercase tracking-widest flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-cyan-400 animate-pulse"></span>
                        <span>VULNERABILITY ASSESSMENT &bull; OWASP ZAP 2.17.0 &amp; NMAP 7.993</span>
                    </span>
                    @if($webScansCritical > 0)
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-mono-it font-black bg-rose-500/20 text-rose-300 border border-rose-500/40 uppercase tracking-widest animate-pulse flex items-center gap-1">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        <span>{{ $webScansCritical }} WEB STATUS KRITIS</span>
                    </span>
                    @endif
                </div>

                <h3 class="text-xl sm:text-2xl font-black text-white flex items-center gap-2">
                    <span>Evaluasi Kerentanan &amp; Pemindaian Port Terbuka Website OPD</span>
                </h3>
                <p class="text-xs text-slate-400 mt-0.5">
                    Hasil inspeksi teknis satu per satu pada website dinas mencakup celah keamanan web application (*OWASP ZAP*) dan port server publik (*Nmap*).
                </p>
            </div>

            <div class="flex items-center gap-2.5 shrink-0 relative z-10">
                <a href="{{ route('web_scans.create') }}" 
                   class="px-3.5 py-2.5 rounded-xl text-xs font-bold font-mono-it bg-slate-900/90 hover:bg-slate-800 text-slate-200 border border-slate-700 flex items-center gap-2 transition-all">
                    <i class="fa-solid fa-plus text-cyan-400"></i>
                    <span>Input Hasil Scan</span>
                </a>
                <a href="{{ route('web_scans.index') }}" 
                   class="px-4 py-2.5 rounded-xl text-xs font-bold font-mono-it bg-gradient-to-r from-blue-600 to-cyan-500 hover:from-blue-500 hover:to-cyan-400 text-white shadow-lg shadow-cyan-500/25 flex items-center gap-2 transition-all hover:scale-[1.02]">
                    <span>Buka Portal Kerentanan</span>
                    <i class="fa-solid fa-arrow-right text-[11px]"></i>
                </a>
            </div>
        </div>

        <!-- 4 ZAP ALERT METRICS CARDS -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 my-6 relative z-10">
            <div class="p-4 rounded-2xl bg-[#0c1220]/90 border border-slate-800 shadow-md">
                <div class="text-[10px] font-mono-it uppercase font-bold text-slate-400">Total Alert Terdeteksi</div>
                <div class="text-2xl sm:text-3xl font-black font-mono-it text-cyan-400 mt-1">{{ $totalWebAlerts }}</div>
                <div class="text-[11px] text-slate-400 mt-1 font-mono-it">Dari {{ $totalWebScans }} Web Dinas Diuji</div>
            </div>

            <div class="p-4 rounded-2xl bg-rose-950/30 border border-rose-900/60 shadow-md">
                <div class="text-[10px] font-mono-it uppercase font-bold text-rose-300">Kategori Kritis (High Alert)</div>
                <div class="text-2xl sm:text-3xl font-black font-mono-it text-rose-400 mt-1">{{ $webScansCritical }} OPD</div>
                <div class="text-[11px] text-rose-300/80 mt-1 font-mono-it">Perlu Tindakan Mendesak</div>
            </div>

            <div class="p-4 rounded-2xl bg-amber-950/30 border border-amber-900/60 shadow-md">
                <div class="text-[10px] font-mono-it uppercase font-bold text-amber-300">Port 3389 RDP Terbuka</div>
                <div class="text-2xl sm:text-3xl font-black font-mono-it text-amber-400 mt-1">{{ $rdpExposedCount }} Server</div>
                <div class="text-[11px] text-amber-300/80 mt-1 font-mono-it">Wajib Firewall / VPN</div>
            </div>

            <div class="p-4 rounded-2xl bg-indigo-950/30 border border-indigo-900/60 shadow-md">
                <div class="text-[10px] font-mono-it uppercase font-bold text-indigo-300">Tanpa Header CSP</div>
                <div class="text-2xl sm:text-3xl font-black font-mono-it text-indigo-400 mt-1">19 Web</div>
                <div class="text-[11px] text-indigo-300/80 mt-1 font-mono-it">Rawan Serangan XSS</div>
            </div>
        </div>

        <!-- Sample List of Inspected Websites -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3 relative z-10">
            @foreach($webScansList->take(4) as $wScan)
                <div class="p-3.5 rounded-2xl bg-slate-900/80 border {{ $wScan->risk_level === 'Kritis' ? 'border-rose-900/80 bg-rose-950/20' : 'border-slate-800' }} hover:border-cyan-500/50 transition-all group">
                    <div class="flex items-center justify-between text-xs mb-1.5">
                        <span class="font-bold text-white truncate max-w-[140px]" title="{{ $wScan->department ? $wScan->department->name : 'N/A' }}">
                            {{ $wScan->department ? $wScan->department->code : 'OPD' }}
                        </span>
                        <span class="px-2 py-0.5 rounded text-[10px] font-mono-it font-black {{ $wScan->risk_level === 'Kritis' ? 'bg-rose-600 text-white' : ($wScan->risk_level === 'Sedang' ? 'bg-amber-500 text-white' : 'bg-emerald-600 text-white') }}">
                            {{ $wScan->risk_level }}
                        </span>
                    </div>
                    <div class="text-[11px] font-mono-it text-cyan-400 truncate mb-1">
                        {{ $wScan->web_url }}
                    </div>
                    <div class="flex items-center justify-between text-[10px] text-slate-400 pt-2 border-t border-slate-800">
                        <span class="font-mono-it flex items-center gap-1.5">
                            <span title="High Alert" class="text-rose-400 font-bold">🔴{{ $wScan->high_alerts }}</span>
                            <span title="Medium Alert" class="text-amber-400 font-bold">🟠{{ $wScan->medium_alerts }}</span>
                            <span title="Low Alert" class="text-yellow-400 font-bold">🟡{{ $wScan->low_alerts }}</span>
                        </span>
                        @if($wScan->has_rdp_open)
                            <span class="text-rose-400 font-bold font-mono-it flex items-center gap-1">
                                <i class="fa-solid fa-lock-open text-[9px]"></i> RDP 3389!
                            </span>
                        @else
                            <span class="text-emerald-400 font-mono-it flex items-center gap-1">
                                <i class="fa-solid fa-lock text-[9px]"></i> Port Aman
                            </span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- CHARTS ROW 1: KEPATUHAN PER OPD & SISTEM OPERASI -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Skor Kepatuhan per OPD -->
        <div class="p-6 rounded-3xl bg-[#0c1220] border border-slate-800 shadow-xl lg:col-span-2">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h4 class="text-base font-bold text-white flex items-center gap-2">
                        <span>Tingkat Kepatuhan per Dinas / OPD</span>
                        <span class="w-1.5 h-1.5 rounded-full bg-cyan-400"></span>
                    </h4>
                    <p class="text-xs text-slate-400">Skor rata-rata pemenuhan 11 indikator keamanan cyber</p>
                </div>
                <a href="{{ route('departments.index') }}" class="text-xs font-bold font-mono-it text-cyan-400 hover:text-cyan-300 flex items-center gap-1">
                    <span>Lihat Semua OPD</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>
            <div class="h-72">
                <canvas id="deptComplianceChart"></canvas>
            </div>
        </div>

        <!-- Distribusi Sistem Operasi & Perangkat -->
        <div class="p-6 rounded-3xl bg-[#0c1220] border border-slate-800 shadow-xl flex flex-col justify-between">
            <div>
                <h4 class="text-base font-bold text-white flex items-center gap-2">
                    <span>Distribusi Sistem Operasi</span>
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                </h4>
                <p class="text-xs text-slate-400">Sebaran OS yang digunakan oleh pegawai dinas</p>
            </div>
            <div class="h-56 relative my-auto">
                <canvas id="osPieChart"></canvas>
            </div>
            <div class="grid grid-cols-3 gap-2 text-center pt-3 border-t border-slate-800 text-xs font-mono-it">
                @foreach($osStats as $os => $cnt)
                    <div class="bg-slate-900/80 rounded-xl p-2 border border-slate-800">
                        <span class="font-bold text-slate-300 block truncate">{{ $os ?: 'Lainnya' }}</span>
                        <div class="text-cyan-400 font-extrabold text-sm mt-0.5">{{ $cnt }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- CHARTS ROW 2: 11 SECURITY INDICATORS PERFORMANCE -->
    <div class="p-6 rounded-3xl bg-[#0c1220] border border-slate-800 shadow-xl">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h4 class="text-base font-bold text-white flex items-center gap-2">
                    <span>Evaluasi 11 Parameter Kepatuhan Cyber TTIS</span>
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                </h4>
                <p class="text-xs text-slate-400">Tingkat kepatuhan perangkat workstation dan lingkungan kerja pegawai dinas</p>
            </div>
            <span class="inline-flex items-center gap-1.5 bg-cyan-950/40 text-cyan-400 text-xs font-bold font-mono-it px-3 py-1 rounded-full border border-cyan-800">
                <i class="fa-solid fa-circle-check text-cyan-400"></i>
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
        <div class="p-6 rounded-3xl bg-[#0c1220] border border-slate-800 shadow-xl lg:col-span-2">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h4 class="text-base font-bold text-white flex items-center gap-2">
                        <span>Hasil Audit Lapangan Terkini</span>
                        <span class="w-1.5 h-1.5 rounded-full bg-cyan-400"></span>
                    </h4>
                    <p class="text-xs text-slate-400">Pemeriksaan perangkat terbaru di OPD</p>
                </div>
                <a href="{{ route('checklists.index') }}" class="text-xs font-bold font-mono-it text-cyan-400 hover:text-cyan-300 flex items-center gap-1">
                    <span>Lihat Semua Responden</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-slate-900/90 text-slate-300 uppercase tracking-wider font-bold border-b border-slate-800 font-mono-it text-[11px]">
                            <th class="py-3 px-3">Pegawai &amp; OPD</th>
                            <th class="py-3 px-3">Bidang</th>
                            <th class="py-3 px-3">Perangkat / OS</th>
                            <th class="py-3 px-3 text-center">Kepatuhan</th>
                            <th class="py-3 px-3 text-center">Status</th>
                            <th class="py-3 px-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/80">
                        @forelse($recentChecklists as $chk)
                            <tr class="hover:bg-slate-800/40 transition-colors">
                                <td class="py-3 px-3">
                                    <div class="font-bold text-white">{{ $chk->employee_name }}</div>
                                    <div class="text-[11px] text-cyan-400 font-semibold">{{ $chk->department->name ?? '-' }}</div>
                                </td>
                                <td class="py-3 px-3 text-slate-400">
                                    {{ $chk->field_unit ?: '-' }}
                                </td>
                                <td class="py-3 px-3 text-slate-300">
                                    <span class="inline-flex items-center gap-1 font-semibold text-white">
                                        <i class="fa-solid {{ $chk->device_type === 'Laptop' ? 'fa-laptop text-cyan-400' : 'fa-desktop text-blue-400' }}"></i>
                                        {{ $chk->device_type }}
                                    </span>
                                    <div class="text-[10px] text-slate-400 font-mono-it">{{ $chk->os_name }} ({{ $chk->device_ownership }})</div>
                                </td>
                                <td class="py-3 px-3 text-center font-mono-it font-extrabold text-sm">
                                    <span class="{{ $chk->compliance_score >= 80 ? 'text-emerald-400' : ($chk->compliance_score >= 60 ? 'text-amber-400' : 'text-rose-400') }}">
                                        {{ $chk->compliance_score }}%
                                    </span>
                                </td>
                                <td class="py-3 px-3 text-center">
                                    @php
                                        $badgeColor = match($chk->risk_level) {
                                            'Aman' => 'bg-emerald-950/60 text-emerald-300 border-emerald-800',
                                            'Sedang' => 'bg-cyan-950/60 text-cyan-300 border-cyan-800',
                                            'Rentan' => 'bg-amber-950/60 text-amber-300 border-amber-800',
                                            'Kritis' => 'bg-rose-950/60 text-rose-300 border-rose-800',
                                            default => 'bg-slate-800 text-slate-300 border-slate-700'
                                        };
                                    @endphp
                                    <span class="inline-block px-2.5 py-1 text-[10px] font-bold font-mono-it rounded-full border {{ $badgeColor }}">
                                        {{ $chk->risk_level }}
                                    </span>
                                </td>
                                <td class="py-3 px-3 text-right">
                                    <a href="{{ route('checklists.show', $chk) }}" class="text-cyan-400 hover:text-cyan-300 font-semibold px-2.5 py-1 rounded bg-slate-900 border border-slate-700 font-mono-it text-[11px]">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-6 text-slate-400 font-medium">Belum ada data audit yang tersimpan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Patrol Schedules & Team Widget -->
        <div class="p-6 rounded-3xl bg-[#0c1220] border border-slate-800 shadow-xl flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h4 class="text-base font-bold text-white flex items-center gap-2">
                        <span>Jadwal Patroli TTIS</span>
                        <span class="w-1.5 h-1.5 rounded-full bg-cyan-400"></span>
                    </h4>
                    <a href="{{ route('schedules.index') }}" class="text-xs font-bold font-mono-it text-cyan-400 hover:text-cyan-300">
                        Kelola
                    </a>
                </div>

                <div class="space-y-3">
                    @forelse($schedules as $sched)
                        <div class="p-3.5 rounded-2xl border border-slate-800 bg-slate-900/70 hover:border-cyan-500/40 transition-colors">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold font-mono-it text-cyan-400 bg-cyan-950/80 px-2.5 py-0.5 rounded-md border border-cyan-800">
                                    {{ $sched->date_label }} ({{ $sched->day_name }})
                                </span>
                                <span class="text-[10px] font-bold font-mono-it px-2.5 py-0.5 rounded-full {{ $sched->status === 'Selesai' ? 'bg-emerald-950/80 text-emerald-300 border border-emerald-800' : 'bg-amber-950/80 text-amber-300 border border-amber-800' }}">
                                    {{ $sched->status }}
                                </span>
                            </div>
                            <div class="mt-2 font-bold text-white text-sm">
                                {{ $sched->department->name ?? '-' }}
                            </div>
                            <div class="mt-1 flex items-center justify-between text-xs text-slate-400">
                                <span><i class="fa-solid fa-users text-cyan-400 mr-1"></i> {{ $sched->team->name ?? 'Tim TTIS' }}</span>
                                <span class="text-slate-400 font-mono-it">{{ $sched->department->checklists_count ?? $sched->department->checklists()->count() }} responden</span>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 text-center py-4">Belum ada jadwal patroli.</p>
                    @endforelse
                </div>
            </div>

            <!-- Quick Action Button -->
            <div class="mt-6 pt-4 border-t border-slate-800">
                <a href="{{ route('departments.create') }}" class="w-full flex items-center justify-center gap-2 py-2.5 px-4 bg-gradient-to-r from-blue-600 to-cyan-500 hover:from-blue-500 hover:to-cyan-400 text-white rounded-xl text-xs font-bold font-mono-it shadow-lg shadow-cyan-500/20 transition-all">
                    <i class="fa-solid fa-plus-circle"></i>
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
            return {
                gridColor: 'rgba(30, 41, 59, 0.6)',
                textColor: '#94a3b8',
                fontFamily: 'JetBrains Mono, monospace'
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
                        backgroundColor: 'rgba(6, 182, 212, 0.85)',
                        borderColor: '#06b6d4',
                        borderWidth: 1.5,
                        borderRadius: 8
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
                                font: { family: colors.fontFamily, size: 10 },
                                callback: function(value) { return value + '%'; }
                            },
                            grid: { color: colors.gridColor }
                        },
                        x: {
                            ticks: {
                                color: colors.textColor,
                                font: { family: colors.fontFamily, size: 11, weight: 'bold' }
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
                            '#0284c7',
                            '#64748b',
                            '#10b981',
                            '#f59e0b'
                        ],
                        borderColor: '#0c1220',
                        borderWidth: 3,
                        hoverOffset: 6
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
                                font: { family: colors.fontFamily, size: 10 }
                            }
                        }
                    },
                    cutout: '68%'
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
                        backgroundColor: indData.map(val => val >= 75 ? 'rgba(16, 185, 129, 0.85)' : (val >= 50 ? 'rgba(245, 158, 11, 0.85)' : 'rgba(239, 68, 68, 0.85)')),
                        borderColor: indData.map(val => val >= 75 ? '#10b981' : (val >= 50 ? '#f59e0b' : '#ef4444')),
                        borderWidth: 1.5,
                        borderRadius: 6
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
                                font: { family: colors.fontFamily, size: 10 },
                                callback: function(value) { return value + '%'; }
                            },
                            grid: { color: colors.gridColor }
                        },
                        y: {
                            grid: { display: false },
                            ticks: {
                                color: colors.textColor,
                                font: { size: 11, weight: '500' }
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
    });
</script>
@endpush