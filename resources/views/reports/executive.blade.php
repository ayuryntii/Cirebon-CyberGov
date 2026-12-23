<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Eksekutif Patroli Keamanan Cyber TTIS - Diskominfo Kabupaten Cirebon</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-diskominfo-emblem.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
        }
        .font-mono-it {
            font-family: 'JetBrains Mono', monospace;
        }
        @media print {
            body {
                background-color: white !important;
                color: black !important;
                padding: 0 !important;
            }
            .no-print {
                display: none !important;
            }
            .page-break {
                page-break-before: always;
            }
            @page {
                size: A4 portrait;
                margin: 1.2cm 1.2cm 1.2cm 1.2cm;
            }
            table {
                page-break-inside: auto;
            }
            tr {
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body class="p-4 md:p-8">

    <!-- Top Action Bar (No Print) -->
    <div class="max-w-5xl mx-auto mb-6 flex items-center justify-between no-print bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        <a href="{{ route('dashboard') }}" class="text-xs font-bold text-slate-600 hover:text-blue-600 flex items-center gap-2">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Dashboard Utama</span>
        </a>

        <div class="flex items-center gap-3">
            <button onclick="window.print()" class="px-5 py-2.5 rounded-xl text-xs font-bold bg-blue-600 hover:bg-blue-700 text-white shadow-md shadow-blue-500/25 flex items-center gap-2 transition-all">
                <i class="fa-solid fa-print"></i>
                <span>Cetak Dokumen / Simpan PDF</span>
            </button>
        </div>
    </div>

    <!-- Document Container (A4 Proportions) -->
    <div class="max-w-5xl mx-auto bg-white p-8 md:p-12 rounded-2xl border border-slate-200 shadow-lg print:shadow-none print:border-none print:p-0">

        <!-- Kop Surat Resmi Pemerintah Kabupaten Cirebon -->
        <div class="flex items-center gap-6 pb-5 border-b-4 border-double border-slate-900">
            <img src="{{ asset('images/logo-diskominfo-emblem.png') }}" alt="Logo Kab. Cirebon" class="w-20 h-20 object-contain flex-shrink-0">
            <div class="text-center flex-1 pr-6">
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-800 leading-tight">PEMERINTAH KABUPATEN CIREBON</h3>
                <h1 class="text-xl font-black uppercase tracking-tight text-slate-900 leading-snug">DINAS KOMUNIKASI DAN INFORMATIKA</h1>
                <p class="text-xs font-semibold text-slate-700 mt-0.5">BIDANG STATISTIK, PERSANDIAN DAN E-GOVERNMENT (SPeGov)</p>
                <p class="text-[11px] text-slate-600 mt-1">
                    Jl. Sunan Drajat No. 15, Sumber, Kec. Sumber, Kabupaten Cirebon, Jawa Barat 45611<br>
                    Website: diskominfo.cirebonkab.go.id &bull; Pos-el: csirt@cirebonkab.go.id
                </p>
            </div>
        </div>

        <!-- Document Title & Legal Basis -->
        <div class="text-center my-6 space-y-1">
            <h1 class="text-base font-black uppercase tracking-wide text-slate-900 underline">
                LAPORAN EKSEKUTIF HASIL AUDIT &amp; PATROLI KEAMANAN CYBER TTIS (TOTAL: {{ $totalDevices }} RESPONDEN DARI {{ $auditedDepts->count() }} OPD)
            </h1>
            <p class="text-xs font-mono-it font-bold text-slate-600">
                Nomor: 045.2/TTIS-CSIRT/DISKOMINFO/{{ date('m/Y') }}
            </p>
            <p class="text-[11px] text-slate-500 italic max-w-3xl mx-auto pt-1">
                Berdasarkan Peraturan Badan Cyber dan Sandi Negara (BSSN) Nomor 10 Tahun 2020 tentang Tim Tanggap Insiden Cyber dan Surat Tanda Registrasi TTIS BSSN Kabupaten Cirebon (Masa Berlaku s.d 2028).
            </p>
        </div>

        <!-- Section 1: Ringkasan Eksekutif -->
        <div class="space-y-2 mb-6">
            <h3 class="text-xs font-black uppercase tracking-wider text-slate-900 bg-slate-100 p-2 rounded border-l-4 border-blue-600">
                I. RINGKASAN EKSEKUTIF (EXECUTIVE SUMMARY)
            </h3>
            <p class="text-xs text-slate-700 leading-relaxed text-justify">
                Dalam rangka mewujudkan kesiapan operasional Tim Tanggap Insiden Cyber (TTIS) Kabupaten Cirebon dan memastikan perlindungan data pada Sistem Pemerintahan Berbasis Elektronik (SPBE), Diskominfo Kabupaten Cirebon telah melaksanakan audit patroli cyber lapangan terhadap <strong>{{ $totalDevices }} responden pegawai</strong> pada <strong>{{ $auditedDepts->count() }} Perangkat Daerah</strong>, serta pemindaian kerentanan teknis website dinas menggunakan <strong>OWASP ZAP 2.17.0</strong> dan <strong>Nmap Zenmap</strong>.
            </p>
        </div>

        <!-- Section 2: Indikator & Metrik Kunci -->
        <div class="space-y-3 mb-6">
            <h3 class="text-xs font-black uppercase tracking-wider text-slate-900 bg-slate-100 p-2 rounded border-l-4 border-blue-600">
                II. INDIKATOR DAN METRIK KUNCI KESIAPAN CYBER
            </h3>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-center">
                <div class="p-3 rounded-lg border border-slate-200 bg-slate-50">
                    <div class="text-[10px] font-bold text-slate-500 uppercase">Total Responden Diperiksa</div>
                    <div class="text-2xl font-black font-mono-it text-slate-900 mt-1">{{ $totalDevices }}</div>
                    <div class="text-[10px] text-slate-400">Pegawai dari {{ $auditedDepts->count() }} OPD</div>
                </div>
                <div class="p-3 rounded-lg border border-slate-200 bg-slate-50">
                    <div class="text-[10px] font-bold text-slate-500 uppercase">Kepatuhan Total Responden</div>
                    <div class="text-2xl font-black font-mono-it text-blue-600 mt-1">{{ $avgScore }}%</div>
                    <div class="text-[10px] text-slate-400">Standar BSSN: &ge; 80%</div>
                </div>
                <div class="p-3 rounded-lg border border-slate-200 bg-slate-50">
                    <div class="text-[10px] font-bold text-slate-500 uppercase">Tiket Temuan Lapangan</div>
                    <div class="text-2xl font-black font-mono-it text-rose-600 mt-1">{{ $totalIssues }}</div>
                    <div class="text-[10px] text-slate-400">{{ $criticalIssues }} Tiket Kritis</div>
                </div>
                <div class="p-3 rounded-lg border border-slate-200 bg-slate-50">
                    <div class="text-[10px] font-bold text-slate-500 uppercase">Total Alert OWASP ZAP</div>
                    <div class="text-2xl font-black font-mono-it text-cyan-600 mt-1">{{ $totalWebAlerts }}</div>
                    <div class="text-[10px] text-slate-400">{{ $criticalWebCount }} Web Butuh Tindakan</div>
                </div>
            </div>
        </div>

        <!-- Section 3: Matriks Evaluasi per Instansi (Sesuai Permintaan: Header 1 Menganalisis Berapa Responden, Temuan Memenuhi & Tidak Memenuhi) -->
        <div class="space-y-3 mb-6">
            <h3 class="text-xs font-black uppercase tracking-wider text-slate-900 bg-slate-100 p-2 rounded border-l-4 border-blue-600">
                III. REKAPITULASI RESPONDEN DAN TEMUAN PERANGKAT DAERAH
            </h3>
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left border-collapse border border-slate-300">
                    <thead>
                        <tr class="bg-slate-100 text-slate-800 font-bold border-b border-slate-300">
                            <th class="p-2 border border-slate-300 text-center w-8">No</th>
                            <th class="p-2 border border-slate-300">Perangkat Daerah &amp; Kepala Instansi</th>
                            <th class="p-2 border border-slate-300 text-center">Responden</th>
                            <th class="p-2 border border-slate-300 text-center bg-emerald-50 text-emerald-900">Temuan Memenuhi</th>
                            <th class="p-2 border border-slate-300 text-center bg-rose-50 text-rose-900">Temuan Belum Memenuhi</th>
                            <th class="p-2 border border-slate-300 text-center">Kepatuhan (%)</th>
                            <th class="p-2 border border-slate-300 text-center">Status IF</th>
                            <th class="p-2 border border-slate-300 text-center">Temuan OWASP ZAP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($auditedDepts as $idx => $d)
                        <tr class="border-b border-slate-200">
                            <td class="p-2 border border-slate-300 text-center font-mono-it text-slate-500">{{ $idx + 1 }}</td>
                            <td class="p-2 border border-slate-300">
                                <div class="font-bold text-slate-900">{{ $d->name }} ({{ $d->code }})</div>
                                <div class="text-[10px] text-slate-500">Kadis/Kaban: {{ $d->head_of_department ?: '-' }}</div>
                            </td>
                            <td class="p-2 border border-slate-300 text-center font-mono-it font-bold">
                                {{ $d->total_respondents }} Orang
                            </td>
                            <td class="p-2 border border-slate-300 text-center font-mono-it font-bold text-emerald-700 bg-emerald-50/40">
                                {{ $d->findings_met }}
                            </td>
                            <td class="p-2 border border-slate-300 text-center font-mono-it font-bold text-rose-700 bg-rose-50/40">
                                {{ $d->findings_unmet }}
                            </td>
                            <td class="p-2 border border-slate-300 text-center font-mono-it font-bold">
                                {{ $d->average_compliance }}%
                            </td>
                            <td class="p-2 border border-slate-300 text-center font-bold text-[10px]">
                                @if($d->average_compliance >= 80)
                                    <span class="text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded">MEMENUHI</span>
                                @elseif($d->average_compliance >= 50)
                                    <span class="text-amber-700 bg-amber-50 px-2 py-0.5 rounded">PERLU PERBAIKAN</span>
                                @else
                                    <span class="text-rose-700 bg-rose-50 px-2 py-0.5 rounded">KRITIS</span>
                                @endif
                            </td>
                            <td class="p-2 border border-slate-300 text-center font-mono-it text-[10px]">
                                @if($d->web_scan)
                                    <span title="High">🔴{{ $d->web_scan->high_alerts }}</span>
                                    <span title="Med">🟠{{ $d->web_scan->medium_alerts }}</span>
                                    <span title="Low">🟡{{ $d->web_scan->low_alerts }}</span>
                                    @if($d->web_scan->has_rdp_open)
                                        <span class="text-rose-600 font-bold ml-1">RDP!</span>
                                    @endif
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Section 4: Rekomendasi & Tindak Lanjut -->
        <div class="space-y-2 mb-8">
            <h3 class="text-xs font-black uppercase tracking-wider text-slate-900 bg-slate-100 p-2 rounded border-l-4 border-blue-600">
                IV. KESIMPULAN DAN REKOMENDASI TINDAK LANJUT
            </h3>
            <ol class="list-decimal list-inside text-xs text-slate-700 space-y-1.5 leading-relaxed">
                <li>
                    <strong>Pemberlakuan Standar Antivirus Terpusat:</strong> Seluruh kepala perangkat daerah diinstruksikan menuntaskan instalasi antivirus resmi pada perangkat pegawai yang belum terlindungi.
                </li>
                <li>
                    <strong>Penegakan Kebijakan Meja Bersih (*Clean Desk Policy*):</strong> Dilarang keras menaruh atau menempelkan catatan kata sandi akun pada meja kerja maupun layar monitor.
                </li>
                <li>
                    <strong>Penutupan Port Terbuka Berisiko:</strong> Port Remote Desktop (RDP 3389) yang terdeteksi terbuka ke internet wajib segera ditutup melalui firewall dan dialihkan melalui VPN Diskominfo.
                </li>
                <li>
                    <strong>Pemasangan Security Header Web OPD:</strong> Pengelola web dinas wajib mengaktifkan header <em>Content-Security-Policy</em>, <em>X-Frame-Options</em>, dan atribut <em>HttpOnly</em> pada cookie aplikasi.
                </li>
            </ol>
        </div>

        <!-- Signature Block (Diskominfo Kab. Cirebon) -->
        <div class="pt-6 border-t-2 border-slate-300 grid grid-cols-2 gap-6 text-xs text-center break-inside-avoid">
            <div>
                <p class="text-slate-600">Mengetahui,</p>
                <p class="font-bold text-slate-900 mt-0.5">Kepala Bidang Statistik, Persandian dan E-Government</p>
                <div class="h-16 flex items-center justify-center">
                    <span class="text-[10px] text-slate-400 italic font-mono-it">[ Tanda Tangan ]</span>
                </div>
                <p class="font-black underline text-slate-900">Dr. H. HARTONO, M.Si</p>
                <p class="text-[11px] text-slate-500 font-mono-it">NIP. 19750812 199803 1 004</p>
            </div>

            <div>
                <p class="text-slate-600">Sumber, {{ date('d F Y') }}</p>
                <p class="font-bold text-slate-900 mt-0.5">Kepala Dinas Komunikasi dan Informatika<br>Kabupaten Cirebon</p>
                <div class="h-16 flex items-center justify-center">
                    <span class="text-[10px] text-slate-400 italic font-mono-it">[ Tanda Tangan Resmi ]</span>
                </div>
                <p class="font-black underline text-slate-900">BAMBANG SUDARYANTO, S.H., M.H.</p>
                <p class="text-[11px] text-slate-500 font-mono-it">NIP. 19710328 199703 1 005</p>
            </div>
        </div>

    </div>

</body>
</html>
