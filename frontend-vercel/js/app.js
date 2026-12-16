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

const AVAILABLE_MENU_IMAGES = [
    'Nasi-Goreng-Spesial.jpg',
    'ayam-geprek.jpg',
    'mie-ayam-bakso.jpg',
    'soto-ayam.jpg',
    'bakso-urat.jpg',
    'sate-ayam.jpg',
    'dimsum.jpg',
    'french-fries.jpg',
    'tiramisu.jpg',
    'chocolate-lava.jpg',
    'matcha-latte.jpg',
    'cappuccino.jpg',
    'kopi-susu.jpg',
    'es-teh-manis.jpg',
    'es-jeruk.jpg'
];

function isAdminUser() {
    return (localStorage.getItem('role') || '').toLowerCase() === 'admin';
}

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
                    <button onclick="closeApiModal()" class="p-1.5 rounded-lg text-stone-400 hover:text-stone-700 hover:bg-stone-100">✕</button>
                </div>
                <p class="text-xs text-stone-500 leading-relaxed mb-4">
                    Masukkan URL Gateway Docker Anda (contoh: <code class="bg-stone-100 px-1.5 py-0.5 rounded text-stone-800">http://localhost:8000</code> atau URL ngrok).
                </p>
                <input id="apiUrlInput" type="url" placeholder="https://gracie-lacunose-jon.ngrok-free.dev"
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

function closeApiModal() { document.getElementById('apiConfigModal')?.classList.add('hidden'); }
function saveApiUrl() { setApiBase(document.getElementById('apiUrlInput').value); closeApiModal(); showToast('URL Server diperbarui!', 'success'); setTimeout(() => window.location.reload(), 500); }
function resetApiUrl() { setApiBase(''); closeApiModal(); showToast('URL Server dikembalikan ke default.', 'info'); setTimeout(() => window.location.reload(), 500); }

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

/* ==================== WISHLIST SYSTEM ==================== */
function getWishlist() {
    try { return JSON.parse(localStorage.getItem('atelier_wishlist') || '[]'); } catch (_) { return []; }
}
function isWishlisted(menuId) {
    return getWishlist().includes(Number(menuId));
}
function toggleWishlist(menuId) {
    const id = Number(menuId);
    let list = getWishlist();
    if (list.includes(id)) {
        list = list.filter(i => i !== id);
        showToast('Dihapus dari favorit.', 'info');
    } else {
        list.push(id);
        showToast('Ditambahkan ke favorit ♥', 'success');
    }
    localStorage.setItem('atelier_wishlist', JSON.stringify(list));
    return list.includes(id);
}

/* ==================== CART & BACKEND ORDER SYSTEM ==================== */
function getCart() {
    try { return JSON.parse(localStorage.getItem('atelier_cart') || '[]'); } catch (_) { return []; }
}
function saveCart(cart) {
    localStorage.setItem('atelier_cart', JSON.stringify(cart));
    updateCartBadge();
}
function addToCart(item) {
    if (!item || !item.id) return;
    if (item.is_available === false) {
        showToast('Maaf, menu ini sedang habis.', 'error');
        return;
    }
    const cart = getCart();
    const existing = cart.find(c => c.id === item.id);
    if (existing) {
        existing.qty += 1;
    } else {
        cart.push({
            id: item.id,
            name: item.name,
            price: Number(item.price) || 0,
            image: item.image || 'Nasi-Goreng-Spesial.jpg',
            qty: 1
        });
    }
    saveCart(cart);
    showToast(`${item.name} ditambahkan ke keranjang!`, 'success');
}
function updateCartQty(id, delta) {
    let cart = getCart();
    const idx = cart.findIndex(c => c.id === id);
    if (idx === -1) return;
    cart[idx].qty += delta;
    if (cart[idx].qty <= 0) cart.splice(idx, 1);
    saveCart(cart);
    renderCartDrawer();
}
function removeFromCart(id) {
    saveCart(getCart().filter(c => c.id !== id));
    renderCartDrawer();
}
function updateCartBadge() {
    const count = getCart().reduce((sum, item) => sum + item.qty, 0);
    document.querySelectorAll('.cart-badge-count').forEach(el => {
        el.textContent = count;
        el.classList.toggle('hidden', count === 0);
    });
}

function openCartDrawer() {
    let drawer = document.getElementById('cartDrawerRoot');
    if (!drawer) {
        drawer = document.createElement('div');
        drawer.id = 'cartDrawerRoot';
        drawer.className = 'fixed inset-0 z-[95] hidden';
        drawer.innerHTML = `
            <div onclick="closeCartDrawer()" class="fixed inset-0 bg-stone-900/40 backdrop-blur-xs"></div>
            <div class="fixed inset-y-0 right-0 w-full max-w-md bg-white shadow-2xl border-l border-stone-200 flex flex-col z-10">
                <div class="h-16 px-6 border-b border-stone-100 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-stone-900 text-base">Keranjang Pesanan</h3>
                        <p class="text-[11px] text-stone-400">Atelier Rasa Dining Order</p>
                    </div>
                    <button onclick="closeCartDrawer()" class="p-2 rounded-xl text-stone-400 hover:text-stone-700 hover:bg-stone-100">✕</button>
                </div>
                <div id="cartItemsList" class="flex-1 overflow-y-auto p-6 space-y-4"></div>
                <div class="p-6 border-t border-stone-100 bg-stone-50/70 space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-stone-600 mb-1">Nomor Meja / Catatan Pesanan</label>
                        <input id="cartOrderNote" type="text" placeholder="Contoh: Meja 04, tanpa pedas"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-stone-200 text-sm outline-none focus:border-amber-600">
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-stone-500">Total Pembayaran</span>
                        <span id="cartTotalAmount" class="text-xl font-extrabold text-stone-900">Rp 0</span>
                    </div>
                    <button id="checkoutSubmitBtn" onclick="checkoutCart()" class="w-full py-3.5 rounded-xl bg-stone-900 hover:bg-amber-700 text-white text-sm font-semibold shadow-xs transition-colors">
                        Pesan Sekarang
                    </button>
                </div>
            </div>
        `;
        document.body.appendChild(drawer);
    }
    renderCartDrawer();
    drawer.classList.remove('hidden');
}

function closeCartDrawer() { document.getElementById('cartDrawerRoot')?.classList.add('hidden'); }

function renderCartDrawer() {
    const list = document.getElementById('cartItemsList');
    const totalEl = document.getElementById('cartTotalAmount');
    if (!list || !totalEl) return;

    const cart = getCart();
    if (cart.length === 0) {
        list.innerHTML = `
            <div class="text-center py-12">
                <div class="w-12 h-12 rounded-2xl bg-stone-100 text-stone-400 flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <p class="text-sm font-semibold text-stone-700">Keranjang masih kosong</p>
                <p class="text-xs text-stone-400 mt-1">Pilih hidangan favorit Anda dari Katalog Menu.</p>
            </div>
        `;
        totalEl.textContent = 'Rp 0';
        return;
    }

    let total = 0;
    list.innerHTML = cart.map(item => {
        total += item.price * item.qty;
        return `
            <div class="flex items-center gap-3.5 p-3 rounded-2xl bg-stone-50 border border-stone-200/70">
                <img src="/images/${item.image}" alt="${item.name}" class="w-16 h-16 rounded-xl object-cover shrink-0 bg-stone-200">
                <div class="min-w-0 flex-1">
                    <h4 class="text-sm font-bold text-stone-900 truncate">${item.name}</h4>
                    <p class="text-xs font-semibold text-amber-700 mt-0.5">Rp ${item.price.toLocaleString('id-ID')}</p>
                    <div class="flex items-center gap-2 mt-2">
                        <button onclick="updateCartQty(${item.id}, -1)" class="w-6 h-6 rounded-lg bg-white border border-stone-200 text-stone-700 text-xs font-bold hover:bg-stone-100">-</button>
                        <span class="text-xs font-bold text-stone-900 w-5 text-center">${item.qty}</span>
                        <button onclick="updateCartQty(${item.id}, 1)" class="w-6 h-6 rounded-lg bg-white border border-stone-200 text-stone-700 text-xs font-bold hover:bg-stone-100">+</button>
                    </div>
                </div>
                <button onclick="removeFromCart(${item.id})" class="p-1.5 text-stone-400 hover:text-rose-600 text-xs">Hapus</button>
            </div>
        `;
    }).join('');

    totalEl.textContent = 'Rp ' + total.toLocaleString('id-ID');
}

async function checkoutCart() {
    const cart = getCart();
    if (cart.length === 0) {
        showToast('Keranjang Anda masih kosong.', 'error');
        return;
    }
    const btn = document.getElementById('checkoutSubmitBtn');
    const note = (document.getElementById('cartOrderNote')?.value || '').trim();
    const total = cart.reduce((sum, i) => sum + i.price * i.qty, 0);
    const userName = localStorage.getItem('user_name') || 'Guest';

    if (btn) { btn.disabled = true; btn.textContent = 'Mengirim Pesanan...'; }

    try {
        const { ok, data } = await apiFetch('/project/orders', {
            method: 'POST',
            body: JSON.stringify({
                user_name: userName,
                table_note: note || '-',
                items: cart,
                total_price: total
            })
        });

        const order = (ok && data.data) ? data.data : {
            order_code: 'ORD-' + Date.now().toString().slice(-5),
            user_name: userName,
            table_note: note || '-',
            items: cart,
            total_price: total,
            status: 'Diproses'
        };

        saveCart([]);
        closeCartDrawer();
        showReceiptModal(order);
        showToast(`Pesanan ${order.order_code} berhasil dibuat!`, 'success');
    } catch (_) {
        showToast('Gagal mengirim pesanan ke server Docker.', 'error');
    } finally {
        if (btn) { btn.disabled = false; btn.textContent = 'Pesan Sekarang'; }
    }
}

function showReceiptModal(order) {
    let modal = document.getElementById('receiptModalRoot');
    if (!modal) {
        modal = document.createElement('div');
        modal.id = 'receiptModalRoot';
        modal.className = 'fixed inset-0 z-[98] bg-stone-900/50 backdrop-blur-xs flex items-center justify-center p-4';
        document.body.appendChild(modal);
    }

    const itemsHtml = (order.items || []).map(i => `
        <div class="flex justify-between text-xs py-1.5 border-b border-dashed border-stone-200">
            <span class="text-stone-700">${i.name} <strong class="text-stone-900">x${i.qty}</strong></span>
            <span class="font-semibold text-stone-900">Rp ${(Number(i.price) * Number(i.qty)).toLocaleString('id-ID')}</span>
        </div>
    `).join('');

    modal.innerHTML = `
        <div class="bg-white rounded-3xl border border-stone-200 w-full max-w-md p-6 sm:p-8 shadow-2xl">
            <div class="text-center pb-5 border-b border-stone-100">
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                </div>
                <span class="text-[11px] font-bold uppercase tracking-widest text-amber-700">Struk Digital</span>
                <h3 class="text-xl font-extrabold text-stone-900 mt-1">${order.order_code}</h3>
                <p class="text-xs text-stone-400 mt-0.5">Pemesan: ${order.user_name} • ${order.table_note || '-'}</p>
            </div>
            <div class="py-4 space-y-1 max-h-56 overflow-y-auto">${itemsHtml}</div>
            <div class="pt-4 border-t border-stone-200 flex items-center justify-between">
                <span class="text-sm font-semibold text-stone-600">Total Bayar</span>
                <span class="text-xl font-extrabold text-amber-700">Rp ${Number(order.total_price).toLocaleString('id-ID')}</span>
            </div>
            <div class="mt-6 flex gap-2.5">
                <a href="/orders-page" class="flex-1 text-center py-2.5 rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-800 text-xs font-semibold">Lihat Pesanan</a>
                <button onclick="document.getElementById('receiptModalRoot').classList.add('hidden')" class="flex-1 py-2.5 rounded-xl bg-stone-900 hover:bg-amber-700 text-white text-xs font-semibold">Selesai</button>
            </div>
        </div>
    `;
    modal.classList.remove('hidden');
}

document.addEventListener('DOMContentLoaded', updateCartBadge);
