@extends('layouts.app')

@section('title', 'Data Dinas & Organisasi Perangkat Daerah (OPD)')
@section('page_heading', 'Manajemen Dinas & OPD')
@section('page_subheading', 'Daftar perangkat daerah sasaran patroli cyber TTIS Kabupaten Cirebon')

@section('content')
<div class="space-y-6">

    <!-- Top Action & Search Bar -->
    <div class="bg-white dark:bg-[#0e1626] rounded-2xl p-5 border border-slate-200/80 dark:border-slate-800 shadow-sm flex flex-col md:flex-row items-center justify-between gap-4 transition-colors">
        <!-- Search Form -->
        <form method="GET" action="{{ route('departments.index') }}" class="w-full md:w-96 flex items-center gap-2">
            <div class="relative w-full">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama dinas atau PIC..." 
                    class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-sm focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-all bg-slate-50 dark:bg-[#090e1a] text-slate-800 dark:text-slate-100 placeholder-slate-400 focus:bg-white dark:focus:bg-[#090e1a] font-mono-it">
            </div>
            @if($search)
                <a href="{{ route('departments.index') }}" class="p-2.5 rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-500 dark:text-slate-400 text-sm transition-colors">
                    <i class="fa-solid fa-xmark"></i>
                </a>
            @endif
            <button type="submit" class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 dark:bg-cyan-600 dark:hover:bg-cyan-500 text-white rounded-xl text-sm font-semibold shadow-sm transition-all font-mono-it">
                Cari
            </button>
        </form>

        <!-- Actions -->
        <div class="flex items-center gap-3 w-full md:w-auto justify-between md:justify-end">
            <span class="text-xs text-slate-500 dark:text-slate-400 font-mono-it">
                Total: <strong>{{ $departments->total() }}</strong> Dinas & OPD
            </span>

            <a href="{{ route('departments.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-blue-600 to-cyan-600 hover:from-blue-700 hover:to-cyan-700 text-white rounded-xl text-xs font-bold shadow-md shadow-blue-500/20 transition-all">
                <i class="fa-solid fa-plus-circle"></i>
                <span>Tambah Dinas</span>
            </a>
        </div>
    </div>

    <!-- Departments Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
        @forelse($departments as $dept)
            @php
                $avgScore = $dept->average_compliance;
                $scoreColor = $avgScore >= 80 
                    ? 'text-emerald-700 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/50 border-emerald-200 dark:border-emerald-800/60' 
                    : ($avgScore >= 60 
                        ? 'text-amber-700 dark:text-amber-400 bg-amber-50 dark:bg-amber-950/50 border-amber-200 dark:border-amber-800/60' 
                        : ($avgScore > 0 ? 'text-rose-700 dark:text-rose-400 bg-rose-50 dark:bg-rose-950/50 border-rose-200 dark:border-rose-800/60' : 'text-slate-500 bg-slate-50 dark:bg-slate-800 border-slate-200 dark:border-slate-700'));
                $progressBarColor = $avgScore >= 80 ? 'bg-emerald-500' : ($avgScore >= 60 ? 'bg-amber-500' : ($avgScore > 0 ? 'bg-rose-500' : 'bg-slate-300'));
            @endphp
            <div class="bg-white dark:bg-[#0e1626] rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm hover:shadow-md transition-all flex flex-col justify-between overflow-hidden group">
                <!-- Card Header -->
                <div class="p-6">
                    <div class="flex items-start justify-between gap-3">
                        <div class="w-12 h-12 rounded-xl bg-blue-50 dark:bg-blue-950/40 text-blue-600 dark:text-cyan-400 border border-blue-100 dark:border-cyan-500/20 flex items-center justify-center text-xl font-bold flex-shrink-0 group-hover:bg-blue-600 dark:group-hover:bg-cyan-600 group-hover:text-white transition-all">
                            <i class="fa-solid fa-building-columns"></i>
                        </div>
                        <div class="text-right">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-mono-it font-extrabold uppercase tracking-wide border {{ $scoreColor }} block">
                                {{ $avgScore > 0 ? "Skor: {$avgScore}%" : "Belum Diaudit" }}
                            </span>
                            <span class="text-[9px] font-bold uppercase tracking-wider text-slate-400 mt-1 block">
                                {{ strtoupper($dept->type) }}
                            </span>
                        </div>
                    </div>

                    <div class="mt-4">
                        <span class="text-xs font-mono-it font-bold text-blue-600 dark:text-cyan-400 tracking-wider uppercase">{{ $dept->code }}</span>
                        <h3 class="text-base font-bold text-slate-900 dark:text-white mt-0.5 group-hover:text-blue-600 dark:group-hover:text-cyan-400 transition-colors">
                            {{ $dept->name }}
                        </h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 line-clamp-2">
                            {{ $dept->description ?: 'Organisasi Perangkat Daerah sasaran patroli cyber TTIS Diskominfo.' }}
                        </p>
                    </div>

                    <!-- Compliance Progress Bar -->
                    <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-800">
                        <div class="flex items-center justify-between text-xs mb-1">
                            <span class="text-slate-500 dark:text-slate-400 font-medium">Tingkat Kepatuhan</span>
                            <span class="font-bold font-mono-it text-slate-800 dark:text-slate-200">{{ $avgScore }}%</span>
                        </div>
                        <div class="w-full h-2 bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
                            <div class="h-full {{ $progressBarColor }} rounded-full" style="width: {{ $avgScore }}%"></div>
                        </div>
                    </div>

                    <!-- Metadata -->
                    <div class="mt-4 space-y-1.5 text-xs text-slate-600 dark:text-slate-400">
                        <div class="flex items-center justify-between">
                            <span class="flex items-center gap-2">
                                <i class="fa-solid fa-laptop-file w-4 text-slate-400"></i>
                                <span><strong class="font-mono-it text-slate-800 dark:text-slate-200">{{ $dept->checklists_count }}</strong> Perangkat</span>
                            </span>

                            @if($dept->unresolved_issues_count > 0)
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-400">
                                    {{ $dept->unresolved_issues_count }} Tiket Masalah
                                </span>
                            @endif
                        </div>

                        @if($dept->it_pic_name)
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-user-shield w-4 text-blue-500"></i>
                                <span>PIC IT: {{ $dept->it_pic_name }}</span>
                            </div>
                        @elseif($dept->head_of_department)
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-user-tie w-4 text-slate-400"></i>
                                <span>Pimpinan: {{ $dept->head_of_department }}</span>
                            </div>
                        @endif

                        @if($dept->address)
                            <div class="flex items-center gap-2 truncate">
                                <i class="fa-solid fa-location-dot w-4 text-slate-400"></i>
                                <span class="truncate">{{ $dept->address }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Card Actions -->
                <div class="px-6 py-3.5 bg-slate-50 dark:bg-[#090e1a]/80 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between">
                    <a href="{{ route('departments.show', $dept) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-blue-600 dark:text-cyan-400 hover:text-blue-800 dark:hover:text-cyan-300 font-mono-it">
                        <span>Lihat Audit ({{ $dept->checklists_count }})</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                    <div class="flex items-center gap-2">
                        <a href="{{ route('departments.edit', $dept) }}" class="p-2 text-slate-500 dark:text-slate-400 hover:text-blue-600 dark:hover:text-cyan-400 hover:bg-white dark:hover:bg-slate-800 rounded-lg border border-transparent hover:border-slate-200 dark:hover:border-slate-700 transition-all text-xs" title="Edit Dinas">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>

                        <form method="POST" action="{{ route('departments.destroy', $dept) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus {{ $dept->name }} beserta seluruh data auditnya?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 text-slate-500 dark:text-slate-400 hover:text-rose-600 hover:bg-white dark:hover:bg-slate-800 rounded-lg border border-transparent hover:border-slate-200 dark:hover:border-slate-700 transition-all text-xs" title="Hapus Dinas">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white dark:bg-[#0e1626] rounded-2xl p-12 text-center border border-slate-200 dark:border-slate-800 transition-colors">
                <div class="w-16 h-16 rounded-full bg-blue-50 dark:bg-blue-950/40 text-blue-600 dark:text-cyan-400 flex items-center justify-center text-2xl mx-auto mb-3 border border-blue-100 dark:border-cyan-500/20">
                    <i class="fa-solid fa-building-circle-xmark"></i>
                </div>
                <h4 class="text-base font-bold text-slate-900 dark:text-white">Tidak ada data dinas ditemukan</h4>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Coba gunakan kata kunci lain atau tambahkan data baru.</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $departments->links() }}
    </div>

</div>
@endsection
