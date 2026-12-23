<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Resmi Rekapitulasi Patroli Cyber TTIS - Diskominfo Kabupaten Cirebon</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-diskominfo-emblem.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Tinos:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        .kop-font {
            font-family: 'Tinos', serif;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background: white !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            @page {
                size: A4 portrait;
                margin: 1.2cm 1.2cm 1.2cm 1.2cm;
            }
            .page-dinas {
                page-break-after: always !important;
                page-break-inside: avoid !important;
                margin-bottom: 0 !important;
                padding: 0 !important;
                box-shadow: none !important;
                border: none !important;
            }
            .page-dinas:last-child {
                page-break-after: auto !important;
            }
            table {
                page-break-inside: avoid;
            }
            tr {
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body class="bg-slate-100 min-h-screen text-slate-800 antialiased p-4 md:p-8">

    <!-- Action Toolbar (Hidden during print) -->
    <div class="max-w-4xl mx-auto mb-6 bg-white p-4 rounded-2xl shadow-sm border border-slate-200 no-print flex flex-col md:flex-row items-center justify-between gap-4">
        <!-- Filter Selector -->
        <div class="flex items-center gap-3 w-full md:w-auto">
            <a href="{{ route('checklists.index') }}" class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition-all flex items-center gap-2 border border-slate-200">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali</span>
            </a>

            <div class="flex items-center gap-2 flex-1 md:flex-initial">
                <label for="printDepartmentSelect" class="text-xs font-bold text-slate-600 whitespace-nowrap">Pilih Output OPD:</label>
                <select id="printDepartmentSelect" onchange="window.location.href = this.value" class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold bg-slate-50 focus:bg-white focus:outline-none focus:border-blue-500">
                    <option value="{{ route('checklists.print') }}" {{ empty($selectedDept) ? 'selected' : '' }}>
                        📄 Semua OPD (Cetak Multi-Halaman)
                    </option>
                    @foreach($allDepartments as $d)
                        <option value="{{ route('checklists.print', ['department_id' => $d->id]) }}" {{ ($selectedDept && $selectedDept->id == $d->id) ? 'selected' : '' }}>
                            🏢 {{ $d->code }} - {{ $d->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Download & Print Buttons -->
        <div class="flex items-center gap-2.5 w-full md:w-auto justify-end">
            <!-- Export Excel Button -->
            <a href="{{ route('checklists.export.excel', ['department_id' => $selectedDept->id ?? '']) }}" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-sm flex items-center gap-2 transition-all">
                <i class="fa-solid fa-file-excel text-base"></i>
                <span>Unduh Excel</span>
            </a>

            <!-- Print / PDF Button -->
            <button onclick="window.print()" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold shadow-md shadow-blue-500/20 flex items-center gap-2 transition-all">
                <i class="fa-solid fa-print text-base"></i>
                <span>Cetak / Simpan PDF</span>
            </button>
        </div>
    </div>

    <!-- Main Container -->
    <div class="max-w-4xl mx-auto space-y-8 print:space-y-0">
        @forelse($departments as $dept)
            @php
                $checklists = $dept->checklists;
                $totalRespondents = $checklists->count();

                // Hitung responden memenuhi vs tidak memenuhi untuk tiap 11 indikator
                $indicatorsData = [
                    [
                        'name' => 'Penggunaan Password Login Akun',
                        'desc' => 'Perangkat terlindungi otentikasi login',
                        'yes' => $checklists->where('has_login_password', true)->count(),
                        'no' => $checklists->where('has_login_password', false)->count(),
                        'critical_label' => 'Rentan akses tanpa otentikasi (login bypass)',
                        'ok_label' => 'Akses terproteksi password',
                    ],
                    [
                        'name' => 'Sistem Operasi Original Berlisensi',
                        'desc' => 'OS resmi terbebas dari patch/crack ilegal',
                        'yes' => $checklists->where('is_os_original', true)->count(),
                        'no' => $checklists->where('is_os_original', false)->count(),
                        'critical_label' => 'Penggunaan OS bajakan rentan backdoor/trojan',
                        'ok_label' => 'OS original berlisensi resmi',
                    ],
                    [
                        'name' => 'Pembaruan Patch Sistem Operasi',
                        'desc' => 'Patch security update berkala terpasang',
                        'yes' => $checklists->where('is_os_updated', true)->count(),
                        'no' => $checklists->where('is_os_updated', false)->count(),
                        'critical_label' => 'OS usang memiliki celah zero-day belum tertutup',
                        'ok_label' => 'Pembaruan keamanan rutin aktif',
                    ],
                    [
                        'name' => 'Sinkronisasi Waktu Server / NTP',
                        'desc' => 'Waktu tersinkronisasi untuk validitas log',
                        'yes' => $checklists->where('is_time_synced', true)->count(),
                        'no' => $checklists->where('is_time_synced', false)->count(),
                        'critical_label' => 'Waktu tidak sinkron menyulitkan audit forensik',
                        'ok_label' => 'Waktu tersinkron otomatis',
                    ],
                    [
                        'name' => 'Perangkat Terinstall Antivirus Aktif',
                        'desc' => 'Endpoint protection aktif dengan real-time shield',
                        'yes' => $checklists->where('has_antivirus', true)->count(),
                        'no' => $checklists->where('has_antivirus', false)->count(),
                        'critical_label' => 'Tanpa proteksi antivirus rentan serangan malware/ransomware',
                        'ok_label' => 'Terpasang antivirus aktif',
                    ],
                    [
                        'name' => 'Pembaruan Signature Antivirus',
                        'desc' => 'Definisi virus terupdate berkala',
                        'yes' => $checklists->where('is_antivirus_updated', true)->count(),
                        'no' => $checklists->where('is_antivirus_updated', false)->count(),
                        'critical_label' => 'Definisi virus usang tidak mendeteksi malware varian baru',
                        'ok_label' => 'Database virus terupdate',
                    ],
                    [
                        'name' => 'Kebijakan Tidak Menaruh Password di Meja',
                        'desc' => 'Bebas catatan password/sticky note di monitor/meja',
                        'yes' => $checklists->where('no_password_on_desk', true)->count(),
                        'no' => $checklists->where('no_password_on_desk', false)->count(),
                        'critical_label' => 'Password terpapar di meja kerja rentan social engineering',
                        'ok_label' => 'Disimpan aman tanpa catatan fisik terbuka',
                    ],
                    [
                        'name' => 'Meja Bersih dari Dokumen Rahasia (Clean Desk)',
                        'desc' => 'Dokumen penting/rahasia tersimpan di laci terkunci',
                        'yes' => $checklists->where('desk_clean_of_secret_docs', true)->count(),
                        'no' => $checklists->where('desk_clean_of_secret_docs', false)->count(),
                        'critical_label' => 'Dokumen sensitif tergeletak di atas meja tanpa pengawasan',
                        'ok_label' => 'Clean Desk Policy ditaati',
                    ],
                    [
                        'name' => 'Pengawasan CCTV Ruangan',
                        'desc' => 'Tersedia kamera pengawas aktif',
                        'yes' => $checklists->where('has_cctv', true)->count(),
                        'no' => $checklists->where('has_cctv', false)->count(),
                        'critical_label' => 'Area kerja/server belum tercover pengawasan visual CCTV',
                        'ok_label' => 'Terdapat CCTV pemantau',
                    ],
                    [
                        'name' => 'Ketersediaan APAR Pemadam Api',
                        'desc' => 'APAR siap pakai di ruang kerja/server',
                        'yes' => $checklists->where('has_apar', true)->count(),
                        'no' => $checklists->where('has_apar', false)->count(),
                        'critical_label' => 'Tidak tersedia APAR darurat jika terjadi korsleting listrik',
                        'ok_label' => 'Tersedia APAR siap pakai',
                    ],
                    [
                        'name' => 'Kontrol Akses Pintu Ruang Server/Kerja',
                        'desc' => 'Akses pintu terkunci / berizin khusus',
                        'yes' => $checklists->where('has_door_access', true)->count(),
                        'no' => $checklists->where('has_door_access', false)->count(),
                        'critical_label' => 'Akses fisik bebas dimasuki pihak tidak berkepentingan',
                        'ok_label' => 'Akses pintu terkontrol',
                    ],
                ];

                $totalYesAll = 0;
                $totalNoAll = 0;
                foreach ($indicatorsData as $ind) {
                    $totalYesAll += $ind['yes'];
                    $totalNoAll += $ind['no'];
                }
                $grandTotalItems = $totalYesAll + $totalNoAll;
                $overallCompliancePct = $grandTotalItems > 0 ? round(($totalYesAll / $grandTotalItems) * 100, 1) : 0;

                // Logika IF Status Kepatuhan
                if ($overallCompliancePct >= 80.0) {
                    $ifCategory = 'BAIK / MEMENUHI STANDAR';
                    $ifBadge = 'bg-emerald-100 text-emerald-800 border-emerald-300';
                    $ifTindakLanjut = 'Pertahankan kepatuhan keamanan informasi dan jadwalkan evaluasi berkala.';
                } elseif ($overallCompliancePct >= 50.0) {
                    $ifCategory = 'SEDANG / PERLU PENINGKATAN';
                    $ifBadge = 'bg-amber-100 text-amber-800 border-amber-300';
                    $ifTindakLanjut = 'Lakukan percepatan perbaikan pada indikator lisensi OS, antivirus, dan Clean Desk Policy.';
                } else {
                    $ifCategory = 'KRITIS / BUTUH TINDAKAN SEGERA';
                    $ifBadge = 'bg-rose-100 text-rose-800 border-rose-300';
                    $ifTindakLanjut = 'Wajib dilakukan intervensi pembenahan teknis darurat oleh PIC IT didampingi Tim TTIS Diskominfo.';
                }
            @endphp

            <div class="page-dinas bg-white p-8 md:p-10 rounded-2xl shadow-md border border-slate-200">
                
                <!-- Formal Kop Surat -->
                <div class="flex items-center justify-between border-b-4 border-double border-slate-900 pb-3 mb-5">
                    <div class="w-20 h-20 flex items-center justify-center flex-shrink-0">
                        <img src="{{ asset('images/logo-diskominfo.png') }}" alt="Logo Diskominfo Kabupaten Cirebon" class="w-20 h-20 object-contain filter drop-shadow-sm">
                    </div>
                    <div class="text-center flex-1 px-3 kop-font">
                        <h3 class="text-sm font-bold tracking-widest uppercase text-slate-700">PEMERINTAH KABUPATEN CIREBON</h3>
                        <h2 class="text-xl font-black uppercase text-slate-900 tracking-wider">DINAS KOMUNIKASI DAN INFORMATIKA</h2>
                        <h4 class="text-base font-black uppercase text-blue-900">TIM TANGGAP INSIDEN CYBER (TTIS / CSIRT)</h4>
                        <p class="text-[11px] text-slate-600 font-sans mt-0.5">Jl. Sunan Kalijaga No. 7, Sumber, Kec. Sumber, Kabupaten Cirebon, Jawa Barat 45611</p>
                        <p class="text-[10px] text-slate-500 font-sans">Laman: diskominfo.cirebonkab.go.id &bull; Pos-el: csirt@cirebonkab.go.id</p>
                    </div>
                    <div class="w-20 h-20 flex items-center justify-center flex-shrink-0">
                        <div class="w-16 h-16 rounded-xl border border-slate-300 text-slate-500 flex flex-col items-center justify-center text-[10px] font-bold text-center">
                            <i class="fa-solid fa-shield-halved text-xl mb-0.5 text-blue-700"></i>
                            <span>TTIS RESMI</span>
                        </div>
                    </div>
                </div>

                <!-- Header 1: Rekapitulasi & Analisis Responden (Sesuai Permintaan) -->
                <div class="text-center my-3 pb-2 border-b border-slate-200">
                    <h1 class="text-base sm:text-lg font-black uppercase tracking-tight text-slate-900">
                        REKAPITULASI &amp; ANALISIS AUDIT PATROLI CYBER TTIS (TOTAL: {{ $totalRespondents }} RESPONDEN)
                    </h1>
                    <p class="text-xs font-bold text-blue-800 mt-0.5 uppercase">
                        PERANGKAT DAERAH: {{ $dept->name }} ({{ $dept->code }})
                    </p>
                    <p class="text-[11px] text-slate-500">
                        Nomor Berita Acara: TTIS/BA-AUDIT/{{ $dept->code }}/{{ date('Y') }} &bull; Tanggal Pemeriksaan: {{ date('d F Y') }}
                    </p>
                </div>

                <!-- OPD Identity Bar -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3 my-4 text-xs">
                    <div class="p-2.5 bg-slate-50 border border-slate-200 rounded-xl">
                        <span class="text-[10px] font-bold uppercase text-slate-400 block">Perangkat Daerah Terperiksa</span>
                        <div class="font-bold text-slate-900">{{ $dept->name }}</div>
                        <div class="text-[11px] text-slate-500">Alamat: {{ $dept->address ?: 'Lingkungan Pemda' }}</div>
                    </div>

                    <div class="p-2.5 bg-slate-50 border border-slate-200 rounded-xl">
                        <span class="text-[10px] font-bold uppercase text-slate-400 block">Kepala Instansi Terperiksa</span>
                        <div class="font-bold text-slate-900">{{ $dept->head_of_department ?: 'Kepala Dinas ' . $dept->name }}</div>
                        <div class="text-[11px] text-slate-500">PIC IT: {{ $dept->it_pic_name ?: 'Staf Pengelola IT' }}</div>
                    </div>

                    <div class="p-2.5 bg-blue-50/70 border border-blue-200 rounded-xl flex items-center justify-around text-center">
                        <div>
                            <span class="text-[10px] font-bold uppercase text-slate-500 block">Total Responden</span>
                            <span class="text-xl font-black text-slate-900">{{ $totalRespondents }} Pegawai</span>
                        </div>
                        <div class="h-8 w-px bg-slate-300"></div>
                        <div>
                            <span class="text-[10px] font-bold uppercase text-slate-500 block">Kepatuhan Total</span>
                            <span class="text-xl font-black text-blue-700">{{ $overallCompliancePct }}%</span>
                        </div>
                    </div>
                </div>

                <!-- Narasi Analisis Hasil Patroli TTIS Menggunakan Logika IF Berdasarkan Responden -->
                <div class="my-4 p-4 rounded-xl bg-slate-50 border border-slate-300 text-xs space-y-2">
                    <div class="flex items-center justify-between pb-1.5 border-b border-slate-200">
                        <span class="font-bold text-slate-900 flex items-center gap-1.5 uppercase text-[11px]">
                            <i class="fa-solid fa-calculator text-blue-600"></i>
                            <span>ANALISIS KELAIKAN HASIL AUDIT DENGAN FORMULASI LOGIKA IF</span>
                        </span>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $ifBadge }}">
                            IF Kepatuhan: {{ $ifCategory }}
                        </span>
                    </div>

                    <p class="text-slate-700 leading-relaxed text-[11px]">
                        Berdasarkan hasil uji petik dan verifikasi teknis Tim Tanggap Insiden Cyber (TTIS) Diskominfo terhadap <strong>{{ $totalRespondents }} responden pegawai</strong> pada <strong>{{ $dept->name }}</strong>, diperoleh rincian evaluasi sebagai berikut:
                    </p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2 text-[11px] text-slate-700">
                        <div class="p-2 rounded bg-white border border-slate-200 space-y-1">
                            <div><strong>1. Lisensi Sistem Operasi:</strong> Dari total {{ $totalRespondents }} responden, terdata <strong>{{ $indicatorsData[1]['yes'] }} pegawai ({{ $totalRespondents > 0 ? round(($indicatorsData[1]['yes'] / $totalRespondents) * 100) : 0 }}%)</strong> menggunakan OS original berlisensi resmi, sedangkan <strong>{{ $indicatorsData[1]['no'] }} pegawai</strong> masih menggunakan OS bajakan/tanpa lisensi resmi.</div>
                            <div class="text-[10px] text-slate-500 italic">IF OS Original &lt; 50%: Wajib intervensi volume licensing Pemkab untuk mencegah celah keamanan aktivator pihak ketiga.</div>
                        </div>

                        <div class="p-2 rounded bg-white border border-slate-200 space-y-1">
                            <div><strong>2. Proteksi Antivirus:</strong> Dari total {{ $totalRespondents }} responden, sebanyak <strong>{{ $indicatorsData[4]['yes'] }} pegawai</strong> telah terpasang antivirus aktif, dan <strong>{{ $indicatorsData[4]['no'] }} pegawai</strong> teridentifikasi tanpa proteksi antivirus aktif.</div>
                            <div class="text-[10px] text-slate-500 italic">IF Antivirus Belum 100%: Berpotensi menyebarkan malware lateral movement di jaringan intra-pemerintah.</div>
                        </div>

                        <div class="p-2 rounded bg-white border border-slate-200 space-y-1">
                            <div><strong>3. Password Login Akun:</strong> Dari total {{ $totalRespondents }} responden, sebanyak <strong>{{ $indicatorsData[0]['yes'] }} pegawai</strong> telah mengaktifkan password login, dan <strong>{{ $indicatorsData[0]['no'] }} pegawai</strong> belum memasang password (login langsung tanpa sandi).</div>
                            <div class="text-[10px] text-slate-500 italic">IF Login Tanpa Password: Akses fisik langsung memungkinkan data dinas diakses pihak tak bertanggung jawab.</div>
                        </div>

                        <div class="p-2 rounded bg-white border border-slate-200 space-y-1">
                            <div><strong>4. Clean Desk Policy:</strong> Dari total {{ $totalRespondents }} responden, sebanyak <strong>{{ $indicatorsData[6]['yes'] }} pegawai</strong> tertib tidak menempelkan password di meja, dan <strong>{{ $indicatorsData[7]['yes'] }} pegawai</strong> tertib merapikan dokumen rahasia dari meja saat ditinggalkan.</div>
                            <div class="text-[10px] text-slate-500 italic">IF Catatan Password di Meja &gt; 0: Pelanggaran kepatuhan ISO/SNI 27001 terkait kerahasiaan kredensial.</div>
                        </div>
                    </div>
                </div>

                <!-- Tabel Rekapitulasi Temuan Memenuhi vs Belum Memenuhi (Tanpa Menyebut Nama Satu Per Satu) -->
                <div class="my-4 overflow-x-auto">
                    <table class="w-full text-left text-[11px] border-collapse border border-slate-400">
                        <thead>
                            <tr class="bg-slate-900 text-white font-bold text-center border border-slate-900">
                                <th class="border border-slate-400 p-2 w-10">No</th>
                                <th class="border border-slate-400 p-2">Parameter Pemeriksaan Cyber TTIS</th>
                                <th class="border border-slate-400 p-2 w-28 text-center bg-emerald-900/90 text-white">Temuan Memenuhi (Orang)</th>
                                <th class="border border-slate-400 p-2 w-28 text-center bg-rose-900/90 text-white">Temuan Belum Memenuhi (Orang)</th>
                                <th class="border border-slate-400 p-2 w-24 text-center">Tingkat Kepatuhan</th>
                                <th class="border border-slate-400 p-2">Evaluasi Kondisi IF &amp; Rekomendasi Tindak Lanjut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($indicatorsData as $idx => $ind)
                            @php
                                $pct = $totalRespondents > 0 ? round(($ind['yes'] / $totalRespondents) * 100, 1) : 0;
                                $isSafe = $pct >= 80.0;
                                $isCrit = $pct < 50.0;
                            @endphp
                            <tr class="border-b border-slate-300 {{ $idx % 2 == 1 ? 'bg-slate-50/70' : 'bg-white' }}">
                                <td class="border border-slate-300 p-1.5 text-center font-bold text-slate-500">{{ $idx + 1 }}</td>
                                <td class="border border-slate-300 p-1.5">
                                    <div class="font-bold text-slate-900">{{ $ind['name'] }}</div>
                                    <div class="text-[10px] text-slate-500">{{ $ind['desc'] }}</div>
                                </td>
                                <td class="border border-slate-300 p-1.5 text-center font-black text-emerald-700 bg-emerald-50/40 text-xs">
                                    {{ $ind['yes'] }} Orang
                                </td>
                                <td class="border border-slate-300 p-1.5 text-center font-black text-rose-700 bg-rose-50/40 text-xs">
                                    {{ $ind['no'] }} Orang
                                </td>
                                <td class="border border-slate-300 p-1.5 text-center font-black {{ $isSafe ? 'text-emerald-700' : ($isCrit ? 'text-rose-700' : 'text-amber-700') }}">
                                    {{ $pct }}%
                                </td>
                                <td class="border border-slate-300 p-1.5 text-[10px]">
                                    @if($isCrit)
                                        <span class="font-bold text-rose-700">KRITIS:</span> {{ $ind['critical_label'] }}. <strong>Rekomendasi:</strong> Wajib segera dipenuhi oleh seluruh {{ $ind['no'] }} pegawai terkait.
                                    @elseif(!$isSafe)
                                        <span class="font-bold text-amber-700">PERHATIAN:</span> {{ $ind['yes'] }} dari {{ $totalRespondents }} memenuhi. Sisa {{ $ind['no'] }} perangkat perlu dijadwalkan pemutakhiran.
                                    @else
                                        <span class="font-bold text-emerald-700">MEMENUHI:</span> {{ $ind['ok_label'] }} telah terlaksana dengan sangat baik.
                                    @endif
                                </td>
                            </tr>
                            @endforeach

                            <!-- Summary Row: Total Temuan Memenuhi vs Belum Memenuhi -->
                            <tr class="bg-slate-100 font-bold border-t-2 border-slate-600 text-xs">
                                <td colspan="2" class="border border-slate-400 p-2 text-right font-black uppercase tracking-wider">
                                    TOTAL AKUMULASI TEMUAN:
                                </td>
                                <td class="border border-slate-400 p-2 text-center font-black text-emerald-800 bg-emerald-100/60">
                                    {{ $totalYesAll }} Temuan Memenuhi
                                </td>
                                <td class="border border-slate-400 p-2 text-center font-black text-rose-800 bg-rose-100/60">
                                    {{ $totalNoAll }} Temuan Belum Memenuhi
                                </td>
                                <td class="border border-slate-400 p-2 text-center font-black text-blue-900 bg-blue-100/60">
                                    {{ $overallCompliancePct }}%
                                </td>
                                <td class="border border-slate-400 p-2 font-black text-slate-800">
                                    Kategori Kepatuhan: <span class="uppercase underline">{{ $ifCategory }}</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Tindak Lanjut & Rekomendasi Wajib Diskominfo -->
                <div class="my-4 p-3.5 rounded-xl border border-slate-300 bg-slate-50 text-xs space-y-1.5">
                    <span class="font-bold text-slate-900 block text-[11px] uppercase">
                        Catatan &amp; Tindak Lanjut Tim Tanggap Insiden Cyber (TTIS):
                    </span>
                    <p class="text-[11px] text-slate-700 leading-relaxed">
                        1. Penanggung Jawab IT OPD (<strong>{{ $dept->it_pic_name ?: 'Tim IT ' . $dept->name }}</strong>) wajib menindaklanjuti <strong>{{ $totalNoAll }} temuan belum memenuhi</strong> paling lambat 14 (empat belas) hari kerja sejak dokumen ini diterbitkan.<br>
                        2. Prioritas utama penanganan adalah penginstalan Endpoint Antivirus pada seluruh perangkat pegawai yang belum terlindungi, serta penerapan sandi akun.<br>
                        3. Hasil remediasi wajib diunggah ke Sistem Manajemen Patroli Cyber Diskominfo untuk verifikasi penutupan tiket temuan.
                    </p>
                </div>

                <!-- Formal Dual Signatures (Official Kadis Names Sesuai Arahan) -->
                <div class="mt-8 grid grid-cols-2 text-center text-xs break-inside-avoid gap-4">
                    <!-- Pihak Pertama: Diskominfo Kab. Cirebon -->
                    <div class="space-y-1">
                        <p class="text-slate-600 font-medium">Pemeriksa / Tim Pelaksana,</p>
                        <p class="font-bold text-slate-900">Kepala Dinas Komunikasi dan Informatika<br>Kabupaten Cirebon</p>
                        <div class="h-16 flex items-center justify-center">
                            <span class="text-[10px] text-slate-400 italic font-mono-it">[ Tanda Tangan Resmi ]</span>
                        </div>
                        <p class="font-black text-slate-900 underline text-sm">BAMBANG SUDARYANTO, S.H., M.H.</p>
                        <p class="text-[11px] text-slate-600">Pembina Utama Muda (IV/c)</p>
                        <p class="text-[10px] text-slate-500 font-mono-it">NIP. 19710328 199703 1 005</p>
                    </div>

                    <!-- Pihak Kedua: Kepala OPD Terperiksa -->
                    <div class="space-y-1">
                        <p class="text-slate-600 font-medium">Mengetahui / Menyetujui,</p>
                        <p class="font-bold text-slate-900">Kepala {{ $dept->name }}<br>Kabupaten Cirebon</p>
                        <div class="h-16 flex items-center justify-center">
                            <span class="text-[10px] text-slate-400 italic font-mono-it">[ Tanda Tangan &amp; Stempel ]</span>
                        </div>
                        <p class="font-black text-slate-900 underline text-sm">
                            {{ $dept->head_of_department ?: 'KEPALA ' . strtoupper($dept->name) }}
                        </p>
                        <p class="text-[11px] text-slate-600">Pejabat Pembina Kepegawaian OPD</p>
                        <p class="text-[10px] text-slate-500 font-mono-it">NIP. ...................................................</p>
                    </div>
                </div>

            </div>
        @empty
            <div class="bg-white p-12 text-center rounded-2xl shadow-sm border border-slate-200">
                <p class="text-slate-400">Tidak ada data dinas untuk dicetak.</p>
            </div>
        @endforelse
    </div>

</body>
</html>
