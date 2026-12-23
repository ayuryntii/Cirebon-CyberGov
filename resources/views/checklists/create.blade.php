@extends('layouts.app')

@section('title', 'Input Data Patroli Cyber Baru')
@section('page_heading', 'Formulir Pemeriksaan Cyber TTIS')
@section('page_subheading', 'Input hasil audit perangkat pegawai di lingkungan Organisasi Perangkat Daerah')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/80 dark:border-slate-700 shadow-sm overflow-hidden transition-colors">
        <div class="p-6 border-b border-slate-100 dark:border-slate-700 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-blue-50 dark:bg-blue-950/40 text-blue-600 dark:text-blue-400 border border-blue-100 dark:border-blue-700/40 flex items-center justify-center text-lg font-bold">
                    <i class="fa-solid fa-list-check"></i>
                </div>
                <div>
                    <h3 class="text-base font-bold text-slate-900 dark:text-white">Lembar Checklist Patroli Cyber TTIS</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Standar 11 Parameter Keamanan Informasi Diskominfo Kab. Cirebon</p>
                </div>
            </div>
            <a href="{{ route('checklists.index') }}" class="text-xs font-semibold text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-white flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 transition-all font-mono-it">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>
        </div>

        <form action="{{ route('checklists.store') }}" method="POST" class="p-6 space-y-6">
            @csrf

            <!-- Section 1: OPD & Identitas Pegawai -->
            <div class="space-y-4">
                <h4 class="text-xs font-bold font-mono-it uppercase tracking-wider text-blue-600 dark:text-blue-400 flex items-center gap-2">
                    <i class="fa-solid fa-user-gear"></i>
                    <span>Bagian 1: Identitas Dinas & Pegawai</span>
                </h4>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="chkCreateDept" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                            Pilih Dinas / OPD Sasaran <span class="text-rose-500">*</span>
                        </label>
                        <select id="chkCreateDept" name="department_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-sm focus:border-blue-500 dark:focus:border-blue-500 focus:outline-none bg-slate-50 dark:bg-slate-900/60 text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-900 font-mono-it">
                            <option value="">-- Pilih Dinas --</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" {{ (old('department_id', $selectedDeptId) == $dept->id) ? 'selected' : '' }}>
                                    {{ $dept->code }} - {{ $dept->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('department_id') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="chkCreateSched" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                            Jadwal Patroli Terkait (Opsional)
                        </label>
                        <select id="chkCreateSched" name="patrol_schedule_id" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-sm focus:border-blue-500 dark:focus:border-blue-500 focus:outline-none bg-slate-50 dark:bg-slate-900/60 text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-900 font-mono-it">
                            <option value="">-- Tanpa Jadwal Khusus --</option>
                            @foreach($schedules as $sched)
                                <option value="{{ $sched->id }}" {{ old('patrol_schedule_id') == $sched->id ? 'selected' : '' }}>
                                    {{ $sched->date_label }} ({{ $sched->day_name }}) - {{ $sched->department->name ?? '' }} [{{ $sched->team->name ?? 'Tim TTIS' }}]
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="chkCreateEmp" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                            Nama Pegawai / Pemegang Perangkat <span class="text-rose-500">*</span>
                        </label>
                        <input id="chkCreateEmp" type="text" name="employee_name" value="{{ old('employee_name') }}" required 
                            placeholder="Contoh: Budi Santoso, S.Kom"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/60 text-slate-900 dark:text-white text-sm focus:border-blue-500 dark:focus:border-blue-500 focus:outline-none transition-all">
                        @error('employee_name') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="chkCreateField" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                            Bidang / Seksi / Sub Bagian
                        </label>
                        <input id="chkCreateField" type="text" name="field_unit" value="{{ old('field_unit') }}" 
                            placeholder="Contoh: Sekretariat, P2A, Kesmas, Pelayanan"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/60 text-slate-900 dark:text-white text-sm focus:border-blue-500 dark:focus:border-blue-500 focus:outline-none transition-all">
                    </div>
                </div>
            </div>

            <!-- Section 2: Info Perangkat -->
            <div class="space-y-4 pt-4 border-t border-slate-100 dark:border-slate-700">
                <h4 class="text-xs font-bold font-mono-it uppercase tracking-wider text-blue-600 dark:text-blue-400 flex items-center gap-2">
                    <i class="fa-solid fa-desktop"></i>
                    <span>Bagian 2: Spesifikasi Perangkat</span>
                </h4>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label for="chkCreateDevType" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                            Tipe Perangkat <span class="text-rose-500">*</span>
                        </label>
                        <select id="chkCreateDevType" name="device_type" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/60 text-slate-900 dark:text-white text-sm focus:border-blue-500 dark:focus:border-blue-500 focus:outline-none">
                            <option value="PC" {{ old('device_type') == 'PC' ? 'selected' : '' }}>PC (Desktop)</option>
                            <option value="Laptop" {{ old('device_type') == 'Laptop' ? 'selected' : '' }}>Laptop</option>
                            <option value="Server" {{ old('device_type') == 'Server' ? 'selected' : '' }}>Server</option>
                            <option value="Lainnya" {{ old('device_type') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                    </div>

                    <div>
                        <label for="chkCreateOwnership" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                            Status Kepemilikan <span class="text-rose-500">*</span>
                        </label>
                        <select id="chkCreateOwnership" name="device_ownership" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/60 text-slate-900 dark:text-white text-sm focus:border-blue-500 dark:focus:border-blue-500 focus:outline-none">
                            <option value="Kantor" {{ old('device_ownership') == 'Kantor' ? 'selected' : '' }}>Aset Kantor / Dinas</option>
                            <option value="Pribadi" {{ old('device_ownership') == 'Pribadi' ? 'selected' : '' }}>Milik Pribadi (BYOD)</option>
                        </select>
                    </div>

                    <div>
                        <label for="chkCreateOs" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                            Sistem Operasi <span class="text-rose-500">*</span>
                        </label>
                        <input id="chkCreateOs" type="text" name="os_name" value="{{ old('os_name', 'Windows') }}" required 
                            placeholder="Contoh: Windows 11, Windows 10, MacOS, Linux"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/60 text-slate-900 dark:text-white text-sm focus:border-blue-500 dark:focus:border-blue-500 focus:outline-none font-mono-it">
                    </div>
                </div>
            </div>

            <!-- Section 3: 11 Parameter Checklist Keamanan Cyber TTIS -->
            <div class="space-y-4 pt-4 border-t border-slate-100 dark:border-slate-700">
                <div class="flex items-center justify-between">
                    <h4 class="text-xs font-bold font-mono-it uppercase tracking-wider text-blue-600 dark:text-blue-400 flex items-center gap-2">
                        <i class="fa-solid fa-shield-halved"></i>
                        <span>Bagian 3: 11 Parameter Patroli Cyber TTIS (Checklist)</span>
                    </h4>
                    <span class="text-[11px] text-slate-400 font-mono-it font-medium">Centang jika "Ya / Memenuhi Syarat"</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5 text-xs">
                    <!-- 1. Password Login -->
                    <label class="flex items-start gap-3 p-3.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/60/60 hover:bg-slate-50 dark:hover:bg-slate-800/50 cursor-pointer transition-all">
                        <input type="checkbox" name="has_login_password" value="1" {{ old('has_login_password', true) ? 'checked' : '' }}
                            class="mt-0.5 w-4 h-4 text-blue-600 dark:text-blue-600 rounded border-slate-300 dark:border-slate-700 focus:ring-blue-500 dark:focus:ring-blue-500">
                        <div>
                            <span class="font-bold text-slate-800 dark:text-slate-200 block text-sm">1. Password Login Perangkat</span>
                            <span class="text-slate-500 dark:text-slate-400">Perangkat terkunci password/PIN saat menyala atau standby.</span>
                        </div>
                    </label>

                    <!-- 2. OS Original -->
                    <label class="flex items-start gap-3 p-3.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/60/60 hover:bg-slate-50 dark:hover:bg-slate-800/50 cursor-pointer transition-all">
                        <input type="checkbox" name="is_os_original" value="1" {{ old('is_os_original') ? 'checked' : '' }}
                            class="mt-0.5 w-4 h-4 text-blue-600 dark:text-blue-600 rounded border-slate-300 dark:border-slate-700 focus:ring-blue-500 dark:focus:ring-blue-500">
                        <div>
                            <span class="font-bold text-slate-800 dark:text-slate-200 block text-sm">2. OS Original / Berlisensi</span>
                            <span class="text-slate-500 dark:text-slate-400">Sistem operasi original dan bukan hasil crack/bajakan KMS.</span>
                        </div>
                    </label>

                    <!-- 3. OS Terupdate -->
                    <label class="flex items-start gap-3 p-3.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/60/60 hover:bg-slate-50 dark:hover:bg-slate-800/50 cursor-pointer transition-all">
                        <input type="checkbox" name="is_os_updated" value="1" {{ old('is_os_updated') ? 'checked' : '' }}
                            class="mt-0.5 w-4 h-4 text-blue-600 dark:text-blue-600 rounded border-slate-300 dark:border-slate-700 focus:ring-blue-500 dark:focus:ring-blue-500">
                        <div>
                            <span class="font-bold text-slate-800 dark:text-slate-200 block text-sm">3. OS Terupdate (Security Patch)</span>
                            <span class="text-slate-500 dark:text-slate-400">Update keamanan terbaru telah terpasang dengan baik.</span>
                        </div>
                    </label>

                    <!-- 4. Sinkronisasi Waktu -->
                    <label class="flex items-start gap-3 p-3.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/60/60 hover:bg-slate-50 dark:hover:bg-slate-800/50 cursor-pointer transition-all">
                        <input type="checkbox" name="is_time_synced" value="1" {{ old('is_time_synced', true) ? 'checked' : '' }}
                            class="mt-0.5 w-4 h-4 text-blue-600 dark:text-blue-600 rounded border-slate-300 dark:border-slate-700 focus:ring-blue-500 dark:focus:ring-blue-500">
                        <div>
                            <span class="font-bold text-slate-800 dark:text-slate-200 block text-sm">4. Sinkronisasi Waktu (NTP)</span>
                            <span class="text-slate-500 dark:text-slate-400">Jam dan zona waktu perangkat sesuai dengan standar waktu resmi.</span>
                        </div>
                    </label>

                    <!-- 5. Antivirus Terpasang -->
                    <label class="flex items-start gap-3 p-3.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/60/60 hover:bg-slate-50 dark:hover:bg-slate-800/50 cursor-pointer transition-all">
                        <input type="checkbox" name="has_antivirus" value="1" {{ old('has_antivirus', true) ? 'checked' : '' }}
                            class="mt-0.5 w-4 h-4 text-blue-600 dark:text-blue-600 rounded border-slate-300 dark:border-slate-700 focus:ring-blue-500 dark:focus:ring-blue-500">
                        <div>
                            <span class="font-bold text-slate-800 dark:text-slate-200 block text-sm">5. Terinstall Antivirus Aktif</span>
                            <span class="text-slate-500 dark:text-slate-400">Terdapat proteksi antivirus / Windows Defender aktif.</span>
                        </div>
                    </label>

                    <!-- 6. Antivirus Terupdate -->
                    <label class="flex items-start gap-3 p-3.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/60/60 hover:bg-slate-50 dark:hover:bg-slate-800/50 cursor-pointer transition-all">
                        <input type="checkbox" name="is_antivirus_updated" value="1" {{ old('is_antivirus_updated', true) ? 'checked' : '' }}
                            class="mt-0.5 w-4 h-4 text-blue-600 dark:text-blue-600 rounded border-slate-300 dark:border-slate-700 focus:ring-blue-500 dark:focus:ring-blue-500">
                        <div>
                            <span class="font-bold text-slate-800 dark:text-slate-200 block text-sm">6. Definisi Antivirus Terupdate</span>
                            <span class="text-slate-500 dark:text-slate-400">Signature virus dan database perlindungan dalam keadaan terkini.</span>
                        </div>
                    </label>

                    <!-- 7. Clean Desk (Password) -->
                    <label class="flex items-start gap-3 p-3.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/60/60 hover:bg-slate-50 dark:hover:bg-slate-800/50 cursor-pointer transition-all">
                        <input type="checkbox" name="no_password_on_desk" value="1" {{ old('no_password_on_desk', true) ? 'checked' : '' }}
                            class="mt-0.5 w-4 h-4 text-blue-600 dark:text-blue-600 rounded border-slate-300 dark:border-slate-700 focus:ring-blue-500 dark:focus:ring-blue-500">
                        <div>
                            <span class="font-bold text-slate-800 dark:text-slate-200 block text-sm">7. Tidak Menaruh Password di Meja</span>
                            <span class="text-slate-500 dark:text-slate-400">Bebas dari sticky note/kertas password di meja, monitor, atau keyboard.</span>
                        </div>
                    </label>

                    <!-- 8. Clean Desk (Dokumen) -->
                    <label class="flex items-start gap-3 p-3.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/60/60 hover:bg-slate-50 dark:hover:bg-slate-800/50 cursor-pointer transition-all">
                        <input type="checkbox" name="desk_clean_of_secret_docs" value="1" {{ old('desk_clean_of_secret_docs', true) ? 'checked' : '' }}
                            class="mt-0.5 w-4 h-4 text-blue-600 dark:text-blue-600 rounded border-slate-300 dark:border-slate-700 focus:ring-blue-500 dark:focus:ring-blue-500">
                        <div>
                            <span class="font-bold text-slate-800 dark:text-slate-200 block text-sm">8. Meja Bersih Dokumen Rahasia</span>
                            <span class="text-slate-500 dark:text-slate-400">Dokumen penting/rahasia dinas tersimpan aman di lemari terkunci.</span>
                        </div>
                    </label>

                    <!-- 9. CCTV -->
                    <label class="flex items-start gap-3 p-3.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/60/60 hover:bg-slate-50 dark:hover:bg-slate-800/50 cursor-pointer transition-all">
                        <input type="checkbox" name="has_cctv" value="1" {{ old('has_cctv') ? 'checked' : '' }}
                            class="mt-0.5 w-4 h-4 text-blue-600 dark:text-blue-600 rounded border-slate-300 dark:border-slate-700 focus:ring-blue-500 dark:focus:ring-blue-500">
                        <div>
                            <span class="font-bold text-slate-800 dark:text-slate-200 block text-sm">9. Terdapat CCTV di Ruangan</span>
                            <span class="text-slate-500 dark:text-slate-400">Pengawasan kamera keamanan fisik di area ruangan dinas.</span>
                        </div>
                    </label>

                    <!-- 10. APAR -->
                    <label class="flex items-start gap-3 p-3.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/60/60 hover:bg-slate-50 dark:hover:bg-slate-800/50 cursor-pointer transition-all">
                        <input type="checkbox" name="has_apar" value="1" {{ old('has_apar', true) ? 'checked' : '' }}
                            class="mt-0.5 w-4 h-4 text-blue-600 dark:text-blue-600 rounded border-slate-300 dark:border-slate-700 focus:ring-blue-500 dark:focus:ring-blue-500">
                        <div>
                            <span class="font-bold text-slate-800 dark:text-slate-200 block text-sm">10. Terdapat APAR Siap Pakai</span>
                            <span class="text-slate-500 dark:text-slate-400">Alat Pemadam Api Ringan terjangkau dalam kondisi aktif.</span>
                        </div>
                    </label>

                    <!-- 11. Akses Pintu -->
                    <label class="flex items-start gap-3 p-3.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/60/60 hover:bg-slate-50 dark:hover:bg-slate-800/50 cursor-pointer transition-all md:col-span-2">
                        <input type="checkbox" name="has_door_access" value="1" {{ old('has_door_access', true) ? 'checked' : '' }}
                            class="mt-0.5 w-4 h-4 text-blue-600 dark:text-blue-600 rounded border-slate-300 dark:border-slate-700 focus:ring-blue-500 dark:focus:ring-blue-500">
                        <div>
                            <span class="font-bold text-slate-800 dark:text-slate-200 block text-sm">11. Akses Pintu Terkontrol</span>
                            <span class="text-slate-500 dark:text-slate-400">Pintu ruangan memiliki kunci/akses kontrol untuk mencegah orang asing sembarangan masuk.</span>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Section 4: Catatan Temuan Khusus -->
            <div class="space-y-4 pt-4 border-t border-slate-100 dark:border-slate-700">
                <h4 class="text-xs font-bold font-mono-it uppercase tracking-wider text-blue-600 dark:text-blue-400 flex items-center gap-2">
                    <i class="fa-solid fa-comment-medical"></i>
                    <span>Bagian 4: Catatan & Temuan Kerentanan Khusus</span>
                </h4>

                <div>
                    <label for="chkCreateNotes" class="sr-only">Catatan &amp; Temuan Kerentanan Khusus</label>
                    <textarea id="chkCreateNotes" name="notes" rows="3" placeholder="Tuliskan temuan kerentanan, catatan perbaikan, atau nomor seri perangkat jika diperlukan..."
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/60 text-slate-900 dark:text-white text-sm focus:border-blue-500 dark:focus:border-blue-500 focus:outline-none">{{ old('notes') }}</textarea>
                </div>
            </div>

            <!-- Submit -->
            <div class="pt-4 border-t border-slate-100 dark:border-slate-700 flex items-center justify-end gap-3">
                <a href="{{ route('checklists.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 text-sm font-semibold transition-all font-mono-it">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-blue-700 hover:bg-blue-800 text-white rounded-xl text-sm font-bold shadow-xs transition-all flex items-center gap-2 font-mono-it">
                    <i class="fa-solid fa-cloud-arrow-up"></i>
                    <span>Simpan Hasil Audit</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
