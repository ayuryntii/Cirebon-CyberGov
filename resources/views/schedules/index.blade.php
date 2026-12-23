@extends('layouts.app')

@section('title', 'Jadwal Patroli Cyber TTIS Diskominfo')
@section('page_heading', 'Jadwal Patroli Cyber TTIS')
@section('page_subheading', 'Agenda penugasan tim audit cyber ke Organisasi Perangkat Daerah')

@section('content')
<div class="space-y-6">

    <!-- Top Action Bar -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-slate-200/80 dark:border-slate-700 shadow-sm flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 transition-colors">
        <div>
            <h3 class="text-base font-bold text-slate-900 dark:text-white">Agenda Patroli Cyber</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400">Penetapan tanggal, hari, dinas sasaran, dan tim pelaksana TTIS</p>
        </div>

        <button type="button" onclick="document.getElementById('addScheduleModal').classList.remove('hidden')" class="px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white rounded-xl text-xs font-bold shadow-xs transition-all flex items-center gap-2 font-mono-it">
            <i class="fa-solid fa-calendar-plus"></i>
            <span>Tambah Jadwal Baru</span>
        </button>
    </div>

    <!-- Schedules Grid / Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($schedules as $sched)
            <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/80 dark:border-slate-700 shadow-sm p-5 flex flex-col justify-between hover:shadow-md transition-all">
                <div>
                    <!-- Date & Status Badge -->
                    <div class="flex items-center justify-between mb-3">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-blue-50 dark:bg-blue-950/50 text-blue-800 dark:text-blue-300 rounded-lg text-xs font-mono-it font-black uppercase border border-blue-200 dark:border-blue-700/60">
                            <i class="fa-solid fa-calendar-day text-blue-600 dark:text-blue-400"></i>
                            {{ $sched->date_label }}
                        </span>

                        @php
                            $statusBadge = match($sched->status) {
                                'Selesai' => 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 border-emerald-200 dark:border-emerald-800/60',
                                'Sedang Berlangsung' => 'bg-sky-50 dark:bg-blue-950/50 text-sky-700 dark:text-blue-300 border-sky-200 dark:border-blue-800/60',
                                'Terjadwal' => 'bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300 border-amber-200 dark:border-amber-800/60',
                                default => 'bg-slate-50 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border-slate-200 dark:border-slate-700'
                            };
                        @endphp
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-mono-it font-bold border {{ $statusBadge }}">
                            {{ $sched->status }}
                        </span>
                    </div>

                    <!-- Dinas Info -->
                    <h4 class="text-base font-bold text-slate-900 dark:text-white mt-1">
                        {{ $sched->department->name ?? '-' }}
                    </h4>
                    <span class="text-xs font-mono-it font-bold text-blue-600 dark:text-blue-400 uppercase">{{ $sched->department->code ?? '-' }}</span>

                    <!-- Team & Details -->
                    <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-700 space-y-2 text-xs text-slate-600 dark:text-slate-400">
                        <div class="flex items-center justify-between">
                            <span class="text-slate-400 dark:text-slate-500">Hari:</span>
                            <span class="font-bold text-slate-800 dark:text-slate-200">{{ $sched->day_name }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-400 dark:text-slate-500">Tim Pelaksana:</span>
                            <span class="font-bold font-mono-it text-blue-700 dark:text-blue-300 bg-blue-50 dark:bg-blue-950/50 px-2 py-0.5 rounded border border-blue-200/50 dark:border-blue-700/40">
                                {{ $sched->team->name ?? 'Tim TTIS' }}
                            </span>
                        </div>
                        @if($sched->notes)
                            <div class="pt-1 text-[11px] text-slate-500 dark:text-slate-400 italic">
                                "{{ $sched->notes }}"
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Footer Actions -->
                <div class="mt-5 pt-3 border-t border-slate-100 dark:border-slate-700 flex items-center justify-between">
                    <a href="{{ route('departments.show', $sched->department_id) }}" class="text-xs font-mono-it font-bold text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 flex items-center gap-1">
                        <span>Lihat Audit Dinas</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                    <form method="POST" action="{{ route('schedules.destroy', $sched) }}" onsubmit="return confirm('Hapus jadwal ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-slate-400 hover:text-rose-600 dark:hover:text-rose-400 p-1 text-xs" title="Hapus Jadwal">
                            <i class="fa-solid fa-trash-can"></i>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white dark:bg-slate-800 rounded-2xl p-10 text-center text-slate-400 dark:text-slate-500 border border-slate-200 dark:border-slate-700">
                Belum ada jadwal patroli yang didaftarkan.
            </div>
        @endforelse
    </div>

</div>

<!-- Modal Tambah Jadwal -->
<div id="addScheduleModal" class="hidden fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white dark:bg-slate-800 rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200 dark:border-slate-700">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-bold text-slate-900 dark:text-white">Tambah Jadwal Patroli TTIS</h3>
            <button type="button" onclick="document.getElementById('addScheduleModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-700 dark:hover:text-slate-200">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('schedules.store') }}" class="space-y-4">
            @csrf
            <div>
                <label for="schedDeptId" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Dinas / OPD Target <span class="text-rose-500">*</span></label>
                <select id="schedDeptId" name="department_id" required class="w-full px-3.5 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/60 text-slate-900 dark:text-white text-sm focus:border-blue-500 dark:focus:border-blue-500 focus:outline-none font-mono-it">
                    <option value="">-- Pilih Dinas --</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}">{{ $dept->code }} - {{ $dept->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="schedTeamId" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Tim Pelaksana TTIS <span class="text-rose-500">*</span></label>
                <select id="schedTeamId" name="team_id" required class="w-full px-3.5 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/60 text-slate-900 dark:text-white text-sm focus:border-blue-500 dark:focus:border-blue-500 focus:outline-none font-mono-it">
                    <option value="">-- Pilih Tim --</option>
                    @foreach($teams as $t)
                        <option value="{{ $t->id }}">{{ $t->name }} (Ketua: {{ $t->leader_name }})</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="schedDateLabel" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Tanggal / Label <span class="text-rose-500">*</span></label>
                    <input id="schedDateLabel" type="text" name="date_label" required placeholder="Contoh: 25 OKTOBER" 
                        class="w-full px-3.5 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/60 text-slate-900 dark:text-white text-sm focus:border-blue-500 dark:focus:border-blue-500 focus:outline-none uppercase font-mono-it">
                </div>
                <div>
                    <label for="schedDayName" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Hari <span class="text-rose-500">*</span></label>
                    <select id="schedDayName" name="day_name" required class="w-full px-3.5 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/60 text-slate-900 dark:text-white text-sm focus:border-blue-500 dark:focus:border-blue-500 focus:outline-none">
                        <option value="Senin">Senin</option>
                        <option value="Selasa">Selasa</option>
                        <option value="Rabu" selected>Rabu</option>
                        <option value="Kamis">Kamis</option>
                        <option value="Jumat">Jumat</option>
                    </select>
                </div>
            </div>

            <div>
                <label for="schedStatus" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Status Pelaksanaan</label>
                <select id="schedStatus" name="status" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/60 text-slate-900 dark:text-white text-sm focus:border-blue-500 dark:focus:border-blue-500 focus:outline-none">
                    <option value="Terjadwal">Terjadwal</option>
                    <option value="Sedang Berlangsung">Sedang Berlangsung</option>
                    <option value="Selesai">Selesai</option>
                    <option value="Dibatalkan">Dibatalkan</option>
                </select>
            </div>

            <div>
                <label for="schedNotes" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Catatan</label>
                <textarea id="schedNotes" name="notes" rows="2" placeholder="Catatan pengawalan patroli..." 
                    class="w-full px-3.5 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/60 text-slate-900 dark:text-white text-sm focus:border-blue-500 dark:focus:border-blue-500 focus:outline-none"></textarea>
            </div>

            <div class="pt-3 border-t border-slate-100 dark:border-slate-700 flex items-center justify-end gap-2">
                <button type="button" onclick="document.getElementById('addScheduleModal').classList.add('hidden')" class="px-4 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 font-mono-it">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-blue-700 hover:bg-blue-800 text-white rounded-xl text-xs font-bold font-mono-it shadow-sm">
                    Simpan Jadwal
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
