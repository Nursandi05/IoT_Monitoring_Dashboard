<div id="modal-qr" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center hidden p-6">
    <div class="glass-panel w-[90%] max-w-6xl p-16 rounded-[4rem] flex flex-col items-center gap-12 border border-white/10 relative shadow-[0_0_150px_rgba(168,85,247,0.2)] bg-white dark:bg-zinc-950">
        
        <div class="flex flex-col items-center text-center gap-4">
            <h2 class="text-6xl font-black tracking-tighter uppercase text-zinc-900 dark:text-white flex items-center gap-6">
                <i data-lucide="qr-code" class="w-20 h-20 text-purple-500"></i>
                MTI Access Protocol
            </h2>
            <p class="text-sm font-bold uppercase tracking-[0.5em] opacity-40 text-zinc-500 dark:text-white">Authorized Access Validation</p>
        </div>
        
        <!-- QR Canvas (MAXIMIZED) -->
        <div class="p-10 bg-white rounded-[3rem] shadow-2xl border-8 border-zinc-100 dark:border-zinc-800">
            <div id="qrcode-canvas" class="min-h-[600px] min-w-[600px] flex items-center justify-center"></div>
        </div>
        
        <!-- Scan Instruction & Progress Bar Container -->
        <div class="w-full max-w-3xl space-y-6">
            <p class="font-black text-4xl text-zinc-900 dark:text-white tracking-tight text-center uppercase">Scan to Unlock Door</p>
            <div class="w-full bg-zinc-200 dark:bg-zinc-800 rounded-full h-6 overflow-hidden p-1.5 border border-zinc-300 dark:border-white/5">
                <div id="qr-progress" class="h-full bg-blue-500 rounded-full w-full"></div>
            </div>
            <div class="text-center">
                <span id="qr-timer-text" class="font-mono font-black text-6xl text-blue-500">30s</span>
            </div>
        </div>
    </div>
</div>

<!-- Modal Success Access (MAXIMIZED) -->
<div id="modal-success" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center hidden p-6">
    <div class="glass-panel w-[90%] max-w-6xl p-16 rounded-[4rem] flex flex-col items-center gap-12 border border-white/10 relative shadow-[0_0_150px_rgba(16,185,129,0.25)] bg-white dark:bg-zinc-950 text-center">
        
        <div class="flex flex-col items-center text-center gap-4">
            <div class="w-36 h-36 rounded-full bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center text-emerald-500 shadow-[0_0_80px_rgba(16,185,129,0.3)] mb-4">
                <i data-lucide="check-circle" class="w-24 h-24"></i>
            </div>
            <h2 class="text-6xl font-black tracking-tighter uppercase text-emerald-500 flex items-center gap-6">
                Akses Pintu Diterima
            </h2>
            <p class="text-sm font-bold uppercase tracking-[0.5em] opacity-40 text-zinc-500 dark:text-white">Access Granted Successfully</p>
        </div>
        
        <div class="flex flex-col items-center gap-4">
            <p id="success-user-name" class="font-black text-6xl text-zinc-900 dark:text-white tracking-tight uppercase"></p>
            <p class="text-3xl text-zinc-500 dark:text-zinc-400 font-medium">Pintu telah dibuka. Silakan masuk.</p>
        </div>
    </div>
</div>

<script>
// Initialize QRCode with maximized size
const qrCode = new QRCode(document.getElementById("qrcode-canvas"), {
    width: 600,
    height: 600,
    colorDark: "#000000",
    colorLight: "#ffffff",
    correctLevel: QRCode.CorrectLevel.H
});

const fetchAndRenderQR = async () => {
    const prog = document.getElementById('qr-progress');
    const timerText = document.getElementById('qr-timer-text');
    const canvas = document.getElementById('qrcode-canvas');
    const t = getThresholds();
    const durationSec = t.qrDuration || 30;
    
    try {
        const response = await window.secureFetch(`api/door_system.php?act=generate&token_id=MTI-ADMIN-CORE&device_id=DASHBOARD-STATION&duration=${durationSec}`);
        const data = await response.json();
        
        if (data.status === 'success' && data.jti && data.jti.length > 0) {
            document.getElementById('qrcode-canvas').classList.remove('opacity-20');
            qrCode.clear();
            // Use only the JTI part of the data to keep the QR code size manageable
            qrCode.makeCode(data.jti); 
            
            // 1. Reset Bar Visuals Immediately
            prog.style.transition = 'none';
            prog.style.width = '100%';
            timerText.innerText = durationSec + 's';

            // 2. Start Animation (Small delay to allow CSS reset)
            setTimeout(() => {
                prog.style.transition = `width ${durationSec}s linear`;
                prog.style.width = '0%';
            }, 50);

            // 3. Countdown & Auto-close Logic
            let timeLeft = durationSec;
            if(window.qrCountdownInterval) clearInterval(window.qrCountdownInterval);
            window.qrCountdownInterval = setInterval(() => {
                timeLeft--;
                if(timeLeft >= 0) {
                    timerText.innerText = timeLeft + 's';
                } else {
                    clearInterval(window.qrCountdownInterval);
                    window.closeModals(); // Auto-close when time is up
                }
            }, 1000);
        } else {
            console.error("QR Data error or JTI missing:", data);
            canvas.innerHTML = `
                <div class="flex flex-col items-center justify-center h-[600px] w-[600px] text-red-500 gap-6">
                    <i data-lucide="alert-circle" class="w-24 h-24"></i>
                    <p class="font-black uppercase text-center text-lg">Protocol Error:<br>${data.message || 'Invalid QR Data'}</p>
                </div>
            `;
            lucide.createIcons();
        }
    } catch (e) {
        console.error("QR Generation failed", e);
        canvas.innerHTML = `<p class="text-red-500 font-bold text-2xl">Network Error</p>`;
    }
};

// Global function to close modals safely
if (typeof window.closeModals !== 'function') {
    window.closeModals = () => {
        document.querySelectorAll('.fixed.inset-0').forEach(m => m.classList.add('hidden'));
        if(window.qrInterval) clearInterval(window.qrInterval);
        if(window.qrCountdownInterval) clearInterval(window.qrCountdownInterval);
    };
}

// Function to trigger large success modal
window.showSuccessModal = (name) => {
    // 1. Close any open modals (including QR modal)
    window.closeModals();
    
    // 2. Set username in success modal
    const nameEl = document.getElementById('success-user-name');
    if (nameEl) {
        nameEl.innerText = `Halo, ${name}!`;
    }
    
    // 3. Show success modal
    const modalSuccess = document.getElementById('modal-success');
    if (modalSuccess) {
        modalSuccess.classList.remove('hidden');
        lucide.createIcons();
        
        // 4. Auto-close success modal after 5 seconds
        setTimeout(() => {
            modalSuccess.classList.add('hidden');
        }, 5000);
    }
};
</script>