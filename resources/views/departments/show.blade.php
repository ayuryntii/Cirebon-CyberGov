@extends('layouts.app')

@section('title', 'Detail Dinas: ' . $department->name)
@section('page_heading', $department->name . ' (' . $department->code . ')')
@section('page_subheading', 'Profil & Hasil Audit Patroli Cyber TTIS')

@section('content')
<div class="space-y-6">

    <!-- Department Header Info Card -->
    <div class="bg-white dark:bg-[#0e1626] rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm p-6 transition-colors">
        <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
            <div class="flex items-start gap-4">
                <div class="w-16 h-16 rounded-2xl bg-blue-600 dark:bg-cyan-600 text-white flex items-center justify-center text-3xl font-extrabold shadow-lg shadow-blue-500/20 dark:shadow-cyan-500/20 flex-shrink-0">
                    <i class="fa-solid fa-building-columns"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-md bg-blue-100 dark:bg-cyan-950/60 text-blue-800 dark:text-cyan-300 text-xs font-mono-it font-bold uppercase border border-blue-200 dark:border-cyan-500/30">{{ $department->code }}</span>
                        <span class="text-xs text-slate-400">•</span>
                        <span class="text-xs text-slate-500 dark:text-slate-400 font-mono-it">Terdaftar sejak {{ $department->created_at->format('d M Y') }}</span>
                    </div>
                    <h2 class="text-2xl font-black text-slate-900 dark:text-white mt-1">{{ $department->name }}</h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 max-w-2xl">
                        {{ $department->description ?: 'Organisasi Perangkat Daerah sasaran patroli cyber TTIS Diskominfo.' }}
                    </p>

                    <div class="flex flex-wrap items-center gap-4 mt-3 text-xs text-slate-600 dark:text-slate-400">
                        @if($department->head_of_department)
                            <span class="flex items-center gap-1.5 font-medium"><i class="fa-solid fa-user-tie text-slate-400 dark:text-slate-500"></i> Kepala: <strong class="text-slate-800 dark:text-slate-200">{{ $department->head_of_department }}</strong></span>
                        @endif
                        @if($department->phone)
                            <span class="flex items-center gap-1.5"><i class="fa-solid fa-phone text-slate-400 dark:text-slate-500"></i> <span class="font-mono-it">{{ $department->phone }}</span></span>
                        @endif
                        @if($department->email)
                            <span class="flex items-center gap-1.5"><i class="fa-solid fa-envelope text-slate-400 dark:text-slate-500"></i> <span class="font-mono-it">{{ $department->email }}</span></span>
                        @endif
                        @if($department->address)
                            <span class="flex items-center gap-1.5"><i class="fa-solid fa-location-dot text-slate-400 dark:text-slate-500"></i> {{ $department->address }}</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Score Summary Widget -->
            <div class="flex flex-wrap items-center gap-4 w-full lg:w-auto pt-4 lg:pt-0 border-t lg:border-t-0 border-slate-100 dark:border-slate-800">
                <div class="bg-slate-50 dark:bg-[#090e1a] border border-slate-200 dark:border-slate-800 rounded-xl p-4 text-center min-w-[130px]">
                    <span class="text-[11px] font-mono-it font-bold uppercase text-slate-500 dark:text-slate-400">Skor Kepatuhan</span>
                    <div class="text-2xl font-mono-it font-extrabold {{ $avgScore >= 80 ? 'text-emerald-600 dark:text-emerald-400' : ($avgScore >= 60 ? 'text-amber-600 dark:text-amber-400' : 'text-rose-600 dark:text-rose-400') }} mt-0.5">
                        {{ $avgScore }}%
                    </div>
                    <span class="text-[10px] text-slate-400 dark:text-slate-500">Rata-rata 11 poin</span>
                </div>

                <div class="bg-slate-50 dark:bg-[#090e1a] border border-slate-200 dark:border-slate-800 rounded-xl p-4 text-center min-w-[130px]">
                    <span class="text-[11px] font-mono-it font-bold uppercase text-slate-500 dark:text-slate-400">Perangkat Diaudit</span>
                    <div class="text-2xl font-mono-it font-extrabold text-slate-900 dark:text-white mt-0.5">
                        {{ $totalDevices }}
                    </div>
                    <span class="text-[10px] text-slate-400 dark:text-slate-500">PC & Laptop</span>
                </div>

                <div class="flex flex-col gap-2">
                    <a href="{{ route('checklists.create', ['department_id' => $department->id]) }}" class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 dark:bg-cyan-600 dark:hover:bg-cyan-500 text-white rounded-xl text-xs font-bold shadow-md shadow-blue-500/20 transition-all font-mono-it">
                        <i class="fa-solid fa-plus-circle"></i>
                        <span>Input Audit Pegawai</span>
                    </a>
                    <a href="{{ route('departments.edit', $department) }}" class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 rounded-xl text-xs font-semibold border border-slate-200 dark:border-slate-700 transition-all font-mono-it">
                        <i class="fa-solid fa-pen-to-square"></i>
                        <span>Edit Profil Dinas</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Risk Distribution Pill Strip -->
        <div class="mt-6 pt-5 border-t border-slate-100 dark:border-slate-800 grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
            <div class="bg-emerald-50/70 dark:bg-emerald-950/30 border border-emerald-200/80 dark:border-emerald-800/50 rounded-xl p-3 flex items-center justify-between">
                <div>
                    <span class="text-emerald-800 dark:text-emerald-300 font-semibold block">Aman (≥85%)</span>
                    <span class="text-lg font-mono-it font-black text-emerald-700 dark:text-emerald-400">{{ $safeCount }}</span>
                </div>
                <i class="fa-solid fa-circle-check text-emerald-500 text-xl"></i>
            </div>

            <div class="bg-sky-50/70 dark:bg-cyan-950/30 border border-sky-200/80 dark:border-cyan-800/50 rounded-xl p-3 flex items-center justify-between">
                <div>
                    <span class="text-sky-800 dark:text-cyan-300 font-semibold block">Sedang (65-84%)</span>
                    <span class="text-lg font-mono-it font-black text-sky-700 dark:text-cyan-400">{{ $mediumCount }}</span>
                </div>
                <i class="fa-solid fa-shield text-sky-500 dark:text-cyan-400 text-xl"></i>
            </div>

            <div class="bg-amber-50/70 dark:bg-amber-950/30 border border-amber-200/80 dark:border-amber-800/50 rounded-xl p-3 flex items-center justify-between">
                <div>
                    <span class="text-amber-800 dark:text-amber-300 font-semibold block">Rentan (45-64%)</span>
                    <span class="text-lg font-mono-it font-black text-amber-700 dark:text-amber-400">{{ $vulnerableCount }}</span>
                </div>
                <i class="fa-solid fa-triangle-exclamation text-amber-500 text-xl"></i>
            </div>

            <div class="bg-rose-50/70 dark:bg-rose-950/30 border border-rose-200/80 dark:border-rose-800/50 rounded-xl p-3 flex items-center justify-between">
                <div>
                    <span class="text-rose-800 dark:text-rose-300 font-semibold block">Kritis (<45%)</span>
                    <span class="text-lg font-mono-it font-black text-rose-700 dark:text-rose-400">{{ $criticalCount }}</span>
                </div>
                <i class="fa-solid fa-circle-exclamation text-rose-500 text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Security Issues Table for this Department -->
    @if($department->securityIssues->count() > 0)
    <div class="bg-white dark:bg-[#0e1626] rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm p-6 transition-colors">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-5">
            <div>
                <div class="flex items-center gap-2">
                    <span class="text-xs font-mono-it font-bold uppercase tracking-wider text-rose-600 dark:text-rose-400">
                        [ TIKET TEMUAN & STATUS PERBAIKAN ]
                    </span>
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-700 dark:bg-rose-950/80 dark:text-rose-400">
                        {{ $department->securityIssues->count() }} Temuan Terdata
                    </span>
                </div>
                <h3 class="text-base font-bold text-slate-900 dark:text-white mt-1">Daftar Masalah Keamanan & Tindak Lanjut Instansi</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400">Status penanganan masalah oleh kontak IT {{ $department->name }}</p>
            </div>

            <a href="{{ route('issues.create', ['department_id' => $department->id]) }}" class="px-3.5 py-2 bg-gradient-to-r from-blue-600 to-cyan-600 hover:from-blue-700 hover:to-cyan-700 text-white text-xs font-bold rounded-xl shadow-sm transition-all inline-flex items-center gap-1.5 font-mono-it">
                <i class="fa-solid fa-plus-circle"></i> Tambah Temuan
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50 dark:bg-[#090e1a] text-slate-600 dark:text-slate-300 uppercase tracking-wider font-bold border-b border-slate-200 dark:border-slate-800 font-mono-it text-[11px]">
                        <th class="py-3 px-3">Kode Tiket</th>
                        <th class="py-3 px-3">Kategori</th>
                        <th class="py-3 px-3">Judul Masalah</th>
                        <th class="py-3 px-3 text-center">Keparahan</th>
                        <th class="py-3 px-3 text-center">Status</th>
                        <th class="py-3 px-3">SLA / Tenggat</th>
                        <th class="py-3 px-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-slate-700 dark:text-slate-300">
                    @foreach($department->securityIssues as $iss)
                    <tr class="hover:bg-slate-50/60 dark:hover:bg-slate-800/40 transition-colors">
                        <td class="py-3 px-3 font-mono-it font-bold text-blue-600 dark:text-cyan-400">
                            <a href="{{ route('issues.show', $iss->id) }}">{{ $iss->issue_code }}</a>
                        </td>
                        <td class="py-3 px-3">
                            <span class="px-2 py-0.5 rounded text-[10px] font-mono-it bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400">
                                {{ $iss->category }}
                            </span>
                        </td>
                        <td class="py-3 px-3">
                            <div class="font-bold text-slate-900 dark:text-white">{{ $iss->title }}</div>
                            <div class="text-[10px] text-slate-400">{{ $iss->device_info }}</div>
                        </td>
                        <td class="py-3 px-3 text-center">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $iss->severity === 'Kritis' ? 'bg-rose-100 text-rose-700 dark:bg-rose-950/80 dark:text-rose-400' : ($iss->severity === 'Tinggi' ? 'bg-amber-100 text-amber-700 dark:bg-amber-950/80 dark:text-amber-400' : 'bg-sky-100 text-sky-700 dark:bg-sky-950/80 dark:text-sky-400') }}">
                                {{ $iss->severity }}
                            </span>
                        </td>
                        <td class="py-3 px-3 text-center">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $iss->status === 'Terverifikasi' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-400' : ($iss->status === 'Selesai' ? 'bg-blue-100 text-blue-800 dark:bg-blue-950/60 dark:text-blue-400' : ($iss->status === 'Diproses' ? 'bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-400' : 'bg-rose-100 text-rose-800 dark:bg-rose-950/60 dark:text-rose-400')) }}">
                                {{ $iss->status }}
                            </span>
                        </td>
                        <td class="py-3 px-3 font-mono-it text-[11px] whitespace-nowrap {{ $iss->is_overdue ? 'text-rose-600 font-bold' : '' }}">
                            {{ $iss->sla_text }}
                        </td>
                        <td class="py-3 px-3 text-center whitespace-nowrap">
                            <a href="{{ route('issues.show', $iss->id) }}" class="px-2.5 py-1 rounded-lg text-xs font-bold bg-blue-50 text-blue-700 hover:bg-blue-600 hover:text-white dark:bg-slate-800 dark:text-cyan-400 transition-colors">
                                Detail
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- Audited Devices Table -->
    <div class="bg-white dark:bg-[#0e1626] rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm p-6 transition-colors">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-5">
            <div>
                <h3 class="text-base font-bold text-slate-900 dark:text-white">Daftar Pemeriksaan Perangkat Pegawai</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400">Hasil uji kepatuhan cyber TTIS Diskominfo di {{ $department->name }}</p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('checklists.export.excel', ['department_id' => $department->id]) }}" class="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow-sm transition-all inline-flex items-center gap-1.5 font-mono-it">
                    <i class="fa-solid fa-file-excel"></i> Unduh Excel ({{ $department->code }})
                </a>
                <a href="{{ route('checklists.print', ['department_id' => $department->id]) }}" target="_blank" class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs font-semibold rounded-xl border border-slate-200 dark:border-slate-700 transition-all inline-flex items-center gap-1.5 font-mono-it">
                    <i class="fa-solid fa-print"></i> Cetak / PDF OPD
                </a>
                <a href="{{ route('checklists.export.csv', ['department_id' => $department->id]) }}" class="px-3.5 py-2 bg-slate-50 hover:bg-slate-100 dark:bg-slate-900 dark:hover:bg-slate-800 text-slate-600 dark:text-slate-300 text-xs font-semibold rounded-xl border border-slate-200 dark:border-slate-700 transition-all inline-flex items-center gap-1.5 font-mono-it">
                    <i class="fa-solid fa-file-csv"></i> CSV
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50 dark:bg-[#090e1a] text-slate-600 dark:text-slate-300 uppercase tracking-wider font-bold border-b border-slate-200 dark:border-slate-800 font-mono-it text-[11px]">
                        <th class="py-3 px-3">No</th>
                        <th class="py-3 px-3">Nama Pegawai</th>
                        <th class="py-3 px-3">Bidang / Unit</th>
                        <th class="py-3 px-3">Perangkat</th>
                        <th class="py-3 px-3">Sistem Operasi</th>
                        <th class="py-3 px-3">Kepemilikan</th>
                        <th class="py-3 px-3 text-center">Kepatuhan</th>
                        <th class="py-3 px-3 text-center">Status</th>
                        <th class="py-3 px-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80">
                    @forelse($checklists as $index => $chk)
                        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors">
                            <td class="py-3 px-3 text-slate-400 dark:text-slate-500 font-mono-it">
                                {{ $checklists->firstItem() + $index }}
                            </td>
                            <td class="py-3 px-3">
                                <div class="font-bold text-slate-900 dark:text-white">{{ $chk->employee_name }}</div>
                            </td>
                            <td class="py-3 px-3 text-slate-600 dark:text-slate-400 font-medium">
                                {{ $chk->field_unit ?: '-' }}
                            </td>
                            <td class="py-3 px-3">
                                <span class="inline-flex items-center gap-1 font-semibold text-slate-800 dark:text-slate-200">
                                    <i class="fa-solid {{ $chk->device_type === 'Laptop' ? 'fa-laptop text-blue-500 dark:text-cyan-400' : 'fa-desktop text-indigo-500 dark:text-indigo-400' }}"></i>
                                    {{ $chk->device_type }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-slate-600 dark:text-slate-400 font-mono-it">
                                {{ $chk->os_name }}
                            </td>
                            <td class="py-3 px-3">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold font-mono-it {{ $chk->device_ownership === 'Kantor' ? 'bg-blue-50 dark:bg-blue-950/60 text-blue-700 dark:text-cyan-300 border border-blue-200 dark:border-cyan-500/30' : 'bg-purple-50 dark:bg-purple-950/60 text-purple-700 dark:text-purple-300 border border-purple-200 dark:border-purple-500/30' }}">
                                    {{ $chk->device_ownership }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-center">
                                <div class="font-mono-it font-extrabold text-sm {{ $chk->compliance_score >= 80 ? 'text-emerald-600 dark:text-emerald-400' : ($chk->compliance_score >= 60 ? 'text-amber-600 dark:text-amber-400' : 'text-rose-600 dark:text-rose-400') }}">
                                    {{ $chk->compliance_score }}%
                                </div>
                            </td>
                            <td class="py-3 px-3 text-center">
                                @php
                                    $badge = match($chk->risk_level) {
                                        'Aman' => 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300 border-emerald-200 dark:border-emerald-800/60',
                                        'Sedang' => 'bg-sky-50 dark:bg-cyan-950/40 text-sky-700 dark:text-cyan-300 border-sky-200 dark:border-cyan-800/60',
                                        'Rentan' => 'bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-300 border-amber-200 dark:border-amber-800/60',
                                        'Kritis' => 'bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-300 border-rose-200 dark:border-rose-800/60',
                                        default => 'bg-slate-50 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border-slate-200 dark:border-slate-700'
                                    };
                                @endphp
                                <span class="inline-block px-2.5 py-1 text-[10px] font-bold rounded-full border {{ $badge }}">
                                    {{ $chk->risk_level }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('checklists.show', $chk) }}" class="p-1.5 text-blue-600 dark:text-cyan-400 hover:bg-blue-50 dark:hover:bg-cyan-950/60 rounded" title="Detail">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <a href="{{ route('checklists.edit', $chk) }}" class="p-1.5 text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 rounded" title="Edit">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    <form method="POST" action="{{ route('checklists.destroy', $chk) }}" onsubmit="return confirm('Hapus data audit {{ $chk->employee_name }}?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/60 rounded" title="Hapus">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-8 text-slate-400 dark:text-slate-500 font-medium">
                                Belum ada data pemeriksaan perangkat pada dinas ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $checklists->links() }}
        </div>
    </div>

</div>
@endsection
