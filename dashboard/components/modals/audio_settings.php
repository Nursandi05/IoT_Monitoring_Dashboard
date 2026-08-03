<div id="modal-audio" class="fixed inset-0 bg-black/80 backdrop-blur-sm z-50 flex items-center justify-center hidden">
    <div class="glass-panel w-full max-w-2xl p-8 rounded-3xl gap-6 m-6 border border-white/10">
        <div class="flex justify-between items-center mb-6">
            <h2 class="modal-title"><i data-lucide="volume-2" class="modal-title-icon icon-orange"></i> Audio Settings</h2>
            <button onclick="document.getElementById('modal-audio').classList.add('hidden')" class="p-2 hover:bg-white/10 rounded-lg"><i data-lucide="x"></i></button>
        </div>
        <div class="flex justify-between items-center text-lg">
            <span class="font-medium">Alarm Mute</span>
            <button id="mute-toggle-modal" class="p-3 bg-white/10 rounded-lg hover:bg-white/20"><i data-lucide="bell" id="mute-icon-modal"></i></button>
        </div>
    </div>
</div>

<script>
window.addEventListener('DOMContentLoaded', () => {
    const btn = document.getElementById('mute-toggle-modal');
    const audio = document.getElementById('alarm-audio');
    if(btn) {
        btn.addEventListener('click', () => {
            if (audio) {
                audio.muted = !audio.muted;
                const icon = document.getElementById('mute-icon-modal');
                if (icon) {
                    icon.setAttribute('data-lucide', audio.muted ? 'bell-off' : 'bell');
                    lucide.createIcons();
                }
            }
        });
    }
});
</script>