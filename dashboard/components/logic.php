<?php
// logic.php - Core Telemetry and UI management
?>
<script>
window.addEventListener('DOMContentLoaded', () => {
    // 0. Production Config
    // Secure Fetch Wrapper
    window.secureFetch = async (url, options = {}) => {
        return fetch(url, options);
    };


    // 1. Core State
    window.lastSensorState = { dht: true, mq2: true, sct1: true, sct2: true }; 
    window.alertTracker = {}; // Tracks start time and last log time for each issue
    window.lastDisplayedDoorLogId = sessionStorage.getItem('lastDisplayedDoorLogId') || null;

    // 1.1. Alert Processor (5-Minute Persistence & Throttling Rule)
    window.processAlert = (id, cat, node, msg, stat) => {
        const now = Date.now();
        const FIVE_MINUTES = 300000;

        // Reset tracker if status is back to normal
        if (stat === 'OPTIMAL' || stat === 'ONLINE') {
            delete window.alertTracker[id];
            return;
        }

        // Initialize tracking for new issues
        if (!window.alertTracker[id]) {
            window.alertTracker[id] = { startTime: now, lastLogged: 0 };
            return; // Wait for persistence
        }

        const alert = window.alertTracker[id];
        const duration = now - alert.startTime;

        // Condition A: Must be continuous for 5 minutes
        if (duration >= FIVE_MINUTES) {
            // Condition B: Repeat only every 5 minutes
            if (now - alert.lastLogged >= FIVE_MINUTES) {
                window.ui.addLogUI(null, cat, node, msg, stat);
                alert.lastLogged = now;
            }
        }
    };

    // 1.2. Notification Helper
    const showAccessNotification = (name, status) => {
        const notifyBox = document.createElement('div');
        const isSuccess = status === 'SUCCESS';
        const colorClass = isSuccess ? 'border-emerald-500 bg-emerald-500/10' : 'border-red-500 bg-red-500/10';
        const icon = isSuccess ? 'check-circle' : 'shield-alert';
        const title = isSuccess ? 'Akses Pintu Diterima' : 'Akses Pintu Ditolak';
        const message = isSuccess ? `Halo, ${name}! Pintu telah dibuka.` : `Percobaan ilegal oleh: ${name}`;

        notifyBox.className = `fixed bottom-10 left-10 z-[100] glass-panel p-6 rounded-2xl border-l-4 ${colorClass} flex items-center gap-6 shadow-2xl transition-all duration-500 transform translate-y-20 opacity-0`;
        notifyBox.innerHTML = `
            <div class="${isSuccess ? 'text-emerald-500' : 'text-red-500'}"><i data-lucide="${icon}" class="w-10 h-10"></i></div>
            <div class="flex flex-col">
                <h4 class="font-black uppercase text-xs tracking-widest opacity-60">${title}</h4>
                <p class="font-bold text-lg">${message}</p>
            </div>
        `;
        document.body.appendChild(notifyBox);
        lucide.createIcons();

        // Animation In
        setTimeout(() => {
            notifyBox.classList.remove('translate-y-20', 'opacity-0');
        }, 100);

        // Animation Out
        setTimeout(() => {
            notifyBox.classList.add('translate-y-20', 'opacity-0');
            setTimeout(() => document.body.removeChild(notifyBox), 600);
        }, 6000);
    };

    // 2. Chart Configuration
    const ctx = document.getElementById('liveChart').getContext('2d');
    const hourlyLabels = Array.from({length: 24}, (_, i) => `${i.toString().padStart(2, '0')}:00`);
    
    // Store raw arrays for each hour to calculate stats on the fly
    window.hourlyBuckets = Array.from({length: 24}, () => ({
        rackT: [], roomT: [], rackH: [], roomH: []
    }));

    const calculateStats = (arr) => {
        if (!arr || arr.length === 0) return { avg: 0, min: 0, max: 0 };
        const min = Math.min(...arr);
        const max = Math.max(...arr);
        const avg = arr.reduce((a, b) => a + b, 0) / arr.length;
        return { 
            avg: avg.toFixed(1), 
            min: min.toFixed(1), 
            max: max.toFixed(1) 
        };
    };

    const createGradient = (color) => {
        const grad = ctx.createLinearGradient(0, 0, 0, 400);
        grad.addColorStop(0, color + '44');
        grad.addColorStop(1, color + '00');
        return grad;
    };

    const getAxisColor = () => getComputedStyle(document.documentElement).getPropertyValue('--text-color').trim();

    const pulsePoint = {
        id: 'pulsePoint',
        afterDatasetsDraw(chart) {
            const { ctx, data } = chart;
            const currentHour = new Date().getHours();
            ctx.save();
            
            data.datasets.forEach((dataset, i) => {
                const meta = chart.getDatasetMeta(i);
                if (meta.data[currentHour]) {
                    const currentPoint = meta.data[currentHour];
                    const pulse = (Math.sin(Date.now() / 300) + 1) * 3;
                    ctx.beginPath();
                    ctx.arc(currentPoint.x, currentPoint.y, 4 + pulse, 0, Math.PI * 2);
                    ctx.fillStyle = dataset.borderColor;
                    ctx.fill();
                }
            });
            ctx.restore();
        }
    };

    // Glow/Neon Plugin
    const neonGlow = {
        id: 'neonGlow',
        beforeDatasetsDraw(chart) {
            const { ctx } = chart;
            ctx.save();
            ctx.shadowBlur = 10;
            ctx.shadowColor = 'rgba(0,0,0,0.5)';
            ctx.restore();
        }
    };

    const liveChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: hourlyLabels,
            datasets: [
                { id: 'rackT', label: 'Rack Temp', data: Array(24).fill(0), yAxisID: 'y', borderColor: '#3b82f6', backgroundColor: createGradient('#3b82f6'), fill: true, tension: 0.4, pointRadius: 0, spanGaps: false, borderWidth: 3 },
                { id: 'roomT', label: 'Room Temp', data: Array(24).fill(0), yAxisID: 'y', borderColor: '#10b981', backgroundColor: createGradient('#10b981'), fill: true, tension: 0.4, pointRadius: 0, spanGaps: false, borderWidth: 3 },
                { id: 'rackH', label: 'Rack Humi', data: Array(24).fill(0), yAxisID: 'y1', borderColor: '#f97316', backgroundColor: 'transparent', tension: 0.4, borderDash: [5, 5], pointRadius: 0, spanGaps: false, borderWidth: 3 },
                { id: 'roomH', label: 'Room Humi', data: Array(24).fill(0), yAxisID: 'y1', borderColor: '#a855f7', backgroundColor: 'transparent', tension: 0.4, borderDash: [5, 5], pointRadius: 0, spanGaps: false, borderWidth: 3 }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            animation: {
                duration: 1500,
                easing: 'easeInOutQuad'
            },
            plugins: {
                legend: { labels: { color: getAxisColor(), usePointStyle: true, boxWidth: 8, padding: 20 } },
                tooltip: {
                    enabled: true,
                    mode: 'index',
                    intersect: false,
                    backgroundColor: 'rgba(24, 24, 27, 0.95)',
                    titleColor: '#00E5FF',
                    titleFont: { size: 20, weight: 'bold' },
                    bodyColor: '#fff',
                    bodyFont: { size: 18 },
                    borderColor: '#333',
                    borderWidth: 1,
                    padding: 16,
                    cornerRadius: 8,
                    callbacks: {
                        label: function(context) {
                            const dataset = context.dataset;
                            const hourIndex = context.dataIndex;
                            const bucket = window.hourlyBuckets[hourIndex];
                            if (!bucket) return `${dataset.label}: ${context.raw}`;
                            const stats = calculateStats(bucket[dataset.id]);
                            let unit = '';
                            if (dataset.id.includes('T')) unit = '°C';
                            else if (dataset.id.includes('H')) unit = '%';
                            return `${dataset.label}: Avg: ${stats.avg}${unit} (Min: ${stats.min}, Max: ${stats.max})`;
                        }
                    }
                }
            },
            scales: {
                y: { type: 'linear', position: 'left', min: 0, max: 35, title: { display: true, text: 'Temp (°C)', color: getAxisColor() }, grid: { color: '#27272a' }, ticks: { color: getAxisColor() } },
                y1: { type: 'linear', position: 'right', min: 0, max: 100, title: { display: true, text: 'Humidity (%)', color: getAxisColor() }, grid: { display: false }, ticks: { color: getAxisColor() } },
                x: { grid: { display: false }, ticks: { color: getAxisColor() } }
            }
        },
        plugins: [pulsePoint, neonGlow]
    });

    const animatePulse = () => {
        liveChart.draw();
        requestAnimationFrame(animatePulse);
    };
    animatePulse();

    const loadChartData = async () => {
        const now = new Date();
        const year = now.getFullYear();
        const month = String(now.getMonth() + 1).padStart(2, '0');
        const day = String(now.getDate()).padStart(2, '0');
        const today = `${year}-${month}-${day}`;

        try {
            const res = await secureFetch(`api/get_logs.php?type=sensor&start=${today}&end=${today}`);
            const json = await res.json();
            if (json.status === 'success' && json.data.length > 0) {
                window.hourlyBuckets.forEach(b => { b.rackT = []; b.roomT = []; b.rackH = []; b.roomH = []; });

                json.data.forEach(log => {
                    const logDate = new Date(log.created_at.replace(' ', 'T'));
                    const hour = logDate.getHours();
                    
                    window.hourlyBuckets[hour].rackT.push(parseFloat(log.rack_temp));
                    window.hourlyBuckets[hour].roomT.push(parseFloat(log.room_temp));
                    window.hourlyBuckets[hour].rackH.push(parseFloat(log.rack_humi));
                    window.hourlyBuckets[hour].roomH.push(parseFloat(log.room_humi));
                });

                liveChart.data.datasets.forEach((dataset) => {
                    dataset.data = window.hourlyBuckets.map((bucket, hourIndex) => {
                        if (hourIndex > now.getHours()) return null;
                        const stats = calculateStats(bucket[dataset.id]);
                        return bucket[dataset.id].length > 0 ? parseFloat(stats.avg) : null;
                    });
                });
                liveChart.update();
            }
        } catch (e) { console.error("Load chart data failed", e); }
        setTimeout(loadChartData, 300000); // Poll every 5 minutes to stay in sync with DB
    };
    loadChartData();

    // 3. Theme Toggle
    const applyTheme = (isDark) => {
        if (isDark) document.documentElement.classList.add('dark');
        else document.documentElement.classList.remove('dark');
        localStorage.theme = isDark ? 'dark' : 'light';
        const icons = document.querySelectorAll('[id^="theme-icon"]');
        icons.forEach(icon => icon.setAttribute('data-lucide', isDark ? 'moon' : 'sun'));
        lucide.createIcons();
        const axisColor = getAxisColor();
        liveChart.options.scales.y.title.color = axisColor;
        liveChart.options.scales.y.ticks.color = axisColor;
        liveChart.options.scales.y1.title.color = axisColor;
        liveChart.options.scales.y1.ticks.color = axisColor;
        liveChart.options.scales.x.ticks.color = axisColor;
        liveChart.options.plugins.legend.labels.color = axisColor;
        liveChart.update();
    };

    document.getElementById('theme-toggle').addEventListener('click', () => applyTheme(!document.documentElement.classList.contains('dark')));
    const initialIsDark = localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches);
    applyTheme(initialIsDark);
    
    // 4. UI Helpers
    window.ui = {
        addLogUI: async (ts, cat, node, msg, stat) => {
            const logContainer = document.getElementById('log-container');
            const initialMsg = document.getElementById('empty-log-msg');
            if (initialMsg) initialMsg.remove();
            
            // Format waktu Indonesia 24 Jam (Hanya Jam:Menit:Detik)
            const now = new Date();
            const fullTs = now.toLocaleTimeString('id-ID', { hour12: false });
            
            // Persist to Database
            try {
                await secureFetch('api/save_alert.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ category: cat, node_id: node, message: msg, status: stat })
                });
            } catch (e) { console.error("Failed to persist alert", e); }

            const colorClass = stat === 'CRITICAL' ? 'text-red-500' : 'text-yellow-500';
            const log = document.createElement('div');
            log.className = 'log-card group';
            log.innerHTML = `
                <div class="w-3 h-3 rounded-full ${stat === 'CRITICAL' ? 'bg-red-500' : 'bg-yellow-500'} animate-pulse"></div>
                <span class="log-timestamp">${fullTs}</span>
                <div class="flex-1 min-w-0">
                    <p class="log-message truncate">${msg} <span class="text-xs opacity-50 uppercase font-medium ml-2">• ${cat} • ${node}</span></p>
                </div>
                <span class="text-base font-black uppercase tracking-wider ${colorClass}">${stat}</span>
            `;
            logContainer.prepend(log);
        }
    };

    // 5. Telemetry Handling
    window.telemetry = {
        process: (data) => {
            const els = {
                'val-rack-temp': data.rack.t.toFixed(1),
                'val-room-temp': data.room.t.toFixed(1),
                'val-rack-smoke': data.rack.s,
                'val-room-smoke': data.room.s,
                'val-rack-humi': Math.round(data.rack.h),
                'val-room-humi': Math.round(data.room.h),
                'val-curr-rack': data.rack.c1.toFixed(1),
                'val-curr-pc': data.room.c1.toFixed(1),
                'val-watt-rack': Math.round(data.rack.c1 * 220) + ' W',
                'val-watt-pc': Math.round(data.room.c1 * 220) + ' W'
            };
            for (const [id, val] of Object.entries(els)) {
                const el = document.getElementById(id);
                if (el) el.innerText = val;
            }
            
            if(data.room_dhtOnline !== undefined) {
                // UI updates for sensor status are now handled inside the settings modal logic
                if (typeof window.updateSensorStatusUI === 'function') {
                    window.updateSensorStatusUI(data);
                }
            }

            const now = new Date();
            const clock = document.getElementById('clock');
            const date = document.getElementById('date');
            if(clock) clock.innerText = now.toLocaleTimeString('id-ID', { hour12: false });
            if(date) date.innerText = now.toLocaleDateString('id-ID', { weekday: 'long', day: '2-digit', month: 'long', year: 'numeric' });

            if (!window.sensorStates) window.sensorStates = {};
            const t = getThresholds();

            const getStatus = (id, val, thresholds) => {
                let currentState = window.sensorStates[id] || 'OPTIMAL';
                
                // --- PERBAIKAN: Tangani ambang batas yang tidak ada (undefined/-1) ---
                const critMin = thresholds.critMin ?? -1;
                const warnMin = thresholds.warnMin ?? -1;
                
                // Evaluasi Kritis
                if ((critMin !== -1 && val < critMin) || (thresholds.critMax !== undefined && val > thresholds.critMax)) {
                    window.sensorStates[id] = 'CRITICAL';
                    return { label: 'CRITICAL', class: 'bg-critical', bar: 'bar-critical' };
                }
                
                // Evaluasi Warning
                if ((warnMin !== -1 && val < warnMin) || (thresholds.warnMax !== undefined && val > thresholds.warnMax)) {
                    window.sensorStates[id] = 'WARNING';
                    return { label: 'WARNING', class: 'bg-warning', bar: 'bar-warning' };
                }
                
                // Pemulihan
                if (currentState === 'WARNING' || currentState === 'CRITICAL') {
                    // Logic pemulihan sederhana: jika sudah kembali ke rentang aman
                    // Cek apakah nilai sudah di antara warnMin dan warnMax (atau batas atas jika min tidak ada)
                    const isSafe = (warnMin === -1 || val > warnMin) && (thresholds.warnMax === undefined || val < thresholds.warnMax);
                    if (isSafe) {
                        window.sensorStates[id] = 'OPTIMAL';
                        return { label: 'OPTIMAL', class: 'bg-emerald-500', bar: 'bar-optimal' };
                    }
                }
                
                window.sensorStates[id] = 'OPTIMAL';
                return { label: 'OPTIMAL', class: 'bg-emerald-500', bar: 'bar-optimal' };
            };

            const updateSensor = (id, val, thresholds, barId, cardId) => {
                const status = getStatus(id, val, thresholds);
                const badgeEl = document.getElementById(`badge-${id}`);
                const bar = document.getElementById(barId);
                const card = document.getElementById(cardId);
                if (badgeEl) { badgeEl.style.display = (status.label !== 'OPTIMAL') ? 'block' : 'none'; badgeEl.innerText = status.label; }
                
                // Dynamically calculate percentage based on threshold max
                let percentage = 0;
                if (thresholds && thresholds.critMax > 0) {
                    percentage = (val / thresholds.critMax) * 100;
                } else if (id.includes('humi')) {
                    percentage = val; // Humidity is percentage based
                } else {
                    percentage = val;
                }

                if (bar) { 
                    bar.style.width = Math.min(100, Math.max(0, percentage)) + '%'; 
                    bar.className = `h-full rounded-full transition-colors duration-500 ${status.bar}`; 
                }
                if (card) { card.className = `inner-card rounded-xl p-6 relative transition-all duration-500 ${status.label === 'CRITICAL' ? 'critical-alert bg-critical' : status.label === 'WARNING' ? 'warning-alert bg-warning' : ''}`; }
                
                // --- PERBAIKAN: Gunakan processAlert (Aturan 5 Menit) ---
                const sensorName = id.replace('-', ' ').toUpperCase();
                const alertMsg = `${sensorName} reached ${status.label} level: ${val}`;
                window.processAlert(id, 'Sensor Violation', sensorName, alertMsg, status.label);
            };

            updateSensor('rack-temp', data.rack.t, t.rackTemp, 'bar-rack-temp', 'inner-card-rack-temp');
            updateSensor('room-temp', data.room.t, t.roomTemp, 'bar-room-temp', 'inner-card-room-temp');
            updateSensor('rack-humi', data.rack.h, t.rackHumi, 'bar-rack-humi', 'inner-card-rack-humi');
            updateSensor('room-humi', data.room.h, t.roomHumi, 'bar-room-humi', 'inner-card-room-humi');
            updateSensor('rack-smoke', data.rack.s, t.smoke, 'bar-rack-smoke', 'inner-card-rack-smoke');
            updateSensor('room-smoke', data.room.s, t.smoke, 'bar-room-smoke', 'inner-card-room-smoke');

            // 5.1. Real-time Door & Occupancy Notifications
            if (data.qr_trigger === true) {
                const modalQr = document.getElementById('modal-qr');
                if (modalQr && modalQr.classList.contains('hidden')) {
                    const qrToggleBtn = document.getElementById('qr-toggle');
                    if (qrToggleBtn) {
                        qrToggleBtn.click();
                        // Reset trigger on server immediately to prevent loop
                        secureFetch('api/door_system.php?act=command&qr_trigger=0')
                            .catch(e => console.error("Reset QR trigger failed", e));
                    }
                }
            }

            if (data.last_access) {
                const event = data.last_access;
                const nowSec = Math.floor(Date.now() / 1000);
                const logTime = parseInt(event.created_time) || 0;
                
                // Hanya tampilkan popup/modal jika log dibuat dalam 5 menit terakhir (300 detik)
                const isWithin5Minutes = (nowSec - logTime) < 300;

                if (window.lastDisplayedDoorLogId !== event.id) {
                    if (isWithin5Minutes) {
                        if (event.status === 'SUCCESS' && typeof window.showSuccessModal === 'function') {
                            window.showSuccessModal(event.username);
                            // Trigger EM Lock Timer countdown
                            const currentThresholds = (typeof getThresholds === 'function') ? getThresholds() : { emLockDuration: 5 };
                            const limitSec = (currentThresholds.emLockDuration || 5) * 60;
                            window.doorOpenedTime = Date.now();
                            sessionStorage.setItem('doorOpenedTime', window.doorOpenedTime.toString());
                            window.doorTimeLimitSeconds = limitSec;
                        } else {
                            showAccessNotification(event.username, event.status);
                        }
                    }
                    window.lastDisplayedDoorLogId = event.id;
                    sessionStorage.setItem('lastDisplayedDoorLogId', event.id);
                }
            }

            // Global variables to track EM lock open time
            if (window.doorOpenedTime === undefined) {
                const storedOpenedTime = sessionStorage.getItem('doorOpenedTime');
                window.doorOpenedTime = storedOpenedTime ? parseInt(storedOpenedTime) : null;
                const currentThresholds = (typeof getThresholds === 'function') ? getThresholds() : { emLockDuration: 5 };
                window.doorTimeLimitSeconds = (currentThresholds.emLockDuration || 5) * 60;
            }

            // 5.2. Occupancy/Open Door Alarm Logic & Alert Sounds
            let shouldPlayAlarm = false;
            let doorOvertime = false;
            let displayTimeText = "--:--";
            let showTimer = false;

            // Handle PIR sensor logic
            const isPirMotionDetected = (data.pir_motion === true || data.pir_motion === 1);

            // Handle door status
            // data.physical_status === 0 means door is physically open
            // data.door_status === 0 means door is unlocked by software command
            const isDoorOpenOrUnlocked = (data.physical_status === 0 || data.door_status === 0);

            if (isDoorOpenOrUnlocked) {
                showTimer = true;
                if (!window.doorOpenedTime) {
                    const storedOpenedTime = sessionStorage.getItem('doorOpenedTime');
                    if (storedOpenedTime) {
                        window.doorOpenedTime = parseInt(storedOpenedTime);
                    } else {
                        window.doorOpenedTime = Date.now();
                        sessionStorage.setItem('doorOpenedTime', window.doorOpenedTime.toString());
                    }
                    const currentThresholds = (typeof getThresholds === 'function') ? getThresholds() : { emLockDuration: 5 };
                    window.doorTimeLimitSeconds = (currentThresholds.emLockDuration || 5) * 60;
                }

                // If PIR motion is detected inside the room, prevent locking (renew/hold the open timer)
                // if (isPirMotionDetected) {
                //     window.doorOpenedTime = Date.now(); // reset the timer as preventative measure
                //     sessionStorage.setItem('doorOpenedTime', window.doorOpenedTime.toString());
                // }

                const elapsedSeconds = Math.floor((Date.now() - window.doorOpenedTime) / 1000);
                const remainingSeconds = window.doorTimeLimitSeconds - elapsedSeconds;

                if (remainingSeconds > 0) {
                    const rMin = Math.floor(remainingSeconds / 60);
                    const rSec = remainingSeconds % 60;
                    displayTimeText = `${rMin.toString().padStart(2, '0')}:${rSec.toString().padStart(2, '0')}`;
                } else {
                    displayTimeText = "EXPIRED";
                    doorOvertime = true;
                    shouldPlayAlarm = true; // Alarm sounds if overtime
                }
            } else {
                // If door is closed/locked, reset countdown tracker
                window.doorOpenedTime = null;
                sessionStorage.removeItem('doorOpenedTime');
                showTimer = false;
            }

            // Alert logging for door open overtime
            if (doorOvertime) {
                window.processAlert('door-overtime-alarm', 'SECURITY', 'DOOR', 'Akses Pintu Melebihi Batas Waktu Yang Diizinkan!', 'CRITICAL');
            } else {
                window.processAlert('door-overtime-alarm', null, null, null, 'OPTIMAL');
            }

            // Asumsi: data.door_status (0=OPEN) & data.pir_motion (false=No Motion)
            // if (data.door_status === 0 && !isPirMotionDetected) {
            //     window.processAlert('door-open-alarm', 'SECURITY', 'DOOR', 'Pintu Terbuka & Tidak Ada Pergerakan!', 'CRITICAL');
            //     shouldPlayAlarm = true;
            // } else {
            //      // Reset Alert jika ada gerakan atau pintu tertutup
            //      window.processAlert('door-open-alarm', null, null, null, 'OPTIMAL');
            // }

            // Bunyikan alarm jika ada sensor dalam status CRITICAL (WARNING tidak berbunyi)
            if (window.sensorStates) {
                for (const state of Object.values(window.sensorStates)) {
                    if (state === 'CRITICAL') {
                        shouldPlayAlarm = true;
                        break;
                    }
                }
            }

            // Eksekusi alarm audio
            const alarm = document.getElementById('alarm-audio');
            if (alarm) {
                alarm.loop = true; // Loop audio selama kondisi critical berlangsung
                
                if (shouldPlayAlarm) {
                    if (alarm.paused) {
                        alarm.currentTime = 0; // Reset ke awal
                        alarm.play().catch(e => {
                            console.warn("Audio play prevented. Klik halaman terlebih dahulu agar browser mengizinkan audio:", e);
                        });
                    }
                } else {
                    // Hentikan alarm jika tidak ada kondisi critical
                    if (!alarm.paused) {
                        alarm.pause();
                        alarm.currentTime = 0;
                    }
                }
            }

            // 5.3. Physical Door Status Indicator (New & Maximized Icon)
            const doorIconContainer = document.getElementById('door-status-container');
            const doorText = document.getElementById('door-status-text');
            const timerDisplay = document.getElementById('door-timer-display');
            const timerCountdown = document.getElementById('door-timer-countdown');
            
            if (doorIconContainer && doorText) {
                if (isDoorOpenOrUnlocked) { // OPEN
                    doorIconContainer.innerHTML = '<i data-lucide="unlock" class="w-12 h-12 text-emerald-500"></i>';
                    doorText.innerText = 'OPEN';
                    doorText.className = 'text-emerald-500 font-black uppercase text-2xl';
                } else { // LOCKED
                    doorIconContainer.innerHTML = '<i data-lucide="lock" class="w-12 h-12 text-red-500"></i>';
                    doorText.innerText = 'LOCKED';
                    doorText.className = 'text-red-500 font-black uppercase text-2xl';
                }

                // Render Timer display
                if (timerDisplay && timerCountdown) {
                    if (showTimer) {
                        timerDisplay.classList.remove('hidden');
                        timerCountdown.innerText = displayTimeText;
                        if (doorOvertime) {
                            timerCountdown.className = "font-mono text-red-500 font-black text-sm animate-pulse";
                        } else {
                            timerCountdown.className = "font-mono text-emerald-500 font-black text-sm";
                        }
                    } else {
                        timerDisplay.classList.add('hidden');
                    }
                }

                lucide.createIcons();
            }

            // 5.4. Live Trend Chart (DECOUPLED)
            /* 
               Data realtime (setiap 2 detik) tidak lagi dimasukkan ke grafik.
               Grafik dan Tooltips murni menggunakan data dari Database (sensor_logs)
               yang di-update setiap 5 menit via loadChartData().
            */
        }
    };

    // 6. Polling
    const pollData = async () => {
        try {
            const res = await secureFetch('api/iot_logging.php?act=pull');
            const data = await res.json();
            window.telemetry.process(data);
        } catch (e) { console.error("Fetch data failed", e); }
        setTimeout(pollData, 2000);
    };
    pollData();

    // 6.1. Health Check (Stale Data Alert)
    const checkHealth = async () => {
        try {
            const res = await secureFetch('api/save_sensor_logs.php?act=status');
            const data = await res.json();
            if (data.status === 'critical') {
                window.processAlert('db-stale', 'SYSTEM', 'DB', 'Data sensor basi (>15 menit)! Periksa cron job.', 'CRITICAL');
            } else {
                window.processAlert('db-stale', null, null, null, 'OPTIMAL');
            }
        } catch (e) { console.error("Health check failed", e); }
        setTimeout(checkHealth, 60000); // Check every minute
    };
    checkHealth();

    // 7. Mute Logic
    const audio = document.getElementById('alarm-audio');
    const muteToggle = document.getElementById('mute-toggle');
    const updateMuteIcons = (isMuted) => {
        document.querySelectorAll('[id^="mute-icon"]').forEach(icon => icon.setAttribute('data-lucide', isMuted ? 'bell-off' : 'bell'));
        lucide.createIcons();
    };
    
    if (muteToggle) {
        muteToggle.addEventListener('click', () => {
            if (audio) { 
                audio.muted = !audio.muted; 
                updateMuteIcons(audio.muted); 
            }
        });
    }
    lucide.createIcons();

    // 8. Modal Setup Helper
    window.closeModals = () => {
        console.log("closeModals called");
        document.querySelectorAll('.fixed.inset-0').forEach(m => m.classList.add('hidden'));
        if(window.qrInterval) clearInterval(window.qrInterval);
        if(window.qrCountdownInterval) clearInterval(window.qrCountdownInterval);
    };

    const setupModal = (triggerId, modalId, onOpen) => {
        const trigger = document.getElementById(triggerId);
        const modal = document.getElementById(modalId);
        if (trigger && modal) {
            trigger.addEventListener('click', () => {
                modal.classList.remove('hidden');
                if (onOpen) {
                    onOpen();
                    const t = getThresholds();
                    if (triggerId === 'qr-toggle') {
                        if(window.qrInterval) clearInterval(window.qrInterval);
                        // Optional: if you want the QR modal to re-render periodically
                        // window.qrInterval = setInterval(onOpen, (t.qrDuration || 30) * 1000);
                    }
                }
            });
        }
    };

    // Binding modals
    setupModal('qr-toggle', 'modal-qr', typeof fetchAndRenderQR !== 'undefined' ? fetchAndRenderQR : null);
    setupModal('sensor-status-toggle', 'modal-sensor-status');
    setupModal('logs-toggle', 'modal-logs', () => typeof switchLogTab !== 'undefined' ? switchLogTab('history') : null);
    setupModal('door-logs-toggle', 'modal-logs', () => typeof switchLogTab !== 'undefined' ? switchLogTab('security') : null);
    setupModal('settings-toggle', 'modal-settings');

    // Backdrop click to close
    document.querySelectorAll('.fixed.inset-0').forEach(modal => {
        modal.addEventListener('click', (e) => {
            if(e.target === modal) window.closeModals();
        });
    });
});
</script>