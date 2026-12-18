<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Sistem Informasi Patroli Siber TTIS Diskominfo Kab. Cirebon</title>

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

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-mono-it { font-family: 'JetBrains Mono', monospace; }
    </style>
</head>
<body class="bg-[#f6f8fb] text-slate-800 dark:bg-slate-900 dark:text-slate-100 min-h-screen flex items-center justify-center p-4 transition-colors duration-150">

    <div class="w-full max-w-4xl my-6">

        <!-- Top Navigation Bar -->
        <div class="flex items-center justify-between mb-4 px-1">
            <a href="{{ route('landing') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-600 hover:text-blue-700 dark:text-slate-300 dark:hover:text-blue-400 bg-white dark:bg-slate-800 px-3.5 py-2 rounded-lg border border-slate-200 dark:border-slate-700 transition-colors">
                <i class="fa-solid fa-arrow-left text-[11px]"></i>
                <span>Kembali ke Portal Publik</span>
            </a>

            <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs text-slate-600 dark:text-slate-300 tabular-nums">
                <i class="fa-regular fa-clock text-slate-400"></i>
                <span id="liveTime" class="font-semibold">--:--:-- WIB</span>
            </div>
        </div>

        <!-- Main Card -->
        <div class="grid grid-cols-1 lg:grid-cols-12 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl overflow-hidden shadow-sm">

            <!-- Left Column: Official Branding & Policy -->
            <div class="lg:col-span-5 p-6 sm:p-8 flex flex-col justify-between bg-slate-900 text-white space-y-6">
                <div>
                    <!-- Brand Identity -->
                    <div class="flex items-center gap-3 mb-7">
                        <img src="{{ asset('images/logo-diskominfo-emblem.png') }}" alt="Logo Diskominfo" class="w-11 h-11 object-contain">
                        <div>
                            <div class="flex items-center gap-2">
                                <h1 class="text-sm font-extrabold text-white uppercase tracking-wide">DISKOMINFO</h1>
                                <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-blue-500/20 text-blue-300 border border-blue-500/30">TTIS</span>
                            </div>
                            <p class="text-[11px] text-slate-300 font-medium">Kabupaten Cirebon</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[11px] font-semibold bg-slate-800 text-slate-200 border border-slate-700">
                            <i class="fa-solid fa-lock text-[10px] text-amber-400"></i>
                            <span>Akses Data Terbatas</span>
                        </div>

                        <h2 class="text-xl font-bold text-white leading-snug">
                            Sistem Monitoring Kerentanan &amp; Patroli Siber
                        </h2>

                        <div class="p-4 rounded-xl bg-slate-800/80 border border-slate-700/80 text-xs text-slate-300 space-y-2 leading-relaxed">
                            <p>
                                <strong class="text-white">Kebijakan Keamanan:</strong> Berdasarkan <em>UU No. 14/2008 (Pasal 17)</em> dan pedoman BSSN, hasil pemindaian kerentanan web dinas (<em>OWASP ZAP</em>) dan port server (<em>Nmap</em>) tidak dipublikasikan secara terbuka.
                            </p>
                            <p class="text-[11px] text-slate-400">
                                Silakan masuk menggunakan akun kedinasan sesuai peran operasional yang telah diotorisasi.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-800 text-[11px] text-slate-400 flex items-center justify-between">
                    <span class="flex items-center gap-1.5">
                        <i class="fa-solid fa-shield-halved text-emerald-400"></i>
                        <span>Koneksi Terenkripsi</span>
                    </span>
                    <span>TTIS CSIRT &bull; 2026</span>
                </div>
            </div>

            <!-- Right Column: Login Form & Role Presets -->
            <div class="lg:col-span-7 p-6 sm:p-8 flex flex-col justify-center space-y-5">

                <div>
                    <h3 class="text-xl font-extrabold text-slate-900 dark:text-white tracking-tight">Masuk ke Sistem</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Gunakan email dan kata sandi akun kedinasan Anda.</p>
                </div>

                <!-- Alert Messages -->
                @if(session('error'))
                <div class="p-3 rounded-lg bg-rose-50 dark:bg-rose-950/50 border border-rose-200 dark:border-rose-800 text-xs text-rose-700 dark:text-rose-300 flex items-center gap-2">
                    <i class="fa-solid fa-circle-exclamation text-sm"></i>
                    <span>{{ session('error') }}</span>
                </div>
                @endif

                @if(session('success'))
                <div class="p-3 rounded-lg bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200 dark:border-emerald-800 text-xs text-emerald-700 dark:text-emerald-300 flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-sm"></i>
                    <span>{{ session('success') }}</span>
                </div>
                @endif

                @if($errors->any())
                <div class="p-3 rounded-lg bg-rose-50 dark:bg-rose-950/50 border border-rose-200 dark:border-rose-800 text-xs text-rose-700 dark:text-rose-300">
                    {{ $errors->first() }}
                </div>
                @endif

                <!-- Standard Credentials Form -->
                <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Alamat Email Dinas</label>
                        <div class="relative">
                            <i class="fa-solid fa-envelope absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                            <input type="email" id="emailInput" name="email" value="{{ old('email', 'admin@diskominfo.go.id') }}" required
                                   class="w-full pl-9 pr-3 py-2.5 text-xs rounded-lg bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-600 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white dark:focus:bg-slate-900 transition-colors">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Kata Sandi</label>
                        <div class="relative">
                            <i class="fa-solid fa-key absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                            <input type="password" id="passwordInput" name="password" value="password" required
                                   class="w-full pl-9 pr-10 py-2.5 text-xs rounded-lg bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-600 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white dark:focus:bg-slate-900 transition-colors">
                            <button type="button" onclick="togglePasswordVisibility()" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 text-xs focus:outline-none">
                                <i id="eyeIcon" class="fa-solid fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between text-xs pt-0.5">
                        <label class="flex items-center gap-2 text-slate-600 dark:text-slate-400 cursor-pointer">
                            <input type="checkbox" name="remember" class="rounded border-slate-300 dark:border-slate-600 text-blue-700 focus:ring-blue-600">
                            <span>Ingat sesi perangkat</span>
                        </label>
                        <span class="text-[11px] text-slate-400">Default: <code class="font-mono-it text-slate-600 dark:text-slate-300 bg-slate-100 dark:bg-slate-700 px-1.5 py-0.5 rounded">password</code></span>
                    </div>

                    <button type="submit"
                            class="w-full py-2.5 rounded-lg text-xs font-semibold bg-blue-700 hover:bg-blue-800 text-white transition-colors flex items-center justify-center gap-2">
                        <i class="fa-solid fa-right-to-bracket text-xs"></i>
                        <span>Masuk ke Sistem</span>
                    </button>
                </form>

                <!-- Quick Role Switcher Simulation -->
                <div class="pt-4 border-t border-slate-200 dark:border-slate-700">
                    <div class="flex items-center justify-between mb-2.5">
                        <span class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                            Simulasi Cepat Peran
                        </span>
                        <span class="text-[11px] text-slate-400">1-Click Login</span>
                    </div>

                    <div class="grid grid-cols-2 gap-2 text-xs">
                        <a href="{{ route('login.quick', 'admin') }}"
                           class="p-2.5 rounded-lg bg-slate-50 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-700 hover:border-blue-400 dark:hover:border-blue-500 hover:bg-blue-50/40 dark:hover:bg-slate-700/60 text-left transition-colors">
                            <div class="flex items-center justify-between mb-0.5">
                                <span class="font-semibold text-slate-800 dark:text-white flex items-center gap-1.5">
                                    <i class="fa-solid fa-user-shield text-blue-700 dark:text-blue-400 text-[11px]"></i>
                                    <span>Administrator</span>
                                </span>
                                <span class="text-[10px] font-semibold text-slate-500 dark:text-slate-400">Penuh</span>
                            </div>
                            <span class="text-[11px] text-slate-500 dark:text-slate-400">Persandian &amp; Master</span>
                        </a>

                        <a href="{{ route('login.quick', 'auditor') }}"
                           class="p-2.5 rounded-lg bg-slate-50 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-700 hover:border-blue-400 dark:hover:border-blue-500 hover:bg-blue-50/40 dark:hover:bg-slate-700/60 text-left transition-colors">
                            <div class="flex items-center justify-between mb-0.5">
                                <span class="font-semibold text-slate-800 dark:text-white flex items-center gap-1.5">
                                    <i class="fa-solid fa-clipboard-check text-blue-700 dark:text-blue-400 text-[11px]"></i>
                                    <span>Petugas Patroli</span>
                                </span>
                                <span class="text-[10px] font-semibold text-slate-500 dark:text-slate-400">Audit</span>
                            </div>
                            <span class="text-[11px] text-slate-500 dark:text-slate-400">Checklist &amp; Scan Web</span>
                        </a>

                        <a href="{{ route('login.quick', 'opd') }}"
                           class="p-2.5 rounded-lg bg-slate-50 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-700 hover:border-blue-400 dark:hover:border-blue-500 hover:bg-blue-50/40 dark:hover:bg-slate-700/60 text-left transition-colors">
                            <div class="flex items-center justify-between mb-0.5">
                                <span class="font-semibold text-slate-800 dark:text-white flex items-center gap-1.5">
                                    <i class="fa-solid fa-wrench text-blue-700 dark:text-blue-400 text-[11px]"></i>
                                    <span>Kontak IT OPD</span>
                                </span>
                                <span class="text-[10px] font-semibold text-slate-500 dark:text-slate-400">OPD</span>
                            </div>
                            <span class="text-[11px] text-slate-500 dark:text-slate-400">Tindak Lanjut &amp; Bukti</span>
                        </a>

                        <a href="{{ route('login.quick', 'executive') }}"
                           class="p-2.5 rounded-lg bg-slate-50 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-700 hover:border-blue-400 dark:hover:border-blue-500 hover:bg-blue-50/40 dark:hover:bg-slate-700/60 text-left transition-colors">
                            <div class="flex items-center justify-between mb-0.5">
                                <span class="font-semibold text-slate-800 dark:text-white flex items-center gap-1.5">
                                    <i class="fa-solid fa-chart-line text-blue-700 dark:text-blue-400 text-[11px]"></i>
                                    <span>Pimpinan / Kadis</span>
                                </span>
                                <span class="text-[10px] font-semibold text-slate-500 dark:text-slate-400">Laporan</span>
                            </div>
                            <span class="text-[11px] text-slate-500 dark:text-slate-400">Heatmap &amp; Rekap</span>
                        </a>
                    </div>
                </div>

            </div>
        </div>

        <!-- Footer Copyright -->
        <div class="text-center mt-5 text-xs text-slate-500 dark:text-slate-400">
            &copy; {{ date('Y') }} Tim Tanggap Insiden Siber (TTIS) &bull; Dinas Komunikasi dan Informatika Kabupaten Cirebon
        </div>

    </div>

    <script>
        function updateLiveTime() {
            const now = new Date();
            const timeStr = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false }) + ' WIB';
            const el = document.getElementById('liveTime');
            if (el) el.textContent = timeStr;
        }
        setInterval(updateLiveTime, 1000);
        updateLiveTime();

        function togglePasswordVisibility() {
            const pwd = document.getElementById('passwordInput');
            const icon = document.getElementById('eyeIcon');
            if (pwd.type === 'password') {
                pwd.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                pwd.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>
