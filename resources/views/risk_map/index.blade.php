@extends('layouts.app')

@section('title', 'Peta Risiko & Analisis Kerentanan Cyber - TTIS Diskominfo Kab. Cirebon')

@section('content')
<div class="space-y-6">

    <!-- Header Section -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 bg-white dark:bg-[#0b101c] p-6 rounded-2xl border border-slate-200/90 dark:border-slate-800/80 shadow-sm transition-colors">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-mono-it font-bold bg-indigo-50 text-indigo-700 dark:bg-indigo-950/60 dark:text-cyan-400 border border-indigo-200 dark:border-indigo-900/50">
                    <i class="fa-solid fa-map-location-dot mr-1"></i> CYBER RISK HEATMAP & MATRIX
                </span>
                <span class="text-xs text-slate-400 dark:text-slate-500 font-mono-it">BSSN Guideline 2026</span>
            </div>
            <h1 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight flex items-center gap-3">
                <span>Peta Risiko & Matriks Kerentanan Cyber</span>
            </h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                Visualisasi terpadu tingkat risiko dan zonasi kepatuhan cyber perangkat daerah (OPD) di lingkungan Pemerintah Kabupaten Cirebon.
            </p>
        </div>

        <div class="flex items-center gap-3">
            <span class="px-3.5 py-2 rounded-xl text-xs font-mono-it font-bold bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-300">
                Total: <strong>{{ count($matrixData) }}</strong> OPD Sasaran
            </span>
            <a href="{{ route('reports.executive') }}" target="_blank" class="px-4 py-2 rounded-xl text-xs font-bold bg-indigo-50 hover:bg-indigo-100 dark:bg-indigo-950/60 text-indigo-700 dark:text-indigo-300 border border-indigo-200 dark:border-indigo-900/60 flex items-center gap-2 transition-all">
                <i class="fa-solid fa-file-signature"></i>
                <span>Laporan Eksekutif</span>
            </a>
        </div>
    </div>

    <!-- Summary KPI Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-[#0b101c] p-4 rounded-xl border border-slate-200/90 dark:border-slate-800/80 shadow-sm">
            <div class="flex items-center justify-between text-slate-500 dark:text-slate-400 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider">Instansi Diaudit</span>
                <i class="fa-solid fa-building-circle-check text-blue-600 dark:text-cyan-400"></i>
            </div>
            <div class="text-2xl font-black text-slate-900 dark:text-white font-mono-it">{{ $totalAudited }}</div>
            <div class="text-[11px] text-slate-400 mt-1">Telah diinspeksi tim TTIS</div>
        </div>

        <div class="bg-white dark:bg-[#0b101c] p-4 rounded-xl border border-rose-200 dark:border-rose-900/50 shadow-sm">
            <div class="flex items-center justify-between text-rose-600 dark:text-rose-400 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider">Zona Kritis</span>
                <i class="fa-solid fa-triangle-exclamation text-rose-500 animate-pulse"></i>
            </div>
            <div class="text-2xl font-black text-rose-600 dark:text-rose-400 font-mono-it">{{ $totalCritical }}</div>
            <div class="text-[11px] text-rose-500/80 mt-1">Perlu atensi prioritas tinggi</div>
        </div>

        <div class="bg-white dark:bg-[#0b101c] p-4 rounded-xl border border-amber-200 dark:border-amber-900/50 shadow-sm">
            <div class="flex items-center justify-between text-amber-600 dark:text-amber-400 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider">Zona Rentan</span>
                <i class="fa-solid fa-shield-halved text-amber-500"></i>
            </div>
            <div class="text-2xl font-black text-amber-600 dark:text-amber-400 font-mono-it">{{ $totalVulnerable }}</div>
            <div class="text-[11px] text-amber-500/80 mt-1">Memerlukan mitigasi teknis</div>
        </div>

        <div class="bg-white dark:bg-[#0b101c] p-4 rounded-xl border border-emerald-200 dark:border-emerald-900/50 shadow-sm">
            <div class="flex items-center justify-between text-emerald-600 dark:text-emerald-400 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider">Zona Aman / Baik</span>
                <i class="fa-solid fa-circle-check text-emerald-500"></i>
            </div>
            <div class="text-2xl font-black text-emerald-600 dark:text-emerald-400 font-mono-it">{{ $totalSafe + $totalModerate }}</div>
            <div class="text-[11px] text-emerald-500/80 mt-1">Kepatuhan di atas 60%</div>
        </div>
    </div>

    <!-- Hotspot Top Priority Warnings -->
    @if($hotspots->count() > 0)
    <div class="bg-gradient-to-r from-rose-950/20 via-amber-950/20 to-slate-900/10 dark:from-rose-950/40 dark:via-amber-950/30 dark:to-[#0b101c] p-6 rounded-2xl border border-rose-200/80 dark:border-rose-900/60 shadow-sm space-y-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2 text-rose-600 dark:text-rose-400 font-bold text-xs uppercase tracking-wider">
                <i class="fa-solid fa-fire text-base"></i>
                <span>DAFTAR HOTSPOT KERENTANAN CYBER PRIORITAS</span>
            </div>
            <span class="text-xs text-slate-500 dark:text-slate-400 font-mono-it">Diurutkan berdasarkan skor kepatuhan terendah</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($hotspots->take(3) as $h)
            <div class="bg-white dark:bg-[#080c16] p-4 rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm space-y-2">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-900 dark:text-white truncate">{{ $h['department']->name }}</span>
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold font-mono-it {{ $h['risk_label'] === 'Kritis' ? 'bg-rose-100 text-rose-700 dark:bg-rose-950/80 dark:text-rose-400' : 'bg-amber-100 text-amber-700 dark:bg-amber-950/80 dark:text-amber-400' }}">
                        {{ $h['risk_label'] }}
                    </span>
                </div>
                <div class="flex items-baseline gap-2">
                    <span class="text-2xl font-black font-mono-it {{ $h['overall_score'] < 50 ? 'text-rose-600 dark:text-rose-400' : 'text-amber-600 dark:text-amber-400' }}">
                        {{ $h['overall_score'] }}%
                    </span>
                    <span class="text-[11px] text-slate-400">Skor Kepatuhan</span>
                </div>
                <div class="text-[11px] text-slate-500 dark:text-slate-400 flex items-center justify-between pt-2 border-t border-slate-100 dark:border-slate-800">
                    <span>{{ $h['device_count'] }} Perangkat</span>
                    <span class="text-rose-600 dark:text-rose-400 font-bold">{{ $h['unresolved_issues'] }} Tiket Belum Tuntas</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Visual Heatmap Matrix Table -->
    <div class="bg-white dark:bg-[#0b101c] rounded-2xl border border-slate-200/90 dark:border-slate-800/80 shadow-sm overflow-hidden transition-colors">
        <div class="p-5 border-b border-slate-100 dark:border-slate-800 flex flex-col md:flex-row md:items-center justify-between gap-3">
            <div>
                <h3 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-wider flex items-center gap-2">
                    <i class="fa-solid fa-table-cells text-blue-600 dark:text-cyan-400"></i>
                    <span>Matriks Heatmap Kepatuhan per Kategori</span>
                </h3>
                <p class="text-xs text-slate-400 mt-0.5">Persentase kepatuhan indikator keamanan cyber per dinas / perangkat daerah</p>
            </div>

            <!-- Heatmap Legend -->
            <div class="flex items-center gap-3 text-[11px] font-mono-it">
                <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-emerald-500"></span> &ge; 80% (Aman)</span>
                <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-sky-500"></span> 60-79% (Sedang)</span>
                <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-amber-500"></span> 40-59% (Rentan)</span>
                <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-rose-500"></span> &lt; 40% (Kritis)</span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-slate-50/90 dark:bg-slate-900/60 border-b border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-400 font-bold uppercase tracking-wider font-mono-it">
                        <th class="py-3.5 px-4 w-12 text-center">#</th>
                        <th class="py-3.5 px-4">Instansi Pemerintah</th>
                        <th class="py-3.5 px-4 text-center">Tipe</th>
                        <th class="py-3.5 px-4 text-center">Perangkat</th>
                        <th class="py-3.5 px-4 text-center">Meja & Password</th>
                        <th class="py-3.5 px-4 text-center">Antivirus</th>
                        <th class="py-3.5 px-4 text-center">Sistem Operasi</th>
                        <th class="py-3.5 px-4 text-center">Fasilitas Fisik</th>
                        <th class="py-3.5 px-4 text-center">Skor Rata-Rata</th>
                        <th class="py-3.5 px-4 text-center">Status Risiko</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-slate-700 dark:text-slate-300">
                    @foreach($matrixData as $index => $item)
                    <tr class="hover:bg-blue-50/30 dark:hover:bg-slate-800/30 transition-colors">
                        <td class="py-3.5 px-4 text-center font-mono-it text-slate-400">
                            {{ $index + 1 }}
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="font-bold text-slate-900 dark:text-white">{{ $item['department']->name }}</div>
                            <div class="text-[10px] text-slate-400 font-mono-it">{{ $item['department']->code }}</div>
                        </td>
                        <td class="py-3.5 px-4 text-center whitespace-nowrap">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-blue-50 text-blue-700 dark:bg-blue-950/60 dark:text-cyan-400">
                                {{ $item['department']->type }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-center font-mono-it font-bold">
                            {{ $item['device_count'] }}
                        </td>

                        @if($item['device_count'] > 0)
                        <!-- Meja & Password -->
                        <td class="py-3.5 px-4 text-center">
                            <span class="inline-block px-2.5 py-1 rounded-lg text-xs font-mono-it font-bold text-white {{ $item['pass_score'] >= 80 ? 'bg-emerald-600' : ($item['pass_score'] >= 60 ? 'bg-sky-600' : ($item['pass_score'] >= 40 ? 'bg-amber-600' : 'bg-rose-600')) }}">
                                {{ $item['pass_score'] }}%
                            </span>
                        </td>

                        <!-- Antivirus -->
                        <td class="py-3.5 px-4 text-center">
                            <span class="inline-block px-2.5 py-1 rounded-lg text-xs font-mono-it font-bold text-white {{ $item['av_score'] >= 80 ? 'bg-emerald-600' : ($item['av_score'] >= 60 ? 'bg-sky-600' : ($item['av_score'] >= 40 ? 'bg-amber-600' : 'bg-rose-600')) }}">
                                {{ $item['av_score'] }}%
                            </span>
                        </td>

                        <!-- OS -->
                        <td class="py-3.5 px-4 text-center">
                            <span class="inline-block px-2.5 py-1 rounded-lg text-xs font-mono-it font-bold text-white {{ $item['os_score'] >= 80 ? 'bg-emerald-600' : ($item['os_score'] >= 60 ? 'bg-sky-600' : ($item['os_score'] >= 40 ? 'bg-amber-600' : 'bg-rose-600')) }}">
                                {{ $item['os_score'] }}%
                            </span>
                        </td>

                        <!-- Fasilitas Fisik -->
                        <td class="py-3.5 px-4 text-center">
                            <span class="inline-block px-2.5 py-1 rounded-lg text-xs font-mono-it font-bold text-white {{ $item['phy_score'] >= 80 ? 'bg-emerald-600' : ($item['phy_score'] >= 60 ? 'bg-sky-600' : ($item['phy_score'] >= 40 ? 'bg-amber-600' : 'bg-rose-600')) }}">
                                {{ $item['phy_score'] }}%
                            </span>
                        </td>

                        <!-- Skor Rata-Rata -->
                        <td class="py-3.5 px-4 text-center font-mono-it font-black text-sm text-slate-900 dark:text-white">
                            {{ $item['overall_score'] }}%
                        </td>

                        <!-- Status Risiko -->
                        <td class="py-3.5 px-4 text-center whitespace-nowrap">
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold {{ $item['risk_label'] === 'Aman' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-400' : ($item['risk_label'] === 'Sedang' ? 'bg-sky-100 text-sky-800 dark:bg-sky-950/60 dark:text-sky-400' : ($item['risk_label'] === 'Rentan' ? 'bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-400' : 'bg-rose-100 text-rose-800 dark:bg-rose-950/60 dark:text-rose-400')) }}">
                                {{ $item['risk_label'] }}
                            </span>
                        </td>
                        @else
                        <td colspan="4" class="py-3.5 px-4 text-center text-slate-400 italic">
                            Jadwal audit siap dilaksanakan
                        </td>
                        <td class="py-3.5 px-4 text-center font-mono-it text-slate-400">-</td>
                        <td class="py-3.5 px-4 text-center whitespace-nowrap">
                            <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400">
                                Terjadwal
                            </span>
                        </td>
                        @endif
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- OPD Readiness Cards Grid -->
    <div class="bg-white dark:bg-[#0b101c] p-6 rounded-2xl border border-slate-200/90 dark:border-slate-800/80 shadow-sm transition-colors space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-wider flex items-center gap-2">
                    <i class="fa-solid fa-layer-group text-blue-600 dark:text-cyan-400"></i>
                    <span>Ringkasan Kesiapan 8 Perangkat Daerah (OPD) Sasaran</span>
                </h3>
                <p class="text-xs text-slate-400 mt-0.5">Evaluasi status kepatuhan cyber per OPD di lingkungan Pemerintah Kabupaten Cirebon</p>
            </div>
            <span class="text-xs text-slate-400 font-mono-it">Total: {{ count($matrixData) }} OPD</span>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-2">
            @foreach($matrixData as $m)
            <div class="p-4 rounded-xl border text-center transition-all hover:scale-105 {{ $m['risk_label'] === 'Aman' ? 'bg-emerald-50/50 dark:bg-emerald-950/20 border-emerald-200 dark:border-emerald-800/40 text-emerald-800 dark:text-emerald-300' : ($m['risk_label'] === 'Sedang' ? 'bg-sky-50/50 dark:bg-sky-950/20 border-sky-200 dark:border-sky-800/40 text-sky-800 dark:text-sky-300' : ($m['risk_label'] === 'Rentan' ? 'bg-amber-50/50 dark:bg-amber-950/20 border-amber-200 dark:border-amber-800/40 text-amber-800 dark:text-amber-300' : ($m['risk_label'] === 'Kritis' ? 'bg-rose-50/50 dark:bg-rose-950/20 border-rose-200 dark:border-rose-900/40 text-rose-800 dark:text-rose-300' : 'bg-slate-50 dark:bg-slate-900/40 border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-400'))) }}">
                <div class="text-xs font-bold truncate" title="{{ $m['department']->name }}">
                    {{ $m['department']->code }}
                </div>
                <div class="text-[11px] text-slate-500 dark:text-slate-400 truncate mt-0.5">
                    {{ $m['department']->name }}
                </div>
                <div class="text-lg font-mono-it mt-2 flex items-center justify-center gap-1 font-black">
                    @if($m['overall_score'])
                        <span>{{ $m['overall_score'] }}%</span>
                        <span class="w-2 h-2 rounded-full {{ $m['risk_label'] === 'Aman' ? 'bg-emerald-500' : ($m['risk_label'] === 'Sedang' ? 'bg-sky-500' : ($m['risk_label'] === 'Rentan' ? 'bg-amber-500' : 'bg-rose-500')) }}"></span>
                    @else
                        <span class="text-xs font-medium text-slate-400">Siap Audit</span>
                    @endif
                </div>
                <div class="text-[10px] text-slate-400 font-mono-it mt-1">
                    {{ $m['device_count'] }} Perangkat Diaudit
                </div>
            </div>
            @endforeach
        </div>
    </div>

</div>
@endsection
