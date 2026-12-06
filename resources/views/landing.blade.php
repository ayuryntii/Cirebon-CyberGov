<!DOCTYPE html>
<html lang="id" class="dark scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Patroli Cyber TTIS - Diskominfo Kabupaten Cirebon</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo-diskominfo-emblem.png') }}">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        cyber: {
                            dark: '#050811',
                            card: '#0a0f1d',
                            cardHover: '#0f172a',
                            border: '#1e293b',
                            cyan: '#06b6d4',
                            blue: '#3b82f6',
                            emerald: '#10b981',
                            amber: '#f59e0b',
                            rose: '#f43f5e'
                        }
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace']
                    }
                }
            }
        }
    </script>

    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #050811;
        }
        .font-mono-it { font-family: 'JetBrains Mono', monospace; }

        /* Cyber Perspective Grid */
        .cyber-grid {
            background-size: 40px 40px;
            background-image: 
                linear-gradient(to right, rgba(6, 182, 212, 0.05) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(6, 182, 212, 0.05) 1px, transparent 1px);
        }

        /* Glassmorphism Card Style */
        .cyber-glass {
            background: rgba(10, 15, 29, 0.75);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(30, 41, 59, 0.8);
        }

        .cyber-glass:hover {
            border-color: rgba(6, 182, 212, 0.5);
        }

        /* Radar Scanner Animation */
        @keyframes radarSweep {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .animate-radar-sweep {
            animation: radarSweep 4s linear infinite;
            transform-origin: center center;
        }

        /* Glowing Laser Shimmer */
        @keyframes laserScan {
            0% { transform: translateY(-100%); opacity: 0; }
            50% { opacity: 0.6; }
            100% { transform: translateY(1000%); opacity: 0; }
        }
        .laser-scanline {
            animation: laserScan 6s ease-in-out infinite;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #050811;
        }
        ::-webkit-scrollbar-thumb {
            background: #1e293b;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #06b6d4;
        }
    </style>
</head>
<body class="bg-[#050811] text-slate-100 cyber-grid min-h-screen relative overflow-x-hidden selection:bg-cyan-500 selection:text-black">

    <!-- INTERACTIVE CYBER CONSTELLATION CANVAS -->
    <canvas id="cyberCanvas" class="fixed inset-0 pointer-events-none z-0 opacity-40"></canvas>

    <!-- AMBIENT GLOWING RADIAL LIGHTS -->
    <div class="fixed top-0 left-1/2 -translate-x-1/2 w-[800px] h-[450px] bg-gradient-to-b from-cyan-500/15 via-blue-600/10 to-transparent blur-3xl pointer-events-none z-0"></div>
    <div class="fixed top-[450px] left-[-150px] w-[500px] h-[500px] bg-blue-600/10 rounded-full blur-3xl pointer-events-none z-0"></div>
    <div class="fixed top-[850px] right-[-150px] w-[550px] h-[550px] bg-cyan-600/10 rounded-full blur-3xl pointer-events-none z-0"></div>

    <!-- WRAPPER CONTENT -->
    <div class="relative z-10">

        <!-- TOP NAVBAR (HIGH-TECH COMMAND BAR) -->
        <nav class="sticky top-0 z-50 backdrop-blur-2xl bg-[#050811]/85 border-b border-cyan-500/20 transition-all shadow-2xl">
            <!-- Top laser accent line -->
            <div class="absolute inset-x-0 top-0 h-[2px] bg-gradient-to-r from-transparent via-cyan-400 to-transparent opacity-75"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-20">
                    
                    <!-- Left Brand Identity -->
                    <div class="flex items-center gap-3.5">
                        <div class="relative group">
                            <div class="absolute -inset-1 bg-gradient-to-r from-cyan-500 to-blue-600 rounded-2xl blur opacity-30 group-hover:opacity-75 transition duration-500"></div>
                            <img src="{{ asset('images/logo-diskominfo-emblem.png') }}" alt="Logo Diskominfo" class="relative w-11 h-11 object-contain drop-shadow">
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-black text-white uppercase tracking-wider">DISKOMINFO</span>
                                <span class="px-2 py-0.5 rounded text-[10px] font-mono-it font-extrabold bg-cyan-950/90 text-cyan-400 border border-cyan-800/80 shadow-sm flex items-center gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-cyan-400 animate-pulse"></span>
                                    <span>TTIS CSIRT</span>
                                </span>
                            </div>
                            <p class="text-[11px] text-slate-400 font-semibold tracking-wide">KABUPATEN CIREBON</p>
                        </div>
                    </div>

                    <!-- Center Navigation Links (Desktop) -->
                    <div class="hidden lg:flex items-center gap-7 text-xs font-semibold text-slate-300">
                        <a href="#hero-section" class="hover:text-cyan-400 transition-colors flex items-center gap-1.5 py-1">
                            <i class="fa-solid fa-house-chimney text-[11px] text-cyan-500"></i>
                            <span>Beranda</span>
                        </a>
                        <a href="#alur-section" class="hover:text-cyan-400 transition-colors flex items-center gap-1.5 py-1">
                            <i class="fa-solid fa-route text-[11px] text-slate-400"></i>
                            <span>Alur Akses</span>
                        </a>
                        <a href="#statistik-section" class="hover:text-cyan-400 transition-colors flex items-center gap-1.5 py-1">
                            <i class="fa-solid fa-chart-simple text-[11px] text-slate-400"></i>
                            <span>Statistik Publik</span>
                        </a>
                        <a href="#jadwal-section" class="hover:text-cyan-400 transition-colors flex items-center gap-1.5 py-1">
                            <i class="fa-solid fa-calendar-days text-[11px] text-slate-400"></i>
                            <span>Jadwal Patroli</span>
                        </a>
                        <a href="#tim-section" class="hover:text-cyan-400 transition-colors flex items-center gap-1.5 py-1">
                            <i class="fa-solid fa-user-shield text-[11px] text-slate-400"></i>
                            <span>Tim TTIS</span>
                        </a>
                    </div>

                    <!-- Right Controls: Live Clock & Login Button -->
                    <div class="flex items-center gap-3 sm:gap-4">
                        <!-- SOC Live Clock -->
                        <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-900/90 border border-slate-800 text-[11px] font-mono-it text-slate-300 shadow-inner">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                            <span class="text-slate-400">WIB:</span>
                            <span id="navClock" class="text-cyan-400 font-bold">--:--:--</span>
                        </div>

                        <!-- CTA Login Button -->
                        <a href="{{ route('login') }}" 
                           class="relative group overflow-hidden px-5 py-2.5 rounded-xl text-xs font-bold font-mono-it bg-gradient-to-r from-blue-600 via-cyan-600 to-cyan-500 hover:from-blue-500 hover:to-cyan-400 text-white shadow-lg shadow-cyan-500/25 transition-all flex items-center gap-2">
                            <span class="absolute top-0 right-0 w-8 h-full bg-white/20 skew-x-12 -translate-x-24 group-hover:translate-x-32 transition-transform duration-1000"></span>
                            <i class="fa-solid fa-shield-cat text-[11px] text-cyan-200"></i>
                            <span>Masuk ke Sistem</span>
                        </a>
                    </div>
                </div>
            </div>
        </nav>

        <!-- HERO SECTION (2-COLUMN HIGH-IMPACT CYBER COMMAND CENTER) -->
        <section id="hero-section" class="relative pt-8 sm:pt-14 pb-16 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                
                <!-- LEFT COLUMN: TITLE, BADGE, & ACTION BUTTONS (7 COLUMNS) -->
                <div class="lg:col-span-7 space-y-6 text-left">
                    
                    <!-- Official Gov CSIRT Tag -->
                    <div class="inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full text-xs font-mono-it font-extrabold bg-gradient-to-r from-cyan-950/80 to-blue-950/80 text-cyan-300 border border-cyan-500/30 backdrop-blur shadow-lg shadow-cyan-500/10">
                        <span class="relative flex h-2.5 w-2.5">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-cyan-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-cyan-500"></span>
                        </span>
                        <span class="tracking-wider">PEMERINTAH KABUPATEN CIREBON &bull; TTIS CSIRT</span>
                    </div>

                    <!-- Main Headline with Cyber Gradient -->
                    <div class="space-y-2">
                        <div class="text-xs font-mono-it font-bold text-slate-400 uppercase tracking-widest flex items-center gap-2">
                            <span class="w-2 h-[2px] bg-cyan-400"></span>
                            <span>SISTEM INFORMASI PATROLI CYBER &amp; EVALUASI KERENTANAN</span>
                        </div>
                        <h1 class="text-3xl sm:text-5xl lg:text-[54px] font-black text-white tracking-tight leading-[1.15]">
                            Monitoring Ketahanan Cyber &amp; <br class="hidden sm:block">
                            <span class="bg-gradient-to-r from-cyan-400 via-sky-300 to-blue-500 bg-clip-text text-transparent drop-shadow-sm">
                                Audit Keamanan Informasi OPD
                            </span>
                        </h1>
                    </div>

                    <!-- Authoritative Description -->
                    <p class="text-sm sm:text-base text-slate-300 leading-relaxed max-w-2xl">
                        Portal resmi <strong>Tim Tanggap Insiden Cyber (TTIS)</strong> Bidang Persandian Diskominfo Kabupaten Cirebon untuk koordinasi audit lapangan 11 parameter perangkat workstation dan pemindaian celah keamanan web (*Vulnerability Assessment* via <em>OWASP ZAP 2.17.0</em> &amp; <em>Nmap 7.993</em>).
                    </p>

                    <!-- Quick Spec Tags Bar -->
                    <div class="flex flex-wrap items-center gap-2.5 pt-1 text-[11px] font-mono-it text-slate-300">
                        <span class="px-2.5 py-1 rounded-lg bg-slate-900/90 border border-slate-800 flex items-center gap-1.5">
                            <i class="fa-solid fa-building-shield text-cyan-400"></i>
                            <span>31 OPD Sasaran</span>
                        </span>
                        <span class="px-2.5 py-1 rounded-lg bg-slate-900/90 border border-slate-800 flex items-center gap-1.5">
                            <i class="fa-solid fa-desktop text-blue-400"></i>
                            <span>377 Workstation Terdata</span>
                        </span>
                        <span class="px-2.5 py-1 rounded-lg bg-slate-900/90 border border-slate-800 flex items-center gap-1.5">
                            <i class="fa-solid fa-shield-virus text-rose-400"></i>
                            <span>OWASP ZAP &amp; Nmap Engine</span>
                        </span>
                    </div>

                    <!-- Call To Action Buttons -->
                    <div class="pt-2 flex flex-wrap items-center gap-3.5 sm:gap-4">
                        <a href="{{ route('login') }}" 
                           class="px-7 py-3.5 rounded-2xl text-xs sm:text-sm font-bold font-mono-it bg-gradient-to-r from-cyan-500 via-blue-600 to-indigo-600 hover:from-cyan-400 hover:to-blue-500 text-white shadow-xl shadow-cyan-500/30 transition-all flex items-center gap-3 hover:scale-[1.02] active:scale-[0.98]">
                            <i class="fa-solid fa-right-to-bracket text-sm"></i>
                            <span>Masuk ke Dashboard Internal</span>
                        </a>
                        <a href="#jadwal-section" 
                           class="px-6 py-3.5 rounded-2xl text-xs sm:text-sm font-bold font-mono-it bg-slate-900/90 hover:bg-slate-800 text-slate-200 border border-slate-700/80 transition-all flex items-center gap-2 hover:border-cyan-500/50">
                            <i class="fa-solid fa-calendar-days text-cyan-400"></i>
                            <span>Lihat Jadwal Patroli (31 Dinas)</span>
                        </a>
                    </div>

                    <!-- Security Notice Card (Refined & Professional) -->
                    <div class="p-4 rounded-2xl bg-gradient-to-r from-amber-950/20 via-slate-900/80 to-slate-900/90 border border-amber-900/50 flex items-start gap-3.5 shadow-lg max-w-2xl">
                        <div class="w-9 h-9 rounded-xl bg-amber-500/10 border border-amber-500/30 flex items-center justify-center text-amber-400 shrink-0 mt-0.5">
                            <i class="fa-solid fa-lock text-sm"></i>
                        </div>
                        <div class="text-xs text-slate-300 leading-relaxed">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-amber-400 font-bold uppercase tracking-wider text-[10px] font-mono-it">
                                    KEBIJAKAN KERAHASIAAN INFORMASI CYBER
                                </span>
                                <span class="px-1.5 py-0.2 rounded text-[9px] font-mono-it font-extrabold bg-amber-900/60 text-amber-300">
                                    TERBATAS / RAHASIA
                                </span>
                            </div>
                            Sesuai <strong>UU No. 14 Tahun 2008 (Pasal 17)</strong>, data rincian celah kerentanan aplikasi, port terbuka, dan bukti audit bersifat terbatas. Akses penuh hanya dapat dibuka melalui otentikasi login aparatur dan petugas terdaftar.
                        </div>
                    </div>

                </div>

                <!-- RIGHT COLUMN: INTERACTIVE CYBER SOC HUD CONSOLE (5 COLUMNS) -->
                <div class="lg:col-span-5">
                    <div class="relative rounded-3xl cyber-glass p-5 sm:p-6 shadow-2xl border border-cyan-500/30 overflow-hidden">
                        
                        <!-- Top Glowing Laser Line -->
                        <div class="absolute inset-x-0 top-0 h-[2px] bg-gradient-to-r from-transparent via-cyan-400 to-transparent"></div>
                        <div class="absolute -right-16 -top-16 w-48 h-48 bg-cyan-500/15 rounded-full blur-2xl pointer-events-none"></div>
                        <div class="absolute -left-16 -bottom-16 w-48 h-48 bg-blue-600/15 rounded-full blur-2xl pointer-events-none"></div>

                        <!-- Console Header / Terminal Window Bar -->
                        <div class="flex items-center justify-between pb-4 border-b border-slate-800">
                            <div class="flex items-center gap-2">
                                <span class="w-3 h-3 rounded-full bg-rose-500/80 inline-block"></span>
                                <span class="w-3 h-3 rounded-full bg-amber-500/80 inline-block"></span>
                                <span class="w-3 h-3 rounded-full bg-emerald-500/80 inline-block"></span>
                                <span class="ml-2 text-xs font-mono-it font-bold text-slate-300">TTIS-SOC-TERMINAL // v2.4</span>
                            </div>
                            <span class="px-2 py-0.5 rounded text-[10px] font-mono-it font-extrabold bg-emerald-950/80 text-emerald-400 border border-emerald-800/80 flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-ping"></span>
                                <span>ONLINE</span>
                            </span>
                        </div>

                        <!-- Central Radar Scanner & Telemetry -->
                        <div class="py-5 flex flex-col items-center justify-center text-center relative">
                            
                            <!-- Circular Radar Visual -->
                            <div class="relative w-44 h-44 sm:w-48 sm:h-48 rounded-full border border-cyan-500/30 bg-[#070d1a]/80 flex items-center justify-center shadow-inner shadow-cyan-500/10 mb-4 overflow-hidden">
                                <!-- Concentric Rings -->
                                <div class="absolute inset-4 rounded-full border border-cyan-500/20"></div>
                                <div class="absolute inset-10 rounded-full border border-cyan-500/25"></div>
                                <div class="absolute inset-16 rounded-full border border-cyan-500/30"></div>
                                
                                <!-- Crosshairs -->
                                <div class="absolute inset-x-0 top-1/2 h-[1px] bg-cyan-500/20"></div>
                                <div class="absolute inset-y-0 left-1/2 w-[1px] bg-cyan-500/20"></div>

                                <!-- Rotating Sweep Line -->
                                <div class="absolute inset-0 animate-radar-sweep pointer-events-none">
                                    <div class="w-1/2 h-1/2 bg-gradient-to-br from-cyan-400/40 via-cyan-500/10 to-transparent origin-bottom-right rounded-tl-full"></div>
                                </div>

                                <!-- Center Shield Emblem -->
                                <div class="relative z-10 w-12 h-12 rounded-xl bg-slate-900/90 border border-cyan-400/50 flex items-center justify-center text-cyan-300 text-xl shadow-lg shadow-cyan-500/30">
                                    <i class="fa-solid fa-shield-halved animate-pulse"></i>
                                </div>

                                <!-- Target Blips on Radar -->
                                <span class="absolute top-10 left-12 w-2 h-2 rounded-full bg-cyan-400 animate-ping"></span>
                                <span class="absolute bottom-12 right-14 w-2 h-2 rounded-full bg-rose-400 animate-ping"></span>
                                <span class="absolute top-16 right-10 w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                            </div>

                            <div class="text-xs font-mono-it font-extrabold text-white tracking-wider">
                                KABUPATEN CIREBON CYBER DEFENSE
                            </div>
                            <p class="text-[11px] text-slate-400 font-mono-it mt-0.5">
                                Active Node: Diskominfo Server Persandian
                            </p>
                        </div>

                        <!-- Real-time Live Metrics Strip -->
                        <div class="grid grid-cols-2 gap-2.5 pt-3 border-t border-slate-800 text-xs font-mono-it">
                            <div class="p-2.5 rounded-xl bg-slate-900/90 border border-slate-800/80">
                                <span class="text-slate-400 text-[10px] block uppercase">Evaluasi Web Dinamis</span>
                                <span class="text-cyan-400 font-extrabold text-sm">{{ $totalWebScans }} Web Aplikasi</span>
                            </div>
                            <div class="p-2.5 rounded-xl bg-slate-900/90 border border-slate-800/80">
                                <span class="text-slate-400 text-[10px] block uppercase">Deteksi Port RDP</span>
                                <span class="{{ $rdpExposedCount > 0 ? 'text-rose-400' : 'text-emerald-400' }} font-extrabold text-sm">
                                    {{ $rdpExposedCount }} Port 3389 Terbuka
                                </span>
                            </div>
                        </div>

                        <!-- Simulated Console Logs Ticker -->
                        <div class="mt-3 p-3 rounded-xl bg-black/60 border border-slate-800/90 font-mono-it text-[10.5px] space-y-1 text-left overflow-hidden">
                            <div class="text-cyan-400 flex items-center justify-between">
                                <span>&gt; TTIS_ENGINE: ACTIVE</span>
                                <span class="text-slate-400">LATENCY: 14ms</span>
                            </div>
                            <div class="text-slate-400 truncate">
                                [SCAN] Syncing 31 OPD audit datasets...
                            </div>
                            <div class="text-emerald-400 truncate">
                                [VERIFIED] 377 Workstations verified by TTIS Team.
                            </div>
                            <div class="text-cyan-300 truncate">
                                [STATUS] 11 Security Parameters evaluated.
                            </div>
                        </div>

                        <!-- Bottom Footer Info -->
                        <div class="mt-3 pt-2 border-t border-slate-800/80 flex items-center justify-between text-[10px] font-mono-it text-slate-400">
                            <span>ENCRYPTION: AES-256</span>
                            <span class="text-cyan-400 font-bold">DISPERSANDI &bull; KAB. CIREBON</span>
                        </div>

                    </div>
                </div>

            </div>
        </section>

        <!-- 4 GLOWING MACRO KPI STATISTIC CARDS (REAL DATA & MICRO-CHARTS) -->
        <section id="statistik-section" class="py-10 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                
                <!-- CARD 1: OPD SASARAN -->
                <div class="relative overflow-hidden rounded-2xl cyber-glass p-5 shadow-xl transition-all duration-300 hover:-translate-y-1 group">
                    <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-blue-500 to-cyan-500"></div>
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="text-[11px] font-mono-it font-bold uppercase tracking-wider text-slate-400">OPD &amp; Kecamatan</span>
                            <h3 class="text-3xl font-black font-mono-it text-white mt-1 tracking-tight">{{ $totalDepartments }}</h3>
                            <p class="text-xs text-blue-400 font-semibold mt-1 flex items-center gap-1.5">
                                <i class="fa-solid fa-building-shield text-[11px]"></i>
                                <span>Target Inspeksi Lapangan</span>
                            </p>
                        </div>
                        <div class="w-12 h-12 rounded-2xl bg-blue-600/10 border border-blue-500/30 text-blue-400 flex items-center justify-center text-xl group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-landmark"></i>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-800 flex items-center justify-between text-[11px] text-slate-400 font-mono-it">
                        <span>Cakupan Patroli</span>
                        <span class="text-cyan-400 font-bold">100% Terdata</span>
                    </div>
                </div>

                <!-- CARD 2: RESPONDEN & WORKSTATION -->
                <div class="relative overflow-hidden rounded-2xl cyber-glass p-5 shadow-xl transition-all duration-300 hover:-translate-y-1 group">
                    <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-cyan-500 to-teal-500"></div>
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="text-[11px] font-mono-it font-bold uppercase tracking-wider text-slate-400">Responden Pegawai</span>
                            <h3 class="text-3xl font-black font-mono-it text-cyan-400 mt-1 tracking-tight">{{ $totalChecklists }}</h3>
                            <p class="text-xs text-slate-400 font-semibold mt-1 flex items-center gap-1.5 font-mono-it">
                                <i class="fa-solid fa-desktop text-cyan-400 text-[11px]"></i>
                                <span>{{ $deviceStats['PC'] ?? 233 }} PC &bull; {{ $deviceStats['Laptop'] ?? 144 }} Laptop</span>
                            </p>
                        </div>
                        <div class="w-12 h-12 rounded-2xl bg-cyan-600/10 border border-cyan-500/30 text-cyan-400 flex items-center justify-center text-xl group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-users-viewfinder"></i>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-800 flex items-center justify-between text-[11px] text-slate-400 font-mono-it">
                        <span>Status Audit</span>
                        <span class="text-emerald-400 font-bold">Terverifikasi TTIS</span>
                    </div>
                </div>

                <!-- CARD 3: JADWAL PATROLI -->
                <div class="relative overflow-hidden rounded-2xl cyber-glass p-5 shadow-xl transition-all duration-300 hover:-translate-y-1 group">
                    <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-emerald-500 to-cyan-500"></div>
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="text-[11px] font-mono-it font-bold uppercase tracking-wider text-slate-400">Jadwal Terlaksana</span>
                            <h3 class="text-3xl font-black font-mono-it text-emerald-400 mt-1 tracking-tight">
                                {{ $completedSchedules }} <span class="text-lg text-slate-400 font-normal">/ {{ $totalSchedules }}</span>
                            </h3>
                            <p class="text-xs text-slate-400 font-semibold mt-1 flex items-center gap-1.5 font-mono-it">
                                <i class="fa-solid fa-calendar-check text-emerald-400 text-[11px]"></i>
                                <span>Oktober &amp; November 2026</span>
                            </p>
                        </div>
                        <div class="w-12 h-12 rounded-2xl bg-emerald-600/10 border border-emerald-500/30 text-emerald-400 flex items-center justify-center text-xl group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-clock-rotate-left"></i>
                        </div>
                    </div>
                    <!-- Mini Progress Bar -->
                    <div class="mt-4 pt-3 border-t border-slate-800">
                        <div class="flex items-center justify-between text-[11px] text-slate-400 font-mono-it mb-1.5">
                            <span>Realisasi Patroli</span>
                            <span class="text-emerald-400 font-bold">{{ $totalSchedules > 0 ? round(($completedSchedules/$totalSchedules)*100, 1) : 0 }}%</span>
                        </div>
                        <div class="w-full bg-slate-800 h-1.5 rounded-full overflow-hidden">
                            <div class="bg-gradient-to-r from-emerald-500 to-cyan-400 h-full rounded-full" style="width: {{ $totalSchedules > 0 ? ($completedSchedules/$totalSchedules)*100 : 0 }}%"></div>
                        </div>
                    </div>
                </div>

                <!-- CARD 4: RATA-RATA KEPATUHAN -->
                <div class="relative overflow-hidden rounded-2xl cyber-glass p-5 shadow-xl transition-all duration-300 hover:-translate-y-1 group">
                    <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-indigo-500 to-cyan-500"></div>
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="text-[11px] font-mono-it font-bold uppercase tracking-wider text-slate-400">Rata-Rata Kepatuhan</span>
                            <h3 class="text-3xl font-black font-mono-it {{ $avgCompliance >= 75 ? 'text-emerald-400' : 'text-amber-400' }} mt-1 tracking-tight">
                                {{ $avgCompliance }}%
                            </h3>
                            <p class="text-xs text-slate-400 font-semibold mt-1 flex items-center gap-1.5 font-mono-it">
                                <i class="fa-solid fa-chart-pie text-cyan-400 text-[11px]"></i>
                                <span>11 Parameter Keamanan</span>
                            </p>
                        </div>
                        <div class="w-12 h-12 rounded-2xl bg-indigo-600/10 border border-indigo-500/30 text-indigo-400 flex items-center justify-center text-xl group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-shield-virus"></i>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-800 flex items-center justify-between text-[11px] text-slate-400 font-mono-it">
                        <span>Evaluasi Standar</span>
                        <span class="{{ $avgCompliance >= 75 ? 'text-emerald-400' : 'text-amber-400' }} font-bold">
                            {{ $avgCompliance >= 75 ? 'Memenuhi Standar' : 'Perlu Peningkatan' }}
                        </span>
                    </div>
                </div>

            </div>
        </section>

        <!-- ALUR AKSES SISTEM (3-STEP CONNECTED WORKFLOW) -->
        <section id="alur-section" class="py-16 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto border-t border-slate-800/80">
            <div class="text-center max-w-3xl mx-auto mb-12 space-y-2">
                <span class="text-xs font-mono-it font-extrabold text-cyan-400 uppercase tracking-widest flex items-center justify-center gap-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-cyan-400 animate-pulse"></span>
                    <span>STRUKTUR NAVIGASI &amp; HAK AKSES PENGGUNA</span>
                </span>
                <h2 class="text-2xl sm:text-4xl font-black text-white">Alur Akses Sistem Terisolasi</h2>
                <p class="text-xs sm:text-sm text-slate-400 leading-relaxed">
                    Sistem dirancang berjenjang untuk menjamin kerahasiaan data keamanan informasi dan pemisahan wewenang operasional.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 relative">
                
                <!-- TAHAP 1: DASHBOARD AWAL (PUBLIK) -->
                <div class="p-6 rounded-3xl cyber-glass relative overflow-hidden group hover:border-cyan-400 transition-all shadow-xl">
                    <div class="absolute -top-10 -right-10 w-24 h-24 bg-cyan-500/10 rounded-full blur-xl"></div>
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-2xl bg-cyan-500/10 border border-cyan-500/30 flex items-center justify-center text-cyan-400 text-lg font-mono-it font-bold">
                            01
                        </div>
                        <span class="px-2.5 py-0.5 rounded text-[10px] font-mono-it font-extrabold bg-cyan-950 text-cyan-300 border border-cyan-800">
                            TAHAP 1: PUBLIK
                        </span>
                    </div>
                    <h3 class="text-base font-bold text-white mb-2 flex items-center gap-2">
                        <span>Halaman Dashboard Awal</span>
                    </h3>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        Halaman ini. Berfungsi sebagai etalase informasi resmi, transparansi jadwal patroli, susunan tim TTIS, dan statistik makro seluruh OPD tanpa mengekspos rincian kerentanan sensitif.
                    </p>
                    <div class="mt-4 pt-3 border-t border-slate-800 text-[11px] font-mono-it text-cyan-400 flex items-center gap-1.5">
                        <i class="fa-solid fa-globe text-xs"></i>
                        <span>Akses Bebas (Tanpa Otentikasi)</span>
                    </div>
                </div>

                <!-- TAHAP 2: HALAMAN LOGIN (AUTENTIKASI RBAC) -->
                <div class="p-6 rounded-3xl cyber-glass relative overflow-hidden group hover:border-blue-400 transition-all shadow-xl">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-2xl bg-blue-500/10 border border-blue-500/30 flex items-center justify-center text-blue-400 text-lg font-mono-it font-bold">
                            02
                        </div>
                        <span class="px-2.5 py-0.5 rounded text-[10px] font-mono-it font-extrabold bg-blue-950 text-blue-300 border border-blue-800">
                            TAHAP 2: AUTENTIKASI
                        </span>
                    </div>
                    <h3 class="text-base font-bold text-white mb-2 flex items-center gap-2">
                        <span>Halaman Login Petugas</span>
                    </h3>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        Gerbang otentikasi resmi beranimasi cyber constellation. Mengamankan sistem dengan verifikasi kredensial dan pemetaan <em>Role-Based Access Control (RBAC)</em> 4 level pengguna.
                    </p>
                    <div class="mt-4 pt-3 border-t border-slate-800">
                        <a href="{{ route('login') }}" class="text-xs font-bold font-mono-it text-blue-400 hover:text-blue-300 inline-flex items-center gap-1.5">
                            <span>Buka Form Login</span>
                            <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>
                </div>

                <!-- TAHAP 3: DASHBOARD SESUAI ROLE (INTERNAL SOC) -->
                <div class="p-6 rounded-3xl cyber-glass relative overflow-hidden group hover:border-emerald-400 transition-all shadow-xl">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 flex items-center justify-center text-emerald-400 text-lg font-mono-it font-bold">
                            03
                        </div>
                        <span class="px-2.5 py-0.5 rounded text-[10px] font-mono-it font-extrabold bg-emerald-950 text-emerald-300 border border-emerald-800">
                            TAHAP 3: INTERNAL
                        </span>
                    </div>
                    <h3 class="text-base font-bold text-white mb-2 flex items-center gap-2">
                        <span>Dashboard Sesuai Role</span>
                    </h3>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        Pusat kendali operasional internal (Admin, Tim Patroli, Kontak IT OPD, Pimpinan/Kadis). Menyajikan rincian teknis ZAP, port scanner, evaluasi rumus IF, dan cetak laporan kedinasan resmi.
                    </p>
                    <div class="mt-4 pt-3 border-t border-slate-800 text-[11px] font-mono-it text-emerald-400 flex items-center gap-1.5">
                        <i class="fa-solid fa-shield-check text-xs"></i>
                        <span>Akses Terenkripsi &amp; Terlindungi</span>
                    </div>
                </div>

            </div>
        </section>

        <!-- JADWAL PATROLI CYBER LENGKAP (31 OPD DENGAN LIVE SEARCH) -->
        <section id="jadwal-section" class="py-16 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-6 gap-4">
                <div>
                    <span class="text-xs font-mono-it font-extrabold text-cyan-400 uppercase tracking-widest flex items-center gap-2">
                        <i class="fa-solid fa-calendar-check text-cyan-400"></i>
                        <span>AGENDA PATROLI RESMI TAHUN 2026</span>
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-black text-white mt-1">Jadwal Patroli Cyber TTIS (31 OPD)</h2>
                    <p class="text-xs text-slate-400 mt-1">
                        Daftar lengkap inspeksi teknis workstation dan pengujian celah web dinas ke seluruh instansi Kabupaten Cirebon.
                    </p>
                </div>

                <!-- Search Input & Status Pill -->
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                    <div class="relative">
                        <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                        <input type="text" id="schedSearch" placeholder="Cari nama dinas / PIC..." 
                               class="pl-9 pr-4 py-2 rounded-xl text-xs bg-slate-900 border border-slate-700 text-white placeholder-slate-400 focus:outline-none focus:border-cyan-400 font-mono-it w-full sm:w-60 shadow-inner">
                    </div>
                    <span class="px-3.5 py-2 rounded-xl text-[11px] font-mono-it bg-emerald-950/80 text-emerald-400 border border-emerald-800 flex items-center justify-center gap-1.5 shrink-0">
                        <i class="fa-solid fa-circle-check text-[10px]"></i>
                        <span>{{ $completedSchedules }} OPD Selesai</span>
                    </span>
                </div>
            </div>

            <!-- Table Container -->
            <div class="overflow-x-auto rounded-3xl border border-slate-800 cyber-glass shadow-2xl">
                <table class="w-full text-left border-collapse text-xs" id="schedTable">
                    <thead>
                        <tr class="border-b border-slate-800 bg-slate-900/90 font-mono-it text-slate-300 uppercase text-[11px]">
                            <th class="py-4 px-4 w-12 text-center">No</th>
                            <th class="py-4 px-4">Tanggal &amp; Hari</th>
                            <th class="py-4 px-4">Sesi</th>
                            <th class="py-4 px-6">Dinas / Instansi Target</th>
                            <th class="py-4 px-4">Tim PIC</th>
                            <th class="py-4 px-4 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/80">
                        @foreach($schedules as $idx => $s)
                        <tr class="sched-row hover:bg-slate-800/40 transition-colors">
                            <td class="py-3 px-4 text-center font-mono-it text-slate-400">{{ $idx + 1 }}</td>
                            <td class="py-3 px-4">
                                <div class="font-bold text-white">{{ $s->date_label }}</div>
                                <div class="text-[10px] text-slate-400 uppercase font-mono-it">{{ $s->day_name }}</div>
                            </td>
                            <td class="py-3 px-4">
                                @if($s->session)
                                <span class="px-2.5 py-0.5 rounded text-[10px] font-mono-it font-bold bg-slate-800 text-slate-300 border border-slate-700">
                                    {{ $s->session }}
                                </span>
                                @else
                                <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="py-3 px-6">
                                <div class="font-bold text-cyan-400 flex items-center gap-2">
                                    <i class="fa-solid fa-landmark text-[11px] text-slate-400"></i>
                                    <span class="sched-name">{{ $s->department->name ?? $s->department_code }}</span>
                                </div>
                                <div class="text-[10px] text-slate-400 font-mono-it">{{ $s->department_code }}</div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="sched-team px-2.5 py-1 rounded-md text-[11px] font-mono-it font-bold {{ $s->pic_team == 'TIM 1' ? 'bg-blue-950/70 text-blue-400 border border-blue-900/60' : 'bg-cyan-950/70 text-cyan-400 border border-cyan-900/60' }}">
                                    {{ $s->pic_team ?? 'TIM TTIS' }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                @if($s->status == 'Selesai')
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-mono-it font-bold bg-emerald-950 text-emerald-400 border border-emerald-800 inline-flex items-center gap-1">
                                    <i class="fa-solid fa-check-double text-[9px]"></i> Selesai
                                </span>
                                @else
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-mono-it font-bold bg-blue-950 text-blue-400 border border-blue-800 inline-flex items-center gap-1">
                                    <i class="fa-solid fa-clock text-[9px]"></i> Terjadwal
                                </span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <!-- SUSUNAN TIM OPERASIONAL PATROLI CYBER TTIS (ROSTER RESMI) -->
        <section id="tim-section" class="py-16 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto border-t border-slate-800/80">
            <div class="text-center max-w-3xl mx-auto mb-12 space-y-2">
                <span class="text-xs font-mono-it font-extrabold text-cyan-400 uppercase tracking-widest flex items-center justify-center gap-2">
                    <i class="fa-solid fa-user-group text-cyan-400"></i>
                    <span>PERSONEL TEKNIS PERSANDIAN DISKOMINFO</span>
                </span>
                <h2 class="text-2xl sm:text-3xl font-black text-white">Susunan Tim Patroli Cyber TTIS</h2>
                <p class="text-xs sm:text-sm text-slate-400">
                    Petugas teknis terverifikasi yang melaksanakan audit lapangan dan pengujian kerentanan ke seluruh OPD.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-4xl mx-auto">
                
                <!-- TIM 1 -->
                <div class="p-6 rounded-3xl cyber-glass border border-blue-900/60 shadow-xl hover:border-blue-500/50 transition-all duration-300 hover:-translate-y-1">
                    <div class="flex items-center justify-between pb-4 border-b border-slate-800">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-2xl bg-blue-600/20 text-blue-400 border border-blue-500/30 flex items-center justify-center font-black text-lg">
                                T1
                            </div>
                            <div>
                                <h3 class="text-base font-black text-white">TIM 1 PATROLI CYBER</h3>
                                <p class="text-[11px] text-cyan-400 font-mono-it font-semibold">KOORDINATOR: SYAFIQ</p>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-mono-it font-bold bg-blue-950 text-blue-300 border border-blue-800">
                            4 Personel
                        </span>
                    </div>
                    <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                        <div class="p-3 rounded-xl bg-slate-900/90 border border-blue-900/40 text-slate-200 flex items-center gap-2">
                            <i class="fa-solid fa-user-shield text-cyan-400"></i>
                            <span class="font-bold">SYAFIQ</span>
                            <span class="text-[10px] text-cyan-400 ml-auto font-mono-it font-bold">(Ketua)</span>
                        </div>
                        <div class="p-3 rounded-xl bg-slate-900/90 border border-slate-800 text-slate-200 flex items-center gap-2">
                            <i class="fa-solid fa-user-check text-slate-400"></i>
                            <span>BAMBANG</span>
                        </div>
                        <div class="p-3 rounded-xl bg-slate-900/90 border border-slate-800 text-slate-200 flex items-center gap-2">
                            <i class="fa-solid fa-user-check text-slate-400"></i>
                            <span>YANUAR</span>
                        </div>
                        <div class="p-3 rounded-xl bg-slate-900/90 border border-slate-800 text-slate-200 flex items-center gap-2">
                            <i class="fa-solid fa-user-check text-slate-400"></i>
                            <span>NAYLA</span>
                        </div>
                    </div>
                </div>

                <!-- TIM 2 -->
                <div class="p-6 rounded-3xl cyber-glass border border-cyan-900/60 shadow-xl hover:border-cyan-500/50 transition-all duration-300 hover:-translate-y-1">
                    <div class="flex items-center justify-between pb-4 border-b border-slate-800">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-2xl bg-cyan-600/20 text-cyan-400 border border-cyan-500/30 flex items-center justify-center font-black text-lg">
                                T2
                            </div>
                            <div>
                                <h3 class="text-base font-black text-white">TIM 2 PATROLI CYBER</h3>
                                <p class="text-[11px] text-cyan-400 font-mono-it font-semibold">KOORDINATOR: PAK RULLY</p>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-mono-it font-bold bg-cyan-950 text-cyan-300 border border-cyan-800">
                            4 Personel
                        </span>
                    </div>
                    <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                        <div class="p-3 rounded-xl bg-slate-900/90 border border-cyan-900/40 text-slate-200 flex items-center gap-2">
                            <i class="fa-solid fa-user-shield text-cyan-400"></i>
                            <span class="font-bold">PAK RULLY</span>
                            <span class="text-[10px] text-cyan-400 ml-auto font-mono-it font-bold">(Ketua)</span>
                        </div>
                        <div class="p-3 rounded-xl bg-slate-900/90 border border-slate-800 text-slate-200 flex items-center gap-2">
                            <i class="fa-solid fa-user-check text-slate-400"></i>
                            <span>ARIF</span>
                        </div>
                        <div class="p-3 rounded-xl bg-slate-900/90 border border-slate-800 text-slate-200 flex items-center gap-2">
                            <i class="fa-solid fa-user-check text-slate-400"></i>
                            <span>HEGAR</span>
                        </div>
                        <div class="p-3 rounded-xl bg-slate-900/90 border border-slate-800 text-slate-200 flex items-center gap-2">
                            <i class="fa-solid fa-user-check text-slate-400"></i>
                            <span>AYU</span>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- 4 PILAR TEKNIS AUDIT KEAMANAN CYBER -->
        <section class="py-16 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto border-t border-slate-800/80">
            <div class="text-center max-w-3xl mx-auto mb-12 space-y-2">
                <span class="text-xs font-mono-it font-extrabold text-cyan-400 uppercase tracking-widest">KAPABILITAS &amp; METODOLOGI TTIS</span>
                <h2 class="text-2xl sm:text-3xl font-black text-white">4 Pilar Operasional Keamanan Informasi</h2>
                <p class="text-xs sm:text-sm text-slate-400">
                    Standar teknis terintegrasi yang diterapkan dalam pengujian kepatuhan dan ketahanan sistem.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                
                <div class="p-6 rounded-3xl cyber-glass space-y-3 border border-slate-800 hover:border-rose-500/50 transition-all">
                    <div class="w-12 h-12 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-rose-400 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-bug"></i>
                    </div>
                    <h4 class="text-base font-bold text-white">OWASP ZAP 2.17.0</h4>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        Pengujian kerentanan web dinas (*Vulnerability Assessment*) berstandar OWASP untuk mendeteksi missing CSP, Anti-Clickjacking, dan celah cookie.
                    </p>
                </div>

                <div class="p-6 rounded-3xl cyber-glass space-y-3 border border-slate-800 hover:border-amber-500/50 transition-all">
                    <div class="w-12 h-12 rounded-2xl bg-amber-500/10 border border-amber-500/30 text-amber-400 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-network-wired"></i>
                    </div>
                    <h4 class="text-base font-bold text-white">Nmap / Zenmap 7.993</h4>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        Pemindaian port jaringan terbuka untuk mendeteksi port berisiko kritis seperti Remote Desktop (Port 3389 RDP) yang terekspos ke internet publik.
                    </p>
                </div>

                <div class="p-6 rounded-3xl cyber-glass space-y-3 border border-slate-800 hover:border-cyan-500/50 transition-all">
                    <div class="w-12 h-12 rounded-2xl bg-cyan-500/10 border border-cyan-500/30 text-cyan-400 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-list-check"></i>
                    </div>
                    <h4 class="text-base font-bold text-white">11 Indikator Kepatuhan</h4>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        Pemeriksaan langsung perangkat workstation aparatur (OS original, keaktifan antivirus, password hygiene, backup berkala, dan clean desk).
                    </p>
                </div>

                <div class="p-6 rounded-3xl cyber-glass space-y-3 border border-slate-800 hover:border-blue-500/50 transition-all">
                    <div class="w-12 h-12 rounded-2xl bg-blue-500/10 border border-blue-500/30 text-blue-400 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-file-signature"></i>
                    </div>
                    <h4 class="text-base font-bold text-white">Laporan Kedinasan Resmi</h4>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        Generator cetak laporan rekapitulasi audit otomatis siap paraf dan tanda tangan resmi Kepala Dinas Kominfo &amp; Pimpinan OPD terkait.
                    </p>
                </div>

            </div>
        </section>

        <!-- FOOTER CTA BANNER -->
        <section class="py-16 px-4 sm:px-6 lg:px-8 max-w-5xl mx-auto text-center">
            <div class="p-8 sm:p-12 rounded-3xl bg-gradient-to-br from-[#0a1224] via-[#070d1a] to-[#050811] border border-cyan-500/30 relative overflow-hidden shadow-2xl">
                <div class="absolute -right-20 -top-20 w-64 h-64 bg-cyan-500/10 rounded-full blur-3xl pointer-events-none"></div>
                <div class="relative z-10 space-y-4">
                    <span class="px-3.5 py-1 rounded-full text-xs font-mono-it font-extrabold bg-cyan-950 text-cyan-400 border border-cyan-800 inline-block">
                        AKSES OTORITAS KEAMANAN CYBER
                    </span>
                    <h2 class="text-2xl sm:text-4xl font-black text-white">
                        Siap Memulai Evaluasi atau Input Data Patroli?
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-300 max-w-xl mx-auto leading-relaxed">
                        Masuk ke sistem menggunakan akun Anda untuk mengisi checklist audit, memantau hasil scan ZAP, atau mencetak laporan resmi.
                    </p>
                    <div class="pt-4">
                        <a href="{{ route('login') }}" 
                           class="px-8 py-4 rounded-2xl text-xs sm:text-sm font-bold font-mono-it bg-gradient-to-r from-blue-600 via-cyan-600 to-cyan-500 hover:from-blue-500 hover:to-cyan-400 text-white shadow-xl shadow-cyan-500/30 inline-flex items-center gap-2 hover:scale-[1.02] active:scale-[0.98] transition-all">
                            <i class="fa-solid fa-lock"></i>
                            <span>Buka Halaman Login Petugas</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- OFFICIAL FOOTER -->
        <footer class="border-t border-slate-800 bg-[#04060d] py-10 text-xs text-slate-400">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="flex items-center gap-4">
                    <img src="{{ asset('images/logo-diskominfo-emblem.png') }}" alt="Logo Diskominfo" class="w-10 h-10 object-contain">
                    <div>
                        <p class="font-bold text-white text-sm">Dinas Komunikasi dan Informatika Kabupaten Cirebon</p>
                        <p class="text-[11px] text-slate-400">Bidang Persandian &amp; Keamanan Informasi &bull; Tim Tanggap Insiden Cyber (TTIS CSIRT)</p>
                    </div>
                </div>
                <div class="text-[11px] text-slate-400 font-mono-it text-center md:text-right">
                    <div>Sistem Informasi Patroli Cyber &amp; Audit Kepatuhan (SIM-PATROLI)</div>
                    <div class="text-slate-400 mt-0.5">&copy; 2026 Pemerintah Kabupaten Cirebon. Seluruh Hak Dilindungi.</div>
                </div>
            </div>
        </footer>

    </div>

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
                        if (name.includes(q) || team.includes(q)) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    });
                });
            }

            // 3. High-Tech Cyber Particle / Constellation Canvas
            const canvas = document.getElementById('cyberCanvas');
            if (canvas) {
                const ctx = canvas.getContext('2d');
                let width, height;
                let particles = [];
                const particleCount = 45;
                const maxDistance = 140;

                function resize() {
                    width = canvas.width = window.innerWidth;
                    height = canvas.height = window.innerHeight;
                }
                window.addEventListener('resize', resize);
                resize();

                class Particle {
                    constructor() {
                        this.x = Math.random() * width;
                        this.y = Math.random() * height;
                        this.vx = (Math.random() - 0.5) * 0.45;
                        this.vy = (Math.random() - 0.5) * 0.45;
                        this.radius = Math.random() * 1.5 + 1;
                    }

                    update() {
                        this.x += this.vx;
                        this.y += this.vy;

                        if (this.x < 0) this.x = width;
                        if (this.x > width) this.x = 0;
                        if (this.y < 0) this.y = height;
                        if (this.y > height) this.y = 0;
                    }

                    draw() {
                        ctx.beginPath();
                        ctx.arc(this.x, this.y, this.radius, 0, Math.PI * 2);
                        ctx.fillStyle = 'rgba(6, 182, 212, 0.7)';
                        ctx.fill();
                    }
                }

                for (let i = 0; i < particleCount; i++) {
                    particles.push(new Particle());
                }

                function animate() {
                    ctx.clearRect(0, 0, width, height);

                    for (let i = 0; i < particles.length; i++) {
                        particles[i].update();
                        particles[i].draw();

                        for (let j = i + 1; j < particles.length; j++) {
                            const dx = particles[i].x - particles[j].x;
                            const dy = particles[i].y - particles[j].y;
                            const dist = Math.sqrt(dx * dx + dy * dy);

                            if (dist < maxDistance) {
                                ctx.beginPath();
                                ctx.moveTo(particles[i].x, particles[i].y);
                                ctx.lineTo(particles[j].x, particles[j].y);
                                const alpha = 1 - (dist / maxDistance);
                                ctx.strokeStyle = `rgba(6, 182, 212, ${alpha * 0.22})`;
                                ctx.lineWidth = 0.8;
                                ctx.stroke();
                            }
                        }
                    }

                    requestAnimationFrame(animate);
                }
                animate();
            }
        });
    </script>
</body>
</html>
