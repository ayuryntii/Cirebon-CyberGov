@extends('layouts.app')

@section('title', 'Catat Temuan Masalah Baru - Patroli Cyber TTIS')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <a href="{{ route('issues.index') }}" class="text-xs font-bold text-slate-500 hover:text-blue-600 dark:hover:text-blue-400 flex items-center gap-2 transition-colors">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Daftar Temuan</span>
        </a>
    </div>

    <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl border border-slate-200/90 dark:border-slate-700 shadow-sm transition-colors space-y-6">
        <div>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-mono-it font-bold bg-blue-50 text-blue-700 dark:bg-blue-950/60 dark:text-blue-400 border border-blue-200 dark:border-blue-900/50">
                FORMULIR TEMUAN PATROLI
            </span>
            <h1 class="text-xl font-black text-slate-900 dark:text-white mt-2">
                Pencatatan Masalah & Kerentanan Cyber Baru
            </h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                Gunakan formulir ini untuk menerbitkan tiket perbaikan kepada penanggung jawab IT dinas/perangkat daerah terkait.
            </p>
        </div>

        <form action="{{ route('issues.store') }}" method="POST" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="issueCreateDept" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                        Instansi yang Diperiksa <span class="text-rose-500">*</span>
                    </label>
                    <select id="issueCreateDept" name="department_id" required class="w-full px-3 py-2 text-xs rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Pilih Dinas / Organisasi Perangkat Daerah --</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>
                                {{ $dept->name }} ({{ strtoupper($dept->type) }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="issueCreateCat" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                        Kategori Kerentanan <span class="text-rose-500">*</span>
                    </label>
                    <select id="issueCreateCat" name="category" required class="w-full px-3 py-2 text-xs rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="Sistem Operasi">Sistem Operasi (Lisensi / Pembaruan Patch)</option>
                        <option value="Antivirus & Proteksi" selected>Antivirus & Proteksi Endpoint</option>
                        <option value="Keamanan Meja & Password">Keamanan Meja & Password (Clean Desk)</option>
                        <option value="Keamanan Fisik & Fasilitas">Keamanan Fisik & Fasilitas (CCTV, APAR, Pintu)</option>
                    </select>
                </div>
            </div>

            <div>
                <label for="issueCreateTitle" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                    Judul Masalah / Ringkasan Temuan <span class="text-rose-500">*</span>
                </label>
                <input id="issueCreateTitle" type="text" name="title" required value="{{ old('title') }}" placeholder="Contoh: Endpoint Antivirus Tidak Aktif dan Port Remote Desktop Terbuka"
                       class="w-full px-3 py-2 text-xs rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label for="issueCreateDesc" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                    Deskripsi Lengkap Temuan & Dampak Risiko <span class="text-rose-500">*</span>
                </label>
                <textarea id="issueCreateDesc" name="description" rows="4" required placeholder="Jelaskan detail kerentanan yang ditemukan, indikasi celah keamanan, dan potensi dampak terhadap integritas data dinas..."
                          class="w-full p-3 text-xs rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('description') }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="issueCreateDev" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                        Informasi Perangkat / Lokasi
                    </label>
                    <input id="issueCreateDev" type="text" name="device_info" value="{{ old('device_info') }}" placeholder="Contoh: PC Pelayanan - Lokasi Ruang Front Office"
                           class="w-full px-3 py-2 text-xs rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label for="issueCreateSev" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                        Tingkat Keparahan <span class="text-rose-500">*</span>
                    </label>
                    <select id="issueCreateSev" name="severity" required class="w-full px-3 py-2 text-xs rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="Kritis">🚨 Kritis (Respon < 48 Jam)</option>
                        <option value="Tinggi" selected>⚠️ Tinggi (Respon < 7 Hari)</option>
                        <option value="Sedang">ℹ️ Sedang (Respon < 14 Hari)</option>
                        <option value="Rendah">✅ Rendah</option>
                    </select>
                </div>

                <div>
                    <label for="issueCreateDue" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                        Tenggat Waktu Perbaikan (SLA)
                    </label>
                    <input id="issueCreateDue" type="date" name="due_date" value="{{ old('due_date', date('Y-m-d', strtotime('+7 days'))) }}"
                           class="w-full px-3 py-2 text-xs rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="issueCreatePic" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                        Penanggung Jawab Perbaikan (PIC)
                    </label>
                    <input id="issueCreatePic" type="text" name="assigned_to" value="{{ old('assigned_to') }}" placeholder="Nama PIC IT Instansi / Koordinator Pelayanan"
                           class="w-full px-3 py-2 text-xs rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label for="issueCreateChk" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                        Tautkan ke Item Checklist (Opsional)
                    </label>
                    <select id="issueCreateChk" name="patrol_checklist_id" class="w-full px-3 py-2 text-xs rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Tanpa Tautan Langsung --</option>
                        @foreach($checklists as $chk)
                            <option value="{{ $chk->id }}">
                                [{{ $chk->department->code ?? '-' }}] {{ $chk->employee_name }} - {{ $chk->device_type }} (Skor: {{ $chk->compliance_score }}%)
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-200 dark:border-slate-700">
                <a href="{{ route('issues.index') }}" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:text-slate-900 dark:text-slate-400">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 rounded-xl text-xs font-bold bg-blue-600 hover:bg-blue-700 text-white shadow-xs flex items-center gap-2 transition-all">
                    <i class="fa-solid fa-paper-plane"></i>
                    <span>Terbitkan Tiket Temuan</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
