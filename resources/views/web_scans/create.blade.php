@extends('layouts.app')

@section('title', 'Input Scan Web OPD - Patroli Cyber TTIS')
@section('page_heading', 'Input Scan Web OPD')
@section('page_subheading', 'Formulir OWASP ZAP & Nmap Zenmap')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <a href="{{ route('web_scans.index') }}" class="text-xs font-bold text-slate-500 hover:text-blue-600 dark:hover:text-blue-400 flex items-center gap-2 transition-colors">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Dashboard Penilaian Web</span>
        </a>
    </div>

    <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl border border-slate-200/90 dark:border-slate-700 shadow-sm transition-colors space-y-6">
        <div>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-mono-it font-bold bg-blue-50 text-blue-700 dark:bg-blue-950/60 dark:text-blue-400 border border-blue-200 dark:border-blue-900/50">
                FORM AUDIT PENILAIAN KERENTANAN
            </span>
            <h1 class="text-xl font-black text-slate-900 dark:text-white mt-2">
                Pencatatan Hasil Scanning Web Dinas
            </h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                Sistem akan secara otomatis menerapkan <strong>Rumus IF</strong>: jika skor keamanan &lt; 50%, sistem akan langsung menetapkan status <strong>KRITIS</strong> dan menghasilkan rekomendasi perbaikan darurat.
            </p>
        </div>

        <form action="{{ route('web_scans.store') }}" method="POST" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="scanDeptId" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                        Dinas / OPD yang Diperiksa <span class="text-rose-500">*</span>
                    </label>
                    <select id="scanDeptId" name="department_id" required class="w-full px-3 py-2 text-xs rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Pilih Dinas / OPD --</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>
                                {{ $dept->name }} ({{ $dept->code }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="scanWebUrl" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                        URL Website Dinas <span class="text-rose-500">*</span>
                    </label>
                    <input id="scanWebUrl" type="url" name="web_url" required value="{{ old('web_url', 'https://') }}" placeholder="https://dinas.cirebonkab.go.id"
                           class="w-full px-3 py-2 text-xs rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 font-mono-it">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="scanIpAddr" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                        IP Address Server (Host)
                    </label>
                    <input id="scanIpAddr" type="text" name="ip_address" value="{{ old('ip_address', '103.212.211.') }}" placeholder="103.212.211.247"
                           class="w-full px-3 py-2 text-xs rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 font-mono-it">
                </div>

                <div>
                    <label for="scanHttpStatus" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                        Status Respon HTTP <span class="text-rose-500">*</span>
                    </label>
                    <input id="scanHttpStatus" type="text" name="http_status" required value="{{ old('http_status', '200 OK') }}" placeholder="200 OK atau 403 Forbidden"
                           class="w-full px-3 py-2 text-xs rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 font-mono-it">
                </div>

                <div>
                    <label for="scanDate" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                        Tanggal Pemindaian <span class="text-rose-500">*</span>
                    </label>
                    <input id="scanDate" type="date" name="scan_date" required value="{{ old('scan_date', date('Y-m-d')) }}"
                           class="w-full px-3 py-2 text-xs rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 space-y-3">
                <label for="score_input" class="block text-xs font-bold text-slate-800 dark:text-white">
                    Skor Kepatuhan Keamanan Web (0 - 100%) <span class="text-rose-500">*</span>
                </label>
                <div class="flex items-center gap-4">
                    <input type="number" step="0.5" min="0" max="100" name="security_score" id="score_input" required value="{{ old('security_score', 45) }}"
                           class="w-32 px-3 py-2 text-base font-bold font-mono-it rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <div id="score_preview" class="text-xs font-mono-it font-bold px-3 py-1.5 rounded-lg bg-rose-100 text-rose-700 dark:bg-rose-950/80 dark:text-rose-400">
                        Kondisi IF: &lt; 50% (Status: KRITIS - Tindakan Darurat Diperlukan!)
                    </div>
                </div>
                <p class="text-[11px] text-slate-400">
                    Nilai di bawah 50% secara otomatis memicu label KRITIS, badge merah, dan rekomendasi mitigasi penutupan port & header.
                </p>
            </div>

            <!-- Checkbox Checklist Temuan Cepat -->
            <div class="space-y-2 pt-2">
                <span class="block text-xs font-bold text-slate-700 dark:text-slate-300">
                    Checklist Indikator Celah Hasil OWASP ZAP &amp; Nmap:
                </span>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-xs">
                    <label class="flex items-center gap-2.5 p-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/50 cursor-pointer">
                        <input type="checkbox" name="has_rdp_open" value="1" {{ old('has_rdp_open') ? 'checked' : '' }} class="rounded text-rose-600 focus:ring-0">
                        <span class="text-rose-600 dark:text-rose-400 font-bold">Port 3389 (RDP Remote Desktop) Terbuka</span>
                    </label>

                    <label class="flex items-center gap-2.5 p-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/50 cursor-pointer">
                        <input type="checkbox" name="has_csp_header" value="1" {{ old('has_csp_header') ? 'checked' : '' }} class="rounded text-blue-600 focus:ring-0">
                        <span>Header Content Security Policy (CSP) Sudah Aktif</span>
                    </label>

                    <label class="flex items-center gap-2.5 p-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/50 cursor-pointer">
                        <input type="checkbox" name="has_clickjacking_protection" value="1" {{ old('has_clickjacking_protection') ? 'checked' : '' }} class="rounded text-blue-600 focus:ring-0">
                        <span>Header Anti-Clickjacking (X-Frame-Options) Aktif</span>
                    </label>

                    <label class="flex items-center gap-2.5 p-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/50 cursor-pointer">
                        <input type="checkbox" name="has_hsts" value="1" {{ old('has_hsts') ? 'checked' : '' }} class="rounded text-blue-600 focus:ring-0">
                        <span>Header HSTS (Strict-Transport-Security) Aktif</span>
                    </label>

                    <label class="flex items-center gap-2.5 p-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/50 cursor-pointer">
                        <input type="checkbox" name="has_httponly_cookie" value="1" {{ old('has_httponly_cookie') ? 'checked' : '' }} class="rounded text-blue-600 focus:ring-0">
                        <span>Cookie Dilindungi Flag HttpOnly</span>
                    </label>

                    <label class="flex items-center gap-2.5 p-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/50 cursor-pointer">
                        <input type="checkbox" name="has_samesite_cookie" value="1" {{ old('has_samesite_cookie') ? 'checked' : '' }} class="rounded text-blue-600 focus:ring-0">
                        <span>Cookie Dilindungi Atribut SameSite</span>
                    </label>
                </div>
            </div>

            <div>
                <label for="scanNotes" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                    Catatan Tambahan Auditor TTIS
                </label>
                <textarea id="scanNotes" name="notes" rows="2" placeholder="Catatan hasil pengujian lapangan atau port spesifik yang ditemukan..."
                          class="w-full p-2.5 text-xs rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('notes') }}</textarea>
            </div>

            <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-200 dark:border-slate-700">
                <a href="{{ route('web_scans.index') }}" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:text-slate-900 dark:text-slate-400">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 rounded-xl text-xs font-bold bg-blue-600 hover:bg-blue-700 text-white shadow-xs flex items-center gap-2 transition-all">
                    <i class="fa-solid fa-save"></i>
                    <span>Simpan &amp; Evaluasi Rumus IF</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const scoreInput = document.getElementById('score_input');
    const preview = document.getElementById('score_preview');

    function updatePreview() {
        const val = parseFloat(scoreInput.value) || 0;
        if (val < 50) {
            preview.className = 'text-xs font-mono-it font-bold px-3 py-1.5 rounded-lg bg-rose-100 text-rose-700 dark:bg-rose-950/80 dark:text-rose-400';
            preview.innerHTML = '🚨 Kondisi IF: < 50% &rarr; KRITIS (Rekomendasi Darurat Port 3389 & CSP)';
        } else if (val < 80) {
            preview.className = 'text-xs font-mono-it font-bold px-3 py-1.5 rounded-lg bg-amber-100 text-amber-700 dark:bg-amber-950/80 dark:text-amber-400';
            preview.innerHTML = '⚠️ Kondisi IF: 50% - 79% &rarr; SEDANG (Perlu Evaluasi Terencana)';
        } else {
            preview.className = 'text-xs font-mono-it font-bold px-3 py-1.5 rounded-lg bg-emerald-100 text-emerald-700 dark:bg-emerald-950/80 dark:text-emerald-400';
            preview.innerHTML = '✅ Kondisi IF: ≥ 80% &rarr; AMAN (Memenuhi Standar)';
        }
    }

    scoreInput.addEventListener('input', updatePreview);
    updatePreview();
});
</script>
@endpush
