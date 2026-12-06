@extends('layouts.app')

@section('title', 'Dasbor Peringatan Dini & SLA - Patroli Cyber TTIS')

@section('content')
<div class="space-y-6">

    <!-- Header Section -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 bg-white dark:bg-[#0b101c] p-6 rounded-2xl border border-slate-200/90 dark:border-slate-800/80 shadow-sm transition-colors">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-mono-it font-bold bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-400 border border-rose-200 dark:border-rose-900/50">
                    <i class="fa-solid fa-bell mr-1 animate-pulse"></i> EARLY WARNING SYSTEM (EWS)
                </span>
                <span class="text-xs text-slate-400 dark:text-slate-500 font-mono-it">SLA Monitor 2026</span>
            </div>
            <h1 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight flex items-center gap-3">
                <span>Dasbor Peringatan Dini & Pelacakan SLA</span>
            </h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                Sistem peringatan dini otomatis untuk mendeteksi kerentanan kritis, batas waktu perbaikan terlampaui (*Overdue SLA*), dan jadwal audit mendatang.
            </p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('issues.index', ['overdue' => '1']) }}" class="px-4 py-2.5 rounded-xl text-xs font-bold bg-amber-500 hover:bg-amber-600 text-white shadow-md shadow-amber-500/25 flex items-center gap-2 transition-all">
                <i class="fa-solid fa-clock-rotate-left"></i>
                <span>Tinjau Tiket Overdue</span>
            </a>
            <a href="{{ route('issues.index') }}" class="px-4 py-2.5 rounded-xl text-xs font-bold bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700 flex items-center gap-2 transition-all">
                <i class="fa-solid fa-list-check text-blue-600 dark:text-cyan-400"></i>
                <span>Semua Temuan</span>
            </a>
        </div>
    </div>

    <!-- SLA Health Metric Banner -->
    <div class="bg-gradient-to-r from-blue-900/10 via-cyan-900/10 to-indigo-900/10 dark:from-blue-950/40 dark:via-cyan-950/40 dark:to-indigo-950/40 p-6 rounded-2xl border border-blue-200/80 dark:border-blue-900/60 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="space-y-1">
            <span class="text-xs font-mono-it font-bold text-blue-600 dark:text-cyan-400 uppercase tracking-wider">
                [ INDIKATOR KESIAPAN TTIS KABUPATEN CIREBON ]
            </span>
            <h3 class="text-lg font-black text-slate-900 dark:text-white">
                Rasio Penyelesaian Insiden & Mitigasi Risiko: <span class="text-blue-600 dark:text-cyan-400 font-mono-it">{{ $slaRate }}%</span>
            </h3>
            <p class="text-xs text-slate-500 dark:text-slate-400 max-w-2xl">
                BSSN mencatat bahwa pada sektor pemda, 23% indikasi insiden cyber masih berstatus *Need Action*. Dasbor ini memastikan setiap temuan memiliki penanggung jawab dan tenggat waktu perbaikan yang ketat.
            </p>
        </div>

        <div class="flex items-center gap-4 flex-shrink-0">
            <div class="text-center p-3 rounded-xl bg-white dark:bg-[#080c16] border border-slate-200 dark:border-slate-800 shadow-sm min-w-[100px]">
                <div class="text-2xl font-black text-rose-600 dark:text-rose-400 font-mono-it">{{ $criticalIssues->count() }}</div>
                <div class="text-[10px] text-slate-400 font-bold uppercase mt-0.5">Kritis Aktif</div>
            </div>
            <div class="text-center p-3 rounded-xl bg-white dark:bg-[#080c16] border border-slate-200 dark:border-slate-800 shadow-sm min-w-[100px]">
                <div class="text-2xl font-black text-amber-600 dark:text-amber-400 font-mono-it">{{ $overdueIssues->count() }}</div>
                <div class="text-[10px] text-slate-400 font-bold uppercase mt-0.5">Overdue SLA</div>
            </div>
            <div class="text-center p-3 rounded-xl bg-white dark:bg-[#080c16] border border-slate-200 dark:border-slate-800 shadow-sm min-w-[100px]">
                <div class="text-2xl font-black text-indigo-600 dark:text-indigo-400 font-mono-it">{{ $needActionIssues->count() }}</div>
                <div class="text-[10px] text-slate-400 font-bold uppercase mt-0.5">Need Action</div>
            </div>
        </div>
    </div>

    <!-- Alert Sections Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- 1. Peringatan Temuan Kritis (Urgent Attention < 48 Jam) -->
        <div class="bg-white dark:bg-[#0b101c] p-6 rounded-2xl border border-rose-200/90 dark:border-rose-900/60 shadow-sm transition-colors space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-rose-100 dark:border-rose-900/40">
                <div class="flex items-center gap-2 text-rose-600 dark:text-rose-400 font-bold text-xs uppercase tracking-wider">
                    <i class="fa-solid fa-fire text-base animate-pulse"></i>
                    <span>KERENTANAN TINGKAT KRITIS AKTIF</span>
                </div>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-mono-it font-bold bg-rose-100 text-rose-700 dark:bg-rose-950/80 dark:text-rose-400">
                    {{ $criticalIssues->count() }} Temuan
                </span>
            </div>

            <div class="space-y-3">
                @forelse($criticalIssues->take(6) as $c)
                <div class="p-3.5 rounded-xl bg-rose-50/50 dark:bg-rose-950/20 border border-rose-200/60 dark:border-rose-900/40 flex items-start justify-between gap-3">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <span class="font-mono-it font-bold text-xs text-rose-600 dark:text-rose-400">{{ $c->issue_code }}</span>
                            <span class="text-[10px] px-1.5 py-0.5 rounded bg-rose-100 text-rose-700 dark:bg-rose-900/50 dark:text-rose-300 font-semibold">
                                {{ $c->category }}
                            </span>
                        </div>
                        <div class="text-xs font-bold text-slate-900 dark:text-white">{{ $c->title }}</div>
                        <div class="text-[11px] text-slate-500 dark:text-slate-400">
                            {{ $c->department->name ?? '-' }} &bull; PIC: <span class="font-medium text-slate-700 dark:text-slate-300">{{ $c->assigned_to ?? 'Belum Ditugaskan' }}</span>
                        </div>
                    </div>

                    <a href="{{ route('issues.show', $c->id) }}" class="px-2.5 py-1.5 rounded-lg text-xs font-bold bg-rose-600 hover:bg-rose-700 text-white flex-shrink-0 transition-colors">
                        Tindak Lanjut
                    </a>
                </div>
                @empty
                <div class="text-center py-8 text-slate-400 text-xs">
                    <i class="fa-solid fa-shield-check text-3xl text-emerald-500 mb-2"></i>
                    <div>Tidak ada kerentanan tingkat kritis yang belum teratasi.</div>
                </div>
                @endforelse
            </div>
        </div>

        <!-- 2. Peringatan Melewati Batas Waktu (Overdue SLA) -->
        <div class="bg-white dark:bg-[#0b101c] p-6 rounded-2xl border border-amber-200/90 dark:border-amber-900/60 shadow-sm transition-colors space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-amber-100 dark:border-amber-900/40">
                <div class="flex items-center gap-2 text-amber-600 dark:text-amber-400 font-bold text-xs uppercase tracking-wider">
                    <i class="fa-solid fa-clock-rotate-left text-base"></i>
                    <span>PERBAIKAN MELEWATI BATAS WAKTU (OVERDUE)</span>
                </div>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-mono-it font-bold bg-amber-100 text-amber-700 dark:bg-amber-950/80 dark:text-amber-400">
                    {{ $overdueIssues->count() }} Temuan
                </span>
            </div>

            <div class="space-y-3">
                @forelse($overdueIssues->take(6) as $o)
                <div class="p-3.5 rounded-xl bg-amber-50/50 dark:bg-amber-950/20 border border-amber-200/60 dark:border-amber-900/40 flex items-start justify-between gap-3">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <span class="font-mono-it font-bold text-xs text-amber-600 dark:text-amber-400">{{ $o->issue_code }}</span>
                            <span class="text-[10px] text-rose-600 dark:text-rose-400 font-bold font-mono-it flex items-center gap-1">
                                <i class="fa-solid fa-triangle-exclamation"></i>
                                <span>{{ $o->sla_text }}</span>
                            </span>
                        </div>
                        <div class="text-xs font-bold text-slate-900 dark:text-white">{{ $o->title }}</div>
                        <div class="text-[11px] text-slate-500 dark:text-slate-400">
                            {{ $o->department->name ?? '-' }} &bull; Tenggat: {{ $o->due_date ? $o->due_date->format('d M Y') : '-' }}
                        </div>
                    </div>

                    <a href="{{ route('issues.show', $o->id) }}" class="px-2.5 py-1.5 rounded-lg text-xs font-bold bg-amber-500 hover:bg-amber-600 text-white flex-shrink-0 transition-colors">
                        Eskalasi
                    </a>
                </div>
                @empty
                <div class="text-center py-8 text-slate-400 text-xs">
                    <i class="fa-solid fa-clock-check text-3xl text-emerald-500 mb-2"></i>
                    <div>Seluruh perbaikan berjalan sesuai tenggat waktu yang ditetapkan.</div>
                </div>
                @endforelse
            </div>
        </div>

    </div>

    <!-- 3. Jadwal Patroli Mendatang & Pengingat Lapangan -->
    <div class="bg-white dark:bg-[#0b101c] p-6 rounded-2xl border border-slate-200/90 dark:border-slate-800/80 shadow-sm transition-colors space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-800">
            <div class="flex items-center gap-2 text-blue-600 dark:text-cyan-400 font-bold text-xs uppercase tracking-wider">
                <i class="fa-solid fa-calendar-check text-base"></i>
                <span>JADWAL PATROLI CYBER MENDATANG (SIAP EKSEKUSI)</span>
            </div>
            <a href="{{ route('schedules.index') }}" class="text-xs text-blue-600 dark:text-cyan-400 hover:underline font-bold">
                Lihat Kalender Lengkap &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @forelse($upcomingSchedules as $s)
            <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 flex items-center justify-between">
                <div class="space-y-1">
                    <div class="flex items-center gap-2">
                        <span class="px-2 py-0.5 rounded text-[10px] font-mono-it font-bold bg-blue-100 text-blue-800 dark:bg-blue-900/60 dark:text-cyan-300">
                            {{ $s->date_label }} ({{ $s->day_name }})
                        </span>
                        <span class="text-[10px] font-bold text-purple-600 dark:text-purple-400 font-mono-it">
                            PIC: {{ $s->team->name ?? 'TIM TTIS' }}
                        </span>
                    </div>
                    <div class="text-sm font-bold text-slate-900 dark:text-white">{{ $s->department->name ?? '-' }}</div>
                    <div class="text-[11px] text-slate-400">{{ $s->department->address ?? '-' }}</div>
                </div>

                <a href="{{ route('checklists.create') }}" class="px-3 py-2 rounded-xl text-xs font-bold bg-gradient-to-r from-blue-600 to-cyan-600 hover:from-blue-700 hover:to-cyan-700 text-white shadow-sm flex items-center gap-1.5">
                    <i class="fa-solid fa-play"></i>
                    <span>Mulai Audit</span>
                </a>
            </div>
            @empty
            <div class="col-span-2 text-center py-6 text-slate-400 text-xs">
                Seluruh jadwal patroli cyber telah selesai dilaksanakan.
            </div>
            @endforelse
        </div>
    </div>

</div>
@endsection
