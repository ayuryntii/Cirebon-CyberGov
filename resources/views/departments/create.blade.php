@extends('layouts.app')

@section('title', 'Tambah Dinas / OPD Baru')
@section('page_heading', 'Tambah Dinas / OPD Baru')
@section('page_subheading', 'Mendaftarkan Perangkat Daerah baru untuk sasaran patroli cyber TTIS Diskominfo')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/80 dark:border-slate-700 shadow-sm overflow-hidden transition-colors">
        <div class="p-6 border-b border-slate-100 dark:border-slate-700 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-blue-50 dark:bg-blue-950/40 text-blue-600 dark:text-blue-400 border border-blue-100 dark:border-blue-700/40 flex items-center justify-center text-lg font-bold">
                    <i class="fa-solid fa-building-circle-check"></i>
                </div>
                <div>
                    <h3 class="text-base font-bold text-slate-900 dark:text-white">Formulir Pendaftaran Dinas</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Lengkapi identitas perangkat daerah yang akan diaudit</p>
                </div>
            </div>
            <a href="{{ route('departments.index') }}" class="text-xs font-semibold text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-white flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 transition-all font-mono-it">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>
        </div>

        <form action="{{ route('departments.store') }}" method="POST" class="p-6 space-y-5">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <!-- Nama Dinas -->
                <div class="md:col-span-2">
                    <label for="deptCreateName" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">
                        Nama Lengkap Dinas / OPD <span class="text-rose-500">*</span>
                    </label>
                    <input id="deptCreateName" type="text" name="name" value="{{ old('name') }}" required 
                        placeholder="Contoh: Dinas Pendidikan dan Kebudayaan"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/60 text-slate-900 dark:text-white text-sm focus:border-blue-500 dark:focus:border-blue-500 focus:ring-1 focus:ring-blue-500 dark:focus:ring-blue-500 focus:outline-none transition-all">
                    @error('name')
                        <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kode / Singkatan -->
                <div>
                    <label for="deptCreateCode" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">
                        Kode / Singkatan <span class="text-rose-500">*</span>
                    </label>
                    <input id="deptCreateCode" type="text" name="code" value="{{ old('code') }}" required 
                        placeholder="Contoh: DISDIK"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/60 text-slate-900 dark:text-white text-sm focus:border-blue-500 dark:focus:border-blue-500 focus:ring-1 focus:ring-blue-500 dark:focus:ring-blue-500 focus:outline-none transition-all uppercase font-mono-it">
                    @error('code')
                        <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <!-- Kepala Dinas / Penanggung Jawab -->
                <div>
                    <label for="deptCreateHead" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">
                        Kepala Dinas / PIC OPD
                    </label>
                    <input id="deptCreateHead" type="text" name="head_of_department" value="{{ old('head_of_department') }}" 
                        placeholder="Contoh: Dr. H. Ahmad Fauzi, M.Si"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/60 text-slate-900 dark:text-white text-sm focus:border-blue-500 dark:focus:border-blue-500 focus:ring-1 focus:ring-blue-500 dark:focus:ring-blue-500 focus:outline-none transition-all">
                </div>

                <!-- Kontak / Telepon -->
                <div>
                    <label for="deptCreatePhone" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">
                        Nomor Telepon / WhatsApp
                    </label>
                    <input id="deptCreatePhone" type="text" name="phone" value="{{ old('phone') }}" 
                        placeholder="Contoh: (0231) 201234 atau 08123456789"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/60 text-slate-900 dark:text-white text-sm focus:border-blue-500 dark:focus:border-blue-500 focus:ring-1 focus:ring-blue-500 dark:focus:ring-blue-500 focus:outline-none transition-all font-mono-it">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <!-- Email Dinas -->
                <div>
                    <label for="deptCreateEmail" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">
                        Email Resmi Dinas
                    </label>
                    <input id="deptCreateEmail" type="email" name="email" value="{{ old('email') }}" 
                        placeholder="Contoh: disdik@pemda.go.id"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/60 text-slate-900 dark:text-white text-sm focus:border-blue-500 dark:focus:border-blue-500 focus:ring-1 focus:ring-blue-500 dark:focus:ring-blue-500 focus:outline-none transition-all font-mono-it">
                </div>

                <!-- Alamat Kantor -->
                <div>
                    <label for="deptCreateAddress" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">
                        Alamat Kantor
                    </label>
                    <input id="deptCreateAddress" type="text" name="address" value="{{ old('address') }}" 
                        placeholder="Contoh: Jl. Pemuda No. 45"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/60 text-slate-900 dark:text-white text-sm focus:border-blue-500 dark:focus:border-blue-500 focus:ring-1 focus:ring-blue-500 dark:focus:ring-blue-500 focus:outline-none transition-all">
                </div>
            </div>

            <!-- Deskripsi / Catatan Tambahan -->
            <div>
                <label for="deptCreateDesc" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">
                    Keterangan / Profil Singkat
                </label>
                <textarea id="deptCreateDesc" name="description" rows="3" placeholder="Informasi singkat tentang bidang kerja atau catatan patroli dinas ini..."
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/60 text-slate-900 dark:text-white text-sm focus:border-blue-500 dark:focus:border-blue-500 focus:ring-1 focus:ring-blue-500 dark:focus:ring-blue-500 focus:outline-none transition-all">{{ old('description') }}</textarea>
            </div>

            <div class="pt-4 border-t border-slate-100 dark:border-slate-700 flex items-center justify-end gap-3">
                <a href="{{ route('departments.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 text-sm font-semibold transition-all font-mono-it">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-blue-700 hover:bg-blue-800 text-white rounded-xl text-sm font-bold shadow-xs transition-all flex items-center gap-2 font-mono-it">
                    <i class="fa-solid fa-save"></i>
                    <span>Simpan Dinas Baru</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
