<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Informasi Patroli Cyber TTIS') - Diskominfo Kabupaten Cirebon</title>

    <!-- Favicon Diskominfo Kabupaten Cirebon -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo-diskominfo-emblem.png') }}">

    <!-- Theme Preference Initialization (Prevents FOUC) -->
    <script>
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f0f7ff',
                            100: '#e0effe',
                            200: '#bae0fd',
                            300: '#7cc7fb',
                            400: '#38aaf7',
                            500: '#0e8ee9',
                            600: '#0270c7',
                            700: '#0359a1',
                            800: '#074c84',
                            900: '#0b3f6f',
                            950: '#07284a',
                        },
                        cyber: {
                            darkBg: '#090d16',
                            card: '#0f172a',
                            cardHover: '#162035',
                            border: '#1e293b',
                            neonCyan: '#06b6d4',
                            neonEmerald: '#10b981',
                            neonBlue: '#3b82f6',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Font Awesome 6 Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Fonts Plus Jakarta Sans & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .font-mono-it {
            font-family: 'JetBrains Mono', monospace;
        }
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        .dark .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #334155;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
        .cyber-grid {
            background-size: 32px 32px;
            background-image: linear-gradient(to right, rgba(2, 112, 199, 0.045) 1px, transparent 1px),
                              linear-gradient(to bottom, rgba(2, 112, 199, 0.045) 1px, transparent 1px);
        }
        .dark .cyber-grid {
            background-size: 32px 32px;
            background-image: linear-gradient(to right, rgba(6, 182, 212, 0.04) 1px, transparent 1px),
                              linear-gradient(to bottom, rgba(6, 182, 212, 0.04) 1px, transparent 1px);
        }
    </style>
    @stack('styles')
</head>
<body class="bg-slate-100 text-slate-800 dark:bg-[#070b12] dark:text-slate-100 antialiased min-h-screen flex flex-col cyber-grid transition-colors duration-200">

    <div class="flex min-h-screen">
        <!-- Sidebar Navigation -->
        <aside class="w-64 bg-white dark:bg-[#0b101c] text-slate-700 dark:text-slate-200 flex-shrink-0 flex flex-col shadow-sm dark:shadow-2xl z-20 hidden md:flex border-r border-slate-200/90 dark:border-slate-800/80 transition-colors">
            <!-- Brand / Logo -->
            <a href="{{ route('dashboard') }}" class="h-20 flex items-center px-5 bg-white dark:bg-[#080c16] border-b border-slate-200/90 dark:border-slate-800/80 gap-3 group transition-colors">
                <img src="{{ asset('images/logo-diskominfo-emblem.png') }}" alt="Logo Diskominfo Kabupaten Cirebon" class="w-10 h-10 object-contain drop-shadow group-hover:scale-105 transition-transform flex-shrink-0">
                <div class="overflow-hidden">
                    <h1 class="text-xs font-black text-slate-900 dark:text-white tracking-wider flex items-center gap-1.5 uppercase">
                        <span>DISKOMINFO</span>
                        <span class="w-1.5 h-1.5 rounded-full bg-cyan-500 inline-block animate-pulse"></span>
                    </h1>
                    <p class="text-[10px] text-slate-500 dark:text-slate-300 font-bold uppercase tracking-wider truncate">KAB. CIREBON</p>
                    <p class="text-[9px] text-blue-600 dark:text-cyan-400 font-mono-it font-bold tracking-wider">PATROLI CYBER TTIS</p>
                </div>
            </a>

            <!-- Active Role Indicator in Sidebar -->
            @php
                $currentRole = session('user_role', Auth::user()?->role ?? 'admin');
                $userDept = Auth::user()?->department ?? \App\Models\Department::first();
                $isOpd = ($currentRole === 'opd');
                $deptId = $isOpd ? (Auth::user()?->department_id ?? 1) : null;

                // Alerts & Badges
                if ($isOpd && $deptId) {
                    $openIssues = \App\Models\SecurityIssue::where('department_id', $deptId)->whereIn('status', ['Baru', 'Diproses'])->count();
                    $alertCount = \App\Models\SecurityIssue::where('department_id', $deptId)
                        ->where(function($q) {
                            $q->where('severity', 'Kritis')->whereIn('status', ['Baru', 'Diproses']);
                        })->orWhere(function($q) use ($deptId) {
                            $q->where('department_id', $deptId)->whereNotIn('status', ['Selesai', 'Terverifikasi'])->whereNotNull('due_date')->where('due_date', '<', \Carbon\Carbon::today());
                        })->count();
                    $checklistsCount = \App\Models\PatrolChecklist::where('department_id', $deptId)->count();
                    $webUnder50 = \App\Models\WebVulnerabilityScan::where('department_id', $deptId)->where('security_score', '<', 50)->count();
                } else {
                    $openIssues = \App\Models\SecurityIssue::whereIn('status', ['Baru', 'Diproses'])->count();
                    $alertCount = \App\Models\SecurityIssue::where(function($q) {
                        $q->where('severity', 'Kritis')->whereIn('status', ['Baru', 'Diproses']);
                    })->orWhere(function($q) {
                        $q->whereNotIn('status', ['Selesai', 'Terverifikasi'])->whereNotNull('due_date')->where('due_date', '<', \Carbon\Carbon::today());
                    })->count();
                    $checklistsCount = \App\Models\PatrolChecklist::count();
                    $webUnder50 = \App\Models\WebVulnerabilityScan::where('security_score', '<', 50)->count();
                }
            @endphp
            <div class="px-4 pt-3 pb-1 border-b border-slate-100 dark:border-slate-800/80">
                <div class="p-2.5 rounded-xl bg-slate-50 dark:bg-slate-900/80 border border-slate-200/80 dark:border-slate-800 flex items-center gap-2.5">
                    <div class="w-7 h-7 rounded-lg bg-blue-100 dark:bg-cyan-950/80 text-blue-700 dark:text-cyan-400 flex items-center justify-center text-xs flex-shrink-0">
                        @if($currentRole === 'admin')
                            <i class="fa-solid fa-user-shield"></i>
                        @elseif($currentRole === 'auditor')
                            <i class="fa-solid fa-clipboard-check"></i>
                        @elseif($currentRole === 'opd')
                            <i class="fa-solid fa-wrench"></i>
                        @else
                            <i class="fa-solid fa-chart-line"></i>
                        @endif
                    </div>
                    <div class="overflow-hidden min-w-0">
                        <div class="text-[9px] font-mono-it font-bold uppercase text-slate-400 tracking-wider">HAK AKSES AKTIF</div>
                        <div class="text-xs font-bold text-slate-900 dark:text-white truncate">
                            @if($currentRole === 'admin')
                                Admin Persandian
                            @elseif($currentRole === 'auditor')
                                Petugas Patroli
                            @elseif($currentRole === 'opd')
                                {{ $userDept->code ?? 'PIC IT OPD' }}
                            @else
                                Pimpinan (Kabid/Kadis)
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Navigation Links -->
            <div class="flex-1 py-4 px-4 space-y-1.5 overflow-y-auto custom-scrollbar">

                @if($currentRole === 'opd')
                    {{-- ================= ROLE: PIC IT OPD ================= --}}
                    <div class="px-3 pb-2 text-[10px] font-mono-it font-bold uppercase tracking-widest text-slate-400 dark:text-slate-500">
                        [ AREA INSTANSI SAYA ]
                    </div>

                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('dashboard') ? 'bg-gradient-to-r from-blue-600 to-cyan-600 text-white shadow-md shadow-blue-500/25 font-bold' : 'text-slate-600 hover:text-blue-700 hover:bg-blue-50/80 dark:text-slate-300 dark:hover:bg-slate-800/50 dark:hover:text-white' }}">
                        <i class="fa-solid fa-chart-pie w-5 text-center text-base {{ request()->routeIs('dashboard') ? 'text-white' : 'text-blue-600 dark:text-cyan-400' }}"></i>
                        <span>Dashboard Instansi</span>
                    </a>

                    <a href="{{ route('issues.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('issues.*') ? 'bg-gradient-to-r from-blue-600 to-cyan-600 text-white shadow-md shadow-blue-500/25 font-bold' : 'text-slate-600 hover:text-blue-700 hover:bg-blue-50/80 dark:text-slate-300 dark:hover:bg-slate-800/50 dark:hover:text-white' }}">
                        <i class="fa-solid fa-triangle-exclamation w-5 text-center text-base {{ request()->routeIs('issues.*') ? 'text-white' : 'text-amber-600 dark:text-amber-400' }}"></i>
                        <span>Tindak Lanjut Masalah</span>
                        @if($openIssues > 0)
                        <span class="ml-auto bg-amber-50 dark:bg-amber-950/60 border border-amber-200 dark:border-amber-900/60 text-amber-700 dark:text-amber-300 text-xs py-0.5 px-2 rounded-full font-mono-it font-bold">
                            {{ $openIssues }}
                        </span>
                        @endif
                    </a>

                    <a href="{{ route('web_scans.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('web_scans.*') ? 'bg-gradient-to-r from-blue-600 to-cyan-600 text-white shadow-md shadow-blue-500/25 font-bold' : 'text-slate-600 hover:text-blue-700 hover:bg-blue-50/80 dark:text-slate-300 dark:hover:bg-slate-800/50 dark:hover:text-white' }}">
                        <i class="fa-solid fa-globe w-5 text-center text-base {{ request()->routeIs('web_scans.*') ? 'text-white' : 'text-cyan-600 dark:text-cyan-400' }}"></i>
                        <span>Patroli Web Instansi</span>
                        @if($webUnder50 > 0)
                        <span class="ml-auto bg-rose-100 dark:bg-rose-950/80 border border-rose-200 dark:border-rose-900 text-rose-700 dark:text-rose-400 text-[10px] py-0.5 px-2 rounded-full font-mono-it font-bold animate-pulse">
                            Kritis
                        </span>
                        @endif
                    </a>

                    <a href="{{ route('checklists.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('checklists.index', 'checklists.show') ? 'bg-gradient-to-r from-blue-600 to-cyan-600 text-white shadow-md shadow-blue-500/25 font-bold' : 'text-slate-600 hover:text-blue-700 hover:bg-blue-50/80 dark:text-slate-300 dark:hover:bg-slate-800/50 dark:hover:text-white' }}">
                        <i class="fa-solid fa-list-check w-5 text-center text-base {{ request()->routeIs('checklists.index', 'checklists.show') ? 'text-white' : 'text-emerald-600 dark:text-emerald-400' }}"></i>
                        <span>Audit Perangkat Saya</span>
                        <span class="ml-auto bg-blue-50 dark:bg-slate-900 border border-blue-100 dark:border-slate-800 text-blue-700 dark:text-cyan-300 text-xs py-0.5 px-2 rounded-full font-mono-it font-bold">
                            {{ $checklistsCount }}
                        </span>
                    </a>

                    <div class="pt-5 px-3 pb-2 text-[10px] font-mono-it font-bold uppercase tracking-widest text-slate-400 dark:text-slate-500">
                        [ DOKUMEN & ARSIP ]
                    </div>

                    <a href="{{ route('checklists.print') }}" target="_blank" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold text-slate-600 hover:text-blue-700 hover:bg-blue-50/80 dark:text-slate-300 dark:hover:bg-slate-800/50 dark:hover:text-white transition-all group">
                        <i class="fa-solid fa-file-pdf w-5 text-center text-base text-rose-600 dark:text-rose-400 group-hover:scale-110 transition-transform"></i>
                        <span>Cetak Berita Acara Audit</span>
                    </a>

                @elseif($currentRole === 'auditor')
                    {{-- ================= ROLE: PETUGAS PATROLI / AUDITOR ================= --}}
                    <div class="px-3 pb-2 text-[10px] font-mono-it font-bold uppercase tracking-widest text-slate-400 dark:text-slate-500">
                        [ OPERASIONAL PATROLI ]
                    </div>

                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('dashboard') ? 'bg-gradient-to-r from-blue-600 to-cyan-600 text-white shadow-md shadow-blue-500/25 font-bold' : 'text-slate-600 hover:text-blue-700 hover:bg-blue-50/80 dark:text-slate-300 dark:hover:bg-slate-800/50 dark:hover:text-white' }}">
                        <i class="fa-solid fa-chart-pie w-5 text-center text-base {{ request()->routeIs('dashboard') ? 'text-white' : 'text-blue-600 dark:text-cyan-400' }}"></i>
                        <span>Dashboard Patroli</span>
                    </a>

                    <a href="{{ route('schedules.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('schedules.*') ? 'bg-gradient-to-r from-blue-600 to-cyan-600 text-white shadow-md shadow-blue-500/25 font-bold' : 'text-slate-600 hover:text-blue-700 hover:bg-blue-50/80 dark:text-slate-300 dark:hover:bg-slate-800/50 dark:hover:text-white' }}">
                        <i class="fa-solid fa-calendar-days w-5 text-center text-base {{ request()->routeIs('schedules.*') ? 'text-white' : 'text-amber-600 dark:text-amber-400' }}"></i>
                        <span>Jadwal Tugas Patroli</span>
                    </a>

                    <a href="{{ route('checklists.create') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('checklists.create') ? 'bg-gradient-to-r from-blue-600 to-cyan-600 text-white shadow-md shadow-blue-500/25 font-bold' : 'text-slate-600 hover:text-blue-700 hover:bg-blue-50/80 dark:text-slate-300 dark:hover:bg-slate-800/50 dark:hover:text-white' }}">
                        <i class="fa-solid fa-circle-plus w-5 text-center text-base text-emerald-600 dark:text-emerald-400"></i>
                        <span>Input Audit Lapangan</span>
                    </a>

                    <a href="{{ route('web_scans.create') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('web_scans.create') ? 'bg-gradient-to-r from-blue-600 to-cyan-600 text-white shadow-md shadow-blue-500/25 font-bold' : 'text-slate-600 hover:text-blue-700 hover:bg-blue-50/80 dark:text-slate-300 dark:hover:bg-slate-800/50 dark:hover:text-white' }}">
                        <i class="fa-solid fa-radar w-5 text-center text-base text-cyan-600 dark:text-cyan-400"></i>
                        <span>Input Scan Web OPD</span>
                    </a>

                    <a href="{{ route('checklists.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('checklists.index', 'checklists.show', 'checklists.edit') ? 'bg-gradient-to-r from-blue-600 to-cyan-600 text-white shadow-md shadow-blue-500/25 font-bold' : 'text-slate-600 hover:text-blue-700 hover:bg-blue-50/80 dark:text-slate-300 dark:hover:bg-slate-800/50 dark:hover:text-white' }}">
                        <i class="fa-solid fa-list-check w-5 text-center text-base {{ request()->routeIs('checklists.index', 'checklists.show', 'checklists.edit') ? 'text-white' : 'text-emerald-600 dark:text-emerald-400' }}"></i>
                        <span>Data Hasil Patroli</span>
                        <span class="ml-auto bg-blue-50 dark:bg-slate-900 border border-blue-100 dark:border-slate-800 text-blue-700 dark:text-cyan-300 text-xs py-0.5 px-2 rounded-full font-mono-it font-bold">
                            {{ $checklistsCount }}
                        </span>
                    </a>

                    <a href="{{ route('web_scans.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('web_scans.*') && !request()->routeIs('web_scans.create') ? 'bg-gradient-to-r from-blue-600 to-cyan-600 text-white shadow-md shadow-blue-500/25 font-bold' : 'text-slate-600 hover:text-blue-700 hover:bg-blue-50/80 dark:text-slate-300 dark:hover:bg-slate-800/50 dark:hover:text-white' }}">
                        <i class="fa-solid fa-globe w-5 text-center text-base {{ request()->routeIs('web_scans.*') && !request()->routeIs('web_scans.create') ? 'text-white' : 'text-cyan-600 dark:text-cyan-400' }}"></i>
                        <span>Patroli Web OPD</span>
                        @if($webUnder50 > 0)
                        <span class="ml-auto bg-rose-100 dark:bg-rose-950/80 border border-rose-200 dark:border-rose-900 text-rose-700 dark:text-rose-400 text-[10px] py-0.5 px-2 rounded-full font-mono-it font-bold animate-pulse">
                            {{ $webUnder50 }} Kritis
                        </span>
                        @endif
                    </a>

                    <div class="pt-5 px-3 pb-2 text-[10px] font-mono-it font-bold uppercase tracking-widest text-slate-400 dark:text-slate-500">
                        [ PENANGANAN & OPD ]
                    </div>

                    <a href="{{ route('issues.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('issues.*') ? 'bg-gradient-to-r from-blue-600 to-cyan-600 text-white shadow-md shadow-blue-500/25 font-bold' : 'text-slate-600 hover:text-blue-700 hover:bg-blue-50/80 dark:text-slate-300 dark:hover:bg-slate-800/50 dark:hover:text-white' }}">
                        <i class="fa-solid fa-triangle-exclamation w-5 text-center text-base {{ request()->routeIs('issues.*') ? 'text-white' : 'text-amber-600 dark:text-amber-400' }}"></i>
                        <span>Temuan Masalah Patroli</span>
                        <span class="ml-auto bg-amber-50 dark:bg-amber-950/60 border border-amber-200 dark:border-amber-900/60 text-amber-700 dark:text-amber-300 text-xs py-0.5 px-2 rounded-full font-mono-it font-bold">
                            {{ $openIssues }}
                        </span>
                    </a>

                    <a href="{{ route('alerts.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('alerts.*') ? 'bg-gradient-to-r from-blue-600 to-cyan-600 text-white shadow-md shadow-blue-500/25 font-bold' : 'text-slate-600 hover:text-blue-700 hover:bg-blue-50/80 dark:text-slate-300 dark:hover:bg-slate-800/50 dark:hover:text-white' }}">
                        <i class="fa-solid fa-bell w-5 text-center text-base {{ request()->routeIs('alerts.*') ? 'text-white' : 'text-rose-600 dark:text-rose-400' }}"></i>
                        <span>Peringatan Dini (EWS)</span>
                        @if($alertCount > 0)
                        <span class="ml-auto bg-rose-100 dark:bg-rose-950/80 border border-rose-200 dark:border-rose-900 text-rose-700 dark:text-rose-400 text-xs py-0.5 px-2 rounded-full font-mono-it font-bold animate-pulse">
                            {{ $alertCount }}
                        </span>
                        @endif
                    </a>

                    <a href="{{ route('departments.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('departments.*') ? 'bg-gradient-to-r from-blue-600 to-cyan-600 text-white shadow-md shadow-blue-500/25 font-bold' : 'text-slate-600 hover:text-blue-700 hover:bg-blue-50/80 dark:text-slate-300 dark:hover:bg-slate-800/50 dark:hover:text-white' }}">
                        <i class="fa-solid fa-building-columns w-5 text-center text-base {{ request()->routeIs('departments.*') ? 'text-white' : 'text-blue-600 dark:text-blue-400' }}"></i>
                        <span>Direktori Dinas & OPD</span>
                    </a>

                    <div class="pt-5 px-3 pb-2 text-[10px] font-mono-it font-bold uppercase tracking-widest text-slate-400 dark:text-slate-500">
                        [ BERITA ACARA ]
                    </div>

                    <a href="{{ route('checklists.print') }}" target="_blank" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold text-slate-600 hover:text-blue-700 hover:bg-blue-50/80 dark:text-slate-300 dark:hover:bg-slate-800/50 dark:hover:text-white transition-all group">
                        <i class="fa-solid fa-file-pdf w-5 text-center text-base text-rose-600 dark:text-rose-400 group-hover:scale-110 transition-transform"></i>
                        <span>Cetak Berita Acara Patroli</span>
                    </a>

                @elseif($currentRole === 'executive')
                    {{-- ================= ROLE: PIMPINAN (KABID / KADIS) ================= --}}
                    <div class="px-3 pb-2 text-[10px] font-mono-it font-bold uppercase tracking-widest text-slate-400 dark:text-slate-500">
                        [ MONITORING STRATEGIS ]
                    </div>

                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('dashboard') ? 'bg-gradient-to-r from-blue-600 to-cyan-600 text-white shadow-md shadow-blue-500/25 font-bold' : 'text-slate-600 hover:text-blue-700 hover:bg-blue-50/80 dark:text-slate-300 dark:hover:bg-slate-800/50 dark:hover:text-white' }}">
                        <i class="fa-solid fa-chart-pie w-5 text-center text-base {{ request()->routeIs('dashboard') ? 'text-white' : 'text-blue-600 dark:text-cyan-400' }}"></i>
                        <span>Dashboard Eksekutif</span>
                    </a>

                    <a href="{{ route('risk_map.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('risk_map.*') ? 'bg-gradient-to-r from-blue-600 to-cyan-600 text-white shadow-md shadow-blue-500/25 font-bold' : 'text-slate-600 hover:text-blue-700 hover:bg-blue-50/80 dark:text-slate-300 dark:hover:bg-slate-800/50 dark:hover:text-white' }}">
                        <i class="fa-solid fa-map-location-dot w-5 text-center text-base {{ request()->routeIs('risk_map.*') ? 'text-white' : 'text-indigo-600 dark:text-cyan-400' }}"></i>
                        <span>Peta Risiko Visual</span>
                        <span class="ml-auto bg-indigo-50 dark:bg-indigo-950/60 border border-indigo-200 dark:border-indigo-900/60 text-indigo-700 dark:text-cyan-300 text-[10px] py-0.5 px-2 rounded-full font-mono-it font-bold">
                            Heatmap
                        </span>
                    </a>

                    <a href="{{ route('alerts.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('alerts.*') ? 'bg-gradient-to-r from-blue-600 to-cyan-600 text-white shadow-md shadow-blue-500/25 font-bold' : 'text-slate-600 hover:text-blue-700 hover:bg-blue-50/80 dark:text-slate-300 dark:hover:bg-slate-800/50 dark:hover:text-white' }}">
                        <i class="fa-solid fa-bell w-5 text-center text-base {{ request()->routeIs('alerts.*') ? 'text-white' : 'text-rose-600 dark:text-rose-400' }}"></i>
                        <span>Peringatan Dini (EWS)</span>
                        @if($alertCount > 0)
                        <span class="ml-auto bg-rose-100 dark:bg-rose-950/80 border border-rose-200 dark:border-rose-900 text-rose-700 dark:text-rose-400 text-xs py-0.5 px-2 rounded-full font-mono-it font-bold animate-pulse">
                            {{ $alertCount }}
                        </span>
                        @endif
                    </a>

                    <a href="{{ route('web_scans.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('web_scans.*') ? 'bg-gradient-to-r from-blue-600 to-cyan-600 text-white shadow-md shadow-blue-500/25 font-bold' : 'text-slate-600 hover:text-blue-700 hover:bg-blue-50/80 dark:text-slate-300 dark:hover:bg-slate-800/50 dark:hover:text-white' }}">
                        <i class="fa-solid fa-globe w-5 text-center text-base {{ request()->routeIs('web_scans.*') ? 'text-white' : 'text-cyan-600 dark:text-cyan-400' }}"></i>
                        <span>Patroli Web OPD</span>
                        @if($webUnder50 > 0)
                        <span class="ml-auto bg-rose-100 dark:bg-rose-950/80 border border-rose-200 dark:border-rose-900 text-rose-700 dark:text-rose-400 text-[10px] py-0.5 px-2 rounded-full font-mono-it font-bold animate-pulse">
                            {{ $webUnder50 }} Kritis
                        </span>
                        @endif
                    </a>

                    <a href="{{ route('issues.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('issues.*') ? 'bg-gradient-to-r from-blue-600 to-cyan-600 text-white shadow-md shadow-blue-500/25 font-bold' : 'text-slate-600 hover:text-blue-700 hover:bg-blue-50/80 dark:text-slate-300 dark:hover:bg-slate-800/50 dark:hover:text-white' }}">
                        <i class="fa-solid fa-triangle-exclamation w-5 text-center text-base {{ request()->routeIs('issues.*') ? 'text-white' : 'text-amber-600 dark:text-amber-400' }}"></i>
                        <span>Pengawasan Masalah</span>
                        <span class="ml-auto bg-amber-50 dark:bg-amber-950/60 border border-amber-200 dark:border-amber-900/60 text-amber-700 dark:text-amber-300 text-xs py-0.5 px-2 rounded-full font-mono-it font-bold">
                            {{ $openIssues }}
                        </span>
                    </a>

                    <a href="{{ route('checklists.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('checklists.index', 'checklists.show') ? 'bg-gradient-to-r from-blue-600 to-cyan-600 text-white shadow-md shadow-blue-500/25 font-bold' : 'text-slate-600 hover:text-blue-700 hover:bg-blue-50/80 dark:text-slate-300 dark:hover:bg-slate-800/50 dark:hover:text-white' }}">
                        <i class="fa-solid fa-list-check w-5 text-center text-base {{ request()->routeIs('checklists.index', 'checklists.show') ? 'text-white' : 'text-emerald-600 dark:text-emerald-400' }}"></i>
                        <span>Rekapitulasi Audit</span>
                        <span class="ml-auto bg-blue-50 dark:bg-slate-900 border border-blue-100 dark:border-slate-800 text-blue-700 dark:text-cyan-300 text-xs py-0.5 px-2 rounded-full font-mono-it font-bold">
                            {{ $checklistsCount }}
                        </span>
                    </a>

                    <div class="pt-5 px-3 pb-2 text-[10px] font-mono-it font-bold uppercase tracking-widest text-slate-400 dark:text-slate-500">
                        [ STRUKTUR & WILAYAH ]
                    </div>

                    <a href="{{ route('departments.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('departments.*') ? 'bg-gradient-to-r from-blue-600 to-cyan-600 text-white shadow-md shadow-blue-500/25 font-bold' : 'text-slate-600 hover:text-blue-700 hover:bg-blue-50/80 dark:text-slate-300 dark:hover:bg-slate-800/50 dark:hover:text-white' }}">
                        <i class="fa-solid fa-building-columns w-5 text-center text-base {{ request()->routeIs('departments.*') ? 'text-white' : 'text-blue-600 dark:text-blue-400' }}"></i>
                        <span>Dinas & OPD Binaan</span>
                    </a>

                    <a href="{{ route('teams.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('teams.*') ? 'bg-gradient-to-r from-blue-600 to-cyan-600 text-white shadow-md shadow-blue-500/25 font-bold' : 'text-slate-600 hover:text-blue-700 hover:bg-blue-50/80 dark:text-slate-300 dark:hover:bg-slate-800/50 dark:hover:text-white' }}">
                        <i class="fa-solid fa-users-gear w-5 text-center text-base {{ request()->routeIs('teams.*') ? 'text-white' : 'text-purple-600 dark:text-purple-400' }}"></i>
                        <span>Tim TTIS Cyber</span>
                    </a>

                    <div class="pt-5 px-3 pb-2 text-[10px] font-mono-it font-bold uppercase tracking-widest text-slate-400 dark:text-slate-500">
                        [ PELAPORAN EKSEKUTIF ]
                    </div>

                    <a href="{{ route('reports.executive') }}" target="_blank" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold text-slate-600 hover:text-blue-700 hover:bg-blue-50/80 dark:text-slate-300 dark:hover:bg-slate-800/50 dark:hover:text-white transition-all group">
                        <i class="fa-solid fa-file-signature w-5 text-center text-base text-indigo-600 dark:text-indigo-400 group-hover:scale-110 transition-transform"></i>
                        <span>Laporan Eksekutif Resmi</span>
                        <span class="ml-auto bg-indigo-50 dark:bg-indigo-950/60 border border-indigo-200 dark:border-indigo-900/60 text-indigo-700 dark:text-cyan-300 text-[10px] py-0.5 px-1.5 rounded font-mono-it font-bold">
                            Bupati/Kadis
                        </span>
                    </a>

                    <a href="{{ route('checklists.print') }}" target="_blank" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold text-slate-600 hover:text-blue-700 hover:bg-blue-50/80 dark:text-slate-300 dark:hover:bg-slate-800/50 dark:hover:text-white transition-all group">
                        <i class="fa-solid fa-file-pdf w-5 text-center text-base text-rose-600 dark:text-rose-400 group-hover:scale-110 transition-transform"></i>
                        <span>Cetak / PDF Resmi OPD</span>
                    </a>

                    <a href="{{ route('checklists.export.excel') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold text-slate-600 hover:text-blue-700 hover:bg-blue-50/80 dark:text-slate-300 dark:hover:bg-slate-800/50 dark:hover:text-white transition-all group">
                        <i class="fa-solid fa-file-excel w-5 text-center text-base text-emerald-600 dark:text-emerald-400 group-hover:scale-110 transition-transform"></i>
                        <span>Ekspor Excel (.xlsx)</span>
                    </a>

                    <a href="{{ route('checklists.export.csv') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold text-slate-600 hover:text-blue-700 hover:bg-blue-50/80 dark:text-slate-300 dark:hover:bg-slate-800/50 dark:hover:text-white transition-all group">
                        <i class="fa-solid fa-file-csv w-5 text-center text-base text-sky-600 dark:text-sky-400 group-hover:scale-110 transition-transform"></i>
                        <span>Ekspor CSV</span>
                    </a>

                @else
                    {{-- ================= ROLE: ADMINISTRATOR (FULL ACCESS) ================= --}}
                    <div class="px-3 pb-2 text-[10px] font-mono-it font-bold uppercase tracking-widest text-slate-400 dark:text-slate-500">
                        [ MONITORING & ANALISIS ]
                    </div>

                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('dashboard') ? 'bg-gradient-to-r from-blue-600 to-cyan-600 text-white shadow-md shadow-blue-500/25 font-bold' : 'text-slate-600 hover:text-blue-700 hover:bg-blue-50/80 dark:text-slate-300 dark:hover:bg-slate-800/50 dark:hover:text-white' }}">
                        <i class="fa-solid fa-chart-pie w-5 text-center text-base {{ request()->routeIs('dashboard') ? 'text-white' : 'text-blue-600 dark:text-cyan-400' }}"></i>
                        <span>Dashboard Utama</span>
                    </a>

                    <a href="{{ route('web_scans.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('web_scans.*') && !request()->routeIs('web_scans.create') ? 'bg-gradient-to-r from-blue-600 to-cyan-600 text-white shadow-md shadow-blue-500/25 font-bold' : 'text-slate-600 hover:text-blue-700 hover:bg-blue-50/80 dark:text-slate-300 dark:hover:bg-slate-800/50 dark:hover:text-white' }}">
                        <i class="fa-solid fa-globe w-5 text-center text-base {{ request()->routeIs('web_scans.*') && !request()->routeIs('web_scans.create') ? 'text-white' : 'text-cyan-600 dark:text-cyan-400' }}"></i>
                        <span>Patroli Web OPD</span>
                        @if($webUnder50 > 0)
                        <span class="ml-auto bg-rose-100 dark:bg-rose-950/80 border border-rose-200 dark:border-rose-900 text-rose-700 dark:text-rose-400 text-[10px] py-0.5 px-2 rounded-full font-mono-it font-bold animate-pulse">
                            {{ $webUnder50 }} Kritis
                        </span>
                        @endif
                    </a>

                    <a href="{{ route('risk_map.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('risk_map.*') ? 'bg-gradient-to-r from-blue-600 to-cyan-600 text-white shadow-md shadow-blue-500/25 font-bold' : 'text-slate-600 hover:text-blue-700 hover:bg-blue-50/80 dark:text-slate-300 dark:hover:bg-slate-800/50 dark:hover:text-white' }}">
                        <i class="fa-solid fa-map-location-dot w-5 text-center text-base {{ request()->routeIs('risk_map.*') ? 'text-white' : 'text-indigo-600 dark:text-cyan-400' }}"></i>
                        <span>Peta Risiko Visual</span>
                        <span class="ml-auto bg-indigo-50 dark:bg-indigo-950/60 border border-indigo-200 dark:border-indigo-900/60 text-indigo-700 dark:text-cyan-300 text-[10px] py-0.5 px-2 rounded-full font-mono-it font-bold">
                            Heatmap
                        </span>
                    </a>

                    <a href="{{ route('alerts.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('alerts.*') ? 'bg-gradient-to-r from-blue-600 to-cyan-600 text-white shadow-md shadow-blue-500/25 font-bold' : 'text-slate-600 hover:text-blue-700 hover:bg-blue-50/80 dark:text-slate-300 dark:hover:bg-slate-800/50 dark:hover:text-white' }}">
                        <i class="fa-solid fa-bell w-5 text-center text-base {{ request()->routeIs('alerts.*') ? 'text-white' : 'text-rose-600 dark:text-rose-400' }}"></i>
                        <span>Peringatan Dini (EWS)</span>
                        @if($alertCount > 0)
                        <span class="ml-auto bg-rose-100 dark:bg-rose-950/80 border border-rose-200 dark:border-rose-900 text-rose-700 dark:text-rose-400 text-xs py-0.5 px-2 rounded-full font-mono-it font-bold animate-pulse">
                            {{ $alertCount }}
                        </span>
                        @endif
                    </a>

                    <a href="{{ route('issues.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('issues.*') ? 'bg-gradient-to-r from-blue-600 to-cyan-600 text-white shadow-md shadow-blue-500/25 font-bold' : 'text-slate-600 hover:text-blue-700 hover:bg-blue-50/80 dark:text-slate-300 dark:hover:bg-slate-800/50 dark:hover:text-white' }}">
                        <i class="fa-solid fa-triangle-exclamation w-5 text-center text-base {{ request()->routeIs('issues.*') ? 'text-white' : 'text-amber-600 dark:text-amber-400' }}"></i>
                        <span>Manajemen Masalah</span>
                        <span class="ml-auto bg-amber-50 dark:bg-amber-950/60 border border-amber-200 dark:border-amber-900/60 text-amber-700 dark:text-amber-300 text-xs py-0.5 px-2 rounded-full font-mono-it font-bold">
                            {{ $openIssues }}
                        </span>
                    </a>

                    <div class="pt-5 px-3 pb-2 text-[10px] font-mono-it font-bold uppercase tracking-widest text-slate-400 dark:text-slate-500">
                        [ AUDIT & DATA LAPANGAN ]
                    </div>

                    <a href="{{ route('checklists.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('checklists.index', 'checklists.show', 'checklists.edit') ? 'bg-gradient-to-r from-blue-600 to-cyan-600 text-white shadow-md shadow-blue-500/25 font-bold' : 'text-slate-600 hover:text-blue-700 hover:bg-blue-50/80 dark:text-slate-300 dark:hover:bg-slate-800/50 dark:hover:text-white' }}">
                        <i class="fa-solid fa-list-check w-5 text-center text-base {{ request()->routeIs('checklists.index', 'checklists.show', 'checklists.edit') ? 'text-white' : 'text-emerald-600 dark:text-emerald-400' }}"></i>
                        <span>Data Patroli Cyber</span>
                        <span class="ml-auto bg-blue-50 dark:bg-slate-900 border border-blue-100 dark:border-slate-800 text-blue-700 dark:text-cyan-300 text-xs py-0.5 px-2 rounded-full font-mono-it font-bold">
                            {{ $checklistsCount }}
                        </span>
                    </a>

                    <a href="{{ route('checklists.create') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('checklists.create') ? 'bg-gradient-to-r from-blue-600 to-cyan-600 text-white shadow-md shadow-blue-500/25 font-bold' : 'text-slate-600 hover:text-blue-700 hover:bg-blue-50/80 dark:text-slate-300 dark:hover:bg-slate-800/50 dark:hover:text-white' }}">
                        <i class="fa-solid fa-circle-plus w-5 text-center text-base text-emerald-600 dark:text-emerald-400"></i>
                        <span>Input Audit Baru</span>
                    </a>

                    <a href="{{ route('web_scans.create') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('web_scans.create') ? 'bg-gradient-to-r from-blue-600 to-cyan-600 text-white shadow-md shadow-blue-500/25 font-bold' : 'text-slate-600 hover:text-blue-700 hover:bg-blue-50/80 dark:text-slate-300 dark:hover:bg-slate-800/50 dark:hover:text-white' }}">
                        <i class="fa-solid fa-radar w-5 text-center text-base text-cyan-600 dark:text-cyan-400"></i>
                        <span>Input Scan Web Baru</span>
                    </a>

                    <a href="{{ route('departments.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('departments.*') ? 'bg-gradient-to-r from-blue-600 to-cyan-600 text-white shadow-md shadow-blue-500/25 font-bold' : 'text-slate-600 hover:text-blue-700 hover:bg-blue-50/80 dark:text-slate-300 dark:hover:bg-slate-800/50 dark:hover:text-white' }}">
                        <i class="fa-solid fa-building-columns w-5 text-center text-base {{ request()->routeIs('departments.*') ? 'text-white' : 'text-blue-600 dark:text-blue-400' }}"></i>
                        <span>Dinas & OPD</span>
                    </a>

                    <div class="pt-5 px-3 pb-2 text-[10px] font-mono-it font-bold uppercase tracking-widest text-slate-400 dark:text-slate-500">
                        [ TIM & OPERASIONAL ]
                    </div>

                    <a href="{{ route('teams.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('teams.*') ? 'bg-gradient-to-r from-blue-600 to-cyan-600 text-white shadow-md shadow-blue-500/25 font-bold' : 'text-slate-600 hover:text-blue-700 hover:bg-blue-50/80 dark:text-slate-300 dark:hover:bg-slate-800/50 dark:hover:text-white' }}">
                        <i class="fa-solid fa-users-gear w-5 text-center text-base {{ request()->routeIs('teams.*') ? 'text-white' : 'text-purple-600 dark:text-purple-400' }}"></i>
                        <span>Tim TTIS Cyber</span>
                    </a>

                    <a href="{{ route('schedules.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('schedules.*') ? 'bg-gradient-to-r from-blue-600 to-cyan-600 text-white shadow-md shadow-blue-500/25 font-bold' : 'text-slate-600 hover:text-blue-700 hover:bg-blue-50/80 dark:text-slate-300 dark:hover:bg-slate-800/50 dark:hover:text-white' }}">
                        <i class="fa-solid fa-calendar-days w-5 text-center text-base {{ request()->routeIs('schedules.*') ? 'text-white' : 'text-amber-600 dark:text-amber-400' }}"></i>
                        <span>Jadwal Patroli</span>
                    </a>

                    <div class="pt-5 px-3 pb-2 text-[10px] font-mono-it font-bold uppercase tracking-widest text-slate-400 dark:text-slate-500">
                        [ PELAPORAN RESMI & EKSPOR ]
                    </div>

                    <a href="{{ route('reports.executive') }}" target="_blank" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold text-slate-600 hover:text-blue-700 hover:bg-blue-50/80 dark:text-slate-300 dark:hover:bg-slate-800/50 dark:hover:text-white transition-all group">
                        <i class="fa-solid fa-file-signature w-5 text-center text-base text-indigo-600 dark:text-indigo-400 group-hover:scale-110 transition-transform"></i>
                        <span>Laporan Eksekutif Resmi</span>
                        <span class="ml-auto bg-indigo-50 dark:bg-indigo-950/60 border border-indigo-200 dark:border-indigo-900/60 text-indigo-700 dark:text-cyan-300 text-[10px] py-0.5 px-1.5 rounded font-mono-it font-bold">
                            Bupati/Kadis
                        </span>
                    </a>

                    <a href="{{ route('checklists.print') }}" target="_blank" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold text-slate-600 hover:text-blue-700 hover:bg-blue-50/80 dark:text-slate-300 dark:hover:bg-slate-800/50 dark:hover:text-white transition-all group">
                        <i class="fa-solid fa-file-pdf w-5 text-center text-base text-rose-600 dark:text-rose-400 group-hover:scale-110 transition-transform"></i>
                        <span>Cetak / PDF Resmi OPD</span>
                    </a>

                    <a href="{{ route('checklists.export.excel') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold text-slate-600 hover:text-blue-700 hover:bg-blue-50/80 dark:text-slate-300 dark:hover:bg-slate-800/50 dark:hover:text-white transition-all group">
                        <i class="fa-solid fa-file-excel w-5 text-center text-base text-emerald-600 dark:text-emerald-400 group-hover:scale-110 transition-transform"></i>
                        <span>Ekspor Excel (.xlsx)</span>
                    </a>

                    <a href="{{ route('checklists.export.csv') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold text-slate-600 hover:text-blue-700 hover:bg-blue-50/80 dark:text-slate-300 dark:hover:bg-slate-800/50 dark:hover:text-white transition-all group">
                        <i class="fa-solid fa-file-csv w-5 text-center text-base text-sky-600 dark:text-sky-400 group-hover:scale-110 transition-transform"></i>
                        <span>Ekspor CSV</span>
                    </a>
                @endif
            </div>

            <!-- Sidebar Footer -->
            <div class="p-4 border-t border-slate-200/90 dark:border-slate-800/80 bg-slate-50/80 dark:bg-[#070b14] transition-colors">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo-diskominfo-emblem.png') }}" alt="Diskominfo Kab Cirebon" class="w-8 h-8 object-contain drop-shadow flex-shrink-0">
                    <div class="overflow-hidden">
                        <div class="text-xs font-bold text-slate-900 dark:text-white truncate">Diskominfo Kab. Cirebon</div>
                        <div class="text-[10px] text-blue-600 dark:text-cyan-400 font-mono-it font-semibold truncate">CSIRT / TTIS Cyber</div>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content Wrapper -->
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
            <!-- Top Navbar -->
            <header class="bg-white/95 dark:bg-[#0c1220]/95 backdrop-blur-md border-b border-slate-200/90 dark:border-slate-800 shadow-[0_2px_12px_rgba(0,0,0,0.03)] z-10 transition-colors flex-shrink-0">
                <!-- Top Cyber Gradient Accent Line -->
                <div class="h-1 bg-gradient-to-r from-blue-600 via-cyan-400 to-indigo-600 w-full"></div>
                
                <div class="h-[70px] min-h-[70px] flex items-center justify-between px-4 sm:px-6 gap-3">
                    <!-- Left: Page Title & Breadcrumb -->
                    <div class="flex items-center gap-3 min-w-0 flex-1 overflow-hidden">
                        <!-- Mobile Hamburger -->
                        <button type="button" onclick="document.querySelector('aside').classList.toggle('hidden')" class="md:hidden text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white text-lg p-2 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 transition-all focus:outline-none flex-shrink-0">
                            <i class="fa-solid fa-bars"></i>
                        </button>
                        <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-blue-600 via-blue-700 to-cyan-500 text-white flex items-center justify-center text-sm shadow-md shadow-blue-500/20 flex-shrink-0 hidden sm:flex">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <div class="min-w-0 overflow-hidden">
                            <h2 class="text-sm sm:text-base font-black text-slate-900 dark:text-white flex items-center gap-2 tracking-tight truncate">
                                <span class="truncate">@yield('page_heading', 'Dashboard Patroli Cyber TTIS')</span>
                                <span class="w-2 h-2 rounded-full bg-cyan-500 inline-block animate-pulse flex-shrink-0"></span>
                            </h2>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 font-medium truncate hidden md:block">
                                @yield('page_subheading', 'Portal Monitoring & Audit Keamanan Informasi OPD')
                            </p>
                        </div>
                    </div>

                    <!-- Right Controls -->
                    <div class="flex items-center gap-2 flex-shrink-0">

                        <!-- Role Simulation Switcher Dropdown -->
                        <div class="relative inline-block text-left" id="role-dropdown-container">
                            @php
                                $currentRole = session('user_role', 'admin');
                                $roleLabels = [
                                    'admin' => ['label' => 'Admin Persandian', 'short' => 'Admin', 'icon' => 'fa-user-shield', 'color' => 'blue'],
                                    'auditor' => ['label' => 'Petugas Patroli', 'short' => 'Auditor', 'icon' => 'fa-clipboard-check', 'color' => 'cyan'],
                                    'opd' => ['label' => 'PIC IT Instansi', 'short' => 'IT OPD', 'icon' => 'fa-wrench', 'color' => 'amber'],
                                    'executive' => ['label' => 'Pimpinan (Kabid/Kadis)', 'short' => 'Pimpinan', 'icon' => 'fa-chart-line', 'color' => 'purple']
                                ];
                                $activeRoleInfo = $roleLabels[$currentRole] ?? $roleLabels['admin'];
                            @endphp
                            <button type="button" onclick="document.getElementById('role-menu').classList.toggle('hidden')" 
                                    class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl text-xs font-bold bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 transition-all shadow-xs" title="Ganti Simulasi Peran Pengguna">
                                <i class="fa-solid {{ $activeRoleInfo['icon'] }} text-blue-600 dark:text-cyan-400"></i>
                                <span class="hidden lg:inline text-[11px] font-mono-it text-slate-400">Peran:</span>
                                <span class="font-bold hidden sm:inline">{{ $activeRoleInfo['label'] }}</span>
                                <span class="font-bold sm:hidden">{{ $activeRoleInfo['short'] }}</span>
                                <i class="fa-solid fa-chevron-down text-[10px] text-slate-400 ml-0.5"></i>
                            </button>

                            <!-- Role Menu Dropdown -->
                            <div id="role-menu" class="hidden absolute right-0 mt-2 w-64 rounded-2xl bg-white dark:bg-[#0c1220] border border-slate-200 dark:border-slate-700 shadow-2xl py-2 z-50 transition-all">
                                <div class="px-3 py-2 text-[10px] font-mono-it font-bold text-slate-400 uppercase tracking-wider border-b border-slate-100 dark:border-slate-800">
                                    PILIH SIMULASI PERAN PENGGUNA
                                </div>
                                <a href="{{ route('switch.role', 'admin') }}" class="flex items-center gap-3 px-4 py-2.5 text-xs hover:bg-blue-50 dark:hover:bg-slate-800/60 transition-colors {{ $currentRole === 'admin' ? 'bg-blue-50/80 dark:bg-slate-800 font-bold text-blue-600 dark:text-cyan-400' : 'text-slate-700 dark:text-slate-300' }}">
                                    <i class="fa-solid fa-user-shield text-blue-600 w-4"></i>
                                    <div>
                                        <div class="font-bold">Administrator Persandian</div>
                                        <div class="text-[10px] text-slate-400">Kelola OPD, masalah, verifikasi TTIS</div>
                                    </div>
                                </a>
                                <a href="{{ route('switch.role', 'auditor') }}" class="flex items-center gap-3 px-4 py-2.5 text-xs hover:bg-blue-50 dark:hover:bg-slate-800/60 transition-colors {{ $currentRole === 'auditor' ? 'bg-blue-50/80 dark:bg-slate-800 font-bold text-cyan-600 dark:text-cyan-400' : 'text-slate-700 dark:text-slate-300' }}">
                                    <i class="fa-solid fa-clipboard-check text-cyan-500 w-4"></i>
                                    <div>
                                        <div class="font-bold">Petugas Patroli TTIS</div>
                                        <div class="text-[10px] text-slate-400">Entri checklist & temuan lapangan</div>
                                    </div>
                                </a>
                                <a href="{{ route('switch.role', 'opd') }}" class="flex items-center gap-3 px-4 py-2.5 text-xs hover:bg-blue-50 dark:hover:bg-slate-800/60 transition-colors {{ $currentRole === 'opd' ? 'bg-blue-50/80 dark:bg-slate-800 font-bold text-amber-600 dark:text-amber-400' : 'text-slate-700 dark:text-slate-300' }}">
                                    <i class="fa-solid fa-wrench text-amber-500 w-4"></i>
                                    <div>
                                        <div class="font-bold">Penanggung Jawab IT OPD</div>
                                        <div class="text-[10px] text-slate-400">Tindak lanjut perbaikan & bukti</div>
                                    </div>
                                </a>
                                <a href="{{ route('switch.role', 'executive') }}" class="flex items-center gap-3 px-4 py-2.5 text-xs hover:bg-blue-50 dark:hover:bg-slate-800/60 transition-colors {{ $currentRole === 'executive' ? 'bg-blue-50/80 dark:bg-slate-800 font-bold text-purple-600 dark:text-purple-400' : 'text-slate-700 dark:text-slate-300' }}">
                                    <i class="fa-solid fa-chart-line text-purple-500 w-4"></i>
                                    <div>
                                        <div class="font-bold">Pimpinan (Kabid / Kadis)</div>
                                        <div class="text-[10px] text-slate-400">Dasbor ringkasan eksekutif (Read-Only)</div>
                                    </div>
                                </a>
                            </div>
                        </div>

                        <!-- Notification Bell for EWS Alerts -->
                        <a href="{{ route('alerts.index') }}" class="relative p-2 rounded-xl bg-slate-50 hover:bg-slate-100 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-cyan-400 transition-all border border-slate-200/90 dark:border-slate-700 shadow-xs" title="Pusat Peringatan Dini (EWS)">
                            <i class="fa-solid fa-bell text-xs"></i>
                            @if(isset($alertCount) && $alertCount > 0)
                            <span class="absolute top-1 right-1 w-2 h-2 rounded-full bg-rose-500 animate-ping"></span>
                            <span class="absolute top-1 right-1 w-2 h-2 rounded-full bg-rose-600"></span>
                            @endif
                        </a>

                        <!-- Dark / Light Mode Toggle Button -->
                        <button id="theme-toggle" type="button" class="p-2 rounded-xl bg-slate-50 hover:bg-slate-100 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-cyan-400 transition-all border border-slate-200/90 dark:border-slate-700 shadow-xs hover:border-blue-400 dark:hover:border-cyan-500 hover:text-blue-600" title="Ganti Mode Terang / Gelap">
                            <i id="theme-toggle-dark-icon" class="fa-solid fa-moon text-xs hidden"></i>
                            <i id="theme-toggle-light-icon" class="fa-solid fa-sun text-xs hidden"></i>
                        </button>

                        <!-- Input Audit Shortcut (only visible on xl+) -->
                        <a href="{{ route('checklists.create') }}" class="hidden xl:inline-flex items-center gap-1.5 bg-gradient-to-r from-blue-600 to-cyan-600 hover:from-blue-700 hover:to-cyan-700 text-white font-bold text-xs px-3 py-1.5 rounded-xl shadow-md shadow-blue-500/25 transition-all">
                            <i class="fa-solid fa-shield-virus text-xs"></i>
                            <span>Input Audit</span>
                        </a>

                        <!-- Shortcut ke Dashboard Awal (Portal Publik) -->
                        <a href="{{ route('landing') }}" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl text-xs font-bold bg-slate-100 hover:bg-slate-200 dark:bg-slate-800/80 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 border border-slate-300 dark:border-slate-700 transition-all" title="Buka Dashboard Awal / Portal Publik">
                            <i class="fa-solid fa-globe text-cyan-500"></i>
                            <span class="hidden md:inline">Portal Awal</span>
                        </a>

                        <!-- Auth Status / Login -->
                        @if(Auth::check())
                        <div class="flex items-center gap-2 px-2.5 py-1.5 rounded-xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200/90 dark:border-slate-800/80 shadow-xs">
                            <div class="w-6 h-6 rounded-lg bg-blue-600/10 text-blue-600 dark:text-cyan-400 flex items-center justify-center font-bold text-[11px] flex-shrink-0">
                                <i class="fa-solid fa-user-shield"></i>
                            </div>
                            <div class="hidden 2xl:block text-left">
                                <div class="text-xs font-bold text-slate-800 dark:text-white leading-tight truncate max-w-[100px]">{{ Auth::user()->name }}</div>
                            </div>
                            <form action="{{ route('logout') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="p-1 rounded text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/60 text-xs font-bold transition-all" title="Keluar / Logout Akun">
                                    <i class="fa-solid fa-power-off"></i>
                                </button>
                            </form>
                        </div>
                        @else
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl text-xs font-bold bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 border border-slate-300 dark:border-slate-700 shadow-xs transition-all" title="Halaman Login Akun">
                            <i class="fa-solid fa-lock text-cyan-500"></i>
                            <span class="hidden sm:inline">Login</span>
                        </a>
                        @endif

                        <!-- Live Clock (visible on 2xl+) -->
                        <div class="hidden 2xl:flex items-center gap-2 px-2.5 py-1 rounded-xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200/90 dark:border-slate-800/80 font-mono-it shadow-xs text-right">
                            <div class="w-1.5 h-1.5 rounded-full bg-cyan-500 animate-pulse"></div>
                            <div>
                                <div class="text-[11px] font-bold text-slate-800 dark:text-cyan-400" id="current-clock">--:--:-- WIB</div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Notification Messages -->
            <div class="px-6 pt-4">
                @if(session('success'))
                    <div class="flex items-center gap-3 p-4 mb-4 text-sm text-emerald-800 dark:text-emerald-300 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 shadow-sm" role="alert">
                        <i class="fa-solid fa-circle-check text-emerald-600 dark:text-emerald-400 text-lg"></i>
                        <div>
                            <span class="font-bold">Sukses!</span> {{ session('success') }}
                        </div>
                        <button type="button" onclick="this.parentElement.remove()" class="ml-auto text-emerald-600 dark:text-emerald-400 hover:text-emerald-900 dark:hover:text-emerald-200">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="flex items-center gap-3 p-4 mb-4 text-sm text-rose-800 dark:text-rose-300 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 shadow-sm" role="alert">
                        <i class="fa-solid fa-triangle-exclamation text-rose-600 dark:text-rose-400 text-lg"></i>
                        <div>
                            <span class="font-bold">Perhatian!</span> {{ session('error') }}
                        </div>
                        <button type="button" onclick="this.parentElement.remove()" class="ml-auto text-rose-600 dark:text-rose-400 hover:text-rose-900 dark:hover:text-rose-200">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="p-4 mb-4 text-sm text-rose-800 dark:text-rose-300 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 shadow-sm">
                        <div class="font-bold mb-1 flex items-center gap-2">
                            <i class="fa-solid fa-circle-exclamation"></i> Terdapat kesalahan pada pengisian data:
                        </div>
                        <ul class="list-disc list-inside space-y-1 text-xs">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            <!-- Page Body -->
            <main class="flex-1 overflow-y-auto px-6 pb-12 custom-scrollbar">
                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="bg-white dark:bg-[#0d1322] border-t border-slate-200 dark:border-slate-800 px-6 py-4 text-center text-xs text-slate-500 dark:text-slate-400 transition-colors">
                &copy; {{ date('Y') }} <strong>Dinas Komunikasi dan Informatika (Diskominfo) Kabupaten Cirebon</strong> — Tim Tanggap Insiden Cyber (TTIS / CSIRT). Sistem Audit & Patroli Cyber OPD.
            </footer>
        </div>
    </div>

    <!-- Scripts: Clock & Dark Mode Controller -->
    <script>
        // Clock Script
        function updateClock() {
            const now = new Date();
            const timeStr = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' }) + ' WIB';
            const dateStr = now.toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
            
            const clockEl = document.getElementById('current-clock');
            const dateEl = document.getElementById('current-date');
            if (clockEl) clockEl.innerText = timeStr;
            if (dateEl) dateEl.innerText = dateStr;
        }
        setInterval(updateClock, 1000);
        updateClock();

        // Dark Mode Controller
        const themeToggleBtn = document.getElementById('theme-toggle');
        const themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
        const themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');

        function updateThemeIcons() {
            if (document.documentElement.classList.contains('dark')) {
                themeToggleDarkIcon.classList.add('hidden');
                themeToggleLightIcon.classList.remove('hidden');
            } else {
                themeToggleLightIcon.classList.add('hidden');
                themeToggleDarkIcon.classList.remove('hidden');
            }
        }

        updateThemeIcons();

        if (themeToggleBtn) {
            themeToggleBtn.addEventListener('click', function() {
                if (document.documentElement.classList.contains('dark')) {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('theme', 'light');
                } else {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('theme', 'dark');
                }
                updateThemeIcons();

                // Trigger chart re-render event if charts exist
                window.dispatchEvent(new Event('themeChanged'));
            });
        }
    </script>

    @stack('scripts')
</body>
</html>
