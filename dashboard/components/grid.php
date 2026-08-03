    <!-- Main Grid -->
    <div class="dashboard-grid">
        <!-- Temp Card -->
        <div class="glass-panel rounded-2xl p-6 flex flex-col gap-4">
            <h2 class="card-title">
                <i data-lucide="thermometer" class="icon-blue card-title-icon"></i> Temperature
            </h2>
            <div class="grid grid-cols-2 gap-4 h-full">
                <div id="inner-card-rack-temp" class="inner-card rounded-xl p-6 relative">
                    <span id="badge-rack-temp" class="absolute top-2 right-2 hidden px-2 py-1 bg-red-500/20 text-red-500 text-xs font-black rounded border border-red-500/30">CRITICAL</span>
                    <div class="flex justify-between items-center mb-4">
                        <div class="flex items-center gap-2">
                            <i data-lucide="server" class="w-4 h-4 icon-blue"></i>
                            <p class="card-label text-blue">Server Rack</p>
                        </div>
                    </div>
                    <div class="flex items-baseline gap-1">
                        <span id="val-rack-temp" class="card-value">--.-</span>
                        <span class="text-2xl opacity-60">°C</span>
                    </div>
                    <div class="mt-4 w-full bg-zinc-300 dark:bg-zinc-800 rounded-full h-2"><div id="bar-rack-temp" class="h-full rounded-full" style="width:0%"></div></div>
                </div>
                <div id="inner-card-room-temp" class="inner-card rounded-xl p-6 relative">
                    <span id="badge-room-temp" class="absolute top-2 right-2 hidden px-2 py-1 bg-red-500/20 text-red-500 text-xs font-black rounded border border-red-500/30">CRITICAL</span>
                    <div class="flex justify-between items-center mb-4">
                        <div class="flex items-center gap-2">
                            <i data-lucide="home" class="w-4 h-4 icon-emerald"></i>
                            <p class="card-label text-emerald">Server Room</p>
                        </div>
                    </div>
                    <div class="flex items-baseline gap-1">
                        <span id="val-room-temp" class="card-value">--.-</span>
                        <span class="text-2xl opacity-60">°C</span>
                    </div>
                    <div class="mt-4 w-full bg-zinc-300 dark:bg-zinc-800 rounded-full h-2"><div id="bar-room-temp" class="h-full rounded-full" style="width:0%"></div></div>
                </div>
            </div>
        </div>

        <!-- Smoke Card -->
        <div class="glass-panel rounded-2xl p-6 flex flex-col gap-4">
            <h2 class="card-title">
                <i data-lucide="flame" class="icon-orange card-title-icon"></i> Smoke Detection
            </h2>
            <div class="grid grid-cols-2 gap-4 h-full">
                <div id="inner-card-rack-smoke" class="inner-card rounded-xl p-6 relative">
                    <span id="badge-rack-smoke" class="absolute top-2 right-2 hidden px-2 py-1 bg-red-500/20 text-red-500 text-xs font-black rounded border border-red-500/30">CRITICAL</span>
                    <div class="flex justify-between items-center mb-4">
                        <div class="flex items-center gap-2">
                            <i data-lucide="server" class="w-4 h-4 icon-blue"></i>
                            <p class="card-label text-blue">Server Rack</p>
                        </div>
                    </div>
                    <div class="flex items-baseline gap-1">
                        <span id="val-rack-smoke" class="card-value">--</span>
                        <span class="text-2xl opacity-60">PPM</span>
                    </div>
                    <div class="mt-4 w-full bg-zinc-300 dark:bg-zinc-800 rounded-full h-2"><div id="bar-rack-smoke" class="h-full rounded-full transition-colors duration-500" style="width:0%"></div></div>
                </div>
                <div id="inner-card-room-smoke" class="inner-card rounded-xl p-6 relative">
                    <span id="badge-room-smoke" class="absolute top-2 right-2 hidden px-2 py-1 bg-red-500/20 text-red-500 text-xs font-black rounded border border-red-500/30">CRITICAL</span>
                    <div class="flex justify-between items-center mb-4">
                        <div class="flex items-center gap-2">
                            <i data-lucide="home" class="w-4 h-4 icon-emerald"></i>
                            <p class="card-label text-emerald">Server Room</p>
                        </div>
                    </div>
                    <div class="flex items-baseline gap-1">
                        <span id="val-room-smoke" class="card-value">--</span>
                        <span class="text-2xl opacity-60">PPM</span>
                    </div>
                    <div class="mt-4 w-full bg-zinc-300 dark:bg-zinc-800 rounded-full h-2"><div id="bar-room-smoke" class="h-full rounded-full transition-colors duration-500" style="width:0%"></div></div>
                </div>
            </div>
        </div>

        <!-- Humidity Card -->
        <div class="glass-panel rounded-2xl p-6 flex flex-col gap-4">
            <h2 class="card-title">
                <i data-lucide="droplets" class="icon-teal card-title-icon"></i> Humidity
            </h2>
            <div class="grid grid-cols-2 gap-4 h-full">
                <div id="inner-card-rack-humi" class="inner-card rounded-xl p-6">
                    <span id="badge-rack-humi" class="absolute top-2 right-2 hidden px-2 py-1 bg-red-500/20 text-red-500 text-xs font-black rounded border border-red-500/30">CRITICAL</span>
                    <div class="flex justify-between items-center mb-4">
                        <div class="flex items-center gap-2">
                            <i data-lucide="server" class="w-4 h-4 icon-blue"></i>
                            <p class="card-label text-blue">Server Rack</p>
                        </div>
                    </div>
                    <div class="flex items-baseline gap-1">
                        <span id="val-rack-humi" class="card-value">--</span>
                        <span class="text-2xl opacity-60">%</span>
                    </div>
                    <div class="mt-4 w-full bg-zinc-300 dark:bg-zinc-800 rounded-full h-2"><div id="bar-rack-humi" class="h-full rounded-full transition-colors duration-500" style="width:0%"></div></div>
                </div>
                <div id="inner-card-room-humi" class="inner-card rounded-xl p-6">
                    <span id="badge-room-humi" class="absolute top-2 right-2 hidden px-2 py-1 bg-red-500/20 text-red-500 text-xs font-black rounded border border-red-500/30">CRITICAL</span>
                    <div class="flex justify-between items-center mb-4">
                        <div class="flex items-center gap-2">
                            <i data-lucide="home" class="w-4 h-4 icon-emerald"></i>
                            <p class="card-label text-emerald">Server Room</p>
                        </div>
                    </div>
                    <div class="flex items-baseline gap-1">
                        <span id="val-room-humi" class="card-value">--</span>
                        <span class="text-2xl opacity-60">%</span>
                    </div>
                    <div class="mt-4 w-full bg-zinc-300 dark:bg-zinc-800 rounded-full h-2"><div id="bar-room-humi" class="h-full rounded-full transition-colors duration-500" style="width:0%"></div></div>
                </div>
            </div>
        </div>

        <!-- AC Load Card -->
        <div class="glass-panel rounded-2xl p-6 flex flex-col gap-4">
            <h2 class="card-title">
                <i data-lucide="zap" class="icon-yellow card-title-icon"></i> AC Load Current
            </h2>
            <div class="grid grid-cols-2 gap-4 h-full">
                <div class="inner-card rounded-xl p-6 flex flex-col">
                    <div class="flex justify-between items-center mb-4">
                        <div class="flex items-center gap-2">
                            <i data-lucide="server" class="w-4 h-4 icon-yellow"></i>
                            <p class="card-label text-yellow">Server Rack Power</p>
                        </div>
                    </div>
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-sm uppercase opacity-70">Est. Watt</span>
                        <span id="val-watt-rack" class="text-4xl font-mono font-bold text-yellow-500">-- W</span>
                    </div>
                    <div class="mt-auto pt-4 border-t border-white/10 flex justify-between items-center">
                        <span id="val-curr-rack" class="card-value">--.-</span>
                        <span class="text-3xl opacity-60">A</span>
                    </div>
                </div>
                <div class="inner-card rounded-xl p-6 flex flex-col">
                    <div class="flex justify-between items-center mb-4">
                        <div class="flex items-center gap-2">
                            <i data-lucide="home" class="w-4 h-4 icon-purple"></i>
                            <p class="card-label text-purple">Server Tower Power</p>
                        </div>
                    </div>
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-sm uppercase opacity-70">Est. Watt</span>
                        <span id="val-watt-pc" class="text-4xl font-mono font-bold text-purple-500">-- W</span>
                    </div>
                    <div class="mt-auto pt-4 border-t border-white/10 flex justify-between items-center">
                        <span id="val-curr-pc" class="card-value">--.-</span>
                        <span class="text-3xl opacity-60">A</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Power & Chart -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 flex-1">
        <div class="lg:col-span-2 glass-panel rounded-2xl p-6 flex flex-col min-h-[350px]">
            <div class="flex justify-between items-center mb-6">
                <h2 class="card-title">
                    <i data-lucide="trending-up" class="icon-blue card-title-icon"></i> Live Trend (24H)
                </h2>
            </div>
            <div class="flex-1 w-full"><canvas id="liveChart"></canvas></div>
        </div>
        
        <div class="flex flex-col gap-3">
            <div class="glass-panel rounded-2xl p-6 flex flex-col gap-3 h-[340px]">
                <h2 class="card-title">
                    <i data-lucide="alert-triangle" class="icon-amber card-title-icon"></i> Alert Logs
                </h2>
                <div id="log-container" class="flex-1 overflow-y-auto custom-scrollbar flex flex-col gap-1 pr-1">
                    <p id="empty-log-msg" class="text-base italic text-center mt-10 opacity-40">Sistem Normal - Tidak ada alert terdeteksi</p>
                </div>
            </div>

            <div class="glass-panel rounded-2xl p-4 grid grid-cols-3 gap-2">
                <button id="logs-toggle" class="sensor-button">
                    <i data-lucide="file-text" class="icon-blue"></i><span>Logs</span>
                </button>
                <button id="sensor-status-toggle" class="sensor-button">
                    <i data-lucide="activity" class="icon-emerald"></i><span>Sensor Status</span>
                </button>
                <button id="qr-toggle" class="sensor-button">
                    <i data-lucide="qr-code" class="icon-purple"></i><span>Door Access</span>
                </button>
                <button id="theme-toggle" class="sensor-button">
                    <i data-lucide="moon" class="icon-teal"></i><span>Theme</span>
                </button>
                <button id="mute-toggle" class="sensor-button">
                    <i id="mute-icon" data-lucide="bell" class="icon-orange"></i><span>Mute</span>
                </button>
                <button id="settings-toggle" class="sensor-button">
                    <i data-lucide="settings" class="icon-yellow"></i><span>Settings</span>
                </button>
            </div>
        </div>
    </div>