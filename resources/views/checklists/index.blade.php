@extends('layouts.app')

@section('title', 'Data Checklist Patroli Cyber TTIS')
@section('page_heading', 'Data Checklist Patroli Cyber TTIS')
@section('page_subheading', 'Rekapitulasi pemeriksaan keamanan perangkat & kepatuhan cyber OPD')

@section('content')
<div class="space-y-6">

    <!-- Filter & Action Controls -->
    <div class="bg-white dark:bg-[#0e1626] rounded-2xl p-5 border border-slate-200/80 dark:border-slate-800 shadow-sm transition-colors">
        <form method="GET" action="{{ route('checklists.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <!-- Filter Dinas -->
            <div>
                <label class="block text-[11px] font-bold font-mono-it uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">Filter Dinas / OPD</label>
                <select name="department_id" class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 text-xs focus:outline-none focus:border-cyan-500 bg-slate-50 dark:bg-[#090e1a] text-slate-800 dark:text-slate-200 focus:bg-white dark:focus:bg-[#090e1a] font-mono-it" onchange="this.form.submit()">
                    <option value="">Semua Dinas</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ $departmentId == $dept->id ? 'selected' : '' }}>
                            {{ $dept->code }} - {{ $dept->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Status Risiko -->
            <div>
                <label class="block text-[11px] font-bold font-mono-it uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">Status Risiko</label>
                <select name="risk_level" class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 text-xs focus:outline-none focus:border-cyan-500 bg-slate-50 dark:bg-[#090e1a] text-slate-800 dark:text-slate-200 focus:bg-white dark:focus:bg-[#090e1a] font-mono-it" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="Aman" {{ $riskLevel == 'Aman' ? 'selected' : '' }}>Aman (≥85%)</option>
                    <option value="Sedang" {{ $riskLevel == 'Sedang' ? 'selected' : '' }}>Sedang (65-84%)</option>
                    <option value="Rentan" {{ $riskLevel == 'Rentan' ? 'selected' : '' }}>Rentan (45-64%)</option>
                    <option value="Kritis" {{ $riskLevel == 'Kritis' ? 'selected' : '' }}>Kritis (<45%)</option>
                </select>
            </div>

            <!-- Filter Tipe Perangkat -->
            <div>
                <label class="block text-[11px] font-bold font-mono-it uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">Tipe Perangkat</label>
                <select name="device_type" class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 text-xs focus:outline-none focus:border-cyan-500 bg-slate-50 dark:bg-[#090e1a] text-slate-800 dark:text-slate-200 focus:bg-white dark:focus:bg-[#090e1a] font-mono-it" onchange="this.form.submit()">
                    <option value="">Semua Perangkat</option>
                    <option value="PC" {{ $deviceType == 'PC' ? 'selected' : '' }}>PC (Desktop)</option>
                    <option value="Laptop" {{ $deviceType == 'Laptop' ? 'selected' : '' }}>Laptop</option>
                </select>
            </div>

            <!-- Search Pegawai -->
            <div>
                <label class="block text-[11px] font-bold font-mono-it uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">Cari Pegawai / OS</label>
                <div class="relative">
                    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Nama / Bidang / OS..." 
                        class="w-full pl-8 pr-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 text-xs focus:outline-none focus:border-cyan-500 bg-slate-50 dark:bg-[#090e1a] text-slate-800 dark:text-slate-200 focus:bg-white dark:focus:bg-[#090e1a] placeholder-slate-400 font-mono-it">
                    <i class="fa-solid fa-magnifying-glass absolute left-2.5 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-500 text-xs"></i>
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 py-2 px-3 bg-blue-600 hover:bg-blue-700 dark:bg-cyan-600 dark:hover:bg-cyan-500 text-white rounded-xl text-xs font-bold transition-all shadow-sm font-mono-it">
                    Filter
                </button>
                @if($departmentId || $riskLevel || $deviceType || $search)
                    <a href="{{ route('checklists.index') }}" class="py-2 px-3 bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 rounded-xl text-xs font-semibold border border-slate-200 dark:border-slate-700 transition-all" title="Reset Filter">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                @endif
            </div>
        </form>

        <!-- Action Links -->
        <div class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-800 flex flex-wrap items-center justify-between gap-3">
            <div class="text-xs text-slate-500 dark:text-slate-400 font-mono-it">
                Menampilkan <strong class="text-slate-800 dark:text-slate-200">{{ $checklists->total() }}</strong> total perangkat yang diperiksa
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('checklists.export.excel', request()->query()) }}" class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-sm flex items-center gap-1.5 transition-all font-mono-it">
                    <i class="fa-solid fa-file-excel"></i>
                    <span>{{ $departmentId ? 'Unduh Excel Dinas Ini (.xlsx)' : 'Unduh Excel Multi-Sheet (.xlsx)' }}</span>
                </a>
                <a href="{{ route('checklists.print', request()->query()) }}" target="_blank" class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 rounded-xl text-xs font-semibold border border-slate-200 dark:border-slate-700 transition-all inline-flex items-center gap-1.5 font-mono-it">
                    <i class="fa-solid fa-print text-indigo-500 dark:text-cyan-400"></i> Cetak / PDF Resmi
                </a>
                <a href="{{ route('checklists.export.csv', request()->query()) }}" class="px-3 py-1.5 bg-slate-50 hover:bg-slate-100 dark:bg-slate-900 dark:hover:bg-slate-800 text-slate-600 dark:text-slate-300 rounded-xl text-xs font-semibold border border-slate-200 dark:border-slate-700 transition-all inline-flex items-center gap-1.5 font-mono-it">
                    <i class="fa-solid fa-file-csv"></i> CSV
                </a>
                <a href="{{ route('checklists.create') }}" class="px-3.5 py-1.5 bg-gradient-to-r from-blue-600 to-cyan-600 hover:from-blue-700 hover:to-cyan-700 text-white rounded-xl text-xs font-bold shadow-sm shadow-blue-500/20 transition-all inline-flex items-center gap-1.5 font-mono-it">
                    <i class="fa-solid fa-circle-plus"></i> Input Audit Baru
                </a>
            </div>
        </div>
    </div>

    <!-- Analisis Logika IF Patroli TTIS Berdasarkan Responden -->
    <div class="bg-gradient-to-r from-blue-950/20 via-cyan-950/20 to-slate-900/10 dark:from-blue-950/40 dark:via-cyan-950/30 dark:to-[#0b101c] p-5 rounded-2xl border border-blue-200/90 dark:border-cyan-900/60 shadow-sm transition-colors space-y-3">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 pb-3 border-b border-blue-200/50 dark:border-cyan-900/40">
            <div class="flex items-center gap-2 text-blue-700 dark:text-cyan-400 font-bold text-xs uppercase tracking-wider">
                <i class="fa-solid fa-calculator text-base"></i>
                <span>ANALISIS HASIL PATROLI TTIS BERBASIS LOGIKA IF (TOTAL: {{ $totalRespondents }} RESPONDEN)</span>
            </div>
            <span class="text-xs font-mono-it font-bold px-2.5 py-1 rounded-lg bg-blue-100 text-blue-800 dark:bg-cyan-950/80 dark:text-cyan-300 border border-blue-200 dark:border-cyan-800">
                {{ $selectedDeptModel ? 'Sasaran: ' . $selectedDeptModel->name : 'Akumulasi Seluruh OPD' }}
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-xs">
            <!-- Box 1: OS Original -->
            <div class="p-3.5 rounded-xl bg-white/85 dark:bg-[#080c16]/90 border border-slate-200 dark:border-slate-800 space-y-1">
                <div class="font-bold text-slate-800 dark:text-slate-200 flex items-center justify-between">
                    <span>Sistem Operasi Original</span>
                    <span class="font-mono-it font-black {{ $statOri >= ($totalRespondents * 0.5) ? 'text-emerald-600' : 'text-rose-600' }}">
                        {{ $statOri }}/{{ $totalRespondents }}
                    </span>
                </div>
                <p class="text-[11px] text-slate-600 dark:text-slate-400 leading-snug">
                    Dari <strong>{{ $totalRespondents }} responden</strong>: OS ori ada <strong>{{ $statOri }} orang</strong>, tidak original/bajakan <strong>{{ $statNonOri }} orang</strong>.
                </p>
                <div class="text-[10px] font-mono-it text-slate-500 dark:text-slate-400 pt-1 border-t border-slate-100 dark:border-slate-800">
                    IF (OS Ori &lt; 50%) &rarr; Kritis (Risiko crack)
                </div>
            </div>

            <!-- Box 2: Antivirus Aktif -->
            <div class="p-3.5 rounded-xl bg-white/85 dark:bg-[#080c16]/90 border border-slate-200 dark:border-slate-800 space-y-1">
                <div class="font-bold text-slate-800 dark:text-slate-200 flex items-center justify-between">
                    <span>Antivirus Aktif</span>
                    <span class="font-mono-it font-black {{ $statAv >= ($totalRespondents * 0.8) ? 'text-emerald-600' : 'text-amber-600' }}">
                        {{ $statAv }}/{{ $totalRespondents }}
                    </span>
                </div>
                <p class="text-[11px] text-slate-600 dark:text-slate-400 leading-snug">
                    Dari <strong>{{ $totalRespondents }} responden</strong>: Terpasang antivirus <strong>{{ $statAv }} orang</strong>, tanpa antivirus <strong>{{ $statNonAv }} orang</strong>.
                </p>
                <div class="text-[10px] font-mono-it text-slate-500 dark:text-slate-400 pt-1 border-t border-slate-100 dark:border-slate-800">
                    IF (Antivirus &lt; 100%) &rarr; Perlu penambahan
                </div>
            </div>

            <!-- Box 3: Password Login -->
            <div class="p-3.5 rounded-xl bg-white/85 dark:bg-[#080c16]/90 border border-slate-200 dark:border-slate-800 space-y-1">
                <div class="font-bold text-slate-800 dark:text-slate-200 flex items-center justify-between">
                    <span>Password Login Akun</span>
                    <span class="font-mono-it font-black {{ $statPwd >= ($totalRespondents * 0.8) ? 'text-emerald-600' : 'text-amber-600' }}">
                        {{ $statPwd }}/{{ $totalRespondents }}
                    </span>
                </div>
                <p class="text-[11px] text-slate-600 dark:text-slate-400 leading-snug">
                    Dari <strong>{{ $totalRespondents }} responden</strong>: Terpasang sandi <strong>{{ $statPwd }} orang</strong>, tanpa proteksi login <strong>{{ $statNonPwd }} orang</strong>.
                </p>
                <div class="text-[10px] font-mono-it text-slate-500 dark:text-slate-400 pt-1 border-t border-slate-100 dark:border-slate-800">
                    IF (Tanpa Sandi &gt; 0) &rarr; Wajib password 8 char
                </div>
            </div>

            <!-- Box 4: Clean Desk Policy -->
            <div class="p-3.5 rounded-xl bg-white/85 dark:bg-[#080c16]/90 border border-slate-200 dark:border-slate-800 space-y-1">
                <div class="font-bold text-slate-800 dark:text-slate-200 flex items-center justify-between">
                    <span>Clean Desk Policy</span>
                    <span class="font-mono-it font-black {{ $statCleanDesk >= ($totalRespondents * 0.8) ? 'text-emerald-600' : 'text-amber-600' }}">
                        {{ $statCleanDesk }}/{{ $totalRespondents }}
                    </span>
                </div>
                <p class="text-[11px] text-slate-600 dark:text-slate-400 leading-snug">
                    Dari <strong>{{ $totalRespondents }} responden</strong>: Bebas stiker sandi di meja <strong>{{ $statCleanDesk }} orang</strong>, masih menempelkan <strong>{{ $statNonCleanDesk }} orang</strong>.
                </p>
                <div class="text-[10px] font-mono-it text-slate-500 dark:text-slate-400 pt-1 border-t border-slate-100 dark:border-slate-800">
                    IF (Stiker Sandi &gt; 0) &rarr; Edukasi keamanan fisik
                </div>
            </div>
        </div>
    </div>

    <!-- Checklists Table Card -->
    <div class="bg-white dark:bg-[#0e1626] rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm overflow-hidden transition-colors">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50 dark:bg-[#090e1a] text-slate-700 dark:text-cyan-400 uppercase tracking-wider font-bold text-[11px] font-mono-it border-b border-slate-200 dark:border-slate-800">
                        <th class="py-3.5 px-3">No</th>
                        <th class="py-3.5 px-3">Pegawai & OPD</th>
                        <th class="py-3.5 px-3">Bidang / Unit</th>
                        <th class="py-3.5 px-3">Perangkat</th>
                        <th class="py-3.5 px-3">Sistem Operasi</th>
                        <th class="py-3.5 px-3 text-center">Password</th>
                        <th class="py-3.5 px-3 text-center">Antivirus</th>
                        <th class="py-3.5 px-3 text-center">Clean Desk</th>
                        <th class="py-3.5 px-3 text-center">Kepatuhan</th>
                        <th class="py-3.5 px-3 text-center">Risiko</th>
                        <th class="py-3.5 px-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80">
                    @forelse($checklists as $index => $item)
                        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors">
                            <td class="py-3.5 px-3 text-slate-400 dark:text-slate-500 font-mono-it font-semibold">
                                {{ $checklists->firstItem() + $index }}
                            </td>
                            <td class="py-3.5 px-3">
                                <div class="font-bold text-slate-900 dark:text-white text-sm">{{ $item->employee_name }}</div>
                                <div class="text-[11px] text-blue-600 dark:text-cyan-400 font-semibold flex items-center gap-1 mt-0.5">
                                    <i class="fa-solid fa-building text-[10px]"></i>
                                    {{ $item->department->name ?? '-' }} ({{ $item->department->code ?? '-' }})
                                </div>
                            </td>
                            <td class="py-3.5 px-3 text-slate-600 dark:text-slate-400 font-medium">
                                {{ $item->field_unit ?: '-' }}
                            </td>
                            <td class="py-3.5 px-3">
                                <div class="flex items-center gap-1.5 font-bold text-slate-800 dark:text-slate-200">
                                    <i class="fa-solid {{ $item->device_type === 'Laptop' ? 'fa-laptop text-blue-500 dark:text-cyan-400' : 'fa-desktop text-indigo-500 dark:text-indigo-400' }}"></i>
                                    <span>{{ $item->device_type }}</span>
                                </div>
                                <span class="text-[10px] text-slate-400 dark:text-slate-500 font-mono-it">
                                    {{ $item->device_ownership }}
                                </span>
                            </td>
                            <td class="py-3.5 px-3 text-slate-700 dark:text-slate-300 font-medium">
                                <div class="font-mono-it">{{ $item->os_name }}</div>
                                <div class="text-[10px] font-mono-it {{ $item->is_os_original ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-500 dark:text-rose-400' }}">
                                    {{ $item->is_os_original ? 'Original' : 'Non-Ori' }} • {{ $item->is_os_updated ? 'Updated' : 'Not Up-to-date' }}
                                </div>
                            </td>
                            <td class="py-3.5 px-3 text-center">
                                @if($item->has_login_password)
                                    <span class="inline-flex items-center text-emerald-600 dark:text-emerald-400 font-bold" title="Password Login Terpasang">
                                        <i class="fa-solid fa-circle-check text-base"></i>
                                    </span>
                                @else
                                    <span class="inline-flex items-center text-rose-500 dark:text-rose-400 font-bold" title="Tidak Menggunakan Password!">
                                        <i class="fa-solid fa-circle-xmark text-base"></i>
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-3 text-center">
                                @if($item->has_antivirus)
                                    <span class="inline-flex items-center text-emerald-600 dark:text-emerald-400 font-bold" title="Antivirus Terpasang {{ $item->is_antivirus_updated ? '& Terupdate' : '(Belum Update)' }}">
                                        <i class="fa-solid fa-shield-virus text-base"></i>
                                    </span>
                                @else
                                    <span class="inline-flex items-center text-rose-500 dark:text-rose-400 font-bold" title="Tanpa Antivirus!">
                                        <i class="fa-solid fa-circle-xmark text-base"></i>
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-3 text-center">
                                @if($item->no_password_on_desk && $item->desk_clean_of_secret_docs)
                                    <span class="inline-flex items-center text-emerald-600 dark:text-emerald-400 font-bold" title="Clean Desk Terpenuhi (Tidak ada password tertempel & bebas dokumen rahasia)">
                                        <i class="fa-solid fa-circle-check text-base"></i>
                                    </span>
                                @else
                                    <span class="inline-flex items-center text-amber-500 dark:text-amber-400 font-bold" title="Pelanggaran Clean Desk">
                                        <i class="fa-solid fa-triangle-exclamation text-base"></i>
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-3 text-center">
                                <div class="text-sm font-mono-it font-extrabold {{ $item->compliance_score >= 80 ? 'text-emerald-600 dark:text-emerald-400' : ($item->compliance_score >= 60 ? 'text-amber-600 dark:text-amber-400' : 'text-rose-600 dark:text-rose-400') }}">
                                    {{ $item->compliance_score }}%
                                </div>
                            </td>
                            <td class="py-3.5 px-3 text-center">
                                @php
                                    $badge = match($item->risk_level) {
                                        'Aman' => 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300 border-emerald-200 dark:border-emerald-800/60',
                                        'Sedang' => 'bg-sky-50 dark:bg-cyan-950/40 text-sky-700 dark:text-cyan-300 border-sky-200 dark:border-cyan-800/60',
                                        'Rentan' => 'bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-300 border-amber-200 dark:border-amber-800/60',
                                        'Kritis' => 'bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-300 border-rose-200 dark:border-rose-800/60',
                                        default => 'bg-slate-50 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border-slate-200 dark:border-slate-700'
                                    };
                                @endphp
                                <span class="inline-block px-2.5 py-1 text-[10px] font-bold rounded-full border {{ $badge }}">
                                    {{ $item->risk_level }}
                                </span>
                            </td>
                            <td class="py-3.5 px-3 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('checklists.show', $item) }}" class="p-1.5 text-blue-600 dark:text-cyan-400 hover:bg-blue-50 dark:hover:bg-cyan-950/60 rounded" title="Lihat Detail 11 Indikator">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <a href="{{ route('checklists.edit', $item) }}" class="p-1.5 text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 rounded" title="Edit">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    <form method="POST" action="{{ route('checklists.destroy', $item) }}" onsubmit="return confirm('Hapus data audit untuk {{ $item->employee_name }}?');" class="inline">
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
                            <td colspan="11" class="text-center py-10 text-slate-400 dark:text-slate-500 font-medium">
                                Tidak ada data pemeriksaan yang cocok dengan filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="p-4 border-t border-slate-100 dark:border-slate-800">
            {{ $checklists->links() }}
        </div>
    </div>

</div>
@endsection
