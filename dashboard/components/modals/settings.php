<div id="modal-settings" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center hidden p-4">
    <!-- Main Modal Container -->
    <div class="glass-panel w-[85%] lg:w-[65%] rounded-[2.5rem] flex flex-col border max-h-[90vh] shadow-[0_0_80px_rgba(8,145,178,0.2)] relative bg-white dark:bg-zinc-950 border-zinc-200 dark:border-white/10 overflow-hidden text-zinc-900 dark:text-white font-sans">
        
        <!-- FIXED HEADER SECTION -->
        <div class="p-8 lg:p-12 pb-8 border-b border-zinc-200 dark:border-white/5 flex justify-between items-start relative bg-zinc-50/50 dark:bg-white/[0.02]">
            <div>
                <h2 class="text-3xl font-black tracking-tighter flex items-center gap-4 uppercase">
                    <i data-lucide="settings" class="w-10 h-10 text-cyan-600 dark:text-cyan-400"></i>
                    <span>Settings</span>
                </h2>
                <p class="text-[9px] font-bold uppercase tracking-[0.4em] mt-1 ml-1 opacity-50 text-zinc-500">System Core & Threshold Parameters</p>
            </div>
            
            <button onclick="document.getElementById('modal-settings').classList.add('hidden')" class="p-3 hover:bg-black/5 dark:hover:bg-white/10 rounded-2xl transition-all group">
                <i data-lucide="x" class="w-8 h-8 text-zinc-400 dark:text-white dark:opacity-40"></i>
            </button>
        </div>
        
        <!-- SCROLLABLE CONTENT SECTION -->
        <div class="flex-1 overflow-y-auto custom-scrollbar p-8 lg:p-12 pt-10 space-y-16 bg-white dark:bg-zinc-950">
            <!-- 1. Logic Guide Section -->
            <div class="p-10 bg-blue-600/10 dark:bg-blue-500/[0.05] rounded-[2.5rem] border border-blue-600/20 dark:border-blue-500/20 shadow-inner space-y-8">
                <div class="flex items-center gap-6 text-blue-700 dark:text-blue-400">
                    <i data-lucide="info" class="w-10 h-10"></i>
                    <h4 class="font-black uppercase tracking-widest text-2xl">Panduan Pengaturan Ambang Batas</h4>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-16 gap-y-8 text-xl leading-relaxed font-bold italic opacity-90">
                    <div class="space-y-4">
                        <p><span class="text-red-600 dark:text-red-400 uppercase font-black text-sm tracking-widest block mb-1">Level 1</span> <strong>Bawah (Kritis):</strong> Bahaya nilai TERLALU RENDAH.</p>
                        <p><span class="text-amber-600 dark:text-amber-400 font-black uppercase text-sm tracking-widest block mb-1">Level 2</span> <strong>Bawah (Warning):</strong> Peringatan batas bawah aman.</p>
                        <p><span class="text-emerald-500 uppercase font-black text-sm tracking-widest block mb-1">Status</span> <strong>Optimal:</strong> Kondisi IDEAL (Hijau) di rentang tengah.</p>
                    </div>
                    <div class="space-y-4">
                        <p><span class="text-amber-600 dark:text-amber-400 font-black uppercase text-sm tracking-widest block mb-1">Level 3</span> <strong>Atas (Warning):</strong> Peringatan batas atas aman.</p>
                        <p><span class="text-red-600 dark:text-red-400 font-black uppercase text-sm tracking-widest block mb-1">Level 4</span> <strong>Atas (Kritis):</strong> Bahaya nilai TERLALU TINGGI.</p>
                        <p><span class="text-cyan-400 font-black uppercase text-sm tracking-widest block mb-1">Access</span> <strong>QR Timer:</strong> Durasi aktif token sebelum expired.</p>
                    </div>
                </div>
            </div>

            <!-- 2. Threshold Configuration -->
            <div class="space-y-10">
                <div class="flex justify-between items-end px-1">
                    <div class="space-y-1">
                        <h3 class="text-2xl font-black uppercase tracking-wider">Calibration</h3>
                        <div class="h-1.5 w-16 bg-cyan-500 rounded-full"></div>
                    </div>
                    <div id="validation-error" class="hidden px-6 py-3 bg-red-600 dark:bg-red-500/10 text-white dark:text-red-500 border border-red-700 dark:border-red-500/30 rounded-2xl text-xs font-black animate-pulse uppercase tracking-widest shadow-xl">
                        ⚠️ Error: Urutan angka tidak logis!
                    </div>
                </div>
                
                <!-- Table Header (GIGA LARGE) -->
                <div class="grid grid-cols-12 gap-4 px-8 mb-8 items-end text-center">
                    <div class="col-span-4 text-left text-2xl font-black uppercase tracking-[0.2em] text-zinc-400 dark:text-zinc-500">Target Sensor</div>
                    <div class="col-span-8 grid grid-cols-4 gap-4">
                        <div class="text-[18px] font-black uppercase text-red-600 dark:text-red-500 tracking-wider border-b-4 border-red-200 dark:border-red-500/30 pb-4">Bawah (Crit)</div>
                        <div class="text-[18px] font-black uppercase text-amber-600 dark:text-amber-500 tracking-wider border-b-4 border-amber-200 dark:border-amber-500/30 pb-4">Bawah (Warn)</div>
                        <div class="text-[18px] font-black uppercase text-amber-600 dark:text-amber-500 tracking-wider border-b-4 border-amber-200 dark:border-amber-500/30 pb-4">Atas (Warn)</div>
                        <div class="text-[18px] font-black uppercase text-red-600 dark:text-red-500 tracking-wider border-b-4 border-red-200 dark:border-red-500/30 pb-4">Atas (Crit)</div>
                    </div>
                </div>

                <div class="space-y-6">
                    <?php 
                    $rows = [
                        ['id' => 'rack-temp', 'name' => 'Rack Temp', 'unit' => '°C', 'icon' => 'server', 'color' => 'text-blue-600 dark:text-blue-400'],
                        ['id' => 'room-temp', 'name' => 'Room Temp', 'unit' => '°C', 'icon' => 'home', 'color' => 'text-emerald-600 dark:text-emerald-400'],
                        ['id' => 'rack-humi', 'name' => 'Rack Humidity', 'unit' => '%', 'icon' => 'droplets', 'color' => 'text-teal-600 dark:text-teal-400'],
                        ['id' => 'room-humi', 'name' => 'Room Humidity', 'unit' => '%', 'icon' => 'droplet', 'color' => 'text-teal-600 dark:text-teal-400'],
                        ['id' => 'smoke', 'name' => 'Smoke PPM', 'unit' => 'PPM', 'icon' => 'wind', 'color' => 'text-orange-600 dark:text-orange-400'],
                    ];
                    foreach ($rows as $row): 
                        $isSmoke = ($row['id'] === 'smoke');
                    ?>
                    <div class="inner-card grid grid-cols-12 gap-6 items-center p-8 rounded-[3rem] transition-all group shadow-sm bg-zinc-50 dark:bg-zinc-900/50 border border-zinc-200 dark:border-white/5 hover:border-zinc-400 dark:hover:border-white/10">
                        <div class="col-span-4 flex items-center gap-8 p-2">
                            <div class="w-20 h-20 rounded-2xl bg-zinc-200/50 dark:bg-black/40 flex items-center justify-center border border-zinc-300 dark:border-white/5 group-hover:scale-110 transition-transform shadow-md">
                                <i data-lucide="<?= $row['icon'] ?>" class="w-10 h-10 <?= $row['color'] ?> opacity-80 group-hover:opacity-100"></i>
                            </div>
                            <div class="leading-tight text-zinc-900 dark:text-white">
                                <span class="block font-black text-3xl uppercase tracking-tighter"><?= $row['name'] ?></span>
                                <span class="text-[12px] font-black uppercase italic text-cyan-700 dark:text-cyan-400 opacity-60 dark:opacity-40 tracking-[0.2em]"><?= $row['unit'] ?> REFERENCE</span>
                            </div>
                        </div>
                        
                        <div class="col-span-8 grid grid-cols-4 gap-6">
                            <?php if ($isSmoke): ?>
                            <div class="col-span-2 flex items-center justify-center italic text-sm font-black uppercase tracking-[0.3em] bg-zinc-100 dark:bg-black/20 rounded-[1.5rem] h-20 border border-zinc-200 dark:border-white/5 text-zinc-400 dark:text-white/10">
                                [ System Locked ]
                            </div>
                            <?php else: ?>
                            <input type="number" id="<?= $row['id'] ?>-under" class="mti-input-v16 is-crit">
                            <input type="number" id="<?= $row['id'] ?>-opt-start" class="mti-input-v16 is-warn">
                            <?php endif; ?>

                            <input type="number" id="<?= $row['id'] ?>-opt-end" class="mti-input-v16 is-warn">
                            <input type="number" id="<?= $row['id'] ?>-crit" class="mti-input-v16 is-crit">
                        </div>
                    </div>
                    <?php endforeach; ?>

                    <!-- QR Duration Row -->
                    <div class="inner-card grid grid-cols-12 gap-6 items-center p-8 rounded-[3rem] transition-all group mt-10 shadow-md bg-cyan-50 dark:bg-cyan-500/[0.02] border border-cyan-300 dark:border-cyan-500/20">
                        <div class="col-span-4 flex items-center gap-8 p-2 text-zinc-950 dark:text-white font-black">
                            <div class="w-24 h-24 rounded-3xl bg-cyan-100 dark:bg-black/40 flex items-center justify-center border border-cyan-200 dark:border-white/5 group-hover:scale-110 transition-transform shadow-sm">
                                <i data-lucide="qr-code" class="w-12 h-12 text-cyan-600 dark:text-cyan-400 opacity-80 group-hover:opacity-100"></i>
                            </div>
                            <div class="leading-tight">
                                <span class="block font-black text-4xl uppercase tracking-tighter">QR Timer</span>
                                <span class="text-[14px] font-black uppercase italic text-cyan-700 dark:text-cyan-400 opacity-60 dark:opacity-40 tracking-[0.2em]">Seconds REFERENCE</span>
                            </div>
                        </div>
                        
                        <div class="col-span-8 grid grid-cols-4 gap-6">
                            <div class="col-span-3"></div>
                            <input type="number" id="qr-duration" class="mti-input-v16 !text-cyan-700 dark:!text-cyan-400 !bg-white dark:!bg-black/60 !border-cyan-300 dark:!border-cyan-500/30" placeholder="30">
                        </div>
                    </div>

                    <!-- EM Lock Release Threshold Row -->
                    <div class="inner-card grid grid-cols-12 gap-6 items-center p-8 rounded-[3rem] transition-all group mt-6 shadow-md bg-purple-50 dark:bg-purple-500/[0.02] border border-purple-300 dark:border-purple-500/20">
                        <div class="col-span-4 flex items-center gap-8 p-2 text-zinc-950 dark:text-white font-black">
                            <div class="w-24 h-24 rounded-3xl bg-purple-100 dark:bg-black/40 flex items-center justify-center border border-purple-200 dark:border-white/5 group-hover:scale-110 transition-transform shadow-sm">
                                <i data-lucide="lock-open" class="w-12 h-12 text-purple-600 dark:text-purple-400 opacity-80 group-hover:opacity-100"></i>
                            </div>
                            <div class="leading-tight">
                                <span class="block font-black text-4xl uppercase tracking-tighter">EM Lock Timer</span>
                                <span class="text-[14px] font-black uppercase italic text-purple-700 dark:text-purple-400 opacity-60 dark:opacity-40 tracking-[0.2em]">Minutes REFERENCE</span>
                            </div>
                        </div>
                        
                        <div class="col-span-8 grid grid-cols-4 gap-6">
                            <div class="col-span-3"></div>
                            <input type="number" id="em-lock-duration" class="mti-input-v16 !text-purple-700 dark:!text-purple-400 !bg-white dark:!bg-black/60 !border-purple-300 dark:!border-purple-500/30" placeholder="5" min="1" max="60">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- FIXED FOOTER SECTION -->
        <div class="p-6 lg:p-8 border-t border-zinc-300 dark:border-white/5 flex justify-end gap-4 bg-zinc-50/50 dark:bg-white/[0.02]">
            <button onclick="resetThresholds()" class="px-8 py-3.5 bg-red-100 dark:bg-red-500/10 hover:bg-red-600 text-zinc-600 dark:text-red-500 hover:text-white rounded-xl text-xs font-black transition-all border border-zinc-300 dark:border-red-600/20 uppercase tracking-widest">
                Reset
            </button>
            <button id="save-thresholds" class="px-14 py-4.5 bg-emerald-600 text-white hover:bg-emerald-500 transition-all duration-500 rounded-xl text-sm font-black uppercase tracking-widest shadow-xl flex items-center gap-4 group">
                <span>Apply</span>
                <i data-lucide="shield-check" class="w-6 h-6 group-hover:scale-110 transition-transform"></i>
            </button>
        </div>
    </div>
</div>

<script>
// Threshold Management Logic
const defaultThresholds = {
    rackTemp: { critMin: 15, warnMin: 18, warnMax: 26, critMax: 30 },
    roomTemp: { critMin: 15, warnMin: 18, warnMax: 26, critMax: 30 },
    rackHumi: { critMin: 20, warnMin: 35, warnMax: 65, critMax: 75 },
    roomHumi: { critMin: 20, warnMin: 35, warnMax: 65, critMax: 75 },
    smoke: { critMin: -1, warnMin: -1, warnMax: 150, critMax: 300 },
    qrDuration: 30,
    emLockDuration: 5
};

const getThresholds = () => {
    const stored = localStorage.getItem('mti_thresholds');
    if (!stored) return defaultThresholds;
    const t = JSON.parse(stored);
    return {
        rackTemp: t.rackTemp || defaultThresholds.rackTemp,
        roomTemp: t.roomTemp || defaultThresholds.roomTemp,
        rackHumi: t.rackHumi || t.humi || defaultThresholds.rackHumi,
        roomHumi: t.roomHumi || t.humi || defaultThresholds.roomHumi,
        smoke: t.smoke || defaultThresholds.smoke,
        qrDuration: t.qrDuration || 30,
        emLockDuration: t.emLockDuration || 5
    };
};

const saveThresholds = () => {
    const errBox = document.getElementById('validation-error');
    errBox.classList.add('hidden');

    const getValue = (id) => parseFloat(document.getElementById(id).value);

    const rt = { cMin: getValue('rack-temp-under'), wMin: getValue('rack-temp-opt-start'), wMax: getValue('rack-temp-opt-end'), cMax: getValue('rack-temp-crit') };
    const rm = { cMin: getValue('room-temp-under'), wMin: getValue('room-temp-opt-start'), wMax: getValue('room-temp-opt-end'), cMax: getValue('room-temp-crit') };
    const rkh = { cMin: getValue('rack-humi-under'), wMin: getValue('rack-humi-opt-start'), wMax: getValue('rack-humi-opt-end'), cMax: getValue('rack-humi-crit') };
    const rmh = { cMin: getValue('room-humi-under'), wMin: getValue('room-humi-opt-start'), wMax: getValue('room-humi-opt-end'), cMax: getValue('room-humi-crit') };
    const sm = { wMax: getValue('smoke-opt-end'), cMax: getValue('smoke-crit') };

    const isInvalid = (s) => (s.cMin >= s.wMin || s.wMin >= s.wMax || s.wMax >= s.cMax);
    
    if (isInvalid(rt) || isInvalid(rm) || isInvalid(rkh) || isInvalid(rmh) || sm.wMax >= sm.cMax) {
        errBox.classList.remove('hidden');
        errBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
        return;
    }

    const newThresholds = {
        rackTemp: { critMin: rt.cMin, warnMin: rt.wMin, warnMax: rt.wMax, critMax: rt.cMax },
        roomTemp: { critMin: rm.cMin, warnMin: rm.wMin, warnMax: rm.wMax, critMax: rm.cMax },
        rackHumi: { critMin: rkh.cMin, warnMin: rkh.wMin, warnMax: rkh.wMax, critMax: rkh.cMax },
        roomHumi: { critMin: rmh.cMin, warnMin: rmh.wMin, warnMax: rmh.wMax, critMax: rmh.cMax },
        smoke: { critMin: -1, warnMin: -1, warnMax: sm.wMax, critMax: sm.cMax },
        qrDuration: getValue('qr-duration'),
        emLockDuration: getValue('em-lock-duration')
    };

    localStorage.setItem('mti_thresholds', JSON.stringify(newThresholds));
    
    // Save em_lock_duration to server
    window.secureFetch(`api/door_system.php?act=save_settings&em_lock_duration=${newThresholds.emLockDuration}`)
        .catch(e => console.error("Gagal menyimpan em_lock_duration ke server", e));
    
    const btn = document.getElementById('save-thresholds');
    btn.innerText = '✅ SETTINGS DEPLOYED';
    btn.classList.add('!bg-emerald-500', '!text-white');
    
    setTimeout(() => { location.reload(); }, 1000);
};

const resetThresholds = () => {
    if(confirm('Hard reset all parameters to factory defaults?')) {
        localStorage.removeItem('mti_thresholds');
        window.secureFetch('api/door_system.php?act=save_settings&em_lock_duration=5')
            .catch(e => console.error("Gagal mereset em_lock_duration ke server", e));
        location.reload();
    }
};

const initSettings = () => {
    const t = getThresholds();
    document.getElementById('rack-temp-under').value = t.rackTemp.critMin;
    document.getElementById('rack-temp-opt-start').value = t.rackTemp.warnMin;
    document.getElementById('rack-temp-opt-end').value = t.rackTemp.warnMax;
    document.getElementById('rack-temp-crit').value = t.rackTemp.critMax;
    
    document.getElementById('room-temp-under').value = t.roomTemp.critMin;
    document.getElementById('room-temp-opt-start').value = t.roomTemp.warnMin;
    document.getElementById('room-temp-opt-end').value = t.roomTemp.warnMax;
    document.getElementById('room-temp-crit').value = t.roomTemp.critMax;

    document.getElementById('rack-humi-under').value = t.rackHumi.critMin;
    document.getElementById('rack-humi-opt-start').value = t.rackHumi.warnMin;
    document.getElementById('rack-humi-opt-end').value = t.rackHumi.warnMax;
    document.getElementById('rack-humi-crit').value = t.rackHumi.critMax;

    document.getElementById('room-humi-under').value = t.roomHumi.critMin;
    document.getElementById('room-humi-opt-start').value = t.roomHumi.warnMin;
    document.getElementById('room-humi-opt-end').value = t.roomHumi.warnMax;
    document.getElementById('room-humi-crit').value = t.roomHumi.critMax;

    document.getElementById('smoke-opt-end').value = t.smoke.warnMax;
    document.getElementById('smoke-crit').value = t.smoke.critMax;
    
    document.getElementById('qr-duration').value = t.qrDuration;
    document.getElementById('em-lock-duration').value = t.emLockDuration || 5;
};

window.addEventListener('DOMContentLoaded', () => {
    const saveBtn = document.getElementById('save-thresholds');
    if(saveBtn) saveBtn.onclick = saveThresholds;
    initSettings();

    window.updateSensorStatusUI = (data) => {
        const updateStatusUI = (id, isOnline) => {
            const el = document.getElementById(`status-${id}`);
            if(el) {
                el.innerText = isOnline ? 'ONLINE' : 'OFFLINE';
                el.className = `font-bold ${isOnline ? 'text-emerald-500' : 'text-red-500'}`;
            }
        };

        updateStatusUI('dht-room', data.room_dhtOnline);
        updateStatusUI('mq2-room', data.room_mq2Online);
        updateStatusUI('sct1-room', data.room_sct1Online);
        updateStatusUI('dht-rack', data.rack_dhtOnline);
        updateStatusUI('mq2-rack', data.rack_mq2Online);
        updateStatusUI('sct1', data.rack_sct1Online);
        updateStatusUI('door', data.doorOnline);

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
    };
});
</script>