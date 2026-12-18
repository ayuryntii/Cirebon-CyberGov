<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Informasi Patroli Cyber TTIS') - Diskominfo Kabupaten Cirebon</title>

    <!-- Favicon Diskominfo Kabupaten Cirebon -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo-diskominfo-emblem.png') }}">

    <!-- Theme Preference Initialization (Default Light, Prevents FOUC) -->
    <script>
        if (localStorage.theme === 'dark') {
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
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                            950: '#172554',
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
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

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
            background: #475569;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-[#f6f8fb] text-slate-800 dark:bg-slate-900 dark:text-slate-100 antialiased min-h-screen flex flex-col transition-colors duration-150">

    <div class="flex min-h-screen">
        <!-- Sidebar Navigation -->
        <aside class="w-64 bg-white dark:bg-slate-800/95 text-slate-700 dark:text-slate-200 flex-shrink-0 flex flex-col z-20 hidden md:flex border-r border-slate-200 dark:border-slate-700/80 transition-colors">
            <!-- Brand / Logo -->
            <a href="{{ route('dashboard') }}" class="h-[72px] flex items-center px-5 border-b border-slate-200 dark:border-slate-700/80 gap-3 group transition-colors">
                <img src="{{ asset('images/logo-diskominfo-emblem.png') }}" alt="Logo Diskominfo Kabupaten Cirebon" class="w-9 h-9 object-contain flex-shrink-0">
                <div class="overflow-hidden">
                    <h1 class="text-xs font-extrabold text-slate-900 dark:text-white tracking-wide uppercase">
                        Diskominfo
                    </h1>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400 font-semibold uppercase tracking-wide truncate">Kab. Cirebon</p>
                    <p class="text-[10px] text-blue-700 dark:text-blue-400 font-semibold tracking-wide">Patroli Siber TTIS</p>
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
            <div class="px-4 pt-3.5 pb-3 border-b border-slate-100 dark:border-slate-700/70">
                <div class="p-2.5 rounded-lg bg-slate-50 dark:bg-slate-900/60 border border-slate-200/80 dark:border-slate-700 flex items-center gap-2.5">
                    <div class="w-7 h-7 rounded-md bg-blue-50 dark:bg-blue-950/60 text-blue-700 dark:text-blue-400 border border-blue-100 dark:border-blue-800/60 flex items-center justify-center text-xs flex-shrink-0">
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
                        <div class="text-[10px] font-semibold uppercase text-slate-400 tracking-wider">Peran Aktif</div>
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
            @php
                $navActive = 'bg-blue-50 text-blue-700 font-semibold border border-blue-200/80 dark:bg-blue-900/40 dark:text-blue-300 dark:border-blue-700/60';
                $navIdle = 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/80 dark:text-slate-300 dark:hover:bg-slate-700/50 dark:hover:text-white';
                $iconActive = 'text-blue-700 dark:text-blue-300';
                $iconIdle = 'text-slate-400 dark:text-slate-400';
            @endphp
            <div class="flex-1 py-4 px-3 space-y-1 overflow-y-auto custom-scrollbar">

                @if($currentRole === 'opd')
                    {{-- ================= ROLE: PIC IT OPD ================= --}}
                    <div class="px-3 pb-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">
                        Area Instansi
                    </div>

                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors {{ request()->routeIs('dashboard') ? $navActive : $navIdle }}">
                        <i class="fa-solid fa-chart-pie w-4 text-center {{ request()->routeIs('dashboard') ? $iconActive : $iconIdle }}"></i>
                        <span>Dashboard Instansi</span>
                    </a>

                    <a href="{{ route('issues.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors {{ request()->routeIs('issues.*') ? $navActive : $navIdle }}">
                        <i class="fa-solid fa-triangle-exclamation w-4 text-center {{ request()->routeIs('issues.*') ? $iconActive : $iconIdle }}"></i>
                        <span>Tindak Lanjut Masalah</span>
                        @if($openIssues > 0)
                        <span class="ml-auto bg-amber-50 dark:bg-amber-900/40 border border-amber-200 dark:border-amber-700/60 text-amber-700 dark:text-amber-300 text-[11px] py-0.5 px-2 rounded-full font-semibold">
                            {{ $openIssues }}
                        </span>
                        @endif
                    </a>

                    <a href="{{ route('web_scans.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors {{ request()->routeIs('web_scans.*') ? $navActive : $navIdle }}">
                        <i class="fa-solid fa-globe w-4 text-center {{ request()->routeIs('web_scans.*') ? $iconActive : $iconIdle }}"></i>
                        <span>Patroli Web Instansi</span>
                        @if($webUnder50 > 0)
                        <span class="ml-auto bg-rose-50 dark:bg-rose-900/40 border border-rose-200 dark:border-rose-700/60 text-rose-700 dark:text-rose-300 text-[10px] py-0.5 px-2 rounded-full font-semibold">
                            Kritis
                        </span>
                        @endif
                    </a>

                    <a href="{{ route('checklists.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors {{ request()->routeIs('checklists.index', 'checklists.show') ? $navActive : $navIdle }}">
                        <i class="fa-solid fa-list-check w-4 text-center {{ request()->routeIs('checklists.index', 'checklists.show') ? $iconActive : $iconIdle }}"></i>
                        <span>Audit Perangkat Saya</span>
                        <span class="ml-auto bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 text-[11px] py-0.5 px-2 rounded-full font-semibold">
                            {{ $checklistsCount }}
                        </span>
                    </a>

                    <div class="pt-5 px-3 pb-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">
                        Dokumen &amp; Arsip
                    </div>

                    <a href="{{ route('checklists.print') }}" target="_blank" class="flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors {{ $navIdle }}">
                        <i class="fa-solid fa-file-pdf w-4 text-center {{ $iconIdle }}"></i>
                        <span>Cetak Berita Acara Audit</span>
                    </a>

                @elseif($currentRole === 'auditor')
                    {{-- ================= ROLE: PETUGAS PATROLI / AUDITOR ================= --}}
                    <div class="px-3 pb-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">
                        Operasional Patroli
                    </div>

                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors {{ request()->routeIs('dashboard') ? $navActive : $navIdle }}">
                        <i class="fa-solid fa-chart-pie w-4 text-center {{ request()->routeIs('dashboard') ? $iconActive : $iconIdle }}"></i>
                        <span>Dashboard Patroli</span>
                    </a>

                    <a href="{{ route('schedules.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors {{ request()->routeIs('schedules.*') ? $navActive : $navIdle }}">
                        <i class="fa-solid fa-calendar-days w-4 text-center {{ request()->routeIs('schedules.*') ? $iconActive : $iconIdle }}"></i>
                        <span>Jadwal Tugas Patroli</span>
                    </a>

                    <a href="{{ route('checklists.create') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors {{ request()->routeIs('checklists.create') ? $navActive : $navIdle }}">
                        <i class="fa-solid fa-circle-plus w-4 text-center {{ request()->routeIs('checklists.create') ? $iconActive : $iconIdle }}"></i>
                        <span>Input Audit Lapangan</span>
                    </a>

                    <a href="{{ route('web_scans.create') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors {{ request()->routeIs('web_scans.create') ? $navActive : $navIdle }}">
                        <i class="fa-solid fa-magnifying-glass-chart w-4 text-center {{ request()->routeIs('web_scans.create') ? $iconActive : $iconIdle }}"></i>
                        <span>Input Scan Web OPD</span>
                    </a>

                    <a href="{{ route('checklists.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors {{ request()->routeIs('checklists.index', 'checklists.show', 'checklists.edit') ? $navActive : $navIdle }}">
                        <i class="fa-solid fa-list-check w-4 text-center {{ request()->routeIs('checklists.index', 'checklists.show', 'checklists.edit') ? $iconActive : $iconIdle }}"></i>
                        <span>Data Hasil Patroli</span>
                        <span class="ml-auto bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 text-[11px] py-0.5 px-2 rounded-full font-semibold">
                            {{ $checklistsCount }}
                        </span>
                    </a>

                    <a href="{{ route('web_scans.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors {{ request()->routeIs('web_scans.*') && !request()->routeIs('web_scans.create') ? $navActive : $navIdle }}">
                        <i class="fa-solid fa-globe w-4 text-center {{ request()->routeIs('web_scans.*') && !request()->routeIs('web_scans.create') ? $iconActive : $iconIdle }}"></i>
                        <span>Patroli Web OPD</span>
                        @if($webUnder50 > 0)
                        <span class="ml-auto bg-rose-50 dark:bg-rose-900/40 border border-rose-200 dark:border-rose-700/60 text-rose-700 dark:text-rose-300 text-[10px] py-0.5 px-2 rounded-full font-semibold">
                            {{ $webUnder50 }} Kritis
                        </span>
                        @endif
                    </a>

                    <div class="pt-5 px-3 pb-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">
                        Penanganan &amp; OPD
                    </div>

                    <a href="{{ route('issues.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors {{ request()->routeIs('issues.*') ? $navActive : $navIdle }}">
                        <i class="fa-solid fa-triangle-exclamation w-4 text-center {{ request()->routeIs('issues.*') ? $iconActive : $iconIdle }}"></i>
                        <span>Temuan Masalah Patroli</span>
                        <span class="ml-auto bg-amber-50 dark:bg-amber-900/40 border border-amber-200 dark:border-amber-700/60 text-amber-700 dark:text-amber-300 text-[11px] py-0.5 px-2 rounded-full font-semibold">
                            {{ $openIssues }}
                        </span>
                    </a>

                    <a href="{{ route('alerts.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors {{ request()->routeIs('alerts.*') ? $navActive : $navIdle }}">
                        <i class="fa-solid fa-bell w-4 text-center {{ request()->routeIs('alerts.*') ? $iconActive : $iconIdle }}"></i>
                        <span>Peringatan Dini (EWS)</span>
                        @if($alertCount > 0)
                        <span class="ml-auto bg-rose-50 dark:bg-rose-900/40 border border-rose-200 dark:border-rose-700/60 text-rose-700 dark:text-rose-300 text-[11px] py-0.5 px-2 rounded-full font-semibold">
                            {{ $alertCount }}
                        </span>
                        @endif
                    </a>

                    <a href="{{ route('departments.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors {{ request()->routeIs('departments.*') ? $navActive : $navIdle }}">
                        <i class="fa-solid fa-building-columns w-4 text-center {{ request()->routeIs('departments.*') ? $iconActive : $iconIdle }}"></i>
                        <span>Direktori Dinas &amp; OPD</span>
                    </a>

                    <div class="pt-5 px-3 pb-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">
                        Berita Acara
                    </div>

                    <a href="{{ route('checklists.print') }}" target="_blank" class="flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors {{ $navIdle }}">
                        <i class="fa-solid fa-file-pdf w-4 text-center {{ $iconIdle }}"></i>
                        <span>Cetak Berita Acara Patroli</span>
                    </a>

                @elseif($currentRole === 'executive')
                    {{-- ================= ROLE: PIMPINAN (KABID / KADIS) ================= --}}
                    <div class="px-3 pb-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">
                        Monitoring Strategis
                    </div>

                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors {{ request()->routeIs('dashboard') ? $navActive : $navIdle }}">
                        <i class="fa-solid fa-chart-pie w-4 text-center {{ request()->routeIs('dashboard') ? $iconActive : $iconIdle }}"></i>
                        <span>Dashboard Eksekutif</span>
                    </a>

                    <a href="{{ route('risk_map.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors {{ request()->routeIs('risk_map.*') ? $navActive : $navIdle }}">
                        <i class="fa-solid fa-map-location-dot w-4 text-center {{ request()->routeIs('risk_map.*') ? $iconActive : $iconIdle }}"></i>
                        <span>Peta Risiko Visual</span>
                        <span class="ml-auto bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 text-[10px] py-0.5 px-2 rounded font-medium">
                            Heatmap
                        </span>
                    </a>

                    <a href="{{ route('alerts.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors {{ request()->routeIs('alerts.*') ? $navActive : $navIdle }}">
                        <i class="fa-solid fa-bell w-4 text-center {{ request()->routeIs('alerts.*') ? $iconActive : $iconIdle }}"></i>
                        <span>Peringatan Dini (EWS)</span>
                        @if($alertCount > 0)
                        <span class="ml-auto bg-rose-50 dark:bg-rose-900/40 border border-rose-200 dark:border-rose-700/60 text-rose-700 dark:text-rose-300 text-[11px] py-0.5 px-2 rounded-full font-semibold">
                            {{ $alertCount }}
                        </span>
                        @endif
                    </a>

                    <a href="{{ route('web_scans.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors {{ request()->routeIs('web_scans.*') ? $navActive : $navIdle }}">
                        <i class="fa-solid fa-globe w-4 text-center {{ request()->routeIs('web_scans.*') ? $iconActive : $iconIdle }}"></i>
                        <span>Patroli Web OPD</span>
                        @if($webUnder50 > 0)
                        <span class="ml-auto bg-rose-50 dark:bg-rose-900/40 border border-rose-200 dark:border-rose-700/60 text-rose-700 dark:text-rose-300 text-[10px] py-0.5 px-2 rounded-full font-semibold">
                            {{ $webUnder50 }} Kritis
                        </span>
                        @endif
                    </a>

                    <a href="{{ route('issues.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors {{ request()->routeIs('issues.*') ? $navActive : $navIdle }}">
                        <i class="fa-solid fa-triangle-exclamation w-4 text-center {{ request()->routeIs('issues.*') ? $iconActive : $iconIdle }}"></i>
                        <span>Pengawasan Masalah</span>
                        <span class="ml-auto bg-amber-50 dark:bg-amber-900/40 border border-amber-200 dark:border-amber-700/60 text-amber-700 dark:text-amber-300 text-[11px] py-0.5 px-2 rounded-full font-semibold">
                            {{ $openIssues }}
                        </span>
                    </a>

                    <a href="{{ route('checklists.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors {{ request()->routeIs('checklists.index', 'checklists.show') ? $navActive : $navIdle }}">
                        <i class="fa-solid fa-list-check w-4 text-center {{ request()->routeIs('checklists.index', 'checklists.show') ? $iconActive : $iconIdle }}"></i>
                        <span>Rekapitulasi Audit</span>
                        <span class="ml-auto bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 text-[11px] py-0.5 px-2 rounded-full font-semibold">
                            {{ $checklistsCount }}
                        </span>
                    </a>

                    <div class="pt-5 px-3 pb-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">
                        Struktur &amp; Wilayah
                    </div>

                    <a href="{{ route('departments.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors {{ request()->routeIs('departments.*') ? $navActive : $navIdle }}">
                        <i class="fa-solid fa-building-columns w-4 text-center {{ request()->routeIs('departments.*') ? $iconActive : $iconIdle }}"></i>
                        <span>Dinas &amp; OPD Binaan</span>
                    </a>

                    <a href="{{ route('teams.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors {{ request()->routeIs('teams.*') ? $navActive : $navIdle }}">
                        <i class="fa-solid fa-users-gear w-4 text-center {{ request()->routeIs('teams.*') ? $iconActive : $iconIdle }}"></i>
                        <span>Tim TTIS Cyber</span>
                    </a>

                    <div class="pt-5 px-3 pb-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">
                        Pelaporan Eksekutif
                    </div>

                    <a href="{{ route('reports.executive') }}" target="_blank" class="flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors {{ $navIdle }}">
                        <i class="fa-solid fa-file-signature w-4 text-center {{ $iconIdle }}"></i>
                        <span>Laporan Eksekutif Resmi</span>
                        <span class="ml-auto bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 text-[10px] py-0.5 px-1.5 rounded font-medium">
                            Kadis
                        </span>
                    </a>

                    <a href="{{ route('checklists.print') }}" target="_blank" class="flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors {{ $navIdle }}">
                        <i class="fa-solid fa-file-pdf w-4 text-center {{ $iconIdle }}"></i>
                        <span>Cetak / PDF Resmi OPD</span>
                    </a>

                    <a href="{{ route('checklists.export.excel') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors {{ $navIdle }}">
                        <i class="fa-solid fa-file-excel w-4 text-center {{ $iconIdle }}"></i>
                        <span>Ekspor Excel (.xlsx)</span>
                    </a>

                    <a href="{{ route('checklists.export.csv') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors {{ $navIdle }}">
                        <i class="fa-solid fa-file-csv w-4 text-center {{ $iconIdle }}"></i>
                        <span>Ekspor CSV</span>
                    </a>

                @else
                    {{-- ================= ROLE: ADMINISTRATOR (FULL ACCESS) ================= --}}
                    <div class="px-3 pb-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">
                        Monitoring &amp; Analisis
                    </div>

                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors {{ request()->routeIs('dashboard') ? $navActive : $navIdle }}">
                        <i class="fa-solid fa-chart-pie w-4 text-center {{ request()->routeIs('dashboard') ? $iconActive : $iconIdle }}"></i>
                        <span>Dashboard Utama</span>
                    </a>

                    <a href="{{ route('web_scans.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors {{ request()->routeIs('web_scans.*') && !request()->routeIs('web_scans.create') ? $navActive : $navIdle }}">
                        <i class="fa-solid fa-globe w-4 text-center {{ request()->routeIs('web_scans.*') && !request()->routeIs('web_scans.create') ? $iconActive : $iconIdle }}"></i>
                        <span>Patroli Web OPD</span>
                        @if($webUnder50 > 0)
                        <span class="ml-auto bg-rose-50 dark:bg-rose-900/40 border border-rose-200 dark:border-rose-700/60 text-rose-700 dark:text-rose-300 text-[10px] py-0.5 px-2 rounded-full font-semibold">
                            {{ $webUnder50 }} Kritis
                        </span>
                        @endif
                    </a>

                    <a href="{{ route('risk_map.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors {{ request()->routeIs('risk_map.*') ? $navActive : $navIdle }}">
                        <i class="fa-solid fa-map-location-dot w-4 text-center {{ request()->routeIs('risk_map.*') ? $iconActive : $iconIdle }}"></i>
                        <span>Peta Risiko Visual</span>
                        <span class="ml-auto bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 text-[10px] py-0.5 px-2 rounded font-medium">
                            Heatmap
                        </span>
                    </a>

                    <a href="{{ route('alerts.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors {{ request()->routeIs('alerts.*') ? $navActive : $navIdle }}">
                        <i class="fa-solid fa-bell w-4 text-center {{ request()->routeIs('alerts.*') ? $iconActive : $iconIdle }}"></i>
                        <span>Peringatan Dini (EWS)</span>
                        @if($alertCount > 0)
                        <span class="ml-auto bg-rose-50 dark:bg-rose-900/40 border border-rose-200 dark:border-rose-700/60 text-rose-700 dark:text-rose-300 text-[11px] py-0.5 px-2 rounded-full font-semibold">
                            {{ $alertCount }}
                        </span>
                        @endif
                    </a>

                    <a href="{{ route('issues.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors {{ request()->routeIs('issues.*') ? $navActive : $navIdle }}">
                        <i class="fa-solid fa-triangle-exclamation w-4 text-center {{ request()->routeIs('issues.*') ? $iconActive : $iconIdle }}"></i>
                        <span>Manajemen Masalah</span>
                        <span class="ml-auto bg-amber-50 dark:bg-amber-900/40 border border-amber-200 dark:border-amber-700/60 text-amber-700 dark:text-amber-300 text-[11px] py-0.5 px-2 rounded-full font-semibold">
                            {{ $openIssues }}
                        </span>
                    </a>

                    <div class="pt-5 px-3 pb-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">
                        Audit &amp; Data Lapangan
                    </div>

                    <a href="{{ route('checklists.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors {{ request()->routeIs('checklists.index', 'checklists.show', 'checklists.edit') ? $navActive : $navIdle }}">
                        <i class="fa-solid fa-list-check w-4 text-center {{ request()->routeIs('checklists.index', 'checklists.show', 'checklists.edit') ? $iconActive : $iconIdle }}"></i>
                        <span>Data Patroli Cyber</span>
                        <span class="ml-auto bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 text-[11px] py-0.5 px-2 rounded-full font-semibold">
                            {{ $checklistsCount }}
                        </span>
                    </a>

                    <a href="{{ route('checklists.create') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors {{ request()->routeIs('checklists.create') ? $navActive : $navIdle }}">
                        <i class="fa-solid fa-circle-plus w-4 text-center {{ request()->routeIs('checklists.create') ? $iconActive : $iconIdle }}"></i>
                        <span>Input Audit Baru</span>
                    </a>

                    <a href="{{ route('web_scans.create') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors {{ request()->routeIs('web_scans.create') ? $navActive : $navIdle }}">
                        <i class="fa-solid fa-magnifying-glass-chart w-4 text-center {{ request()->routeIs('web_scans.create') ? $iconActive : $iconIdle }}"></i>
                        <span>Input Scan Web Baru</span>
                    </a>

                    <a href="{{ route('departments.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors {{ request()->routeIs('departments.*') ? $navActive : $navIdle }}">
                        <i class="fa-solid fa-building-columns w-4 text-center {{ request()->routeIs('departments.*') ? $iconActive : $iconIdle }}"></i>
                        <span>Dinas &amp; OPD</span>
                    </a>

                    <div class="pt-5 px-3 pb-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">
                        Tim &amp; Operasional
                    </div>

                    <a href="{{ route('teams.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors {{ request()->routeIs('teams.*') ? $navActive : $navIdle }}">
                        <i class="fa-solid fa-users-gear w-4 text-center {{ request()->routeIs('teams.*') ? $iconActive : $iconIdle }}"></i>
                        <span>Tim TTIS Cyber</span>
                    </a>

                    <a href="{{ route('schedules.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors {{ request()->routeIs('schedules.*') ? $navActive : $navIdle }}">
                        <i class="fa-solid fa-calendar-days w-4 text-center {{ request()->routeIs('schedules.*') ? $iconActive : $iconIdle }}"></i>
                        <span>Jadwal Patroli</span>
                    </a>

                    <div class="pt-5 px-3 pb-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">
                        Pelaporan Resmi &amp; Ekspor
                    </div>

                    <a href="{{ route('reports.executive') }}" target="_blank" class="flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors {{ $navIdle }}">
                        <i class="fa-solid fa-file-signature w-4 text-center {{ $iconIdle }}"></i>
                        <span>Laporan Eksekutif Resmi</span>
                        <span class="ml-auto bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 text-[10px] py-0.5 px-1.5 rounded font-medium">
                            Kadis
                        </span>
                    </a>

                    <a href="{{ route('checklists.print') }}" target="_blank" class="flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors {{ $navIdle }}">
                        <i class="fa-solid fa-file-pdf w-4 text-center {{ $iconIdle }}"></i>
                        <span>Cetak / PDF Resmi OPD</span>
                    </a>

                    <a href="{{ route('checklists.export.excel') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors {{ $navIdle }}">
                        <i class="fa-solid fa-file-excel w-4 text-center {{ $iconIdle }}"></i>
                        <span>Ekspor Excel (.xlsx)</span>
                    </a>

                    <a href="{{ route('checklists.export.csv') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors {{ $navIdle }}">
                        <i class="fa-solid fa-file-csv w-4 text-center {{ $iconIdle }}"></i>
                        <span>Ekspor CSV</span>
                    </a>
                @endif
            </div>

            <!-- Sidebar Footer -->
            <div class="p-4 border-t border-slate-200 dark:border-slate-700/80 bg-slate-50/70 dark:bg-slate-900/40 transition-colors">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo-diskominfo-emblem.png') }}" alt="Diskominfo Kab Cirebon" class="w-8 h-8 object-contain flex-shrink-0">
                    <div class="overflow-hidden">
                        <div class="text-xs font-bold text-slate-900 dark:text-white truncate">Diskominfo Kab. Cirebon</div>
                        <div class="text-[11px] text-slate-500 dark:text-slate-400 truncate">Bidang Persandian / TTIS</div>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content Wrapper -->
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
            <!-- Top Navbar -->
            <header class="bg-white dark:bg-slate-800/95 border-b border-slate-200 dark:border-slate-700/80 z-10 transition-colors flex-shrink-0">
                <div class="h-[72px] min-h-[72px] flex items-center justify-between px-4 sm:px-6 gap-3">
                    <!-- Left: Page Title & Breadcrumb -->
                    <div class="flex items-center gap-3 min-w-0 flex-1 overflow-hidden">
                        <!-- Mobile Hamburger -->
                        <button type="button" onclick="document.querySelector('aside').classList.toggle('hidden')" class="md:hidden text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white text-lg p-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors focus:outline-none flex-shrink-0">
                            <i class="fa-solid fa-bars"></i>
                        </button>
                        <div class="w-9 h-9 rounded-lg bg-blue-700 text-white flex items-center justify-center text-sm flex-shrink-0 hidden sm:flex">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <div class="min-w-0 overflow-hidden">
                            <h2 class="text-sm sm:text-base font-bold text-slate-900 dark:text-white tracking-tight truncate">
                                @yield('page_heading', 'Dashboard Patroli Cyber TTIS')
                            </h2>
                            <p class="text-xs text-slate-500 dark:text-slate-400 truncate hidden md:block">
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
                                    'admin' => ['label' => 'Admin Persandian', 'short' => 'Admin', 'icon' => 'fa-user-shield'],
                                    'auditor' => ['label' => 'Petugas Patroli', 'short' => 'Auditor', 'icon' => 'fa-clipboard-check'],
                                    'opd' => ['label' => 'PIC IT Instansi', 'short' => 'IT OPD', 'icon' => 'fa-wrench'],
                                    'executive' => ['label' => 'Pimpinan (Kabid/Kadis)', 'short' => 'Pimpinan', 'icon' => 'fa-chart-line']
                                ];
                                $activeRoleInfo = $roleLabels[$currentRole] ?? $roleLabels['admin'];
                            @endphp
                            <button type="button" onclick="document.getElementById('role-menu').classList.toggle('hidden')" 
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-50 dark:bg-slate-700/70 border border-slate-200 dark:border-slate-600 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors" title="Ganti Simulasi Peran Pengguna">
                                <i class="fa-solid {{ $activeRoleInfo['icon'] }} text-blue-700 dark:text-blue-400"></i>
                                <span class="hidden lg:inline text-slate-400 font-normal">Peran:</span>
                                <span class="hidden sm:inline">{{ $activeRoleInfo['label'] }}</span>
                                <span class="sm:hidden">{{ $activeRoleInfo['short'] }}</span>
                                <i class="fa-solid fa-chevron-down text-[10px] text-slate-400 ml-0.5"></i>
                            </button>

                            <!-- Role Menu Dropdown -->
                            <div id="role-menu" class="hidden absolute right-0 mt-2 w-64 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-lg py-1.5 z-50 transition-colors">
                                <div class="px-3.5 py-2 text-[11px] font-semibold text-slate-400 uppercase tracking-wider border-b border-slate-100 dark:border-slate-700">
                                    Simulasi Peran Pengguna
                                </div>
                                <a href="{{ route('switch.role', 'admin') }}" class="flex items-center gap-3 px-3.5 py-2.5 text-xs hover:bg-slate-50 dark:hover:bg-slate-700/60 transition-colors {{ $currentRole === 'admin' ? 'bg-blue-50/70 dark:bg-blue-900/30 font-semibold text-blue-700 dark:text-blue-300' : 'text-slate-700 dark:text-slate-300' }}">
                                    <i class="fa-solid fa-user-shield text-slate-400 w-4"></i>
                                    <div>
                                        <div class="font-semibold">Administrator Persandian</div>
                                        <div class="text-[11px] text-slate-400">Kelola OPD, masalah, verifikasi TTIS</div>
                                    </div>
                                </a>
                                <a href="{{ route('switch.role', 'auditor') }}" class="flex items-center gap-3 px-3.5 py-2.5 text-xs hover:bg-slate-50 dark:hover:bg-slate-700/60 transition-colors {{ $currentRole === 'auditor' ? 'bg-blue-50/70 dark:bg-blue-900/30 font-semibold text-blue-700 dark:text-blue-300' : 'text-slate-700 dark:text-slate-300' }}">
                                    <i class="fa-solid fa-clipboard-check text-slate-400 w-4"></i>
                                    <div>
                                        <div class="font-semibold">Petugas Patroli TTIS</div>
                                        <div class="text-[11px] text-slate-400">Entri checklist &amp; temuan lapangan</div>
                                    </div>
                                </a>
                                <a href="{{ route('switch.role', 'opd') }}" class="flex items-center gap-3 px-3.5 py-2.5 text-xs hover:bg-slate-50 dark:hover:bg-slate-700/60 transition-colors {{ $currentRole === 'opd' ? 'bg-blue-50/70 dark:bg-blue-900/30 font-semibold text-blue-700 dark:text-blue-300' : 'text-slate-700 dark:text-slate-300' }}">
                                    <i class="fa-solid fa-wrench text-slate-400 w-4"></i>
                                    <div>
                                        <div class="font-semibold">Penanggung Jawab IT OPD</div>
                                        <div class="text-[11px] text-slate-400">Tindak lanjut perbaikan &amp; bukti</div>
                                    </div>
                                </a>
                                <a href="{{ route('switch.role', 'executive') }}" class="flex items-center gap-3 px-3.5 py-2.5 text-xs hover:bg-slate-50 dark:hover:bg-slate-700/60 transition-colors {{ $currentRole === 'executive' ? 'bg-blue-50/70 dark:bg-blue-900/30 font-semibold text-blue-700 dark:text-blue-300' : 'text-slate-700 dark:text-slate-300' }}">
                                    <i class="fa-solid fa-chart-line text-slate-400 w-4"></i>
                                    <div>
                                        <div class="font-semibold">Pimpinan (Kabid / Kadis)</div>
                                        <div class="text-[11px] text-slate-400">Dasbor ringkasan eksekutif (Read-Only)</div>
                                    </div>
                                </a>
                            </div>
                        </div>

                        <!-- Notification Bell for EWS Alerts -->
                        <a href="{{ route('alerts.index') }}" class="relative p-2 rounded-lg bg-slate-50 hover:bg-slate-100 dark:bg-slate-700/70 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 transition-colors border border-slate-200 dark:border-slate-600" title="Pusat Peringatan Dini (EWS)">
                            <i class="fa-solid fa-bell text-xs"></i>
                            @if(isset($alertCount) && $alertCount > 0)
                            <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-rose-600"></span>
                            @endif
                        </a>

                        <!-- Dark / Light Mode Toggle Button -->
                        <button id="theme-toggle" type="button" class="p-2 rounded-lg bg-slate-50 hover:bg-slate-100 dark:bg-slate-700/70 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 transition-colors border border-slate-200 dark:border-slate-600" title="Ganti Mode Terang / Gelap">
                            <i id="theme-toggle-dark-icon" class="fa-solid fa-moon text-xs hidden"></i>
                            <i id="theme-toggle-light-icon" class="fa-solid fa-sun text-xs hidden"></i>
                        </button>

                        <!-- Input Audit Shortcut (only visible on xl+) -->
                        <a href="{{ route('checklists.create') }}" class="hidden xl:inline-flex items-center gap-1.5 bg-blue-700 hover:bg-blue-800 text-white font-semibold text-xs px-3 py-1.5 rounded-lg transition-colors">
                            <i class="fa-solid fa-plus text-xs"></i>
                            <span>Input Audit</span>
                        </a>

                        <!-- Shortcut ke Dashboard Awal (Portal Publik) -->
                        <a href="{{ route('landing') }}" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-xs font-semibold bg-white hover:bg-slate-50 dark:bg-slate-700/70 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-600 transition-colors" title="Buka Dashboard Awal / Portal Publik">
                            <i class="fa-solid fa-globe text-slate-500 dark:text-slate-300"></i>
                            <span class="hidden md:inline">Portal Awal</span>
                        </a>

                        <!-- Auth Status / Login -->
                        @if(Auth::check())
                        <div class="flex items-center gap-2 px-2.5 py-1 rounded-lg bg-slate-50 dark:bg-slate-700/60 border border-slate-200 dark:border-slate-600">
                            <div class="w-6 h-6 rounded-md bg-blue-50 dark:bg-blue-900/50 text-blue-700 dark:text-blue-300 flex items-center justify-center font-semibold text-[11px] flex-shrink-0">
                                <i class="fa-solid fa-user"></i>
                            </div>
                            <div class="hidden 2xl:block text-left">
                                <div class="text-xs font-semibold text-slate-800 dark:text-white leading-tight truncate max-w-[110px]">{{ Auth::user()->name }}</div>
                            </div>
                            <form action="{{ route('logout') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="p-1 rounded text-rose-600 hover:bg-rose-50 dark:text-rose-400 dark:hover:bg-rose-950/50 text-xs transition-colors" title="Keluar / Logout Akun">
                                    <i class="fa-solid fa-right-from-bracket"></i>
                                </button>
                            </form>
                        </div>
                        @else
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-xs font-semibold bg-white hover:bg-slate-50 dark:bg-slate-700/70 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-600 transition-colors" title="Halaman Login Akun">
                            <i class="fa-solid fa-lock text-slate-500 dark:text-slate-300"></i>
                            <span class="hidden sm:inline">Login</span>
                        </a>
                        @endif

                        <!-- Live Clock (visible on 2xl+) -->
                        <div class="hidden 2xl:flex items-center gap-2 px-2.5 py-1.5 rounded-lg bg-slate-50 dark:bg-slate-700/60 border border-slate-200 dark:border-slate-600 text-right">
                            <div class="text-[11px] font-medium text-slate-600 dark:text-slate-300 tabular-nums" id="current-clock">--:--:-- WIB</div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Notification Messages -->
            <div class="px-6 pt-5">
                @if(session('success'))
                    <div class="flex items-center gap-3 p-3.5 mb-4 text-sm text-emerald-800 dark:text-emerald-200 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800/70" role="alert">
                        <i class="fa-solid fa-circle-check text-emerald-600 dark:text-emerald-400 text-base"></i>
                        <div>
                            <span class="font-semibold">Berhasil:</span> {{ session('success') }}
                        </div>
                        <button type="button" onclick="this.parentElement.remove()" class="ml-auto text-emerald-600 dark:text-emerald-400 hover:text-emerald-900 dark:hover:text-emerald-200">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="flex items-center gap-3 p-3.5 mb-4 text-sm text-rose-800 dark:text-rose-200 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800/70" role="alert">
                        <i class="fa-solid fa-triangle-exclamation text-rose-600 dark:text-rose-400 text-base"></i>
                        <div>
                            <span class="font-semibold">Perhatian:</span> {{ session('error') }}
                        </div>
                        <button type="button" onclick="this.parentElement.remove()" class="ml-auto text-rose-600 dark:text-rose-400 hover:text-rose-900 dark:hover:text-rose-200">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="p-4 mb-4 text-sm text-rose-800 dark:text-rose-200 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800/70">
                        <div class="font-semibold mb-1 flex items-center gap-2">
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
            <footer class="bg-white dark:bg-slate-800/95 border-t border-slate-200 dark:border-slate-700/80 px-6 py-4 text-center text-xs text-slate-500 dark:text-slate-400 transition-colors">
                &copy; {{ date('Y') }} <strong>Dinas Komunikasi dan Informatika (Diskominfo) Kabupaten Cirebon</strong> &mdash; Tim Tanggap Insiden Siber (TTIS / CSIRT).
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

        // Close role menu when clicking outside
        document.addEventListener('click', function(e) {
            const container = document.getElementById('role-dropdown-container');
            const menu = document.getElementById('role-menu');
            if (container && menu && !container.contains(e.target)) {
                menu.classList.add('hidden');
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
