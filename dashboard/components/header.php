<!-- Header -->
<header class="glass-panel mt-4 rounded-3xl p-8 flex flex-col lg:flex-row justify-between items-center gap-6 relative overflow-hidden border transition-all duration-300">
    <div class="absolute top-0 left-0 w-full h-1 header-gradient"></div>
    
    <div class="flex items-center gap-5">
        <div>
            <h1 class="font-extrabold tracking-tight header-title">MTI Server Monitoring Dashboard</h1>
            <p class="font-medium mt-[-1rem] header-subtitle-first">Manajemen Teknologi Informasi - Rumah Sakit Sari Mulia Banjarmasin</p>
            <p class="font-medium mt-0 header-subtitle-sans">by Muhammad Nursandi Universitas Sari Mulia</p>
        </div>
    </div>
    
    <div class="flex items-center gap-6 p-2 px-4 rounded-2xl border glass-panel">
        <div id="clock" class="font-bold tracking-tight header-clock-date">00:00:00</div>
        <div class="w-px h-12 bg-current opacity-20"></div>
        <div id="date" class="font-semibold opacity-70 header-clock-date">---</div>
        <div class="w-px h-12 bg-current opacity-20"></div>
        <!-- Door Status Indicator -->
        <div class="flex items-center gap-6">
            <span class="text-zinc-500 font-black uppercase text-2xl tracking-widest">Door :</span>
            <div class="flex items-center gap-4">
                <div id="door-status-container">
                    <i data-lucide="lock" class="w-12 h-12 text-red-500"></i>
                </div>
                <div class="flex flex-col">
                    <span id="door-status-text" class="mti-door-status text-red-500 font-black text-2xl">LOCKED</span>
                    <span id="door-timer-display" class="text-xs font-bold text-zinc-400 uppercase tracking-wider hidden">Release: <span id="door-timer-countdown" class="font-mono text-emerald-500 font-black text-sm">--:--</span></span>
                </div>
            </div>
        </div>
    </div>
</header>