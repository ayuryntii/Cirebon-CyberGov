@extends('layouts.app')

@section('title', 'Detail Audit Web - ' . ($scan->department->code ?? 'OPD'))
@section('page_heading', 'Detail Audit: ' . ($scan->department->code ?? 'Web OPD'))
@section('page_subheading', 'OWASP ZAP & Nmap Target ' . ($scan->ip_address ?? '-'))

@section('content')
<div class="space-y-6">

    <!-- Top Action Breadcrumb -->
    <div class="flex items-center justify-between">
        <a href="{{ route('web_scans.index') }}" class="text-xs font-bold text-slate-500 hover:text-blue-600 dark:hover:text-cyan-400 flex items-center gap-2 transition-colors">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Dashboard Penilaian Web</span>
        </a>

        <div class="flex items-center gap-2 font-mono-it text-xs">
            <span class="text-slate-400">Tanggal Audit:</span>
            <span class="font-bold text-slate-800 dark:text-slate-200">{{ $scan->scan_date->format('d M Y') }}</span>
        </div>
    </div>

    <!-- Target Overview Hero Card -->
    <div class="bg-white dark:bg-[#0b101c] p-6 rounded-2xl border border-slate-200/90 dark:border-slate-800/80 shadow-sm transition-colors space-y-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 pb-6 border-b border-slate-100 dark:border-slate-800">
            <div class="flex items-start gap-4">
                <div class="w-16 h-16 rounded-2xl {{ $scan->security_score < 50 ? 'bg-rose-600 shadow-rose-500/30' : ($scan->security_score < 80 ? 'bg-amber-500 shadow-amber-500/30' : 'bg-emerald-600 shadow-emerald-500/30') }} text-white flex items-center justify-center text-3xl font-black shadow-lg flex-shrink-0">
                    <i class="fa-solid fa-shield-virus"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-md bg-blue-100 dark:bg-cyan-950/60 text-blue-800 dark:text-cyan-300 text-xs font-mono-it font-bold uppercase border border-blue-200 dark:border-cyan-500/30">
                            {{ $scan->department->code ?? 'OPD' }}
                        </span>
                        <span class="text-xs text-slate-400">&bull;</span>
                        <span class="text-xs text-slate-500 dark:text-slate-400 font-semibold">{{ $scan->department->name ?? '-' }}</span>
                    </div>
                    <h1 class="text-2xl font-black text-slate-900 dark:text-white mt-1 flex items-center gap-2">
                        <span>{{ $scan->web_url }}</span>
                        <a href="{{ $scan->web_url }}" target="_blank" class="text-slate-400 hover:text-blue-500 text-sm">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i>
                        </a>
                    </h1>
                    <div class="flex flex-wrap items-center gap-4 mt-2 text-xs text-slate-500 dark:text-slate-400 font-mono-it">
                        <span class="flex items-center gap-1.5">
                            <i class="fa-solid fa-server text-blue-500"></i>
                            <span>IP Target: <strong>{{ $scan->ip_address ?: '-' }}</strong></span>
                        </span>
                        <span>&bull;</span>
                        <span class="flex items-center gap-1.5">
                            <i class="fa-solid fa-network-wired text-cyan-500"></i>
                            <span>Status HTTP: <strong class="{{ str_contains($scan->http_status, '403') ? 'text-amber-500' : 'text-emerald-500' }}">{{ $scan->http_status }}</strong></span>
                        </span>
                        <span>&bull;</span>
                        <span class="flex items-center gap-1.5">
                            <i class="fa-solid fa-user-ninja text-purple-500"></i>
                            <span>Penguji: <strong>{{ $scan->tested_by }}</strong></span>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Alert Summary Pill (No Percentages) -->
            <div class="flex items-center gap-4 w-full lg:w-auto justify-between lg:justify-end pt-4 lg:pt-0 border-t lg:border-t-0 border-slate-100 dark:border-slate-800">
                <div class="text-right">
                    <span class="text-[11px] font-mono-it font-bold uppercase text-slate-400">Total Alert OWASP ZAP</span>
                    <div class="text-4xl font-mono-it font-black {{ $scan->high_alerts > 0 || $scan->has_rdp_open ? 'text-rose-600 dark:text-rose-400' : ($scan->medium_alerts >= 3 ? 'text-amber-600 dark:text-amber-400' : 'text-emerald-600 dark:text-emerald-400') }}">
                        {{ $scan->total_alerts }}
                    </div>
                    <div class="flex items-center justify-end gap-1 font-mono-it text-[10px] mt-1">
                        <span class="px-1.5 py-0.5 rounded bg-rose-100 text-rose-800 dark:bg-rose-950/60 dark:text-rose-300 font-bold">🔴 {{ $scan->high_alerts }}</span>
                        <span class="px-1.5 py-0.5 rounded bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300 font-bold">🟠 {{ $scan->medium_alerts }}</span>
                        <span class="px-1.5 py-0.5 rounded bg-yellow-100 text-yellow-800 dark:bg-yellow-950/60 dark:text-yellow-300 font-bold">🟡 {{ $scan->low_alerts }}</span>
                        <span class="px-1.5 py-0.5 rounded bg-blue-100 text-blue-800 dark:bg-blue-950/60 dark:text-cyan-300 font-bold">🔵 {{ $scan->info_alerts }}</span>
                    </div>
                    <span class="inline-block mt-2 px-3 py-1 text-xs font-mono-it font-black rounded-full {{ $eval['status_badge'] }}">
                        Status: {{ $eval['risk_level'] }}
                    </span>
                </div>
            </div>
        </div>

        <!-- OWASP ZAP & Nmap Recommendation Card -->
        <div class="p-5 rounded-xl {{ $scan->high_alerts > 0 || $scan->has_rdp_open ? 'bg-rose-50/70 dark:bg-rose-950/30 border border-rose-200 dark:border-rose-900/60 text-rose-900 dark:text-rose-200' : 'bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-800 dark:text-slate-200' }} space-y-3">
            <div class="flex items-center justify-between">
                <div class="font-bold text-xs uppercase tracking-wider flex items-center gap-2">
                    <i class="fa-solid fa-circle-exclamation text-base {{ $scan->high_alerts > 0 || $scan->has_rdp_open ? 'text-rose-500 animate-pulse' : 'text-blue-500' }}"></i>
                    <span>HASIL EVALUASI REKOMENDASI TTIS: {{ $eval['recom_category'] }}</span>
                </div>
                <span class="text-[10px] font-mono-it font-bold px-2 py-0.5 rounded bg-white/80 dark:bg-slate-800 text-slate-700 dark:text-slate-300">
                    High: {{ $scan->high_alerts }} &bull; Med: {{ $scan->medium_alerts }} &bull; Port RDP: {{ $scan->has_rdp_open ? 'Terbuka' : 'Tertutup' }}
                </span>
            </div>

            <div class="space-y-2 text-xs leading-relaxed">
                @foreach($eval['recommendations_array'] as $rec)
                <div class="flex items-start gap-2">
                    <span class="text-xs mt-0.5">&bull;</span>
                    <span>{{ $rec }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Two-Column Layout: OWASP ZAP Alerts vs Nmap Port Scan -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- Column 1: OWASP ZAP Alert Details (Screenshot 1 & 4) -->
        <div class="lg:col-span-7 bg-white dark:bg-[#0b101c] p-6 rounded-2xl border border-slate-200/90 dark:border-slate-800/80 shadow-sm transition-colors space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-800">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-orange-100 dark:bg-orange-950/60 text-orange-600 dark:text-orange-400 flex items-center justify-center font-bold text-sm">
                        <i class="fa-solid fa-spider"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900 dark:text-white">Hasil Pemindaian OWASP ZAP 2.17.0</h3>
                        <p class="text-[11px] text-slate-400 font-mono-it">Target: {{ $scan->web_url }} &bull; {{ $scan->total_alerts }} Alerts</p>
                    </div>
                </div>
                <span class="px-2 py-0.5 rounded text-[10px] font-mono-it font-bold bg-amber-50 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300 border border-amber-200 dark:border-amber-900">
                    Passive &amp; Active Scan
                </span>
            </div>

            <div class="space-y-3">
                @if(!empty($scan->zap_findings))
                    @foreach($scan->zap_findings as $find)
                    <div class="p-3.5 rounded-xl border {{ $find['risk'] === 'High' ? 'bg-rose-50/50 dark:bg-rose-950/20 border-rose-200 dark:border-rose-900/50' : ($find['risk'] === 'Medium' ? 'bg-amber-50/40 dark:bg-amber-950/20 border-amber-200 dark:border-amber-900/40' : 'bg-slate-50 dark:bg-slate-900/50 border-slate-200 dark:border-slate-800') }} space-y-1.5">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-bold text-slate-900 dark:text-white flex items-center gap-2">
                                <i class="fa-solid fa-flag text-xs {{ $find['risk'] === 'High' ? 'text-rose-500' : ($find['risk'] === 'Medium' ? 'text-amber-500' : 'text-blue-500') }}"></i>
                                <span>{{ $find['title'] }}</span>
                                @if(isset($find['count']))
                                <span class="px-1.5 py-0.2 rounded text-[10px] font-mono-it bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700">({{ $find['count'] }})</span>
                                @endif
                            </span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-mono-it font-bold uppercase {{ $find['risk'] === 'High' ? 'bg-rose-100 text-rose-800 dark:bg-rose-900/60 dark:text-rose-300' : ($find['risk'] === 'Medium' ? 'bg-amber-100 text-amber-800 dark:bg-amber-900/60 dark:text-amber-300' : 'bg-slate-200 text-slate-700 dark:bg-slate-800 dark:text-slate-300') }}">
                                {{ $find['risk'] }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-600 dark:text-slate-300">
                            {{ $find['desc'] }}
                        </p>
                        @if(isset($find['cwe_id']))
                        <div class="text-[10px] text-slate-400 font-mono-it pt-1">
                            Ref: <strong>{{ $find['cwe_id'] }}</strong> &bull; Confidence: High
                        </div>
                        @endif
                    </div>
                    @endforeach
                @else
                    <div class="text-center py-8 text-slate-400 text-xs">
                        Tidak ada detail temuan ZAP.
                    </div>
                @endif
            </div>
        </div>

        <!-- Column 2: Zenmap Nmap Port Scan (Screenshot 2, 3, 5) -->
        <div class="lg:col-span-5 bg-white dark:bg-[#0b101c] p-6 rounded-2xl border border-slate-200/90 dark:border-slate-800/80 shadow-sm transition-colors space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-800">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 flex items-center justify-center font-bold text-sm">
                        <i class="fa-solid fa-terminal"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900 dark:text-white">Hasil Port Scan Zenmap / Nmap</h3>
                        <p class="text-[11px] text-slate-400 font-mono-it">Host: {{ $scan->ip_address }} &bull; {{ $scan->open_ports_count }} Open Ports</p>
                    </div>
                </div>
            </div>

            <!-- Terminal-style Port Output Table -->
            <div class="bg-[#080c16] rounded-xl p-4 border border-slate-800 font-mono-it text-xs space-y-2">
                <div class="text-slate-500 text-[11px] pb-1 border-b border-slate-800">
                    $ nmap -T4 -A -v {{ $scan->ip_address }}
                </div>
                <div class="grid grid-cols-12 text-slate-400 text-[11px] font-bold pb-1 border-b border-slate-800">
                    <span class="col-span-3">PORT</span>
                    <span class="col-span-3">STATE</span>
                    <span class="col-span-6">SERVICE</span>
                </div>

                <div class="space-y-1.5 max-h-80 overflow-y-auto">
                    @if(!empty($scan->open_ports_list))
                        @foreach($scan->open_ports_list as $p)
                        <div class="grid grid-cols-12 items-center text-[11px] {{ $p['port'] == 3389 ? 'text-rose-400 bg-rose-950/30 p-1 rounded font-bold' : 'text-slate-300' }}">
                            <span class="col-span-3 font-bold">{{ $p['port'] }}/{{ $p['proto'] ?? 'tcp' }}</span>
                            <span class="col-span-3 text-emerald-400">{{ $p['state'] }}</span>
                            <span class="col-span-6 truncate flex items-center gap-1">
                                <span>{{ $p['service'] }}</span>
                                @if($p['port'] == 3389)
                                <span class="text-[9px] px-1 py-0.2 bg-rose-600 text-white rounded font-sans uppercase">KRITIS!</span>
                                @endif
                            </span>
                        </div>
                        @endforeach
                    @else
                        <div class="text-slate-500 italic py-2">Tidak ada data port scan.</div>
                    @endif
                </div>
            </div>

            <!-- Fast Hardening Snippet (How to Fix) -->
            <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-xs space-y-2">
                <div class="font-bold text-slate-900 dark:text-white flex items-center gap-1.5">
                    <i class="fa-solid fa-wrench text-blue-500"></i>
                    <span>Solusi Cepat Hardening Nginx / Apache:</span>
                </div>
                <pre class="bg-[#080c16] text-cyan-300 p-2.5 rounded-lg text-[10px] font-mono-it overflow-x-auto"># Tambahkan pada blok server Nginx:
add_header Content-Security-Policy "default-src 'self'; script-src 'self' 'unsafe-inline';";
add_header X-Frame-Options "SAMEORIGIN" always;
add_header X-Content-Type-Options "nosniff" always;
add_header Strict-Transport-Security "max-age=31536000" always;

# Tutup Port RDP 3389 dari publik:
# Windows Firewall -> Block Port 3389 except Diskominfo VPN IP</pre>
            </div>
        </div>

    </div>

</div>
@endsection
