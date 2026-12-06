<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Portal Informasi Patroli Cyber TTIS Diskominfo Kab. Cirebon</title>
    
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
                            dark: '#070b14',
                            card: '#0c1220',
                            cardHover: '#131b2e',
                            border: '#1e293b',
                            cyan: '#06b6d4',
                            blue: '#3b82f6',
                            emerald: '#10b981'
                        }
                    },
                    animation: {
                        'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'scanline': 'scanline 8s linear infinite',
                        'float': 'float 6s ease-in-out infinite',
                        'glow': 'glow 3s ease-in-out infinite alternate',
                    },
                    keyframes: {
                        scanline: {
                            '0%': { transform: 'translateY(-100%)' },
                            '100%': { transform: 'translateY(1000%)' }
                        },
                        float: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-8px)' }
                        },
                        glow: {
                            '0%': { boxShadow: '0 0 15px rgba(6, 182, 212, 0.2)' },
                            '100%': { boxShadow: '0 0 35px rgba(6, 182, 212, 0.5)' }
                        }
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
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-mono-it { font-family: 'JetBrains Mono', monospace; }
        
        .cyber-grid {
            background-size: 32px 32px;
            background-image: linear-gradient(to right, rgba(6, 182, 212, 0.04) 1px, transparent 1px),
                              linear-gradient(to bottom, rgba(6, 182, 212, 0.04) 1px, transparent 1px);
        }

        /* Glassmorphism Card Glow */
        .cyber-card-glow {
            box-shadow: 0 0 50px -10px rgba(6, 182, 212, 0.15), 0 25px 50px -12px rgba(0, 0, 0, 0.7);
        }

        /* Scanline Overlay Effect */
        .scanline-effect::after {
            content: " ";
            display: block;
            position: absolute;
            top: 0; left: 0; bottom: 0; right: 0;
            background: linear-gradient(rgba(18, 16, 16, 0) 50%, rgba(0, 0, 0, 0.25) 50%), linear-gradient(90deg, rgba(255, 0, 0, 0.02), rgba(0, 255, 0, 0.01), rgba(0, 0, 255, 0.02));
            z-index: 20;
            background-size: 100% 3px, 6px 100%;
            pointer-events: none;
            opacity: 0.6;
        }
    </style>
</head>
<body class="bg-[#070b14] text-slate-100 min-h-screen flex items-center justify-center p-4 cyber-grid relative overflow-x-hidden">

    <!-- Interactive Canvas Particle Animation -->
    <canvas id="cyberCanvas" class="fixed inset-0 pointer-events-none z-0 opacity-40"></canvas>

    <!-- Background Ambient Glows -->
    <div class="fixed top-1/4 left-1/4 w-[500px] h-[500px] bg-blue-600/10 rounded-full blur-[120px] pointer-events-none animate-pulse-slow"></div>
    <div class="fixed bottom-1/4 right-1/4 w-[500px] h-[500px] bg-cyan-500/10 rounded-full blur-[120px] pointer-events-none animate-pulse-slow"></div>

    <!-- MAIN CONTAINER -->
    <div class="w-full max-w-4xl relative z-10 my-6">

        <!-- Top Navigation Bar -->
        <div class="flex items-center justify-between mb-4 px-2">
            <a href="{{ route('landing') }}" 
               class="group inline-flex items-center gap-2 text-xs font-bold font-mono-it text-cyan-400 hover:text-cyan-300 transition-all bg-[#0c1220]/80 backdrop-blur-md px-3.5 py-2 rounded-xl border border-slate-800 hover:border-cyan-500/50 shadow-md">
                <i class="fa-solid fa-arrow-left text-[11px] group-hover:-translate-x-1 transition-transform"></i>
                <span>Kembali ke Dashboard Awal</span>
            </a>

            <!-- Real-time SOC Clock -->
            <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-xl bg-[#0c1220]/80 border border-slate-800 text-[11px] font-mono-it text-slate-400">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <span>SOC KAB. CIREBON: </span>
                <span id="liveTime" class="text-cyan-400 font-bold">--:--:-- WIB</span>
            </div>
        </div>

        <!-- Main Card with Glowing Border -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-0 bg-[#0c1220]/95 backdrop-blur-2xl border border-slate-800 rounded-3xl overflow-hidden cyber-card-glow relative">
            
            <!-- Laser Scan Line Animation -->
            <div class="absolute inset-x-0 h-[2px] bg-gradient-to-r from-transparent via-cyan-400 to-transparent opacity-30 animate-scanline pointer-events-none"></div>

            <!-- Left Column: Official Branding & Security Protocols -->
            <div class="lg:col-span-5 p-6 sm:p-8 flex flex-col justify-between border-b lg:border-b-0 lg:border-r border-slate-800/80 bg-gradient-to-b from-[#0e1628]/80 to-[#0c1220]/90 space-y-6">
                <div>
                    <!-- Brand Identity -->
                    <div class="flex items-center gap-3.5 mb-6">
                        <div class="relative">
                            <img src="{{ asset('images/logo-diskominfo-emblem.png') }}" alt="Logo Diskominfo" class="w-12 h-12 object-contain drop-shadow-md">
                            <span class="absolute -bottom-1 -right-1 w-3 h-3 bg-emerald-400 border-2 border-[#0c1220] rounded-full animate-ping"></span>
                            <span class="absolute -bottom-1 -right-1 w-3 h-3 bg-emerald-400 border-2 border-[#0c1220] rounded-full"></span>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h1 class="text-sm font-black text-white uppercase tracking-wider">DISKOMINFO</h1>
                                <span class="px-1.5 py-0.5 rounded text-[9px] font-mono-it font-extrabold bg-cyan-950 text-cyan-400 border border-cyan-800/60">TTIS</span>
                            </div>
                            <p class="text-[11px] text-slate-400 font-bold uppercase tracking-wide">KABUPATEN CIREBON</p>
                            <p class="text-[10px] text-cyan-400 font-mono-it font-bold">CYBER SECURITY PORTAL</p>
                        </div>
                    </div>

                    <!-- Security Notice Badge -->
                    <div class="space-y-4">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-[10px] font-mono-it font-bold bg-rose-950/70 text-rose-400 border border-rose-900/60">
                            <i class="fa-solid fa-lock text-[10px]"></i>
                            <span>KLASIFIKASI: DATA TERTUTUP</span>
                        </div>

                        <h2 class="text-lg font-black text-white leading-snug tracking-tight">
                            Sistem Monitoring Kerentanan & Patroli Cyber
                        </h2>

                        <!-- Legal Rationale Card -->
                        <div class="p-4 rounded-2xl bg-slate-900/80 border border-slate-800/90 text-xs text-slate-300 space-y-2.5 leading-relaxed">
                            <p class="flex items-start gap-2">
                                <i class="fa-solid fa-shield-halved text-cyan-400 mt-1 shrink-0"></i>
                                <span>
                                    <strong class="text-white">Dasar Kebijakan Keamanan:</strong> Berdasarkan <em>UU No. 14/2008 (Pasal 17)</em> dan pedoman BSSN, hasil pengujian kerentanan web dinas (*OWASP ZAP*) dan port scanning (*Nmap*) tidak dipublikasikan secara terbuka.
                                </span>
                            </p>
                            <p class="text-[11px] text-slate-400 pl-5">
                                Akses sistem terenkripsi dengan protokol otentikasi ketat guna menjaga integritas infrastruktur digital pemerintah daerah.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Security Footer Status -->
                <div class="pt-4 border-t border-slate-800/80 text-[11px] text-slate-400 font-mono-it flex items-center justify-between">
                    <span class="flex items-center gap-1.5">
                        <i class="fa-solid fa-circle-check text-emerald-400"></i>
                        <span>Enkripsi TLS 1.3 Aktif</span>
                    </span>
                    <span class="text-slate-400">SOC 2026</span>
                </div>
            </div>

            <!-- Right Column: Login Form & Role Presets -->
            <div class="lg:col-span-7 p-6 sm:p-8 flex flex-col justify-center space-y-6">
                
                <div>
                    <div class="flex items-center justify-between">
                        <h3 class="text-xl font-black text-white tracking-tight">Masuk ke Sistem</h3>
                        <span class="text-[10px] font-mono-it font-bold text-slate-400 uppercase bg-slate-900 px-2.5 py-1 rounded-lg border border-slate-800">
                            AUTH V2.4
                        </span>
                    </div>
                    <p class="text-xs text-slate-400 mt-1">Gunakan akun kedinasan sesuai peran operasional yang diotorisasi.</p>
                </div>

                <!-- Alert Messages -->
                @if(session('error'))
                <div class="p-3.5 rounded-xl bg-rose-950/60 border border-rose-900 text-xs text-rose-300 flex items-center gap-2.5 animate-pulse">
                    <i class="fa-solid fa-circle-exclamation text-base"></i>
                    <span>{{ session('error') }}</span>
                </div>
                @endif

                @if(session('success'))
                <div class="p-3.5 rounded-xl bg-emerald-950/60 border border-emerald-900 text-xs text-emerald-300 flex items-center gap-2.5">
                    <i class="fa-solid fa-circle-check text-base"></i>
                    <span>{{ session('success') }}</span>
                </div>
                @endif

                @if($errors->any())
                <div class="p-3.5 rounded-xl bg-rose-950/60 border border-rose-900 text-xs text-rose-300">
                    {{ $errors->first() }}
                </div>
                @endif

                <!-- Standard Credentials Form -->
                <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1.5">Alamat Email Dinas</label>
                        <div class="relative group">
                            <i class="fa-solid fa-envelope absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-cyan-400 text-xs transition-colors"></i>
                            <input type="email" id="emailInput" name="email" value="{{ old('email', 'admin@diskominfo.go.id') }}" required 
                                   class="w-full pl-9 pr-3 py-2.5 text-xs rounded-xl bg-slate-900/90 border border-slate-700 text-white focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 font-mono-it transition-all">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1.5">Kata Sandi</label>
                        <div class="relative group">
                            <i class="fa-solid fa-key absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-cyan-400 text-xs transition-colors"></i>
                            <input type="password" id="passwordInput" name="password" value="password" required 
                                   class="w-full pl-9 pr-10 py-2.5 text-xs rounded-xl bg-slate-900/90 border border-slate-700 text-white focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 font-mono-it transition-all">
                            <button type="button" onclick="togglePasswordVisibility()" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-200 text-xs focus:outline-none">
                                <i id="eyeIcon" class="fa-solid fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between text-xs pt-1">
                        <label class="flex items-center gap-2 text-slate-400 cursor-pointer hover:text-slate-300">
                            <input type="checkbox" name="remember" class="rounded bg-slate-900 border-slate-700 text-cyan-600 focus:ring-cyan-500">
                            <span>Ingat sesi perangkat</span>
                        </label>
                        <span class="text-[11px] text-slate-400 font-mono-it">Default: <code class="text-cyan-400">password</code></span>
                    </div>

                    <button type="submit" 
                            class="w-full py-3 rounded-xl text-xs font-bold font-mono-it uppercase tracking-wider bg-gradient-to-r from-blue-600 to-cyan-500 hover:from-blue-500 hover:to-cyan-400 text-white shadow-lg shadow-cyan-500/25 transition-all flex items-center justify-center gap-2 hover:scale-[1.01] active:scale-[0.99]">
                        <i class="fa-solid fa-right-to-bracket text-xs"></i>
                        <span>Otorisasi & Masuk Sistem</span>
                    </button>
                </form>

                <!-- Quick Role Switcher Simulation (Demo & Testing) -->
                <div class="pt-4 border-t border-slate-800/80">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-[11px] font-bold font-mono-it text-slate-400 uppercase tracking-wider flex items-center gap-1.5">
                            <i class="fa-solid fa-users-gear text-cyan-400"></i>
                            <span>Simulasi Cepat Hak Akses Peran:</span>
                        </span>
                        <span class="text-[10px] text-slate-400">1-Click Login</span>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-2 text-xs">
                        <a href="{{ route('login.quick', 'admin') }}" 
                           class="p-2.5 rounded-xl bg-slate-900/90 border border-slate-800 hover:border-blue-500/60 hover:bg-slate-800/80 text-left transition-all group flex flex-col justify-between">
                            <div class="flex items-center justify-between mb-1">
                                <span class="font-bold text-white group-hover:text-blue-400 transition-colors flex items-center gap-1.5">
                                    <i class="fa-solid fa-shield-cat text-blue-400 text-xs"></i>
                                    <span>Administrator</span>
                                </span>
                                <span class="text-[9px] font-mono-it px-1.5 py-0.2 rounded bg-blue-950 text-blue-400">FULL</span>
                            </div>
                            <span class="text-[10px] text-slate-400">Persandian & Master</span>
                        </a>

                        <a href="{{ route('login.quick', 'auditor') }}" 
                           class="p-2.5 rounded-xl bg-slate-900/90 border border-slate-800 hover:border-cyan-500/60 hover:bg-slate-800/80 text-left transition-all group flex flex-col justify-between">
                            <div class="flex items-center justify-between mb-1">
                                <span class="font-bold text-white group-hover:text-cyan-400 transition-colors flex items-center gap-1.5">
                                    <i class="fa-solid fa-user-ninja text-cyan-400 text-xs"></i>
                                    <span>Petugas Patroli</span>
                                </span>
                                <span class="text-[9px] font-mono-it px-1.5 py-0.2 rounded bg-cyan-950 text-cyan-400">AUDIT</span>
                            </div>
                            <span class="text-[10px] text-slate-400">Checklist & Scan VA</span>
                        </a>

                        <a href="{{ route('login.quick', 'opd') }}" 
                           class="p-2.5 rounded-xl bg-slate-900/90 border border-slate-800 hover:border-amber-500/60 hover:bg-slate-800/80 text-left transition-all group flex flex-col justify-between">
                            <div class="flex items-center justify-between mb-1">
                                <span class="font-bold text-white group-hover:text-amber-400 transition-colors flex items-center gap-1.5">
                                    <i class="fa-solid fa-building-user text-amber-400 text-xs"></i>
                                    <span>Kontak IT OPD</span>
                                </span>
                                <span class="text-[9px] font-mono-it px-1.5 py-0.2 rounded bg-amber-950 text-amber-400">OPD</span>
                            </div>
                            <span class="text-[10px] text-slate-400">Pantau & Remediasi</span>
                        </a>

                        <a href="{{ route('login.quick', 'executive') }}" 
                           class="p-2.5 rounded-xl bg-slate-900/90 border border-slate-800 hover:border-indigo-500/60 hover:bg-slate-800/80 text-left transition-all group flex flex-col justify-between">
                            <div class="flex items-center justify-between mb-1">
                                <span class="font-bold text-white group-hover:text-indigo-400 transition-colors flex items-center gap-1.5">
                                    <i class="fa-solid fa-crown text-indigo-400 text-xs"></i>
                                    <span>Pimpinan / Kadis</span>
                                </span>
                                <span class="text-[9px] font-mono-it px-1.5 py-0.2 rounded bg-indigo-950 text-indigo-400">CHIEF</span>
                            </div>
                            <span class="text-[10px] text-slate-400">Heatmap & Laporan</span>
                        </a>
                    </div>
                </div>

            </div>
        </div>

        <!-- Footer Copyright -->
        <div class="text-center mt-6 text-xs text-slate-400 font-mono-it">
            &copy; 2026 Tim Tanggap Insiden Cyber (TTIS) &bull; Dinas Komunikasi dan Informatika Kabupaten Cirebon
        </div>

    </div>

    <!-- Scripts: Live Clock, Password Toggle, and HTML5 Canvas Particle Animation -->
    <script>
        // 1. Live WIB Clock
        function updateLiveTime() {
            const now = new Date();
            const timeStr = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false }) + ' WIB';
            const el = document.getElementById('liveTime');
            if (el) el.textContent = timeStr;
        }
        setInterval(updateLiveTime, 1000);
        updateLiveTime();

        // 2. Toggle Password Visibility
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

        // 3. HTML5 Canvas Interactive Cyber Constellation Animation
        const canvas = document.getElementById('cyberCanvas');
        const ctx = canvas.getContext('2d');
        let width = canvas.width = window.innerWidth;
        let height = canvas.height = window.innerHeight;

        window.addEventListener('resize', () => {
            width = canvas.width = window.innerWidth;
            height = canvas.height = window.innerHeight;
            initParticles();
        });

        let particles = [];
        const particleCount = Math.min(Math.floor((width * height) / 16000), 75);

        class Particle {
            constructor() {
                this.x = Math.random() * width;
                this.y = Math.random() * height;
                this.vx = (Math.random() - 0.5) * 0.7;
                this.vy = (Math.random() - 0.5) * 0.7;
                this.radius = Math.random() * 1.8 + 0.8;
            }

            update() {
                this.x += this.vx;
                this.y += this.vy;

                if (this.x < 0 || this.x > width) this.vx = -this.vx;
                if (this.y < 0 || this.y > height) this.vy = -this.vy;
            }

            draw() {
                ctx.beginPath();
                ctx.arc(this.x, this.y, this.radius, 0, Math.PI * 2);
                ctx.fillStyle = 'rgba(6, 182, 212, 0.7)';
                ctx.fill();
            }
        }

        function initParticles() {
            particles = [];
            for (let i = 0; i < particleCount; i++) {
                particles.push(new Particle());
            }
        }

        function connectParticles() {
            for (let i = 0; i < particles.length; i++) {
                for (let j = i + 1; j < particles.length; j++) {
                    const dx = particles[i].x - particles[j].x;
                    const dy = particles[i].y - particles[j].y;
                    const dist = Math.sqrt(dx * dx + dy * dy);

                    if (dist < 110) {
                        ctx.beginPath();
                        ctx.moveTo(particles[i].x, particles[i].y);
                        ctx.lineTo(particles[j].x, particles[j].y);
                        ctx.strokeStyle = `rgba(6, 182, 212, ${0.25 * (1 - dist / 110)})`;
                        ctx.lineWidth = 0.6;
                        ctx.stroke();
                    }
                }
            }
        }

        function animate() {
            ctx.clearRect(0, 0, width, height);
            for (let p of particles) {
                p.update();
                p.draw();
            }
            connectParticles();
            requestAnimationFrame(animate);
        }

        initParticles();
        animate();
    </script>

</body>
</html>