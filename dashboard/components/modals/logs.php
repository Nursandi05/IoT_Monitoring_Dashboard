<div id="modal-logs" class="fixed inset-0 bg-black/80 backdrop-blur-sm z-50 flex items-center justify-center hidden">
    <div class="glass-panel w-full max-w-[95%] h-[85vh] flex flex-col p-8 rounded-3xl gap-6 m-6 border transition-all duration-300">
        <!-- Modal Header & Navigation -->
        <div class="flex flex-col md:flex-row justify-between items-center pb-4 border-b border-white/10 gap-6">
            <div class="flex items-center gap-6">
                <h2 class="modal-title flex items-center gap-2"><i data-lucide="database" class="w-8 h-8 icon-blue"></i>Logs</h2>
                <div class="flex bg-white/5 p-1 rounded-xl border border-white/10">
                    <button onclick="switchLogTab('history')" id="tab-history" class="log-tab-btn active px-6 py-2 rounded-lg font-bold transition-all text-sm uppercase">History Logs</button>
                    <button onclick="switchLogTab('security')" id="tab-security" class="log-tab-btn px-6 py-2 rounded-lg font-bold transition-all text-sm uppercase opacity-50">Security Logs</button>
                    <button onclick="switchLogTab('alerts')" id="tab-alerts" class="log-tab-btn px-6 py-2 rounded-lg font-bold transition-all text-sm uppercase opacity-50">System Alerts</button>
                </div>
            </div>

            <!-- Universal Actions (Filters & Exports) -->
            <div id="log-actions-container" class="flex flex-wrap items-center gap-4">
                <div id="log-filters" class="flex items-center gap-4">
                    <div class="flex items-center gap-3 bg-white/5 p-2 px-4 rounded-lg border border-white/10">
                        <span class="text-xs font-bold opacity-50 uppercase">Start</span>
                        <input type="date" id="filter-start" class="bg-transparent text-sm outline-none font-bold" style="color: var(--text-color)">
                    </div>
                    <div class="flex items-center gap-3 bg-white/5 p-2 px-4 rounded-lg border border-white/10">
                        <span class="text-xs font-bold opacity-50 uppercase">End</span>
                        <input type="date" id="filter-end" class="bg-transparent text-sm outline-none font-bold" style="color: var(--text-color)">
                    </div>
                    <button id="export-excel" class="p-3 bg-emerald-600/20 text-emerald-400 rounded-lg hover:bg-emerald-600/40 transition-all" title="Export Excel">
                        <i data-lucide="file-spreadsheet" class="w-5 h-5"></i>
                    </button>
                    <button id="export-pdf" class="p-3 bg-red-600/20 text-red-400 rounded-lg hover:bg-red-600/40 transition-all" title="Export PDF">
                        <i data-lucide="file-text" class="w-5 h-5"></i>
                    </button>
                </div>
                
                <button id="refresh-logs-btn" class="p-3 bg-blue-600/20 text-blue-400 rounded-lg hover:bg-blue-600/40 transition-all">
                    <i data-lucide="refresh-cw" class="w-5 h-5"></i>
                </button>
                <button onclick="document.getElementById('modal-logs').classList.add('hidden')" class="p-3 hover:bg-white/10 rounded-lg opacity-50 hover:opacity-100 transition-all"><i data-lucide="x" class="w-6 h-6"></i></button>
            </div>
        </div>

        <!-- Log Content Area -->
        <div class="flex-1 overflow-hidden flex flex-col">
            <!-- 1. History Logs Table -->
            <div id="section-history" class="log-section flex-1 overflow-y-auto custom-scrollbar">
                <table class="w-full text-left border-collapse border border-white/10 glass-panel">
                    <thead class="sticky top-0 z-10 bg-zinc-900/50 backdrop-blur-md">
                        <tr class="border-b border-white/10 font-black uppercase tracking-wider text-base opacity-70">
                            <th class="p-3 border-r border-white/10">Timestamp</th>
                            <th class="p-3 border-r border-white/10 text-center">Room Temperature</th>
                            <th class="p-3 border-r border-white/10 text-center">Room Humidity</th>
                            <th class="p-3 border-r border-white/10 text-center">Room Smoke (PPM)</th>
                            <th class="p-3 border-r border-white/10 text-center">Server Tower Power (A)</th>
                            <th class="p-3 border-r border-white/10 text-center text-blue-400">Rack Temperature</th>
                            <th class="p-3 border-r border-white/10 text-center text-blue-400">Rack Humidity</th>
                            <th class="p-3 border-r border-white/10 text-center text-blue-400">Rack Smoke (PPM)</th>
                            <th class="p-3 text-center text-blue-400">Server Rack Power (A)</th>
                        </tr>
                    </thead>
                    <tbody id="container-history"></tbody>
                </table>
            </div>

            <!-- 2. Security Logs Table -->
            <div id="section-security" class="log-section hidden flex-1 overflow-y-auto custom-scrollbar">
                <table class="w-full text-left border-collapse border border-white/10 glass-panel">
                    <thead class="sticky top-0 z-10 bg-zinc-900/50 backdrop-blur-md">
                        <tr class="border-b border-white/10 font-black uppercase tracking-wider text-base opacity-70">
                            <th class="p-4 border-r border-white/10">Timestamp</th>
                            <th class="p-4 border-r border-white/10">Username</th>
                            <th class="p-4 border-r border-white/10">Subject</th>
                            <th class="p-4 border-r border-white/10">Purpose</th>
                            <th class="p-4 border-r border-white/10">Detailed Info</th>
                            <th class="p-4 border-r border-white/10">Session End</th>
                            <th class="p-4">Status</th>
                        </tr>
                    </thead>
                    <tbody id="container-security"></tbody>
                </table>
            </div>

            <!-- 3. System Alerts Table -->
            <div id="section-alerts" class="log-section hidden flex-1 overflow-y-auto custom-scrollbar">
                <table class="w-full text-left border-collapse border border-white/10 glass-panel">
                    <thead class="sticky top-0 z-10 bg-zinc-900/50 backdrop-blur-md">
                        <tr class="border-b border-white/10 font-black uppercase tracking-wider text-base opacity-70">
                            <th class="p-4 border-r border-white/10">Timestamp</th>
                            <th class="p-4 border-r border-white/10">Category</th>
                            <th class="p-4 border-r border-white/10">Node</th>
                            <th class="p-4 border-r border-white/10">Message</th>
                            <th class="p-4">Status</th>
                        </tr>
                    </thead>
                    <tbody id="container-alerts"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
.log-tab-btn.active { background: rgba(59, 130, 246, 0.2); color: #60a5fa; opacity: 1; }
.log-section { height: 100%; }
input[type="date"]::-webkit-calendar-picker-indicator {
    filter: invert(var(--calendar-invert));
}
</style>

<script>
let currentActiveTab = 'history';

// Function to switch between tabs
function switchLogTab(tab) {
    currentActiveTab = tab;
    
    // Update Tab Buttons
    document.querySelectorAll('.log-tab-btn').forEach(btn => {
        btn.classList.remove('active');
        btn.classList.add('opacity-50');
    });
    document.getElementById(`tab-${tab}`).classList.add('active');
    document.getElementById(`tab-${tab}`).classList.remove('opacity-50');

    // Update Sections
    document.querySelectorAll('.log-section').forEach(sec => sec.classList.add('hidden'));
    document.getElementById(`section-${tab}`).classList.remove('hidden');

    // Auto load data for the selected tab
    refreshActiveLog();
}

const refreshActiveLog = () => {
    if (currentActiveTab === 'history') loadHistoryData();
    else if (currentActiveTab === 'security') loadSecurityData();
    else if (currentActiveTab === 'alerts') loadAlertData();
};

const loadHistoryData = async () => {
    const container = document.getElementById('container-history');
    const start = document.getElementById('filter-start').value;
    const end = document.getElementById('filter-end').value;
    
    container.innerHTML = '<tr><td colspan="9" class="p-10 text-center opacity-50 italic">Fetching history...</td></tr>';
    
    try {
        const res = await secureFetch(`api/get_logs.php?type=sensor&start=${start}&end=${end}`);
        const json = await res.json();
        if (json.status === 'success' && json.data.length > 0) {
            container.innerHTML = json.data.map(log => `
                <tr class="border-b border-white/5 hover:bg-white/5 transition-all text-base font-medium">
                    <td class="p-3 border-r border-white/5 font-mono opacity-60">${log.created_at}</td>
                    <td class="p-3 border-r border-white/5 text-center">${log.room_temp}°C</td>
                    <td class="p-3 border-r border-white/5 text-center">${log.room_humi}%</td>
                    <td class="p-3 border-r border-white/5 text-center">${log.room_smoke} PPM</td>
                    <td class="p-3 border-r border-white/5 text-center">${log.current2} A</td>
                    <td class="p-3 border-r border-white/5 text-center text-blue-400 font-bold">${log.rack_temp}°C</td>
                    <td class="p-3 border-r border-white/5 text-center text-blue-400 font-bold">${log.rack_humi}%</td>
                    <td class="p-3 border-r border-white/5 text-center text-blue-400 font-bold">${log.rack_smoke} PPM</td>
                    <td class="p-3 text-center text-blue-400 font-bold">${log.current1} A</td>
                </tr>
            `).join('');
        } else container.innerHTML = `<tr><td colspan="9" class="p-10 text-center opacity-30 italic">${json.message || 'No records found.'}</td></tr>`;
    } catch (e) { container.innerHTML = '<tr><td colspan="9" class="p-10 text-center text-red-500 italic">Error loading history logs.</td></tr>'; }
};

const loadSecurityData = async () => {
    const container = document.getElementById('container-security');
    const start = document.getElementById('filter-start').value;
    const end = document.getElementById('filter-end').value;
    container.innerHTML = '<tr><td colspan="7" class="p-10 text-center opacity-50 italic">Fetching security logs...</td></tr>';
    try {
        const res = await secureFetch(`api/get_logs.php?type=door&start=${start}&end=${end}`);
        const json = await res.json();
        if (json.status === 'success' && json.data.length > 0) {
            container.innerHTML = json.data.map(log => `
                <tr class="border-b border-white/5 hover:bg-white/5 transition-all text-base">
                    <td class="p-4 border-r border-white/5 font-mono opacity-60">${log.created_at}</td>
                    <td class="p-4 border-r border-white/5 font-bold">${log.username}</td>
                    <td class="p-4 border-r border-white/5">${log.subject || '-'}</td>
                    <td class="p-4 border-r border-white/5">${log.purpose || '-'}</td>
                    <td class="p-4 border-r border-white/5 text-sm opacity-80">${log.detailed || '-'}</td>
                    <td class="p-4 border-r border-white/5 font-mono text-sm opacity-60">${log.session_end || '--:--:--'}</td>
                    <td class="p-4 font-black uppercase ${log.status === 'SUCCESS' ? 'text-emerald-500' : 'text-red-500'}">${log.status}</td>
                </tr>
            `).join('');
        } else container.innerHTML = '<tr><td colspan="7" class="p-10 text-center opacity-30 italic">No security records found.</td></tr>';
    } catch (e) { container.innerHTML = '<tr><td colspan="7" class="p-10 text-center text-red-500 italic">Error loading security logs.</td></tr>'; }
};

const loadAlertData = async () => {
    const container = document.getElementById('container-alerts');
    const start = document.getElementById('filter-start').value;
    const end = document.getElementById('filter-end').value;
    container.innerHTML = '<tr><td colspan="5" class="p-10 text-center opacity-50 italic">Fetching system alerts...</td></tr>';
    try {
        const res = await secureFetch(`api/get_logs.php?type=alert&start=${start}&end=${end}`);
        const json = await res.json();
        if (json.status === 'success' && json.data.length > 0) {
            container.innerHTML = json.data.map(log => `
                <tr class="border-b border-white/5 hover:bg-white/5 transition-all text-base">
                    <td class="p-4 border-r border-white/5 font-mono opacity-60">${log.created_at}</td>
                    <td class="p-4 border-r border-white/5 font-bold uppercase text-sm opacity-70">${log.category}</td>
                    <td class="p-4 border-r border-white/5 font-bold">${log.node_id}</td>
                    <td class="p-4 border-r border-white/5 italic">${log.message}</td>
                    <td class="p-4 font-black uppercase ${log.status === 'CRITICAL' ? 'text-red-500' : 'text-yellow-500'}">${log.status}</td>
                </tr>
            `).join('');
        } else container.innerHTML = '<tr><td colspan="5" class="p-10 text-center opacity-30 italic">No alert records found.</td></tr>';
    } catch (e) { container.innerHTML = '<tr><td colspan="5" class="p-10 text-center text-red-500 italic">Error loading alerts.</td></tr>'; }
};

window.addEventListener('DOMContentLoaded', () => {
    // Initialize Dates
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('filter-start').value = today;
    document.getElementById('filter-end').value = today;

    // Refresh Button Binding
    document.getElementById('refresh-logs-btn').onclick = refreshActiveLog;
    
    // Date Change Auto-refresh
    document.getElementById('filter-start').onchange = refreshActiveLog;
    document.getElementById('filter-end').onchange = refreshActiveLog;

    // Export Binding
    document.getElementById('export-excel').onclick = () => {
        const typeMap = { 'history': 'sensor', 'security': 'door', 'alerts': 'alert' };
        const type = typeMap[currentActiveTab];
        window.location.href = `feature/export_xlsx_pdf.php?format=xlsx&type=${type}&start=${document.getElementById('filter-start').value}&end=${document.getElementById('filter-end').value}`;
    };
    document.getElementById('export-pdf').onclick = () => {
        const typeMap = { 'history': 'sensor', 'security': 'door', 'alerts': 'alert' };
        const type = typeMap[currentActiveTab];
        window.location.href = `feature/export_xlsx_pdf.php?format=pdf&type=${type}&start=${document.getElementById('filter-start').value}&end=${document.getElementById('filter-end').value}`;
    };

});
</script>