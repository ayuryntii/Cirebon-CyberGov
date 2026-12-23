@extends('layouts.app')

@section('title', "Detail Masalah {$issue->issue_code} - Patroli Cyber TTIS")

@section('content')
<div class="space-y-6">

    <!-- Top Action Breadcrumbs -->
    <div class="flex items-center justify-between">
        <a href="{{ route('issues.index') }}" class="text-xs font-bold text-slate-500 hover:text-blue-600 dark:hover:text-blue-400 flex items-center gap-2 transition-colors">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Daftar Temuan</span>
        </a>

        <div class="flex items-center gap-2">
            <span class="text-xs text-slate-400 font-mono-it">Status Saat Ini:</span>
            @if($issue->status === 'Baru')
                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-400 border border-rose-200 dark:border-rose-900/50">
                    ● Baru Ditemukan
                </span>
            @elseif($issue->status === 'Diproses')
                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 dark:bg-amber-950/60 dark:text-amber-400 border border-amber-200 dark:border-amber-900/50">
                    ● Dalam Penanganan
                </span>
            @elseif($issue->status === 'Selesai')
                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700 dark:bg-blue-950/60 dark:text-blue-400 border border-blue-200 dark:border-blue-900/50">
                    ● Menunggu Verifikasi TTIS
                </span>
            @elseif($issue->status === 'Terverifikasi')
                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-900/50">
                    ✓ Terverifikasi & Ditutup
                </span>
            @endif
        </div>
    </div>

    <!-- Closed-Loop Workflow Stepper -->
    <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl border border-slate-200/90 dark:border-slate-700 shadow-sm transition-colors">
        <div class="text-xs font-mono-it font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-4">
            ALUR KERJA PENANGANAN TEMUAN TTIS
        </div>

        <div class="grid grid-cols-4 gap-2 relative">
            <!-- Step 1: Penemuan -->
            <div class="flex flex-col items-center text-center">
                <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm bg-blue-600 text-white shadow-xs mb-2">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
                <div class="text-xs font-bold text-slate-900 dark:text-white">1. Penemuan</div>
                <div class="text-[10px] text-slate-400">Patroli Cyber TTIS</div>
            </div>

            <!-- Step 2: Penugasan -->
            <div class="flex flex-col items-center text-center">
                <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm {{ in_array($issue->status, ['Diproses', 'Selesai', 'Terverifikasi']) ? 'bg-blue-600 text-white shadow-xs' : 'bg-slate-100 text-slate-400 dark:bg-slate-800 dark:text-slate-500' }} mb-2">
                    <i class="fa-solid fa-user-pen"></i>
                </div>
                <div class="text-xs font-bold text-slate-900 dark:text-white">2. Penugasan</div>
                <div class="text-[10px] text-slate-400">PIC: {{ $issue->assigned_to ?? 'Belum Ditugaskan' }}</div>
            </div>

            <!-- Step 3: Perbaikan -->
            <div class="flex flex-col items-center text-center">
                <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm {{ in_array($issue->status, ['Selesai', 'Terverifikasi']) ? 'bg-blue-600 text-white shadow-xs' : 'bg-slate-100 text-slate-400 dark:bg-slate-800 dark:text-slate-500' }} mb-2">
                    <i class="fa-solid fa-wrench"></i>
                </div>
                <div class="text-xs font-bold text-slate-900 dark:text-white">3. Perbaikan</div>
                <div class="text-[10px] text-slate-400">{{ $issue->resolved_at ? 'Tuntas Diperbaiki' : 'Menunggu Tindakan' }}</div>
            </div>

            <!-- Step 4: Verifikasi -->
            <div class="flex flex-col items-center text-center">
                <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm {{ $issue->status === 'Terverifikasi' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-slate-100 text-slate-400 dark:bg-slate-800 dark:text-slate-500' }} mb-2">
                    <i class="fa-solid fa-stamp"></i>
                </div>
                <div class="text-xs font-bold text-slate-900 dark:text-white">4. Verifikasi</div>
                <div class="text-[10px] text-slate-400">{{ $issue->verified_by ?? 'Auditor Diskominfo' }}</div>
            </div>
        </div>
    </div>

    <!-- Main Grid: Issue Details & Timeline -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Left Column: Details & Meta Info -->
        <div class="space-y-6 lg:col-span-1">
            <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl border border-slate-200/90 dark:border-slate-700 shadow-sm transition-colors space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-700">
                    <span class="text-xs font-mono-it font-bold text-slate-400 uppercase tracking-wider">KODE TIKET</span>
                    <span class="text-sm font-black font-mono-it text-blue-600 dark:text-blue-400">{{ $issue->issue_code }}</span>
                </div>

                <div>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">TINGKAT KEPARAHAN</span>
                    @if($issue->severity === 'Kritis')
                        <span class="px-3 py-1.5 rounded-xl text-xs font-bold bg-rose-100 text-rose-700 dark:bg-rose-950/60 dark:text-rose-400 border border-rose-200 dark:border-rose-900/50 inline-flex items-center gap-1.5">
                            🚨 Tingkat Kritis (Perlu Aksi Segera)
                        </span>
                    @elseif($issue->severity === 'Tinggi')
                        <span class="px-3 py-1.5 rounded-xl text-xs font-bold bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:text-amber-400 border border-amber-200 dark:border-amber-900/50 inline-flex items-center gap-1.5">
                            ⚠️ Tingkat Tinggi
                        </span>
                    @elseif($issue->severity === 'Sedang')
                        <span class="px-3 py-1.5 rounded-xl text-xs font-bold bg-sky-100 text-sky-700 dark:bg-sky-950/60 dark:text-sky-400 border border-sky-200 dark:border-sky-900/50 inline-flex items-center gap-1.5">
                            ℹ️ Tingkat Sedang
                        </span>
                    @else
                        <span class="px-3 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400 border border-slate-200 dark:border-slate-700 inline-flex items-center gap-1.5">
                            Tingkat Rendah
                        </span>
                    @endif
                </div>

                <div>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">KATEGORI KERENTANAN</span>
                    <div class="text-xs font-bold text-slate-800 dark:text-slate-200">{{ $issue->category }}</div>
                </div>

                <div>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">INSTANSI TERKAIT</span>
                    <div class="text-xs font-bold text-slate-900 dark:text-white">{{ $issue->department->name ?? '-' }}</div>
                    <div class="text-[11px] text-slate-400 mt-0.5">{{ $issue->department->address ?? '-' }}</div>
                </div>

                <div>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">PERANGKAT & PEGAWAI</span>
                    <div class="text-xs font-mono-it text-slate-700 dark:text-slate-300 bg-slate-50 dark:bg-slate-900 p-2.5 rounded-xl border border-slate-200 dark:border-slate-700">
                        {{ $issue->device_info ?? 'Perangkat Kantor' }}
                    </div>
                </div>

                <div>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">PENANGGUNG JAWAB PERBAIKAN</span>
                    <div class="text-xs font-bold text-slate-900 dark:text-white flex items-center gap-1.5">
                        <i class="fa-solid fa-user-shield text-blue-600 dark:text-blue-400"></i>
                        <span>{{ $issue->assigned_to ?? 'Belum Ditugaskan' }}</span>
                    </div>
                    @if($issue->department->it_pic_phone)
                    <div class="text-[11px] text-slate-400 mt-1">
                        <i class="fa-solid fa-phone mr-1"></i> {{ $issue->department->it_pic_phone }}
                    </div>
                    @endif
                </div>

                <div>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">TENGGAT WAKTU (SLA)</span>
                    <div class="text-xs font-bold font-mono-it {{ $issue->is_overdue ? 'text-rose-600 dark:text-rose-400' : 'text-slate-800 dark:text-slate-200' }}">
                        {{ $issue->due_date ? $issue->due_date->format('d F Y') : '-' }}
                        <span class="text-[11px] font-normal block mt-0.5">({{ $issue->sla_text }})</span>
                    </div>
                </div>

                <div>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">DILAPORKAN OLEH</span>
                    <div class="text-xs text-slate-600 dark:text-slate-400">{{ $issue->reported_by }}</div>
                    <div class="text-[10px] text-slate-400">{{ $issue->created_at->format('d M Y, H:i') }} WIB</div>
                </div>
            </div>

            <!-- Official TTIS Verification Box -->
            @if($issue->status === 'Terverifikasi')
            <div class="bg-emerald-50 dark:bg-emerald-950/30 p-5 rounded-2xl border border-emerald-200 dark:border-emerald-800/60 text-slate-800 dark:text-emerald-200 space-y-2">
                <div class="flex items-center gap-2 text-emerald-700 dark:text-emerald-400 font-bold text-xs uppercase tracking-wider">
                    <i class="fa-solid fa-shield-check text-base"></i>
                    <span>TERVERIFIKASI RESMI TTIS</span>
                </div>
                <div class="text-xs text-emerald-800 dark:text-emerald-300">
                    {{ $issue->verification_notes }}
                </div>
                <div class="text-[10px] text-emerald-600 dark:text-emerald-400 font-mono-it pt-2 border-t border-emerald-200 dark:border-emerald-800">
                    Oleh: {{ $issue->verified_by }} &bull; {{ $issue->verified_at ? $issue->verified_at->format('d M Y, H:i') : '' }}
                </div>
            </div>
            @endif
        </div>

        <!-- Right Column: Issue Description, Remediation Form & Timeline -->
        <div class="space-y-6 lg:col-span-2">

            <!-- Issue Title & Description -->
            <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl border border-slate-200/90 dark:border-slate-700 shadow-sm transition-colors space-y-4">
                <div class="text-xs font-mono-it font-bold text-slate-400 uppercase tracking-wider">
                    [ DESKRIPSI TEMUAN AUDIT CYBER ]
                </div>
                <h2 class="text-lg font-black text-slate-900 dark:text-white leading-snug">
                    {{ $issue->title }}
                </h2>
                <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-900 text-xs text-slate-700 dark:text-slate-300 leading-relaxed border border-slate-200 dark:border-slate-700">
                    {{ $issue->description }}
                </div>
            </div>

            <!-- Action Section: Submit Remediation (For OPD) or Verify (For Auditor) -->
            @if($issue->status !== 'Terverifikasi')
            <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl border border-slate-200/90 dark:border-slate-700 shadow-sm transition-colors space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-700">
                    <div class="text-xs font-mono-it font-bold text-slate-400 uppercase tracking-wider">
                        [ TINDAK LANJUT PERBAIKAN ]
                    </div>
                    <span class="text-[11px] text-blue-600 dark:text-blue-400 font-bold">Role: {{ auth()->user()?->role_label ?? 'Pengguna Terdaftar' }}</span>
                </div>

                <!-- Remediation Submission Form -->
                <form action="{{ route('issues.remediation', $issue->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label for="remActionTaken" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                            Tindakan Perbaikan yang Dilakukan <span class="text-rose-500">*</span>
                        </label>
                        <textarea id="remActionTaken" name="action_taken" rows="3" required placeholder="Contoh: Telah diinstall antivirus resmi Pemda, dilakukan scanning menyeluruh, dan signature virus telah terupdate ke versi terbaru..." 
                                  class="w-full p-3 text-xs rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="remPerformedBy" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                                Petugas Pelaksana Perbaikan <span class="text-rose-500">*</span>
                            </label>
                            <input id="remPerformedBy" type="text" name="performed_by" value="{{ $issue->assigned_to ?? 'Staf IT ' . ($issue->department->name ?? '') }}" required
                                   class="w-full px-3 py-2 text-xs rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div>
                            <label for="remStatusAfter" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                                Status Setelah Tindakan <span class="text-rose-500">*</span>
                            </label>
                            <select id="remStatusAfter" name="status_after" required class="w-full px-3 py-2 text-xs rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="Diproses">🟡 Masih Diproses (In Progress)</option>
                                <option value="Selesai" selected>🔵 Selesai Diperbaiki (Siap Verifikasi)</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="remEvidenceFile" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                            Unggah Bukti Perbaikan (Foto / Screenshot / Laporan PDF)
                        </label>
                        <input id="remEvidenceFile" type="file" name="evidence_file" class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 dark:file:bg-slate-800 dark:file:text-blue-600">
                        <span class="text-[10px] text-slate-400">Maks. 5MB (JPG, PNG, PDF, DOCX)</span>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="px-5 py-2.5 rounded-xl text-xs font-bold bg-blue-600 hover:bg-blue-700 text-white shadow-xs flex items-center gap-2 transition-all">
                            <i class="fa-solid fa-floppy-disk"></i>
                            <span>Kirim Laporan Perbaikan</span>
                        </button>
                    </div>
                </form>

                <!-- TTIS Auditor Verification Box -->
                @if($issue->status === 'Selesai')
                <div class="pt-6 mt-6 border-t border-slate-200 dark:border-slate-700">
                    <div class="p-4 rounded-xl bg-emerald-50/50 dark:bg-emerald-950/20 border border-emerald-200 dark:border-emerald-800/50 space-y-3">
                        <div class="flex items-center gap-2 text-emerald-800 dark:text-emerald-300 font-bold text-xs uppercase tracking-wider">
                            <i class="fa-solid fa-stamp text-emerald-600"></i>
                            <span>VERIFIKASI AUDITOR TTIS DISKOMINFO</span>
                        </div>
                        <p class="text-xs text-slate-600 dark:text-slate-400">
                            Sebagai Tim Tanggap Insiden Cyber Diskominfo, Anda dapat memvalidasi bahwa tindakan perbaikan di instansi telah memenuhi standar kepatuhan.
                        </p>

                        <form action="{{ route('issues.verify', $issue->id) }}" method="POST" class="space-y-3">
                            @csrf
                            <div>
                                <label for="remVerifyNotes" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                                    Catatan Verifikasi TTIS <span class="text-rose-500">*</span>
                                </label>
                                <textarea id="remVerifyNotes" name="verification_notes" rows="2" required placeholder="Contoh: Telah diuji dan diverifikasi secara langsung bahwa endpoint protection aktif dan tidak ada celah keamanan yang tersisa."
                                          class="w-full p-2.5 text-xs rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-emerald-500"></textarea>
                            </div>

                            <div class="flex items-center justify-between">
                                <input type="hidden" name="verified_by" value="{{ auth()->user()?->name ?? 'Auditor Persandian Diskominfo' }}">
                                <span class="text-[11px] text-slate-400 font-mono-it">Verifikator: {{ auth()->user()?->name ?? 'Auditor Persandian Diskominfo' }}</span>

                                <button type="submit" class="px-4 py-2 rounded-xl text-xs font-bold bg-emerald-600 hover:bg-emerald-700 text-white shadow-md shadow-emerald-500/25 flex items-center gap-2 transition-all">
                                    <i class="fa-solid fa-check-circle"></i>
                                    <span>Verifikasi & Tutup Tiket</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                @endif
            </div>
            @endif

            <!-- Remediation Logs Audit Trail Timeline -->
            <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl border border-slate-200/90 dark:border-slate-700 shadow-sm transition-colors space-y-4">
                <div class="text-xs font-mono-it font-bold text-slate-400 uppercase tracking-wider">
                    [ RIWAYAT & CATATAN PERBAIKAN (AUDIT TRAIL) ]
                </div>

                <div class="relative pl-6 space-y-6 before:absolute before:left-2.5 before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-200 dark:before:bg-slate-800">
                    @forelse($issue->remediationLogs as $log)
                    <div class="relative">
                        <!-- Bullet Icon -->
                        <div class="absolute -left-6 top-1 w-5 h-5 rounded-full border-2 border-white dark:border-slate-800 {{ $log->status_after === 'Terverifikasi' ? 'bg-emerald-500' : ($log->status_after === 'Selesai' ? 'bg-blue-500' : ($log->status_after === 'Diproses' ? 'bg-amber-500' : 'bg-rose-500')) }} flex items-center justify-center text-[10px] text-white">
                        </div>

                        <div class="bg-slate-50 dark:bg-slate-900/60 p-4 rounded-xl border border-slate-200/80 dark:border-slate-700 space-y-1.5">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-bold text-slate-900 dark:text-white">{{ $log->performed_by }}</span>
                                <span class="text-[10px] text-slate-400 font-mono-it">{{ $log->created_at->format('d M Y, H:i') }} WIB</span>
                            </div>

                            <p class="text-xs text-slate-700 dark:text-slate-300">
                                {{ $log->action_taken }}
                            </p>

                            @if($log->notes)
                            <div class="text-[11px] text-slate-500 dark:text-slate-400 italic pt-1 border-t border-slate-200/50 dark:border-slate-700">
                                Catatan: {{ $log->notes }}
                            </div>
                            @endif

                            @if($log->evidence_file)
                            <div class="pt-2">
                                <a href="{{ asset('storage/' . $log->evidence_file) }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-[11px] font-bold bg-blue-50 text-blue-700 hover:bg-blue-100 dark:bg-slate-800 dark:text-blue-400 transition-colors">
                                    <i class="fa-solid fa-paperclip"></i>
                                    <span>Lihat Berkas Bukti Lampiran</span>
                                </a>
                            </div>
                            @endif
                        </div>
                    </div>
                    @empty
                    <div class="text-xs text-slate-400 italic">Belum ada catatan riwayat perbaikan.</div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
