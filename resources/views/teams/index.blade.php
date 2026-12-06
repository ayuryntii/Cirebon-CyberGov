@extends('layouts.app')

@section('title', 'Tim Tanggap Insiden Cyber (TTIS) Diskominfo')
@section('page_heading', 'Manajemen Tim TTIS Cyber')
@section('page_subheading', 'Struktur tim auditor cyber Diskominfo untuk pelaksanaan patroli ke OPD')

@section('content')
<div class="space-y-6">

    <!-- Top Action Bar -->
    <div class="bg-white dark:bg-[#0e1626] rounded-2xl p-5 border border-slate-200/80 dark:border-slate-800 shadow-sm flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 transition-colors">
        <div>
            <h3 class="text-base font-bold text-slate-900 dark:text-white">Daftar Tim Patroli Cyber</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400">Kelola regu auditor TTIS dan penugasan personil</p>
        </div>

        <!-- Add Team Button (Opens Modal or Inline form) -->
        <button type="button" onclick="document.getElementById('addTeamModal').classList.remove('hidden')" class="px-4 py-2 bg-gradient-to-r from-blue-600 to-cyan-600 hover:from-blue-700 hover:to-cyan-700 text-white rounded-xl text-xs font-bold shadow-md shadow-blue-500/20 transition-all flex items-center gap-2 font-mono-it">
            <i class="fa-solid fa-plus-circle"></i>
            <span>Tambah Tim Baru</span>
        </button>
    </div>

    <!-- Teams Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse($teams as $team)
            <div class="bg-white dark:bg-[#0e1626] rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm overflow-hidden flex flex-col justify-between transition-colors">
                <div>
                    <!-- Team Card Header -->
                    <div class="p-6 border-b border-slate-100 dark:border-slate-800 flex items-start justify-between gap-4">
                        <div class="flex items-center gap-3.5">
                            <div class="w-12 h-12 rounded-xl bg-blue-600 dark:bg-cyan-600 text-white flex items-center justify-center text-xl font-black shadow-md shadow-blue-500/30">
                                <i class="fa-solid fa-users"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-black text-slate-900 dark:text-white font-mono-it">{{ $team->name }}</h4>
                                <span class="text-xs text-blue-600 dark:text-cyan-400 font-bold">
                                    PIC / Ketua: {{ $team->leader_name ?: 'Belum ditentukan' }}
                                </span>
                            </div>
                        </div>

                        <span class="px-3 py-1 bg-blue-50 dark:bg-cyan-950/60 text-blue-700 dark:text-cyan-300 border border-blue-200 dark:border-cyan-500/30 rounded-full text-xs font-mono-it font-bold">
                            {{ $team->members->count() }} Anggota
                        </span>
                    </div>

                    <!-- Members List -->
                    <div class="p-6 space-y-4">
                        <div>
                            <span class="text-xs font-bold font-mono-it uppercase tracking-wider text-slate-400 dark:text-slate-500 block mb-3">
                                Personil Auditor Cyber:
                            </span>

                            <div class="space-y-2">
                                @forelse($team->members as $member)
                                    <div class="p-3 rounded-xl border border-slate-100 dark:border-slate-800 bg-slate-50 dark:bg-[#090e1a] flex items-center justify-between hover:bg-white dark:hover:bg-slate-850 transition-all group">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-lg bg-blue-100 dark:bg-cyan-950 text-blue-700 dark:text-cyan-300 border border-blue-200 dark:border-cyan-500/20 flex items-center justify-center font-bold font-mono-it text-xs">
                                                {{ strtoupper(substr($member->name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <div class="font-bold text-slate-800 dark:text-slate-200 text-xs">{{ $member->name }}</div>
                                                <div class="text-[10px] text-slate-400 dark:text-slate-500 font-mono-it">{{ $member->role }}</div>
                                            </div>
                                        </div>

                                        <form method="POST" action="{{ route('teams.members.destroy', $member) }}" onsubmit="return confirm('Hapus {{ $member->name }} dari {{ $team->name }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="opacity-0 group-hover:opacity-100 text-slate-400 hover:text-rose-600 dark:hover:text-rose-400 text-xs p-1 transition-opacity" title="Keluarkan Anggota">
                                                <i class="fa-solid fa-user-xmark"></i>
                                            </button>
                                        </form>
                                    </div>
                                @empty
                                    <p class="text-xs text-slate-400 italic">Belum ada anggota di tim ini.</p>
                                @endforelse
                            </div>
                        </div>

                        <!-- Add Member to this team form -->
                        <div class="pt-3 border-t border-slate-100 dark:border-slate-800">
                            <form method="POST" action="{{ route('teams.members.store', $team) }}" class="flex items-center gap-2">
                                @csrf
                                <input type="text" name="name" required placeholder="Nama anggota baru..." 
                                    class="flex-1 px-3 py-1.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-[#090e1a] text-slate-900 dark:text-white text-xs focus:outline-none focus:border-cyan-500">
                                <input type="text" name="role" placeholder="Peran (opsional)" 
                                    class="w-32 px-3 py-1.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-[#090e1a] text-slate-900 dark:text-white text-xs focus:outline-none focus:border-cyan-500">
                                <button type="submit" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 dark:bg-cyan-600 dark:hover:bg-cyan-500 text-white rounded-lg text-xs font-semibold font-mono-it">
                                    + Tambah
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Team Footer with Patrol Count -->
                <div class="p-4 bg-slate-50 dark:bg-[#090e1a]/80 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between text-xs text-slate-500 dark:text-slate-400 font-mono-it">
                    <span><i class="fa-solid fa-calendar-check mr-1 text-slate-400 dark:text-slate-500"></i> {{ $team->schedules_count }} Jadwal Patroli Terjadwal</span>

                    <form method="POST" action="{{ route('teams.destroy', $team) }}" onsubmit="return confirm('Hapus tim {{ $team->name }}?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-rose-600 hover:text-rose-800 dark:text-rose-400 dark:hover:text-rose-300 font-semibold text-xs">
                            Hapus Tim
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white dark:bg-[#0e1626] rounded-2xl p-8 text-center text-slate-400 dark:text-slate-500 border border-slate-200 dark:border-slate-800">
                Belum ada tim yang didaftarkan.
            </div>
        @endforelse
    </div>

</div>

<!-- Modal Tambah Tim -->
<div id="addTeamModal" class="hidden fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white dark:bg-[#0e1626] rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200 dark:border-slate-800">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-bold text-slate-900 dark:text-white">Tambah Tim Patroli TTIS</h3>
            <button type="button" onclick="document.getElementById('addTeamModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-700 dark:hover:text-slate-200">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('teams.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Nama Tim <span class="text-rose-500">*</span></label>
                <input type="text" name="name" required placeholder="Contoh: TIM 3" 
                    class="w-full px-3.5 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-[#090e1a] text-slate-900 dark:text-white text-sm focus:border-cyan-500 focus:outline-none font-mono-it">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Ketua Tim / PIC</label>
                <input type="text" name="leader_name" placeholder="Contoh: Hendra, S.Kom" 
                    class="w-full px-3.5 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-[#090e1a] text-slate-900 dark:text-white text-sm focus:border-cyan-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Deskripsi Tim</label>
                <textarea name="description" rows="2" placeholder="Tugas atau spesialisasi tim..." 
                    class="w-full px-3.5 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-[#090e1a] text-slate-900 dark:text-white text-sm focus:border-cyan-500 focus:outline-none"></textarea>
            </div>

            <div class="pt-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end gap-2">
                <button type="button" onclick="document.getElementById('addTeamModal').classList.add('hidden')" class="px-4 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 font-mono-it">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 dark:bg-gradient-to-r dark:from-blue-600 dark:to-cyan-600 text-white rounded-xl text-xs font-bold font-mono-it shadow-sm">
                    Simpan Tim
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
