<div id="modal-theme" class="fixed inset-0 bg-black/80 backdrop-blur-sm z-50 flex items-center justify-center hidden">
    <div class="glass-panel w-full max-w-2xl p-8 rounded-3xl gap-6 m-6 border border-white/10">
        <div class="flex justify-between items-center mb-6">
            <h2 class="modal-title"><i id="theme-icon-modal" data-lucide="moon" class="modal-title-icon"></i> Theme Settings</h2>
            <button onclick="document.getElementById('modal-theme').classList.add('hidden')" class="p-2 hover:bg-white/10 rounded-lg"><i data-lucide="x"></i></button>
        </div>
        <div class="flex flex-col gap-4 text-lg font-bold">
            <button onclick="document.documentElement.classList.remove('dark')" class="p-4 rounded-xl border border-white/10 hover:bg-white/10">Light Mode</button>
            <button onclick="document.documentElement.classList.add('dark')" class="p-4 rounded-xl border border-white/10 hover:bg-white/10">Dark Mode</button>
        </div>
    </div>
</div>