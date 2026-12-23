@extends('layouts.app')

@section('title', 'Manajemen Masalah & Pelacakan Perbaikan - Patroli Cyber TTIS')

@section('content')
<div class="space-y-6">

    <!-- Header Section -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 bg-white dark:bg-slate-800 p-6 rounded-2xl border border-slate-200/90 dark:border-slate-700 shadow-sm transition-colors">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-mono-it font-bold bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-400 border border-rose-200 dark:border-rose-900/50">
                    <i class="fa-solid fa-triangle-exclamation mr-1"></i> VULNERABILITY TRACKER
                </span>
                <span class="text-xs text-slate-400 dark:text-slate-500 font-mono-it">TTIS BSSN 2026</span>
            </div>
            <h1 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight flex items-center gap-3">
                <span>Manajemen Masalah & Pelacakan Perbaikan</span>
            </h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                Alur kerja tertutup <span class="font-semibold text-blue-600 dark:text-blue-400">Penemuan &rarr; Penugasan &rarr; Perbaikan &rarr; Verifikasi</span> sesuai standar penanganan insiden TTIS Diskominfo Kabupaten Cirebon.
            </p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('issues.create') }}" class="px-4 py-2.5 rounded-xl text-xs font-bold bg-blue-700 hover:bg-blue-800 text-white flex items-center gap-2 transition-all">
                <i class="fa-solid fa-plus"></i>
                <span>Catat Temuan Baru</span>
            </a>
            <a href="{{ route('risk_map.index') }}" class="px-4 py-2.5 rounded-xl text-xs font-bold bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700 flex items-center gap-2 transition-all">
                <i class="fa-solid fa-map-location-dot text-blue-600 dark:text-blue-400"></i>
                <span>Peta Risiko</span>
            </a>
        </div>
    </div>

    <!-- Quick Statistics KPI Cards -->
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
        <!-- Total Masalah -->
        <a href="{{ route('issues.index') }}" class="bg-white dark:bg-slate-800 p-4 rounded-xl border border-slate-200/90 dark:border-slate-700 shadow-sm hover:border-blue-500 transition-all">
            <div class="flex items-center justify-between text-slate-500 dark:text-slate-400 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider">Total Temuan</span>
                <i class="fa-solid fa-folder-open text-blue-600 dark:text-blue-400"></i>
            </div>
            <div class="text-2xl font-black text-slate-900 dark:text-white font-mono-it">{{ $totalIssues }}</div>
            <div class="text-[11px] text-slate-400 mt-1">Seluruh temuan terdata</div>
        </a>

        <!-- Kritis -->
        <a href="{{ route('issues.index', ['severity' => 'Kritis']) }}" class="bg-white dark:bg-slate-800 p-4 rounded-xl border border-rose-200 dark:border-rose-900/50 shadow-sm hover:ring-2 hover:ring-rose-500/30 transition-all">
            <div class="flex items-center justify-between text-rose-600 dark:text-rose-400 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider">Kritis Aktif</span>
                <i class="fa-solid fa-fire text-rose-500"></i>
            </div>
            <div class="text-2xl font-black text-rose-600 dark:text-rose-400 font-mono-it">{{ $criticalCount }}</div>
            <div class="text-[11px] text-rose-500/80 mt-1">Perlu mitigasi segera</div>
        </a>

        <!-- Overdue SLA -->
        <a href="{{ route('issues.index', ['overdue' => '1']) }}" class="bg-white dark:bg-slate-800 p-4 rounded-xl border border-amber-200 dark:border-amber-900/50 shadow-sm hover:ring-2 hover:ring-amber-500/30 transition-all">
            <div class="flex items-center justify-between text-amber-600 dark:text-amber-400 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider">Overdue SLA</span>
                <i class="fa-solid fa-clock-rotate-left text-amber-500"></i>
            </div>
            <div class="text-2xl font-black text-amber-600 dark:text-amber-400 font-mono-it">{{ $overdueCount }}</div>
            <div class="text-[11px] text-amber-500/80 mt-1">Melewati batas waktu</div>
        </a>

        <!-- Need Action (Baru & Diproses) -->
        <a href="{{ route('issues.index', ['status' => 'Baru']) }}" class="bg-white dark:bg-slate-800 p-4 rounded-xl border border-indigo-200 dark:border-indigo-900/50 shadow-sm hover:ring-2 hover:ring-indigo-500/30 transition-all">
            <div class="flex items-center justify-between text-indigo-600 dark:text-indigo-400 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider">Need Action</span>
                <i class="fa-solid fa-bolt text-indigo-500"></i>
            </div>
            <div class="text-2xl font-black text-indigo-600 dark:text-indigo-400 font-mono-it">{{ $needActionCount }}</div>
            <div class="text-[11px] text-indigo-500/80 mt-1">Belum tuntas diperbaiki</div>
        </a>

        <!-- Terverifikasi -->
        <a href="{{ route('issues.index', ['status' => 'Terverifikasi']) }}" class="bg-white dark:bg-slate-800 p-4 rounded-xl border border-emerald-200 dark:border-emerald-900/50 shadow-sm hover:ring-2 hover:ring-emerald-500/30 transition-all col-span-2 md:col-span-1">
            <div class="flex items-center justify-between text-emerald-600 dark:text-emerald-400 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider">Terverifikasi</span>
                <i class="fa-solid fa-circle-check text-emerald-500"></i>
            </div>
            <div class="text-2xl font-black text-emerald-600 dark:text-emerald-400 font-mono-it">{{ $resolvedCount }}</div>
            <div class="text-[11px] text-emerald-500/80 mt-1">Lulus audit ulang TTIS</div>
        </a>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="bg-white dark:bg-slate-800 p-5 rounded-2xl border border-slate-200/90 dark:border-slate-700 shadow-sm transition-colors">
        <form action="{{ route('issues.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-3">
            <!-- Search Keyword -->
            <div class="md:col-span-2 relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <label for="issueSearch" class="sr-only">Cari tiket masalah</label>
                <input id="issueSearch" type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode tiket, judul, perangkat, atau PIC..." 
                       class="w-full pl-9 pr-3 py-2 text-xs rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Filter Status -->
            <div>
                <label for="issueFilterStatus" class="sr-only">Filter Status</label>
                <select id="issueFilterStatus" name="status" class="w-full px-3 py-2 text-xs rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Status</option>
                    <option value="Baru" {{ request('status') == 'Baru' ? 'selected' : '' }}>🔴 Baru (Open)</option>
                    <option value="Diproses" {{ request('status') == 'Diproses' ? 'selected' : '' }}>🟡 Diproses (In Progress)</option>
                    <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>🔵 Selesai (Pending Verification)</option>
                    <option value="Terverifikasi" {{ request('status') == 'Terverifikasi' ? 'selected' : '' }}>🟢 Terverifikasi (Closed)</option>
                </select>
            </div>

            <!-- Filter Severity -->
            <div>
                <label for="issueFilterSeverity" class="sr-only">Filter Tingkat Keparahan</label>
                <select id="issueFilterSeverity" name="severity" class="w-full px-3 py-2 text-xs rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Tingkat Keparahan</option>
                    <option value="Kritis" {{ request('severity') == 'Kritis' ? 'selected' : '' }}>🚨 Kritis</option>
                    <option value="Tinggi" {{ request('severity') == 'Tinggi' ? 'selected' : '' }}>⚠️ Tinggi</option>
                    <option value="Sedang" {{ request('severity') == 'Sedang' ? 'selected' : '' }}>ℹ️ Sedang</option>
                    <option value="Rendah" {{ request('severity') == 'Rendah' ? 'selected' : '' }}>✅ Rendah</option>
                </select>
            </div>

            <!-- Submit & Reset -->
            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 px-4 py-2 text-xs font-bold bg-blue-600 hover:bg-blue-700 text-white rounded-xl transition-all">
                    Filter
                </button>
                <a href="{{ route('issues.index') }}" class="px-3 py-2 text-xs text-slate-500 hover:text-slate-800 dark:hover:text-white bg-slate-100 dark:bg-slate-800 rounded-xl transition-all" title="Reset Filter">
                    <i class="fa-solid fa-arrows-rotate"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Data Table -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/90 dark:border-slate-700 shadow-sm overflow-hidden transition-colors">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-slate-50/90 dark:bg-slate-900/60 border-b border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-400 font-bold uppercase tracking-wider font-mono-it">
                        <th class="py-3.5 px-4 w-12 text-center">#</th>
                        <th class="py-3.5 px-4">Kode Tiket</th>
                        <th class="py-3.5 px-4">Instansi & Perangkat</th>
                        <th class="py-3.5 px-4">Kategori & Masalah</th>
                        <th class="py-3.5 px-4 text-center">Keparahan</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-4">Tenggat Waktu / SLA</th>
                        <th class="py-3.5 px-4 text-center w-24">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/70 text-slate-700 dark:text-slate-300">
                    @forelse($issues as $index => $issue)
                    <tr class="hover:bg-blue-50/40 dark:hover:bg-slate-800/40 transition-colors">
                        <td class="py-3.5 px-4 text-center font-mono-it text-slate-400">
                            {{ $issues->firstItem() + $index }}
                        </td>
                        <td class="py-3.5 px-4 font-mono-it font-bold whitespace-nowrap">
                            <a href="{{ route('issues.show', $issue->id) }}" class="text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:underline">
                                {{ $issue->issue_code }}
                            </a>
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="font-bold text-slate-900 dark:text-white">{{ $issue->department->name ?? '-' }}</div>
                            <div class="text-[11px] text-slate-400 truncate max-w-xs">{{ $issue->device_info ?? '-' }}</div>
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="inline-block px-2 py-0.5 rounded text-[10px] font-mono-it font-semibold bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300 mb-1">
                                {{ $issue->category }}
                            </span>
                            <div class="font-medium text-slate-800 dark:text-slate-200 line-clamp-1">{{ $issue->title }}</div>
                        </td>
                        <td class="py-3.5 px-4 text-center whitespace-nowrap">
                            @if($issue->severity === 'Kritis')
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-100 text-rose-700 dark:bg-rose-950/60 dark:text-rose-400 border border-rose-200 dark:border-rose-900/50">
                                    🚨 Kritis
                                </span>
                            @elseif($issue->severity === 'Tinggi')
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:text-amber-400 border border-amber-200 dark:border-amber-900/50">
                                    ⚠️ Tinggi
                                </span>
                            @elseif($issue->severity === 'Sedang')
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-sky-100 text-sky-700 dark:bg-sky-950/60 dark:text-sky-400 border border-sky-200 dark:border-sky-900/50">
                                    ℹ️ Sedang
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400 border border-slate-200 dark:border-slate-700">
                                    Rendah
                                </span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-center whitespace-nowrap">
                            @if($issue->status === 'Baru')
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 dark:bg-rose-950/50 dark:text-rose-400 border border-rose-200 dark:border-rose-900/40">
                                    ● Baru
                                </span>
                            @elseif($issue->status === 'Diproses')
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 dark:bg-amber-950/50 dark:text-amber-400 border border-amber-200 dark:border-amber-900/40">
                                    ● Diproses
                                </span>
                            @elseif($issue->status === 'Selesai')
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-blue-50 text-blue-700 dark:bg-blue-950/50 dark:text-blue-400 border border-blue-200 dark:border-blue-900/40">
                                    ● Selesai
                                </span>
                            @elseif($issue->status === 'Terverifikasi')
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-900/40">
                                    ✓ Terverifikasi
                                </span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            @if($issue->is_overdue)
                                <div class="text-rose-600 dark:text-rose-400 font-bold flex items-center gap-1.5">
                                    <i class="fa-solid fa-triangle-exclamation"></i>
                                    <span>{{ $issue->sla_text }}</span>
                                </div>
                                <div class="text-[10px] text-slate-400">Due: {{ $issue->due_date ? $issue->due_date->format('d M Y') : '-' }}</div>
                            @elseif(in_array($issue->status, ['Selesai', 'Terverifikasi']))
                                <div class="text-emerald-600 dark:text-emerald-400 font-semibold flex items-center gap-1.5">
                                    <i class="fa-solid fa-check-double"></i>
                                    <span>Tuntas</span>
                                </div>
                                <div class="text-[10px] text-slate-400">Selesai: {{ $issue->resolved_at ? $issue->resolved_at->format('d M Y') : '-' }}</div>
                            @else
                                <div class="text-slate-700 dark:text-slate-300 font-medium">
                                    {{ $issue->sla_text }}
                                </div>
                                <div class="text-[10px] text-slate-400">Due: {{ $issue->due_date ? $issue->due_date->format('d M Y') : '-' }}</div>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-center whitespace-nowrap">
                            <a href="{{ route('issues.show', $issue->id) }}" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-blue-50 text-blue-700 hover:bg-blue-600 hover:text-white dark:bg-slate-800 dark:text-blue-400 dark:hover:bg-blue-700 dark:hover:text-white transition-all inline-flex items-center gap-1.5">
                                <span>Detail</span>
                                <i class="fa-solid fa-arrow-right text-[10px]"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="py-12 text-center text-slate-400">
                            <i class="fa-solid fa-clipboard-check text-4xl mb-3 text-slate-300 dark:text-slate-600"></i>
                            <div class="text-sm font-semibold">Tidak ada temuan masalah yang sesuai kriteria filter.</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($issues->hasPages())
        <div class="p-4 border-t border-slate-200 dark:border-slate-700">
            {{ $issues->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
