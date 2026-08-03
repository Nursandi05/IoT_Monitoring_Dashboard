<div id="modal-sensor-status" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center hidden p-4">
    <!-- Main Modal Container -->
    <div class="glass-panel w-[90%] lg:w-[75%] rounded-[3rem] flex flex-col border max-h-[90vh] shadow-[0_0_80px_rgba(16,185,129,0.15)] relative bg-white dark:bg-zinc-950 border-zinc-200 dark:border-white/10 overflow-hidden text-zinc-900 dark:text-white">
        
        <!-- FIXED HEADER SECTION -->
        <div class="p-8 lg:p-12 pb-8 border-b border-zinc-200 dark:border-white/5 flex justify-between items-start relative bg-zinc-50/50 dark:bg-white/[0.02]">
            <div>
                <h2 class="text-5xl font-black tracking-tighter flex items-center gap-6 uppercase">
                    <i data-lucide="activity" class="w-16 h-16 text-emerald-500"></i>
                    <span>Hardware Health</span>
                </h2>
                <p class="text-[10px] font-bold uppercase tracking-[0.5em] mt-3 ml-2 opacity-50">Real-time Physical Connection Audit</p>
            </div>
            
            <button onclick="document.getElementById('modal-sensor-status').classList.add('hidden')" class="p-4 hover:bg-black/5 dark:hover:bg-white/10 rounded-2xl transition-all group">
                <i data-lucide="x" class="w-10 h-10 text-zinc-400 dark:text-white dark:opacity-40"></i>
            </button>
        </div>
        
        <!-- SCROLLABLE CONTENT SECTION -->
        <div class="flex-1 overflow-y-auto custom-scrollbar p-8 lg:p-12 pt-10 space-y-12 bg-white dark:bg-zinc-950">
            
            <!-- Diagnosis Protocol Info Card (MOVED UP) -->
            <div class="p-8 bg-blue-600/5 dark:bg-blue-500/[0.05] rounded-[2.5rem] border border-blue-600/10 dark:border-blue-500/20 flex gap-6 items-center shadow-inner">
                <div class="w-16 h-16 rounded-2xl bg-blue-500/10 flex items-center justify-center shrink-0">
                    <i data-lucide="info" class="w-8 h-8 text-blue-500"></i>
                </div>
                <div class="space-y-1">
                    <h5 class="font-black uppercase text-sm tracking-widest text-blue-700 dark:text-blue-400">Diagnosis Protocol</h5>
                    <p class="text-sm opacity-50 leading-relaxed italic font-medium">Status ini mencerminkan integritas fisik kabel dan modul sensor pada setiap ESP32. Jika status <strong class="text-red-500 opacity-100">OFFLINE</strong> terdeteksi selama lebih dari 5 menit, sistem akan mencatat log anomali hardware secara otomatis.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Rack Server Card -->
                <div class="inner-card p-10 rounded-[2.5rem] bg-zinc-50 dark:bg-zinc-900/50 border border-zinc-200 dark:border-white/5 space-y-8 shadow-sm">
                    <div class="flex items-center gap-5 border-b border-zinc-200 dark:border-white/10 pb-6">
                        <div class="w-14 h-14 rounded-2xl bg-amber-500/10 flex items-center justify-center">
                            <i data-lucide="server" class="w-8 h-8 text-amber-500"></i>
                        </div>
                        <h4 class="text-2xl font-black uppercase tracking-tight">Rack Node</h4>
                    </div>
                    
                    <div class="space-y-6">
                        <div class="flex justify-between items-center group">
                            <span class="text-sm font-bold opacity-40 uppercase tracking-widest">DHT22 Sensor</span>
                            <span id="status-dht-rack" class="font-black text-lg tracking-tighter">--</span>
                        </div>
                        <div class="flex justify-between items-center group">
                            <span class="text-sm font-bold opacity-40 uppercase tracking-widest">MQ2 Smoke</span>
                            <span id="status-mq2-rack" class="font-black text-lg tracking-tighter">--</span>
                        </div>
                        <div class="flex justify-between items-center group">
                            <span class="text-sm font-bold opacity-40 uppercase tracking-widest">SCT1 Power</span>
                            <span id="status-sct1" class="font-black text-lg tracking-tighter">--</span>
                        </div>
                    </div>
                </div>

                <!-- Room Server Card -->
                <div class="inner-card p-10 rounded-[2.5rem] bg-zinc-50 dark:bg-zinc-900/50 border border-zinc-200 dark:border-white/5 space-y-8 shadow-sm">
                    <div class="flex items-center gap-5 border-b border-zinc-200 dark:border-white/10 pb-6">
                        <div class="w-14 h-14 rounded-2xl bg-emerald-500/10 flex items-center justify-center">
                            <i data-lucide="home" class="w-8 h-8 text-emerald-500"></i>
                        </div>
                        <h4 class="text-2xl font-black uppercase tracking-tight">Room Node</h4>
                    </div>
                    
                    <div class="space-y-6">
                        <div class="flex justify-between items-center group">
                            <span class="text-sm font-bold opacity-40 uppercase tracking-widest">DHT22 Sensor</span>
                            <span id="status-dht-room" class="font-black text-lg tracking-tighter">--</span>
                        </div>
                        <div class="flex justify-between items-center group">
                            <span class="text-sm font-bold opacity-40 uppercase tracking-widest">MQ2 Smoke</span>
                            <span id="status-mq2-room" class="font-black text-lg tracking-tighter">--</span>
                        </div>
                        <div class="flex justify-between items-center group">
                            <span class="text-sm font-bold opacity-40 uppercase tracking-widest">SCT2 Power</span>
                            <span id="status-sct1-room" class="font-black text-lg tracking-tighter">--</span>
                        </div>
                    </div>
                </div>

                <!-- Door Access Card -->
                <div class="inner-card p-10 rounded-[2.5rem] bg-zinc-50 dark:bg-zinc-900/50 border border-zinc-200 dark:border-white/5 space-y-8 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-5 border-b border-zinc-200 dark:border-white/10 pb-6">
                            <div class="w-14 h-14 rounded-2xl bg-purple-500/10 flex items-center justify-center">
                                <i data-lucide="shield-check" class="w-8 h-8 text-purple-500"></i>
                            </div>
                            <h4 class="text-2xl font-black uppercase tracking-tight">Door Node</h4>
                        </div>
                        
                        <div class="mt-4 flex justify-between items-center">
                            <span class="text-sm font-bold opacity-40 uppercase tracking-widest">Master Link</span>
                            <span id="status-door" class="font-black text-lg tracking-tighter">--</span>
                        </div>
                        <div class="mt-4 flex justify-between items-center">
                            <span class="text-sm font-bold opacity-40 uppercase tracking-widest">PIR Motion Sensor</span>
                            <span id="status-pir" class="font-black text-lg tracking-tighter">--</span>
                        </div>
                    </div>

                    <div class="p-6 bg-emerald-500/5 rounded-2xl border border-emerald-500/10">
                        <div class="flex items-center gap-3 opacity-60">
                            <i data-lucide="clock" class="w-4 h-4"></i>
                            <span class="text-[10px] font-black uppercase tracking-widest">Last Pulse: <span id="last-health-check">--:--:--</span></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
window.addEventListener('DOMContentLoaded', () => {
    // Health Monitoring Logic
    window.updateSensorStatusUI = (data) => {
        const updateStatusUI = (id, isOnline) => {
            const el = document.getElementById(`status-${id}`);
            if(el) {
                el.innerText = isOnline ? 'ONLINE' : 'OFFLINE';
                el.className = `font-black tracking-tighter text-xl ${isOnline ? 'text-emerald-500' : 'text-red-500'}`;
            }
        };

        // Update Text Statuses
        updateStatusUI('dht-room', data.room_dhtOnline);
        updateStatusUI('mq2-room', data.room_mq2Online);
        updateStatusUI('sct1-room', data.room_sct1Online);
        updateStatusUI('dht-rack', data.rack_dhtOnline);
        updateStatusUI('mq2-rack', data.rack_mq2Online);
        updateStatusUI('sct1', data.rack_sct1Online);
        updateStatusUI('door', data.doorOnline);
        updateStatusUI('pir', data.pirOnline !== undefined ? data.pirOnline : true);

        // Update Last Check Time
        const lastCheckEl = document.getElementById('last-health-check');
        if(lastCheckEl) lastCheckEl.innerText = new Date().toLocaleTimeString();

        // Alert Logging (Handle Spam with 5-minute rule via window.processAlert)
        const checkAndLogOffline = (id, name, isOnline, category) => {
            if (isOnline === false) {
                const alertMsg = 'Sensor Hardware Disconnected';
                window.processAlert(`status-${id}`, category, name, alertMsg, 'CRITICAL');
            } else {
                window.processAlert(`status-${id}`, null, null, null, 'ONLINE');
            }
            window.lastSensorState[id] = isOnline;
        };

        checkAndLogOffline('dht-room', 'DHT22 (Room)', data.room_dhtOnline, 'Room Server');
        checkAndLogOffline('mq2-room', 'MQ2 (Room)', data.room_mq2Online, 'Room Server');
        checkAndLogOffline('sct1-room', 'SCT1 (Room)', data.room_sct1Online, 'Room Server');
        checkAndLogOffline('dht-rack', 'DHT22 (Rack)', data.rack_dhtOnline, 'Rack Server');
        checkAndLogOffline('mq2-rack', 'MQ2 (Rack)', data.rack_mq2Online, 'Rack Server');
        checkAndLogOffline('sct1', 'SCT1 (Rack)', data.rack_sct1Online, 'Rack Server');
        checkAndLogOffline('door', 'Door Node', data.doorOnline, 'Door Protocol');
        checkAndLogOffline('pir', 'PIR Motion Sensor', data.pirOnline !== undefined ? data.pirOnline : true, 'Door Protocol');
    };
});
</script>