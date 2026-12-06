@extends('layouts.app')

@section('title', 'Detail Audit Cyber: ' . $checklist->employee_name)
@section('page_heading', 'Hasil Audit Cyber: ' . $checklist->employee_name)
@section('page_subheading', 'Evaluasi Kepatuhan Keamanan Informasi Perangkat OPD')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Top Summary Card -->
    <div class="bg-white dark:bg-[#0e1626] rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm p-6 transition-colors">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
            <div class="flex items-start gap-4">
                <div class="w-16 h-16 rounded-2xl {{ $checklist->compliance_score >= 80 ? 'bg-emerald-600' : ($checklist->compliance_score >= 60 ? 'bg-amber-500' : 'bg-rose-600') }} text-white flex items-center justify-center text-3xl font-extrabold shadow-lg shadow-blue-500/10 flex-shrink-0">
                    <i class="fa-solid {{ $checklist->device_type === 'Laptop' ? 'fa-laptop' : 'fa-desktop' }}"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-md bg-blue-100 dark:bg-cyan-950/60 text-blue-800 dark:text-cyan-300 text-xs font-mono-it font-bold uppercase border border-blue-200 dark:border-cyan-500/30">{{ $checklist->department->code ?? '-' }}</span>
                        <span class="text-xs text-slate-400">•</span>
                        <span class="text-xs text-slate-500 dark:text-slate-400 font-medium">{{ $checklist->department->name ?? '-' }}</span>
                    </div>
                    <h2 class="text-2xl font-black text-slate-900 dark:text-white mt-1">{{ $checklist->employee_name }}</h2>
                    <div class="flex flex-wrap items-center gap-3 mt-1.5 text-xs text-slate-600 dark:text-slate-400">
                        <span><i class="fa-solid fa-briefcase text-slate-400 dark:text-slate-500 mr-1"></i> Bidang: <strong class="text-slate-800 dark:text-slate-200">{{ $checklist->field_unit ?: '-' }}</strong></span>
                        <span>•</span>
                        <span><i class="fa-brands fa-windows text-slate-400 dark:text-slate-500 mr-1"></i> OS: <strong class="font-mono-it text-slate-800 dark:text-slate-200">{{ $checklist->os_name }}</strong></span>
                        <span>•</span>
                        <span><i class="fa-solid fa-tag text-slate-400 dark:text-slate-500 mr-1"></i> Status: <strong class="font-mono-it text-slate-800 dark:text-slate-200">Aset {{ $checklist->device_ownership }}</strong></span>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-4 w-full sm:w-auto justify-between sm:justify-end pt-4 sm:pt-0 border-t sm:border-t-0 border-slate-100 dark:border-slate-800">
                <div class="text-right">
                    <span class="text-[11px] font-mono-it font-bold uppercase text-slate-500 dark:text-slate-400">Skor Kepatuhan</span>
                    <div class="text-3xl font-mono-it font-black {{ $checklist->compliance_score >= 80 ? 'text-emerald-600 dark:text-emerald-400' : ($checklist->compliance_score >= 60 ? 'text-amber-600 dark:text-amber-400' : 'text-rose-600 dark:text-rose-400') }}">
                        {{ $checklist->compliance_score }}%
                    </div>
                    @php
                        $badge = match($checklist->risk_level) {
                            'Aman' => 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300 border-emerald-200 dark:border-emerald-800/60',
                            'Sedang' => 'bg-sky-50 dark:bg-cyan-950/40 text-sky-700 dark:text-cyan-300 border-sky-200 dark:border-cyan-800/60',
                            'Rentan' => 'bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-300 border-amber-200 dark:border-amber-800/60',
                            'Kritis' => 'bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-300 border-rose-200 dark:border-rose-800/60',
                            default => 'bg-slate-50 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border-slate-200 dark:border-slate-700'
                        };
                    @endphp
                    <span class="inline-block mt-0.5 px-3 py-0.5 text-xs font-mono-it font-extrabold rounded-full border {{ $badge }}">
                        {{ $checklist->risk_level }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- 11 Security Parameters Detailed Status -->
    <div class="bg-white dark:bg-[#0e1626] rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm p-6 transition-colors">
        <h3 class="text-base font-bold text-slate-900 dark:text-white mb-1">Evaluasi 11 Parameter Patroli Cyber TTIS</h3>
        <p class="text-xs text-slate-500 dark:text-slate-400 mb-5">Rincian pemenuhan standar keamanan informasi pada perangkat ini</p>

        @php
            $items = [
                [
                    'num' => 1,
                    'title' => 'Password Login Perangkat',
                    'desc' => 'Perangkat terlindungi otentikasi login / password saat dinyalakan atau standby.',
                    'status' => $checklist->has_login_password,
                    'fail_recom' => 'Segera aktifkan password login / PIN yang kuat pada sistem operasi.'
                ],
                [
                    'num' => 2,
                    'title' => 'Sistem Operasi Original',
                    'desc' => 'Sistem operasi berlisensi resmi dan terverifikasi keasliannya.',
                    'status' => $checklist->is_os_original,
                    'fail_recom' => 'Hindari OS bajakan/KMS crack yang rawan disisipi malware/backdoor.'
                ],
                [
                    'num' => 3,
                    'title' => 'Sistem Operasi Terupdate',
                    'desc' => 'Pembaruan berkala dan security patch vendor telah terpasang.',
                    'status' => $checklist->is_os_updated,
                    'fail_recom' => 'Jalankan Windows/OS Update untuk menambal celah kerentanan terbaru.'
                ],
                [
                    'num' => 4,
                    'title' => 'Sinkronisasi Waktu (NTP)',
                    'desc' => 'Waktu dan zona waktu sistem tersinkronisasi dengan server waktu jaringan.',
                    'status' => $checklist->is_time_synced,
                    'fail_recom' => 'Aktifkan otomatisasi sinkronisasi waktu agar log audit forensik valid.'
                ],
                [
                    'num' => 5,
                    'title' => 'Terinstall Antivirus Aktif',
                    'desc' => 'Perlindungan real-time antivirus/EDR terpasang dan berfungsi.',
                    'status' => $checklist->has_antivirus,
                    'fail_recom' => 'Segera instal dan aktifkan antivirus resmi atau Windows Defender.'
                ],
                [
                    'num' => 6,
                    'title' => 'Definisi Antivirus Terupdate',
                    'desc' => 'Database virus signature berada dalam versi terbaru.',
                    'status' => $checklist->is_antivirus_updated,
                    'fail_recom' => 'Lakukan pembaruan basis data virus secara berkala.'
                ],
                [
                    'num' => 7,
                    'title' => 'Clean Desk: Tidak Ada Catatan Password di Meja',
                    'desc' => 'Tidak menempelkan password pada monitor, keyboard, atau meja kerja.',
                    'status' => $checklist->no_password_on_desk,
                    'fail_recom' => 'Hapus dan amankan seluruh catatan password yang tampak kasat mata.'
                ],
                [
                    'num' => 8,
                    'title' => 'Clean Desk: Meja Bebas Dokumen Rahasia',
                    'desc' => 'Dokumen penting/rahasia tersimpan rapi di laci/lemari arsip terkunci.',
                    'status' => $checklist->desk_clean_of_secret_docs,
                    'fail_recom' => 'Terapkan kebijakan Clean Desk Policy di lingkungan kerja dinas.'
                ],
                [
                    'num' => 9,
                    'title' => 'Keamanan Fisik: Terdapat CCTV di Area',
                    'desc' => 'Terdapat pengawasan kamera CCTV pada ruangan penempatan perangkat.',
                    'status' => $checklist->has_cctv,
                    'fail_recom' => 'Usulkan pemasangan kamera pengawas di titik strategis ruang dinas.'
                ],
                [
                    'num' => 10,
                    'title' => 'Keamanan Fisik: Terdapat APAR',
                    'desc' => 'Tersedia Alat Pemadam Api Ringan (APAR) yang siap digunakan di dekat ruangan.',
                    'status' => $checklist->has_apar,
                    'fail_recom' => 'Pastikan tersedianya tabung pemadam api kebakaran ringan yang masih berlaku.'
                ],
                [
                    'num' => 11,
                    'title' => 'Keamanan Fisik: Akses Kontrol Pintu',
                    'desc' => 'Pintu ruangan memiliki penguncian fisik atau akses kontrol pembatasan pengunjung.',
                    'status' => $checklist->has_door_access,
                    'fail_recom' => 'Kunci pintu saat ruangan kosong untuk mencegah akses fisik tanpa hak.'
                ],
            ];
        @endphp

        <div class="space-y-3">
            @foreach($items as $it)
                <div class="p-3.5 rounded-xl border {{ $it['status'] ? 'border-emerald-200 dark:border-emerald-800/50 bg-emerald-50/40 dark:bg-emerald-950/20' : 'border-rose-200 dark:border-rose-800/50 bg-rose-50/40 dark:bg-rose-950/20' }} flex items-start gap-3.5 transition-all">
                    <div class="mt-0.5 text-xl flex-shrink-0 {{ $it['status'] ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-500 dark:text-rose-400' }}">
                        <i class="fa-solid {{ $it['status'] ? 'fa-circle-check' : 'fa-circle-xmark' }}"></i>
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center justify-between gap-2">
                            <h4 class="text-sm font-bold text-slate-900 dark:text-white">{{ $it['num'] }}. {{ $it['title'] }}</h4>
                            <span class="px-2.5 py-0.5 rounded text-[11px] font-mono-it font-bold {{ $it['status'] ? 'bg-emerald-100 dark:bg-emerald-950/60 text-emerald-800 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-700/50' : 'bg-rose-100 dark:bg-rose-950/60 text-rose-800 dark:text-rose-300 border border-rose-200 dark:border-rose-700/50' }}">
                                {{ $it['status'] ? 'MEMENUHI (YA)' : 'TIDAK MEMENUHI' }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-600 dark:text-slate-400 mt-0.5">{{ $it['desc'] }}</p>
                        @if(!$it['status'])
                            <div class="mt-2 text-xs text-rose-700 dark:text-rose-300 bg-rose-100/70 dark:bg-rose-950/60 px-2.5 py-1.5 rounded-lg flex items-center gap-1.5 border border-rose-200/50 dark:border-rose-800/40">
                                <i class="fa-solid fa-triangle-exclamation"></i>
                                <span><strong>Rekomendasi:</strong> {{ $it['fail_recom'] }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        @if($checklist->notes)
            <div class="mt-6 p-4 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-[#090e1a] text-xs text-slate-700 dark:text-slate-300">
                <span class="font-bold text-slate-900 dark:text-white block mb-1">Catatan Tambahan Auditor:</span>
                <p>{{ $checklist->notes }}</p>
            </div>
        @endif
    </div>

    <!-- Actions Bar -->
    <div class="flex items-center justify-between pt-2">
        <a href="{{ route('checklists.index', ['department_id' => $checklist->department_id]) }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 rounded-xl text-xs font-semibold border border-slate-200 dark:border-slate-700 transition-all flex items-center gap-1.5 font-mono-it">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar
        </a>

        <div class="flex items-center gap-2">
            @if($checklist->compliance_score < 100)
            <a href="{{ route('issues.create', ['department_id' => $checklist->department_id, 'patrol_checklist_id' => $checklist->id]) }}" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold shadow-sm transition-all flex items-center gap-1.5 font-mono-it">
                <i class="fa-solid fa-triangle-exclamation"></i> Terbitkan Tiket Temuan
            </a>
            @endif
            <a href="{{ route('checklists.edit', $checklist) }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 dark:bg-gradient-to-r dark:from-blue-600 dark:to-cyan-600 text-white rounded-xl text-xs font-bold shadow-sm transition-all flex items-center gap-1.5 font-mono-it">
                <i class="fa-solid fa-pen-to-square"></i> Edit Data
            </a>
            <form method="POST" action="{{ route('checklists.destroy', $checklist) }}" onsubmit="return confirm('Hapus data audit ini?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-rose-50 hover:bg-rose-100 dark:bg-rose-950/40 dark:hover:bg-rose-900/50 text-rose-700 dark:text-rose-300 rounded-xl text-xs font-bold border border-rose-200 dark:border-rose-800/60 transition-all flex items-center gap-1.5 font-mono-it">
                    <i class="fa-solid fa-trash-can"></i> Hapus
                </button>
            </form>
        </div>
    </div>

</div>
@endsection
