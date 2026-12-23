@extends('layouts.app')

@section('title', 'Penilaian Kerentanan Web OPD - OWASP ZAP & Nmap')
@section('page_heading', 'Patroli Web OPD')
@section('page_subheading', 'Evaluasi Temuan OWASP ZAP & Pemindaian Port Nmap')

@section('content')
<div class="space-y-6">

    <!-- Top Notice Header -->
    <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl border border-slate-200/90 dark:border-slate-700 shadow-sm transition-colors flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1.5 flex-wrap">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-mono-it font-bold bg-blue-50 text-blue-700 dark:bg-blue-950/60 dark:text-blue-400 border border-blue-200 dark:border-blue-900/50">
                    <i class="fa-solid fa-radar mr-1"></i> WEB &amp; PORT VULNERABILITY AUDIT
                </span>
                <span class="text-xs text-slate-400 font-mono-it">OWASP ZAP 2.17.0 &amp; Nmap 7.99</span>
            </div>
            <h1 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">
                Evaluasi Kerentanan &amp; Rekomendasi Keamanan Web OPD
            </h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1 max-w-4xl">
                Hasil inspeksi teknis satu per satu pada website dinas yang dikunjungi mencakup rekapitulasi temuan alert <strong>OWASP ZAP</strong> (Kritis/High, Medium, Low, Informational) dan status port terbuka <strong>Nmap / Zenmap</strong>.
            </p>
        </div>

        <div class="flex items-center gap-3 flex-shrink-0 flex-wrap">
            <a href="{{ route('web_scans.create') }}" class="px-4 py-2.5 rounded-xl text-xs font-bold bg-blue-700 hover:bg-blue-800 text-white flex items-center gap-2 transition-all">
                <i class="fa-solid fa-plus-circle"></i>
                <span>Input Hasil Scan Web</span>
            </a>
            <a href="{{ route('reports.executive') }}" target="_blank" class="px-4 py-2.5 rounded-xl text-xs font-bold bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700 flex items-center gap-2 transition-all">
                <i class="fa-solid fa-print text-indigo-500"></i>
                <span>Cetak Laporan</span>
            </a>
        </div>
    </div>

    <!-- OWASP ZAP Alerts Classification Guide (No Percentages) -->
    <div class="bg-rose-50/60 dark:bg-slate-800 p-5 rounded-2xl border border-rose-200/90 dark:border-rose-900/60 shadow-sm transition-colors space-y-3">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 pb-3 border-b border-rose-200/50 dark:border-rose-900/40">
            <div class="flex items-center gap-2 text-rose-600 dark:text-rose-400 font-bold text-xs uppercase tracking-wider">
                <i class="fa-solid fa-triangle-exclamation text-base"></i>
                <span>KLASIFIKASI TINGKAT KERENTANAN OWASP ZAP &amp; REKOMENDASI TTIS</span>
            </div>
            <span class="text-xs font-mono-it font-bold px-2.5 py-1 rounded-lg bg-rose-100 text-rose-800 dark:bg-rose-950/80 dark:text-rose-300 border border-rose-200 dark:border-rose-800">
                Prioritas Penanganan: High &gt; Medium &gt; Low
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
            <!-- Box 1: High / Critical -->
            <div class="p-4 rounded-xl bg-white/80 dark:bg-slate-900/60 border border-rose-200 dark:border-rose-900/60 shadow-sm space-y-2">
                <div class="font-mono-it font-bold text-rose-600 dark:text-rose-400 flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-rose-600 flex items-center justify-center text-[8px] text-white">🔴</span>
                    <span>HIGH / KRITIS (High Alerts &gt; 0 / Port RDP)</span>
                </div>
                <p class="text-slate-600 dark:text-slate-300 leading-relaxed text-[11px]">
                    <strong>Rekomendasi Wajib:</strong> Segera tutup port RDP 3389 dari internet publik, pasang header Content Security Policy (CSP), aktifkan proteksi anti-clickjacking, dan enkripsi cookie sesi.
                </p>
                <div class="text-[11px] font-bold text-rose-700 dark:text-rose-300 bg-rose-50 dark:bg-rose-950/40 px-2 py-1 rounded">
                    Status Saat Ini: {{ $criticalWebCount }} Website Kritis
                </div>
            </div>

            <!-- Box 2: Medium -->
            <div class="p-4 rounded-xl bg-white/80 dark:bg-slate-900/60 border border-amber-200 dark:border-amber-900/60 shadow-sm space-y-2">
                <div class="font-mono-it font-bold text-amber-600 dark:text-amber-400 flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-amber-500 flex items-center justify-center text-[8px] text-white">🟠</span>
                    <span>MEDIUM (Medium Alerts &ge; 3)</span>
                </div>
                <p class="text-slate-600 dark:text-slate-300 leading-relaxed text-[11px]">
                    <strong>Rekomendasi Wajib:</strong> Lengkapi security header sekunder (HSTS, X-Content-Type-Options: nosniff), bersihkan komentar debug sistem, dan periksa Subresource Integrity (SRI).
                </p>
                <div class="text-[11px] font-bold text-amber-700 dark:text-amber-300 bg-amber-50 dark:bg-amber-950/40 px-2 py-1 rounded">
                    Status Saat Ini: {{ $mediumWebCount }} Website Dalam Pantauan
                </div>
            </div>

            <!-- Box 3: Low & Safe -->
            <div class="p-4 rounded-xl bg-white/80 dark:bg-slate-900/60 border border-emerald-200 dark:border-emerald-900/60 shadow-sm space-y-2">
                <div class="font-mono-it font-bold text-emerald-600 dark:text-emerald-400 flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-emerald-500 flex items-center justify-center text-[8px] text-white">🟢</span>
                    <span>LOW / AMAN (Minimal / No Alerts)</span>
                </div>
                <p class="text-slate-600 dark:text-slate-300 leading-relaxed text-[11px]">
                    <strong>Rekomendasi Wajib:</strong> Pertahankan hardening keamanan web, optimasi cache-control, dan jadwalkan pemindaian penetrasi berkala setiap bulan.
                </p>
                <div class="text-[11px] font-bold text-emerald-700 dark:text-emerald-300 bg-emerald-50 dark:bg-emerald-950/40 px-2 py-1 rounded">
                    Status Saat Ini: {{ $safeWebCount }} Website Memenuhi Standar
                </div>
            </div>
        </div>
    </div>

    <!-- Alert KPI Metrics -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
        <!-- Total Scans -->
        <div class="p-4 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200/90 dark:border-slate-700 shadow-sm transition-colors">
            <div class="flex items-center justify-between text-slate-500 dark:text-slate-400 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider">Web Diperiksa</span>
                <i class="fa-solid fa-globe text-blue-700"></i>
            </div>
            <div class="text-2xl font-black text-slate-900 dark:text-white font-mono-it">{{ $totalScans }}</div>
            <div class="text-[10px] text-slate-400 mt-1">Website OPD Terinspeksi</div>
        </div>

        <!-- Total Alerts -->
        <div class="p-4 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200/90 dark:border-slate-700 shadow-sm transition-colors">
            <div class="flex items-center justify-between text-slate-500 dark:text-slate-400 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider">Total Alerts ZAP</span>
                <i class="fa-solid fa-bell text-blue-600"></i>
            </div>
            <div class="text-2xl font-black text-blue-600 dark:text-blue-400 font-mono-it">{{ $totalAlertsCount }}</div>
            <div class="text-[10px] text-slate-400 mt-1">Akumulasi Seluruh Temuan</div>
        </div>

        <!-- High Alerts -->
        <div class="p-4 rounded-2xl bg-white dark:bg-slate-800 border border-rose-200/90 dark:border-rose-900/60 shadow-sm transition-colors bg-rose-50/20">
            <div class="flex items-center justify-between text-rose-600 dark:text-rose-400 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider flex items-center gap-1">
                    <span>🔴</span> High Alert
                </span>
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <div class="text-2xl font-black text-rose-600 dark:text-rose-400 font-mono-it">{{ $totalHighAlerts }}</div>
            <div class="text-[10px] text-rose-500 mt-1">Celah Kritis / Darurat</div>
        </div>

        <!-- Medium Alerts -->
        <div class="p-4 rounded-2xl bg-white dark:bg-slate-800 border border-amber-200/90 dark:border-amber-900/60 shadow-sm transition-colors bg-amber-50/20">
            <div class="flex items-center justify-between text-amber-600 dark:text-amber-400 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider flex items-center gap-1">
                    <span>🟠</span> Med Alert
                </span>
                <i class="fa-solid fa-shield-halved"></i>
            </div>
            <div class="text-2xl font-black text-amber-600 dark:text-amber-400 font-mono-it">{{ $totalMediumAlerts }}</div>
            <div class="text-[10px] text-amber-500 mt-1">Konfigurasi Header Lemah</div>
        </div>

        <!-- Low Alerts -->
        <div class="p-4 rounded-2xl bg-white dark:bg-slate-800 border border-yellow-200/90 dark:border-yellow-900/60 shadow-sm transition-colors bg-yellow-50/20">
            <div class="flex items-center justify-between text-yellow-600 dark:text-yellow-400 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider flex items-center gap-1">
                    <span>🟡</span> Low Alert
                </span>
                <i class="fa-solid fa-circle-exclamation"></i>
            </div>
            <div class="text-2xl font-black text-yellow-600 dark:text-yellow-400 font-mono-it">{{ $totalLowAlerts }}</div>
            <div class="text-[10px] text-yellow-600 dark:text-yellow-500 mt-1">Kebijakan Cookie & MIME</div>
        </div>

        <!-- Port RDP 3389 -->
        <div class="p-4 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200/90 dark:border-slate-700 shadow-sm transition-colors">
            <div class="flex items-center justify-between text-slate-500 dark:text-slate-400 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider">Port RDP 3389</span>
                <i class="fa-solid fa-network-wired text-rose-500"></i>
            </div>
            <div class="text-2xl font-black text-rose-600 dark:text-rose-400 font-mono-it">{{ $rdpExposedCount }} Web</div>
            <div class="text-[10px] text-slate-400 mt-1">Terbuka ke Internet Publik</div>
        </div>
    </div>

    <!-- Visual Chart: OWASP ZAP Alerts Breakdown per OPD (Stacked Bar Chart) -->
    <div class="p-6 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200/90 dark:border-slate-700 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-4">
            <div>
                <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
                    <i class="fa-solid fa-chart-column text-blue-600 dark:text-blue-400"></i>
                    <span>Distribusi Temuan OWASP ZAP per Website OPD</span>
                </h3>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                    Grafik perbandingan jumlah temuan Kritis (High 🔴), Sedang (Medium 🟠), Rendah (Low 🟡), dan Informasional (🔵) sesuai panel OWASP ZAP
                </p>
            </div>
            <div class="flex items-center gap-3 text-xs font-mono-it flex-wrap">
                <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-rose-600 inline-block"></span> High</span>
                <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-amber-500 inline-block"></span> Medium</span>
                <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-yellow-400 inline-block"></span> Low</span>
                <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-blue-500 inline-block"></span> Info</span>
            </div>
        </div>

        <div class="h-72 w-full">
            <canvas id="zapAlertsChart"></canvas>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="bg-white dark:bg-slate-800 p-4 rounded-2xl border border-slate-200/90 dark:border-slate-700 shadow-sm transition-colors flex flex-col md:flex-row items-center justify-between gap-4">
        <form method="GET" action="{{ route('web_scans.index') }}" class="flex flex-wrap items-center gap-3 w-full">
            <!-- Search Keyword -->
            <div class="relative flex-1 min-w-[220px]">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <label for="webScanSearch" class="sr-only">Cari domain, IP, atau nama dinas</label>
                <input id="webScanSearch" type="text" name="search" value="{{ request('search') }}" placeholder="Cari domain, IP, atau nama dinas..." class="w-full pl-9 pr-3.5 py-2 text-xs rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-white focus:outline-none focus:border-blue-500">
            </div>

            <!-- Filter Department -->
            <label for="webScanDeptFilter" class="sr-only">Filter OPD</label>
            <select id="webScanDeptFilter" name="department_id" class="px-3 py-2 text-xs rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-white focus:outline-none">
                <option value="">-- Semua OPD --</option>
                @foreach($departments as $dept)
                    <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>
                        {{ $dept->code }} - {{ $dept->name }}
                    </option>
                @endforeach
            </select>

            <!-- Filter Risk Level -->
            <label for="webScanRiskFilter" class="sr-only">Filter Tingkat Risiko</label>
            <select id="webScanRiskFilter" name="risk_level" class="px-3 py-2 text-xs rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-white focus:outline-none">
                <option value="">-- Semua Tingkat Risiko --</option>
                <option value="Kritis" {{ request('risk_level') == 'Kritis' ? 'selected' : '' }}>Kritis (High Alerts)</option>
                <option value="Sedang" {{ request('risk_level') == 'Sedang' ? 'selected' : '' }}>Sedang (Medium Alerts)</option>
                <option value="Rendah" {{ request('risk_level') == 'Rendah' ? 'selected' : '' }}>Rendah / Aman</option>
            </select>

            <!-- Quick Filter: Kritis Only -->
            <label class="flex items-center gap-2 text-xs font-semibold text-rose-600 dark:text-rose-400 cursor-pointer select-none px-2 py-1.5 rounded-lg bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-900/60">
                <input type="checkbox" name="critical_only" value="1" {{ request('critical_only') == '1' ? 'checked' : '' }} onchange="this.form.submit()" class="rounded text-rose-600 focus:ring-rose-500">
                <span>Hanya Web Kritis</span>
            </label>

            <button type="submit" class="px-4 py-2 rounded-xl text-xs font-bold bg-blue-600 text-white hover:bg-blue-700 transition-colors">
                <i class="fa-solid fa-filter mr-1"></i> Filter
            </button>
            @if(request()->hasAny(['search', 'department_id', 'risk_level', 'critical_only']))
                <a href="{{ route('web_scans.index') }}" class="px-3 py-2 rounded-xl text-xs text-slate-500 hover:text-slate-800 dark:hover:text-white transition-colors">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Data Table: OWASP ZAP & Nmap Technical Inspection -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/90 dark:border-slate-700 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-slate-100 dark:border-slate-700 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-900 dark:text-white flex items-center gap-2">
                <i class="fa-solid fa-list-check text-blue-600 dark:text-blue-400"></i>
                <span>Tabel Hasil Audit Kerentanan Web &amp; Port Terbuka</span>
            </h3>
            <span class="text-xs text-slate-400 font-mono-it">Menampilkan {{ $scans->count() }} dari {{ $scans->total() }} web dinas</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 dark:bg-slate-900/60 text-slate-500 dark:text-slate-400 font-mono-it uppercase border-b border-slate-200/80 dark:border-slate-700">
                        <th class="py-3 px-4 w-12 text-center">No</th>
                        <th class="py-3 px-4">Website &amp; OPD</th>
                        <th class="py-3 px-4 text-center">Tingkat Risiko</th>
                        <th class="py-3 px-4 text-center">Temuan OWASP ZAP Alerts</th>
                        <th class="py-3 px-4 text-center">Total Alerts</th>
                        <th class="py-3 px-4">Port Terbuka (Nmap)</th>
                        <th class="py-3 px-4">Status &amp; Rekomendasi Wajib</th>
                        <th class="py-3 px-4 text-center w-28">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/70/80">
                    @forelse($scans as $idx => $scan)
                    @php
                        $isCritical = ($scan->risk_level === 'Kritis' || $scan->has_rdp_open || $scan->high_alerts > 0);
                    @endphp
                    <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/40 transition-colors {{ $isCritical ? 'bg-rose-50/10' : '' }}">
                        <td class="py-3.5 px-4 text-center font-mono-it text-slate-400">
                            {{ $scans->firstItem() + $idx }}
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="font-bold text-slate-900 dark:text-white flex items-center gap-2">
                                <a href="{{ $scan->web_url }}" target="_blank" class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors flex items-center gap-1.5">
                                    <span>{{ $scan->department->name ?? 'OPD' }}</span>
                                    <i class="fa-solid fa-arrow-up-right-from-square text-[10px] text-slate-400"></i>
                                </a>
                            </div>
                            <div class="text-[11px] font-mono-it text-slate-500 dark:text-slate-400 truncate max-w-xs mt-0.5">
                                {{ $scan->web_url }}
                            </div>
                            <div class="text-[10px] font-mono-it text-slate-400 mt-0.5">
                                IP: {{ $scan->ip_address ?? '103.212.211.xxx' }} &bull; HTTP: {{ $scan->http_status ?? '200 OK' }}
                            </div>
                        </td>

                        <!-- Risk Level Badge (No percentages) -->
                        <td class="py-3.5 px-4 text-center">
                            @if($scan->risk_level === 'Kritis')
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-100 text-rose-800 dark:bg-rose-950/80 dark:text-rose-300 border border-rose-300 dark:border-rose-800">
                                    <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                                    <span>KRITIS</span>
                                </span>
                            @elseif($scan->risk_level === 'Sedang')
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800 dark:bg-amber-950/80 dark:text-amber-300 border border-amber-300 dark:border-amber-800">
                                    <span>SEDANG</span>
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800 dark:bg-emerald-950/80 dark:text-emerald-300 border border-emerald-300 dark:border-emerald-800">
                                    <span>AMAN</span>
                                </span>
                            @endif
                        </td>

                        <!-- OWASP ZAP Alerts Breakdown -->
                        <td class="py-3.5 px-4">
                            <div class="flex items-center justify-center gap-1.5 font-mono-it text-[11px]">
                                <span class="px-2 py-0.5 rounded bg-rose-100 text-rose-800 dark:bg-rose-950/60 dark:text-rose-300 border border-rose-200 dark:border-rose-900" title="High Alerts">
                                    🔴 {{ $scan->high_alerts }}
                                </span>
                                <span class="px-2 py-0.5 rounded bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300 border border-amber-200 dark:border-amber-900" title="Medium Alerts">
                                    🟠 {{ $scan->medium_alerts }}
                                </span>
                                <span class="px-2 py-0.5 rounded bg-yellow-100 text-yellow-800 dark:bg-yellow-950/60 dark:text-yellow-300 border border-yellow-200 dark:border-yellow-900" title="Low Alerts">
                                    🟡 {{ $scan->low_alerts }}
                                </span>
                                <span class="px-2 py-0.5 rounded bg-blue-100 text-blue-800 dark:bg-blue-950/60 dark:text-blue-300 border border-blue-200 dark:border-blue-900" title="Info Alerts">
                                    🔵 {{ $scan->info_alerts }}
                                </span>
                            </div>
                        </td>

                        <!-- Total Alerts -->
                        <td class="py-3.5 px-4 text-center font-mono-it font-bold text-slate-800 dark:text-slate-200 text-sm">
                            {{ $scan->total_alerts }}
                        </td>

                        <!-- Port Terbuka (Nmap) -->
                        <td class="py-3.5 px-4">
                            <div class="flex flex-wrap gap-1 max-w-[200px]">
                                @if($scan->has_rdp_open)
                                    <span class="px-2 py-0.5 rounded text-[10px] font-mono-it font-bold bg-rose-600 text-white" title="Port Remote Desktop Terbuka!">
                                        3389/RDP
                                    </span>
                                @endif
                                @if($scan->open_ports_list && is_array($scan->open_ports_list))
                                    @foreach(array_slice($scan->open_ports_list, 0, 4) as $p)
                                        @if(($p['port'] ?? '') != 3389)
                                        <span class="px-1.5 py-0.5 rounded text-[10px] font-mono-it bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                            {{ $p['port'] ?? '' }}/{{ $p['service'] ?? '' }}
                                        </span>
                                        @endif
                                    @endforeach
                                    @if(count($scan->open_ports_list) > 4)
                                        <span class="text-[10px] font-mono-it text-slate-400">+{{ count($scan->open_ports_list) - 4 }}</span>
                                    @endif
                                @else
                                    <span class="text-slate-400 text-[11px]">-</span>
                                @endif
                            </div>
                        </td>

                        <!-- Status & Rekomendasi Wajib -->
                        <td class="py-3.5 px-4">
                            <div class="space-y-1 max-w-xs">
                                <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold {{ $scan->remediation_status == 'Done' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300' : 'bg-rose-100 text-rose-800 dark:bg-rose-950/60 dark:text-rose-300' }}">
                                    {{ $scan->remediation_status }}
                                </span>
                                <p class="text-[11px] text-slate-600 dark:text-slate-300 line-clamp-2 leading-snug">
                                    @if($scan->has_rdp_open)
                                        <strong class="text-rose-600 dark:text-rose-400">Tutup RDP 3389</strong>, konfigurasi CSP &amp; amankan session cookie.
                                    @elseif(!$scan->has_csp_header)
                                        Pasang header CSP dan X-Frame-Options anti-clickjacking.
                                    @else
                                        Lengkapi HSTS dan lakukan update rutin bulanan.
                                    @endif
                                </p>
                            </div>
                        </td>

                        <!-- Action -->
                        <td class="py-3.5 px-4 text-center">
                            <a href="{{ route('web_scans.show', $scan->id) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-blue-50 text-blue-700 hover:bg-blue-100 dark:bg-blue-950/50 dark:text-blue-300 dark:hover:bg-blue-900/50 transition-colors border border-blue-200 dark:border-blue-800">
                                <i class="fa-solid fa-eye"></i>
                                <span>Detail</span>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="py-8 text-center text-slate-400 text-xs">
                            Tidak ada data inspeksi web OPD yang cocok dengan filter.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($scans->hasPages())
        <div class="p-4 border-t border-slate-100 dark:border-slate-700">
            {{ $scans->links() }}
        </div>
        @endif
    </div>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('zapAlertsChart');
    if (!ctx) return;

    const labels = @json($chartLabels);
    const dataHigh = @json($chartHigh);
    const dataMedium = @json($chartMedium);
    const dataLow = @json($chartLow);
    const dataInfo = @json($chartInfo);

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'High Alert (Kritis)',
                    data: dataHigh,
                    backgroundColor: '#e11d48', // Red
                    borderRadius: 4,
                },
                {
                    label: 'Medium Alert (Sedang)',
                    data: dataMedium,
                    backgroundColor: '#f59e0b', // Amber
                    borderRadius: 4,
                },
                {
                    label: 'Low Alert (Rendah)',
                    data: dataLow,
                    backgroundColor: '#eab308', // Yellow
                    borderRadius: 4,
                },
                {
                    label: 'Informational',
                    data: dataInfo,
                    backgroundColor: '#3b82f6', // Blue
                    borderRadius: 4,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: {
                        color: document.documentElement.classList.contains('dark') ? '#cbd5e1' : '#475569',
                        font: { family: 'Plus Jakarta Sans', size: 11, weight: 'bold' },
                        boxWidth: 12
                    }
                },
                tooltip: {
                    callbacks: {
                        footer: function(tooltipItems) {
                            let sum = 0;
                            tooltipItems.forEach(function(tooltipItem) {
                                sum += tooltipItem.parsed.y;
                            });
                            return 'Total Alerts: ' + sum;
                        }
                    }
                }
            },
            scales: {
                x: {
                    stacked: true,
                    grid: { display: false },
                    ticks: {
                        color: document.documentElement.classList.contains('dark') ? '#94a3b8' : '#64748b',
                        font: { family: 'JetBrains Mono', size: 10 }
                    }
                },
                y: {
                    stacked: true,
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Jumlah Alert OWASP ZAP',
                        color: document.documentElement.classList.contains('dark') ? '#94a3b8' : '#64748b',
                        font: { family: 'Plus Jakarta Sans', size: 11, weight: 'bold' }
                    },
                    grid: {
                        color: document.documentElement.classList.contains('dark') ? 'rgba(255, 255, 255, 0.05)' : 'rgba(0, 0, 0, 0.05)'
                    },
                    ticks: {
                        stepSize: 2,
                        color: document.documentElement.classList.contains('dark') ? '#94a3b8' : '#64748b',
                        font: { family: 'JetBrains Mono', size: 10 }
                    }
                }
            }
        }
    });
});
</script>
@endpush
@endsection
