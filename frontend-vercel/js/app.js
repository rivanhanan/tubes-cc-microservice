(function initApiParam() {
    const params = new URLSearchParams(window.location.search);
    const apiParam = params.get('api');
    if (apiParam) {
        const cleaned = apiParam.trim().replace(/\/+$/, '');
        localStorage.setItem('atelier_api_url', cleaned);
        params.delete('api');
        const newQuery = params.toString();
        const newUrl = window.location.pathname + (newQuery ? '?' + newQuery : '');
        window.history.replaceState({}, '', newUrl);
    }
})();

function getApiBase() {
    const saved = localStorage.getItem('atelier_api_url');
    const fallback = (window.ATELIER_CONFIG && window.ATELIER_CONFIG.API_URL) || 'http://localhost:8000';
    return (saved || fallback).trim().replace(/\/+$/, '');
}

function setApiBase(url) {
    const cleaned = (url || '').trim().replace(/\/+$/, '');
    if (!cleaned) {
        localStorage.removeItem('atelier_api_url');
    } else {
        localStorage.setItem('atelier_api_url', cleaned);
    }
}

async function apiFetch(path, options = {}) {
    const base = getApiBase();
    const url = `${base}/api${path.startsWith('/') ? path : '/' + path}`;
    const headers = {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'ngrok-skip-browser-warning': 'true',
        ...(options.headers || {})
    };
    const res = await fetch(url, { ...options, headers });
    const data = await res.json().catch(() => ({}));
    if (!res.ok && !data.message && !data.errors) {
        throw new Error(`HTTP ${res.status}`);
    }
    return { ok: res.ok, status: res.status, data };
}

function showToast(message, type = 'success') {
    const container = document.getElementById('toast-container');
    if (!container) return;

    const toast = document.createElement('div');
    const isSuccess = type === 'success';
    const isError = type === 'error';

    const borderClass = isSuccess ? 'border-emerald-200 bg-white' : (isError ? 'border-rose-200 bg-white' : 'border-stone-200 bg-white');
    const iconBg = isSuccess ? 'bg-emerald-50 text-emerald-600' : (isError ? 'bg-rose-50 text-rose-600' : 'bg-amber-50 text-amber-600');
    const iconSvg = isSuccess
        ? '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>'
        : (isError
            ? '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>'
            : '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 100 20 10 10 0 000-20z"/></svg>');

    toast.className = `toast-enter pointer-events-auto flex items-center gap-3 px-4 py-3.5 rounded-2xl border ${borderClass} shadow-lg shadow-stone-200/70`;
    toast.innerHTML = `
        <div class="w-8 h-8 rounded-xl ${iconBg} flex items-center justify-center shrink-0">${iconSvg}</div>
        <p class="text-sm font-medium text-stone-800 flex-1">${message}</p>
    `;
    container.appendChild(toast);

    setTimeout(() => {
        toast.style.transition = 'all 0.25s ease-out';
        toast.style.opacity = '0';
        toast.style.transform = 'translateX(16px)';
        setTimeout(() => toast.remove(), 250);
    }, 3200);
}

function toggleSidebar() {
    const sidebar = document.getElementById('appSidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    if (sidebar) sidebar.classList.toggle('-translate-x-full');
    if (backdrop) backdrop.classList.toggle('hidden');
}

function logout() {
    localStorage.removeItem('token');
    localStorage.removeItem('user_name');
    localStorage.removeItem('role');
    window.location.href = '/login-page';
}

function openApiModal() {
    let modal = document.getElementById('apiConfigModal');
    if (!modal) {
        modal = document.createElement('div');
        modal.id = 'apiConfigModal';
        modal.className = 'fixed inset-0 z-[90] bg-stone-900/45 backdrop-blur-xs flex items-center justify-center p-4';
        modal.innerHTML = `
            <div class="bg-white rounded-3xl border border-stone-200 w-full max-w-md p-6 sm:p-8 shadow-2xl">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-bold text-stone-900">Koneksi Server Docker</h2>
                    <button onclick="closeApiModal()" class="p-1.5 rounded-lg text-stone-400 hover:text-stone-700 hover:bg-stone-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <p class="text-xs text-stone-500 leading-relaxed mb-4">
                    Masukkan URL Gateway Docker Anda (contoh: <code class="bg-stone-100 px-1.5 py-0.5 rounded text-stone-800">http://localhost:8000</code> atau URL Cloudflare/ngrok tunnel).
                </p>
                <input id="apiUrlInput" type="url" placeholder="https://....trycloudflare.com"
                       class="w-full px-4 py-2.5 rounded-xl bg-stone-50 border border-stone-200 text-sm text-stone-900 outline-none focus:bg-white focus:border-amber-600 mb-4">
                <div class="flex justify-between items-center gap-2">
                    <button type="button" onclick="resetApiUrl()" class="text-xs font-semibold text-stone-500 hover:text-stone-800">Reset Default</button>
                    <div class="flex gap-2">
                        <button type="button" onclick="closeApiModal()" class="px-4 py-2 rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-700 text-xs font-semibold">Batal</button>
                        <button type="button" onclick="saveApiUrl()" class="px-4 py-2 rounded-xl bg-stone-900 hover:bg-amber-700 text-white text-xs font-semibold">Simpan & Muat Ulang</button>
                    </div>
                </div>
            </div>
        `;
        document.body.appendChild(modal);
    }
    document.getElementById('apiUrlInput').value = getApiBase();
    modal.classList.remove('hidden');
}

function closeApiModal() {
    const modal = document.getElementById('apiConfigModal');
    if (modal) modal.classList.add('hidden');
}

function saveApiUrl() {
    const val = document.getElementById('apiUrlInput').value;
    setApiBase(val);
    closeApiModal();
    showToast('URL Server diperbarui!', 'success');
    setTimeout(() => window.location.reload(), 500);
}

function resetApiUrl() {
    setApiBase('');
    closeApiModal();
    showToast('URL Server dikembalikan ke default.', 'info');
    setTimeout(() => window.location.reload(), 500);
}

async function checkServerHealth(badgeId) {
    const el = document.getElementById(badgeId);
    if (!el) return;
    try {
        const res = await fetch(`${getApiBase()}/api/health`, {
            headers: { 'Accept': 'application/json', 'ngrok-skip-browser-warning': 'true' }
        });
        if (res.ok) {
            el.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span><span>Docker Online</span>';
            el.className = 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold cursor-pointer hover:bg-emerald-100 transition-colors';
            return;
        }
    } catch (_) {}
    el.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span><span>Server Offline</span>';
    el.className = 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold cursor-pointer hover:bg-rose-100 transition-colors';
}
