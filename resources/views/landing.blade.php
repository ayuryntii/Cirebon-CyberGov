<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Patroli Siber TTIS - Diskominfo Kabupaten Cirebon</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo-diskominfo-emblem.png') }}">

    <!-- Theme Preference Initialization (Default Light) -->
    <script>
        if (localStorage.theme === 'dark') {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace']
                    }
                }
            }
        }
    </script>

    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .font-mono-it {
            font-family: 'JetBrains Mono', monospace;
        }
    </style>
</head>
<body class="bg-[#f6f8fb] text-slate-800 dark:bg-slate-900 dark:text-slate-100 antialiased min-h-screen transition-colors duration-150">

    <!-- TOP NAVBAR -->
    <nav class="sticky top-0 z-50 bg-white/95 dark:bg-slate-900/95 backdrop-blur-sm border-b border-slate-200 dark:border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-[72px]">

                <!-- Left Brand Identity -->
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo-diskominfo-emblem.png') }}" alt="Logo Diskominfo" class="w-10 h-10 object-contain">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-sm font-extrabold text-slate-900 dark:text-white uppercase tracking-wide">DISKOMINFO</span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-blue-50 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300 border border-blue-200 dark:border-blue-800">
                                TTIS CSIRT
                            </span>
                        </div>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400 font-medium">Pemerintah Kabupaten Cirebon</p>
                    </div>
                </div>

                <!-- Center Navigation Links (Desktop) -->
                <div class="hidden lg:flex items-center gap-7 text-[13px] font-medium text-slate-600 dark:text-slate-300">
                    <a href="#hero-section" class="hover:text-blue-700 dark:hover:text-blue-400 transition-colors">Beranda</a>
                    <a href="#alur-section" class="hover:text-blue-700 dark:hover:text-blue-400 transition-colors">Alur Akses</a>
                    <a href="#statistik-section" class="hover:text-blue-700 dark:hover:text-blue-400 transition-colors">Statistik</a>
                    <a href="#jadwal-section" class="hover:text-blue-700 dark:hover:text-blue-400 transition-colors">Jadwal Patroli</a>
                    <a href="#tim-section" class="hover:text-blue-700 dark:hover:text-blue-400 transition-colors">Tim TTIS</a>
                </div>

                <!-- Right Controls -->
                <div class="flex items-center gap-2.5 sm:gap-3">
                    <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-lg bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs text-slate-600 dark:text-slate-300 tabular-nums">
                        <i class="fa-regular fa-clock text-slate-400"></i>
                        <span id="navClock" class="font-semibold">--:--:-- WIB</span>
                    </div>

                    <button id="landing-theme-toggle" type="button" class="p-2 rounded-lg bg-slate-50 hover:bg-slate-100 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700 transition-colors" title="Ganti Mode Terang / Gelap">
                        <i id="landing-dark-icon" class="fa-solid fa-moon text-xs hidden"></i>
                        <i id="landing-light-icon" class="fa-solid fa-sun text-xs hidden"></i>
                    </button>

                    <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg text-xs font-semibold bg-blue-700 hover:bg-blue-800 text-white transition-colors inline-flex items-center gap-2">
                        <i class="fa-solid fa-right-to-bracket text-[11px]"></i>
                        <span>Masuk ke Sistem</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section id="hero-section" class="bg-white dark:bg-slate-800/40 border-b border-slate-200 dark:border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">

                <!-- LEFT COLUMN -->
                <div class="lg:col-span-7 space-y-5">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300 border border-blue-200 dark:border-blue-800">
                        <i class="fa-solid fa-shield-halved text-[11px]"></i>
                        <span>Bidang Persandian &amp; Keamanan Informasi &bull; Kab. Cirebon</span>
                    </div>

                    <div class="space-y-3">
                        <h1 class="text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-slate-900 dark:text-white tracking-tight leading-[1.2]">
                            Sistem Informasi Patroli Siber &amp; Audit Keamanan OPD
                        </h1>
                        <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed max-w-2xl">
                            Portal koordinasi resmi <strong>Tim Tanggap Insiden Siber (TTIS)</strong> Diskominfo Kabupaten Cirebon untuk pelaksanaan audit kepatuhan 11 indikator perangkat kerja serta evaluasi kerentanan website instansi (<em>OWASP ZAP</em> &amp; <em>Nmap</em>).
                        </p>
                    </div>

                    <!-- CTA Buttons -->
                    <div class="pt-1 flex flex-wrap items-center gap-3">
                        <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-lg text-sm font-semibold bg-blue-700 hover:bg-blue-800 text-white transition-colors inline-flex items-center gap-2">
                            <i class="fa-solid fa-right-to-bracket text-xs"></i>
                            <span>Masuk ke Dashboard Internal</span>
                        </a>
                        <a href="#jadwal-section" class="px-5 py-2.5 rounded-lg text-sm font-semibold bg-white hover:bg-slate-50 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 border border-slate-300 dark:border-slate-600 transition-colors inline-flex items-center gap-2">
                            <i class="fa-solid fa-calendar-days text-slate-500 dark:text-slate-400 text-xs"></i>
                            <span>Lihat Jadwal Patroli ({{ $totalSchedules }})</span>
                        </a>
                    </div>

                    <!-- Security Notice -->
                    <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700 flex items-start gap-3 max-w-2xl">
                        <div class="w-8 h-8 rounded-lg bg-amber-50 dark:bg-amber-950/50 border border-amber-200 dark:border-amber-800/60 flex items-center justify-center text-amber-700 dark:text-amber-400 shrink-0 mt-0.5">
                            <i class="fa-solid fa-lock text-xs"></i>
                        </div>
                        <div class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                            <div class="font-bold text-slate-800 dark:text-white mb-0.5">Keterbukaan &amp; Kerahasiaan Informasi</div>
                            Sesuai <strong>UU No. 14 Tahun 2008 (Pasal 17)</strong>, rincian celah keamanan aplikasi, port server terbuka, dan bukti audit perangkat bersifat terbatas dan hanya dapat diakses oleh petugas maupun PIC IT OPD terotorisasi.
                        </div>
                    </div>
                </div>

                <!-- RIGHT COLUMN: CLEAN EXECUTIVE SUMMARY PANEL -->
                <div class="lg:col-span-5">
                    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden">
                        <div class="px-5 py-4 bg-slate-900 text-white flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-chart-simple text-blue-400 text-sm"></i>
                                <span class="text-xs font-bold uppercase tracking-wider">Ringkasan Status Audit TTIS</span>
                            </div>
                            <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                                Terkini 2026
                            </span>
                        </div>

                        <div class="p-5 space-y-4">
                            <div class="grid grid-cols-2 gap-3">
                                <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200/80 dark:border-slate-700">
                                    <div class="text-[11px] font-medium text-slate-500 dark:text-slate-400">Instansi Terdata</div>
                                    <div class="text-2xl font-extrabold text-slate-900 dark:text-white mt-0.5">{{ $totalDepartments }} <span class="text-xs font-medium text-slate-500">OPD</span></div>
                                </div>
                                <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200/80 dark:border-slate-700">
                                    <div class="text-[11px] font-medium text-slate-500 dark:text-slate-400">Perangkat Diperiksa</div>
                                    <div class="text-2xl font-extrabold text-slate-900 dark:text-white mt-0.5">{{ $totalChecklists }} <span class="text-xs font-medium text-slate-500">Unit</span></div>
                                </div>
                                <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200/80 dark:border-slate-700">
                                    <div class="text-[11px] font-medium text-slate-500 dark:text-slate-400">Website OPD Diaudit</div>
                                    <div class="text-2xl font-extrabold text-blue-700 dark:text-blue-400 mt-0.5">{{ $totalWebScans }} <span class="text-xs font-medium text-slate-500">Portal</span></div>
                                </div>
                                <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200/80 dark:border-slate-700">
                                    <div class="text-[11px] font-medium text-slate-500 dark:text-slate-400">Temuan Port RDP</div>
                                    <div class="text-2xl font-extrabold {{ $rdpExposedCount > 0 ? 'text-rose-700 dark:text-rose-400' : 'text-emerald-700 dark:text-emerald-400' }} mt-0.5">
                                        {{ $rdpExposedCount }} <span class="text-xs font-medium text-slate-500">Server</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Real-time Progress Indicators -->
                            <div class="pt-3 border-t border-slate-100 dark:border-slate-700 space-y-3">
                                <div>
                                    <div class="flex items-center justify-between text-xs mb-1">
                                        <span class="font-medium text-slate-600 dark:text-slate-300">Rata-rata Kepatuhan Perangkat</span>
                                        <span class="font-bold text-slate-900 dark:text-white">{{ $avgCompliance }}%</span>
                                    </div>
                                    <div class="w-full h-2 bg-slate-100 dark:bg-slate-700 rounded-full overflow-hidden">
                                        <div class="h-full bg-blue-700 dark:bg-blue-500 rounded-full" style="width: {{ min($avgCompliance, 100) }}%"></div>
                                    </div>
                                </div>

                                @php
                                    $schedPct = $totalSchedules > 0 ? round(($completedSchedules / $totalSchedules) * 100, 1) : 0;
                                @endphp
                                <div>
                                    <div class="flex items-center justify-between text-xs mb-1">
                                        <span class="font-medium text-slate-600 dark:text-slate-300">Realisasi Jadwal Patroli ({{ $completedSchedules }}/{{ $totalSchedules }})</span>
                                        <span class="font-bold text-slate-900 dark:text-white">{{ $schedPct }}%</span>
                                    </div>
                                    <div class="w-full h-2 bg-slate-100 dark:bg-slate-700 rounded-full overflow-hidden">
                                        <div class="h-full bg-emerald-600 dark:bg-emerald-500 rounded-full" style="width: {{ min($schedPct, 100) }}%"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="pt-3 border-t border-slate-100 dark:border-slate-700 flex items-center justify-between text-[11px] text-slate-500 dark:text-slate-400">
                                <span>Metode: OWASP ZAP &amp; Nmap</span>
                                <span class="font-semibold text-slate-700 dark:text-slate-300">11 Indikator BSSN</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 4 MACRO KPI CARDS -->
    <section id="statistik-section" class="py-10 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
            <div class="rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-5 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">OPD &amp; Instansi</span>
                    <div class="w-9 h-9 rounded-lg bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 flex items-center justify-center text-sm">
                        <i class="fa-solid fa-landmark"></i>
                    </div>
                </div>
                <div class="text-3xl font-extrabold text-slate-900 dark:text-white mt-2">{{ $totalDepartments }}</div>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Target inspeksi lapangan</p>
            </div>

            <div class="rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-5 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Responden Pegawai</span>
                    <div class="w-9 h-9 rounded-lg bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 flex items-center justify-center text-sm">
                        <i class="fa-solid fa-desktop"></i>
                    </div>
                </div>
                <div class="text-3xl font-extrabold text-slate-900 dark:text-white mt-2">{{ $totalChecklists }}</div>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">{{ $deviceStats['PC'] ?? 0 }} PC &bull; {{ $deviceStats['Laptop'] ?? 0 }} Laptop</p>
            </div>

            <div class="rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-5 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Jadwal Terlaksana</span>
                    <div class="w-9 h-9 rounded-lg bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 flex items-center justify-center text-sm">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                </div>
                <div class="text-3xl font-extrabold text-slate-900 dark:text-white mt-2">
                    {{ $completedSchedules }} <span class="text-base font-medium text-slate-400">/ {{ $totalSchedules }}</span>
                </div>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Realisasi {{ $schedPct }}% agenda patroli</p>
            </div>

            <div class="rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-5 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Rata-Rata Kepatuhan</span>
                    <div class="w-9 h-9 rounded-lg bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 flex items-center justify-center text-sm">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                </div>
                <div class="text-3xl font-extrabold {{ $avgCompliance >= 75 ? 'text-emerald-700 dark:text-emerald-400' : 'text-amber-700 dark:text-amber-400' }} mt-2">
                    {{ $avgCompliance }}%
                </div>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                    {{ $avgCompliance >= 75 ? 'Memenuhi standar minimum' : 'Perlu peningkatan kepatuhan' }}
                </p>
            </div>
        </div>
    </section>

    <!-- ALUR AKSES SISTEM -->
    <section id="alur-section" class="py-12 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto border-t border-slate-200 dark:border-slate-800">
        <div class="max-w-2xl mb-8">
            <span class="text-xs font-bold text-blue-700 dark:text-blue-400 uppercase tracking-wider">Struktur Navigasi</span>
            <h2 class="text-2xl font-extrabold text-slate-900 dark:text-white mt-1">Alur Akses Sistem Berjenjang</h2>
            <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">
                Pemisahan akses publik dan internal untuk menjaga kerahasiaan data hasil audit keamanan informasi daerah.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="p-6 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <span class="w-9 h-9 rounded-lg bg-slate-100 dark:bg-slate-700 flex items-center justify-center text-slate-800 dark:text-white text-sm font-bold">01</span>
                    <span class="px-2.5 py-0.5 rounded text-[11px] font-semibold bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300">Publik</span>
                </div>
                <h3 class="text-base font-bold text-slate-900 dark:text-white mb-2">Portal Informasi Publik</h3>
                <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">
                    Menampilkan transparansi jadwal patroli, susunan tim pelaksana TTIS, dan statistik makro kepatuhan tanpa mengekspos celah teknis.
                </p>
            </div>

            <div class="p-6 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <span class="w-9 h-9 rounded-lg bg-blue-50 dark:bg-blue-900/40 flex items-center justify-center text-blue-700 dark:text-blue-300 text-sm font-bold">02</span>
                    <span class="px-2.5 py-0.5 rounded text-[11px] font-semibold bg-blue-50 dark:bg-blue-900/40 text-blue-700 dark:text-blue-300">Autentikasi</span>
                </div>
                <h3 class="text-base font-bold text-slate-900 dark:text-white mb-2">Otentikasi 4 Peran (RBAC)</h3>
                <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">
                    Pembatasan hak akses terpisah bagi Administrator Persandian, Petugas Patroli, PIC IT OPD, dan Pimpinan Dinas.
                </p>
                <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-700">
                    <a href="{{ route('login') }}" class="text-xs font-semibold text-blue-700 dark:text-blue-400 hover:underline inline-flex items-center gap-1.5">
                        <span>Buka Halaman Login</span>
                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </a>
                </div>
            </div>

            <div class="p-6 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <span class="w-9 h-9 rounded-lg bg-emerald-50 dark:bg-emerald-900/40 flex items-center justify-center text-emerald-700 dark:text-emerald-300 text-sm font-bold">03</span>
                    <span class="px-2.5 py-0.5 rounded text-[11px] font-semibold bg-emerald-50 dark:bg-emerald-900/40 text-emerald-700 dark:text-emerald-300">Internal</span>
                </div>
                <h3 class="text-base font-bold text-slate-900 dark:text-white mb-2">Operasional &amp; Pelaporan</h3>
                <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">
                    Pengelolaan checklist 11 indikator, pencatatan hasil scan OWASP ZAP &amp; Nmap, pelacakan perbaikan SLA, serta cetak berita acara.
                </p>
            </div>
        </div>
    </section>

    <!-- JADWAL PATROLI -->
    <section id="jadwal-section" class="py-12 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto border-t border-slate-200 dark:border-slate-800">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-6 gap-4">
            <div>
                <span class="text-xs font-bold text-blue-700 dark:text-blue-400 uppercase tracking-wider">Agenda Patroli 2026</span>
                <h2 class="text-2xl font-extrabold text-slate-900 dark:text-white mt-1">Jadwal Patroli Siber TTIS</h2>
                <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 mt-1">
                    Daftar agenda inspeksi perangkat dan pengujian keamanan aplikasi web pada perangkat daerah Kabupaten Cirebon.
                </p>
            </div>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <label for="schedSearch" class="sr-only">Cari jadwal dinas atau tim</label>
                    <input type="text" id="schedSearch" placeholder="Cari nama dinas atau tim..."
                           class="pl-9 pr-4 py-2 rounded-lg text-xs bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 text-slate-800 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600 w-full sm:w-64">
                </div>
                <span class="px-3 py-2 rounded-lg text-xs font-semibold bg-emerald-50 dark:bg-emerald-950/50 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800 inline-flex items-center justify-center gap-1.5 shrink-0">
                    <i class="fa-solid fa-circle-check text-[11px]"></i>
                    <span>{{ $completedSchedules }} Selesai</span>
                </span>
            </div>
        </div>

        <div class="overflow-x-auto rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-xs">
            <table class="w-full text-left border-collapse text-xs" id="schedTable">
                <thead>
                    <tr class="border-b border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/60 text-slate-600 dark:text-slate-300 uppercase text-[11px] font-semibold">
                        <th class="py-3.5 px-4 w-12 text-center">No</th>
                        <th class="py-3.5 px-4">Tanggal &amp; Hari</th>
                        <th class="py-3.5 px-6">Dinas / Instansi Target</th>
                        <th class="py-3.5 px-4">Tim Pelaksana</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/70">
                    @foreach($schedules as $idx => $s)
                    <tr class="sched-row hover:bg-slate-50 dark:hover:bg-slate-700/30 transition-colors">
                        <td class="py-3 px-4 text-center text-slate-400 tabular-nums">{{ $idx + 1 }}</td>
                        <td class="py-3 px-4">
                            <div class="font-semibold text-slate-900 dark:text-white">{{ $s->date_label }}</div>
                            <div class="text-[11px] text-slate-500 dark:text-slate-400">{{ $s->day_name }}</div>
                        </td>
                        <td class="py-3 px-6">
                            <div class="font-semibold text-slate-800 dark:text-slate-100 sched-name">{{ $s->department->name ?? $s->department_code ?? '-' }}</div>
                            <div class="text-[11px] text-slate-400 font-mono-it">{{ $s->department->code ?? $s->department_code ?? '-' }}</div>
                        </td>
                        <td class="py-3 px-4">
                            <span class="sched-team px-2.5 py-1 rounded-md text-[11px] font-semibold bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-200">
                                {{ $s->team->name ?? $s->pic_team ?? 'Tim TTIS' }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-center">
                            @if($s->status == 'Selesai')
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800 inline-flex items-center gap-1">
                                <i class="fa-solid fa-check text-[10px]"></i> Selesai
                            </span>
                            @elseif($s->status == 'Sedang Berlangsung')
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-blue-50 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300 border border-blue-200 dark:border-blue-800 inline-flex items-center gap-1">
                                Berlangsung
                            </span>
                            @else
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300 border border-amber-200 dark:border-amber-800 inline-flex items-center gap-1">
                                {{ $s->status }}
                            </span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <!-- SUSUNAN TIM OPERASIONAL -->
    <section id="tim-section" class="py-12 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto border-t border-slate-200 dark:border-slate-800">
        <div class="max-w-2xl mb-8">
            <span class="text-xs font-bold text-blue-700 dark:text-blue-400 uppercase tracking-wider">Personel Persandian</span>
            <h2 class="text-2xl font-extrabold text-slate-900 dark:text-white mt-1">Susunan Tim Patroli Siber TTIS</h2>
            <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">
                Petugas teknis Bidang Persandian Diskominfo yang ditugaskan melaksanakan audit lapangan dan pengujian kerentanan OPD.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @forelse($teams as $team)
            <div class="p-6 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xs">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100 dark:border-slate-700">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-blue-50 dark:bg-blue-900/40 text-blue-700 dark:text-blue-300 border border-blue-200 dark:border-blue-800 flex items-center justify-center font-bold text-sm">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-slate-900 dark:text-white">{{ $team->name }}</h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Koordinator: {{ $team->leader_name ?: 'Tim Persandian' }}</p>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-200">
                        {{ $team->members->count() }} Personel
                    </span>
                </div>
                <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs">
                    @foreach($team->members as $member)
                    <div class="p-2.5 rounded-lg bg-slate-50 dark:bg-slate-900/50 border border-slate-200/70 dark:border-slate-700 flex items-center justify-between">
                        <span class="font-semibold text-slate-800 dark:text-slate-200">{{ $member->name }}</span>
                        <span class="text-[11px] text-slate-500 dark:text-slate-400">{{ $member->role }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @empty
            <div class="col-span-full p-6 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-center text-xs text-slate-500">
                Belum ada data tim patroli yang terdaftar.
            </div>
            @endforelse
        </div>
    </section>

    <!-- 4 PILAR TEKNIS -->
    <section class="py-12 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto border-t border-slate-200 dark:border-slate-800">
        <div class="max-w-2xl mb-8">
            <span class="text-xs font-bold text-blue-700 dark:text-blue-400 uppercase tracking-wider">Metodologi Audit</span>
            <h2 class="text-2xl font-extrabold text-slate-900 dark:text-white mt-1">4 Pilar Operasional Keamanan Informasi</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="p-5 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 space-y-2.5">
                <div class="w-10 h-10 rounded-lg bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-200 flex items-center justify-center text-base">
                    <i class="fa-solid fa-bug"></i>
                </div>
                <h4 class="text-sm font-bold text-slate-900 dark:text-white">Pengujian OWASP ZAP</h4>
                <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">
                    Pemeriksaan celah aplikasi web dinas mencakup keamanan header CSP, Anti-Clickjacking, HSTS, dan atribut cookie sesi.
                </p>
            </div>

            <div class="p-5 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 space-y-2.5">
                <div class="w-10 h-10 rounded-lg bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-200 flex items-center justify-center text-base">
                    <i class="fa-solid fa-network-wired"></i>
                </div>
                <h4 class="text-sm font-bold text-slate-900 dark:text-white">Pemindaian Port Nmap</h4>
                <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">
                    Deteksi layanan dan port terbuka ke jaringan publik, khususnya pencegahan eksposur Port 3389 (RDP).
                </p>
            </div>

            <div class="p-5 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 space-y-2.5">
                <div class="w-10 h-10 rounded-lg bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-200 flex items-center justify-center text-base">
                    <i class="fa-solid fa-list-check"></i>
                </div>
                <h4 class="text-sm font-bold text-slate-900 dark:text-white">11 Indikator Kepatuhan</h4>
                <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">
                    Audit langsung workstation aparatur meliputi keaslian OS, antivirus, kata sandi, clean desk, dan keamanan fisik ruangan.
                </p>
            </div>

            <div class="p-5 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 space-y-2.5">
                <div class="w-10 h-10 rounded-lg bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-200 flex items-center justify-center text-base">
                    <i class="fa-solid fa-file-signature"></i>
                </div>
                <h4 class="text-sm font-bold text-slate-900 dark:text-white">Pelaporan Kedinasan</h4>
                <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">
                    Penyusunan berita acara audit, laporan eksekutif pimpinan, serta ekspor rekapitulasi Excel multi-sheet.
                </p>
            </div>
        </div>
    </section>

    <!-- FOOTER CTA -->
    <section class="py-10 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
        <div class="p-8 rounded-2xl bg-slate-900 text-white flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-1.5">
                <h2 class="text-xl sm:text-2xl font-extrabold">Akses Portal Operasional Internal</h2>
                <p class="text-xs sm:text-sm text-slate-300 max-w-xl">
                    Masuk menggunakan akun kedinasan untuk mengisi checklist patroli, memperbarui tindak lanjut temuan OPD, atau mengunduh laporan resmi.
                </p>
            </div>
            <a href="{{ route('login') }}" class="px-5 py-3 rounded-lg text-sm font-semibold bg-blue-600 hover:bg-blue-500 text-white inline-flex items-center justify-center gap-2 shrink-0 transition-colors">
                <i class="fa-solid fa-lock text-xs"></i>
                <span>Halaman Login Petugas</span>
            </a>
        </div>
    </section>

    <!-- OFFICIAL FOOTER -->
    <footer class="border-t border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 py-8 text-xs text-slate-500 dark:text-slate-400">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo-diskominfo-emblem.png') }}" alt="Logo Diskominfo" class="w-9 h-9 object-contain">
                <div>
                    <p class="font-bold text-slate-900 dark:text-white text-sm">Dinas Komunikasi dan Informatika Kabupaten Cirebon</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Bidang Persandian &amp; Keamanan Informasi &bull; Tim Tanggap Insiden Siber (TTIS)</p>
                </div>
            </div>
            <div class="text-xs text-slate-500 dark:text-slate-400 text-center md:text-right">
                &copy; {{ date('Y') }} Pemerintah Kabupaten Cirebon. Seluruh Hak Dilindungi.
            </div>
        </div>
    </footer>

    <!-- SCRIPTS -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // 1. Live WIB Digital Clock
            function updateClock() {
                const now = new Date();
                const timeStr = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false }) + ' WIB';
                const el = document.getElementById('navClock');
                if (el) el.textContent = timeStr;
            }
            setInterval(updateClock, 1000);
            updateClock();

            // 2. Schedule Live Search Filter
            const searchInput = document.getElementById('schedSearch');
            if (searchInput) {
                searchInput.addEventListener('input', function () {
                    const q = this.value.toLowerCase().trim();
                    const rows = document.querySelectorAll('.sched-row');
                    rows.forEach(row => {
                        const name = row.querySelector('.sched-name')?.textContent.toLowerCase() || '';
                        const team = row.querySelector('.sched-team')?.textContent.toLowerCase() || '';
                        row.style.display = (name.includes(q) || team.includes(q)) ? '' : 'none';
                    });
                });
            }

            // 3. Theme Toggle
            const btn = document.getElementById('landing-theme-toggle');
            const darkIcon = document.getElementById('landing-dark-icon');
            const lightIcon = document.getElementById('landing-light-icon');

            function syncIcons() {
                if (document.documentElement.classList.contains('dark')) {
                    darkIcon.classList.add('hidden');
                    lightIcon.classList.remove('hidden');
                } else {
                    lightIcon.classList.add('hidden');
                    darkIcon.classList.remove('hidden');
                }
            }
            syncIcons();

            if (btn) {
                btn.addEventListener('click', function () {
                    if (document.documentElement.classList.contains('dark')) {
                        document.documentElement.classList.remove('dark');
                        localStorage.setItem('theme', 'light');
                    } else {
                        document.documentElement.classList.add('dark');
                        localStorage.setItem('theme', 'dark');
                    }
                    syncIcons();
                });
            }
        });
    </script>
</body>
</html>
