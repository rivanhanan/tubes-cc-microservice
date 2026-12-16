<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard — Atelier Rasa')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-up {
            animation: fadeUp 0.45s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        @keyframes toastIn {
            from { opacity: 0; transform: translateX(20px) scale(0.96); }
            to { opacity: 1; transform: translateX(0) scale(1); }
        }
        .toast-enter {
            animation: toastIn 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        @keyframes modalIn {
            from { opacity: 0; transform: scale(0.96) translateY(8px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }
        .modal-enter {
            animation: modalIn 0.25s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-stone-50 text-stone-900 antialiased selection:bg-amber-100 selection:text-amber-900">

    <script>
        const _authToken = localStorage.getItem('token');
        if (!_authToken) {
            window.location.href = '/login-page';
        }
    </script>

    <!-- Toast Container -->
    <div id="toast-container" class="fixed top-5 right-5 z-[100] flex flex-col gap-2.5 max-w-sm w-full pointer-events-none px-4 sm:px-0"></div>

    <!-- Mobile Sidebar Backdrop -->
    <div id="sidebarBackdrop" onclick="toggleSidebar()" class="fixed inset-0 bg-stone-900/30 backdrop-blur-xs z-40 hidden lg:hidden transition-opacity"></div>

    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside id="appSidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-stone-200/80 flex flex-col transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-out">
            <!-- Brand -->
            <div class="h-16 px-6 flex items-center justify-between border-b border-stone-100">
                <a href="/" class="flex items-center gap-2.5 group">
                    <div class="w-9 h-9 rounded-xl bg-stone-900 text-white flex items-center justify-center shadow-sm group-hover:bg-amber-700 transition-colors duration-300">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                    </div>
                    <div>
                        <span class="font-bold text-stone-900 tracking-tight text-base block leading-none">Atelier Rasa</span>
                        <span class="text-[11px] font-medium text-stone-400">Culinary Suite</span>
                    </div>
                </a>
                <button onclick="toggleSidebar()" class="lg:hidden p-1.5 rounded-lg text-stone-400 hover:text-stone-700 hover:bg-stone-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 px-4 py-6 space-y-1.5 overflow-y-auto">
                <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-stone-400 mb-3">Menu Utama</p>

                <a id="navDashboardLink" href="/dashboard"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->is('dashboard') || request()->is('dashboard-user') ? 'bg-stone-900 text-white shadow-sm' : 'text-stone-600 hover:bg-stone-100 hover:text-stone-900' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Dashboard</span>
                </a>

                <a href="/categories-page"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->is('categories-page') ? 'bg-stone-900 text-white shadow-sm' : 'text-stone-600 hover:bg-stone-100 hover:text-stone-900' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                    <span>Categories</span>
                </a>

                <a href="/menus-page"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->is('menus-page') ? 'bg-stone-900 text-white shadow-sm' : 'text-stone-600 hover:bg-stone-100 hover:text-stone-900' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    <span>Menu Catalog</span>
                </a>

                <a href="/recipes-page"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->is('recipes-page') ? 'bg-stone-900 text-white shadow-sm' : 'text-stone-600 hover:bg-stone-100 hover:text-stone-900' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                    <span>Recipe Guide</span>
                </a>

                <a href="/orders-page"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->is('orders-page') ? 'bg-stone-900 text-white shadow-sm' : 'text-stone-600 hover:bg-stone-100 hover:text-stone-900' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Pesanan</span>
                </a>

                <div class="pt-4 mt-4 border-t border-stone-100">
                    <a href="/"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-stone-600 hover:bg-stone-100 hover:text-stone-900 transition-all duration-200">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9"/></svg>
                        <span>Landing Page</span>
                    </a>
                </div>
            </nav>

            <!-- User Footer -->
            <div class="p-4 border-t border-stone-100">
                <div class="flex items-center gap-3 p-2.5 rounded-xl bg-stone-50 border border-stone-200/60">
                    <div id="sidebarAvatar" class="w-9 h-9 rounded-full bg-amber-100 text-amber-800 font-bold text-sm flex items-center justify-center shrink-0">
                        U
                    </div>
                    <div class="min-w-0 flex-1">
                        <p id="sidebarUserName" class="text-sm font-semibold text-stone-900 truncate">User</p>
                        <p id="sidebarUserRole" class="text-[11px] font-medium text-stone-500 uppercase tracking-wide">MEMBER</p>
                    </div>
                    <button onclick="logout()" title="Logout" class="p-2 rounded-lg text-stone-400 hover:text-rose-600 hover:bg-rose-50 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </button>
                </div>
            </div>
        </aside>

        <!-- Main Content Wrapper -->
        <div class="flex-1 lg:pl-64 flex flex-col min-w-0">
            <!-- Topbar -->
            <header class="sticky top-0 z-30 h-16 bg-white/85 backdrop-blur-md border-b border-stone-200/80 px-4 sm:px-8 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button onclick="toggleSidebar()" class="lg:hidden p-2 rounded-xl border border-stone-200 text-stone-600 hover:bg-stone-100 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <h2 class="text-base sm:text-lg font-bold text-stone-900 truncate">@yield('page_title', 'Dashboard')</h2>
                </div>

                <div class="flex items-center gap-3">
                    <button id="cartTopbarBtn" onclick="openCartDrawer()" class="hidden relative inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-amber-50 hover:bg-amber-100 border border-amber-200 text-amber-800 text-xs sm:text-sm font-semibold transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        <span>Keranjang</span>
                        <span class="cart-badge-count hidden px-1.5 py-0.5 rounded-full bg-stone-900 text-white text-[10px] font-bold">0</span>
                    </button>
                    <span id="topbarRoleBadge" class="hidden sm:inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200/80">
                        USER
                    </span>
                    <button onclick="logout()" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs sm:text-sm font-medium text-stone-600 hover:text-rose-600 hover:bg-rose-50 border border-stone-200 hover:border-rose-200 transition-all duration-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        <span class="hidden sm:inline">Keluar</span>
                    </button>
                </div>
            </header>

            <!-- Page Body -->
            <main class="flex-1 p-4 sm:p-8 max-w-7xl w-full mx-auto">
                @yield('content')
            </main>

            <footer class="border-t border-stone-200/70 py-5 px-4 sm:px-8 text-center sm:text-left">
                <div class="max-w-7xl mx-auto flex flex-col sm:flex-row justify-between items-center gap-2 text-xs text-stone-400">
                    <p>© 2026 Atelier Rasa — Laravel Microservices System</p>
                    <p>Telkom University • Cloud Computing</p>
                </div>
            </footer>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('appSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }

        function logout() {
            localStorage.removeItem('token');
            localStorage.removeItem('user_name');
            localStorage.removeItem('role');
            window.location.href = '/login-page';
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
            if (existing) existing.qty += 1;
            else cart.push({ id: item.id, name: item.name, price: Number(item.price) || 0, image: item.image || 'Nasi-Goreng-Spesial.jpg', qty: 1 });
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
                            <div><h3 class="font-bold text-stone-900 text-base">Keranjang Pesanan</h3><p class="text-[11px] text-stone-400">Atelier Rasa Dining Order</p></div>
                            <button onclick="closeCartDrawer()" class="p-2 rounded-xl text-stone-400 hover:text-stone-700 hover:bg-stone-100">✕</button>
                        </div>
                        <div id="cartItemsList" class="flex-1 overflow-y-auto p-6 space-y-4"></div>
                        <div class="p-6 border-t border-stone-100 bg-stone-50/70 space-y-4">
                            <div>
                                <label class="block text-xs font-semibold text-stone-600 mb-1">Nomor Meja / Catatan Pesanan</label>
                                <input id="cartOrderNote" type="text" placeholder="Contoh: Meja 04, tanpa pedas" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-stone-200 text-sm outline-none focus:border-amber-600">
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-medium text-stone-500">Total Pembayaran</span>
                                <span id="cartTotalAmount" class="text-xl font-extrabold text-stone-900">Rp 0</span>
                            </div>
                            <button id="checkoutSubmitBtn" onclick="checkoutCart()" class="w-full py-3.5 rounded-xl bg-stone-900 hover:bg-amber-700 text-white text-sm font-semibold shadow-xs transition-colors">Pesan Sekarang</button>
                        </div>
                    </div>
                `;
                document.body.appendChild(drawer);
            }
            renderCartDrawer();
            drawer.classList.remove('hidden');
        }
        function closeCartDrawer() { const d = document.getElementById('cartDrawerRoot'); if (d) d.classList.add('hidden'); }
        function renderCartDrawer() {
            const list = document.getElementById('cartItemsList');
            const totalEl = document.getElementById('cartTotalAmount');
            if (!list || !totalEl) return;
            const cart = getCart();
            if (cart.length === 0) {
                list.innerHTML = '<div class="text-center py-12"><p class="text-sm font-semibold text-stone-700">Keranjang masih kosong</p><p class="text-xs text-stone-400 mt-1">Pilih hidangan favorit Anda dari Katalog Menu.</p></div>';
                totalEl.textContent = 'Rp 0';
                return;
            }
            let total = 0;
            list.innerHTML = cart.map(item => {
                total += item.price * item.qty;
                return `<div class="flex items-center gap-3.5 p-3 rounded-2xl bg-stone-50 border border-stone-200/70">
                    <img src="/images/${item.image}" alt="${item.name}" class="w-16 h-16 rounded-xl object-cover shrink-0 bg-stone-200">
                    <div class="min-w-0 flex-1">
                        <h4 class="text-sm font-bold text-stone-900 truncate">${item.name}</h4>
                        <p class="text-xs font-semibold text-amber-700 mt-0.5">Rp ${item.price.toLocaleString('id-ID')}</p>
                        <div class="flex items-center gap-2 mt-2">
                            <button onclick="updateCartQty(${item.id}, -1)" class="w-6 h-6 rounded-lg bg-white border border-stone-200 text-xs font-bold">-</button>
                            <span class="text-xs font-bold text-stone-900 w-5 text-center">${item.qty}</span>
                            <button onclick="updateCartQty(${item.id}, 1)" class="w-6 h-6 rounded-lg bg-white border border-stone-200 text-xs font-bold">+</button>
                        </div>
                    </div>
                    <button onclick="removeFromCart(${item.id})" class="p-1.5 text-stone-400 hover:text-rose-600 text-xs">Hapus</button>
                </div>`;
            }).join('');
            totalEl.textContent = 'Rp ' + total.toLocaleString('id-ID');
        }
        async function checkoutCart() {
            const cart = getCart();
            if (cart.length === 0) return showToast('Keranjang Anda masih kosong.', 'error');
            const btn = document.getElementById('checkoutSubmitBtn');
            const note = (document.getElementById('cartOrderNote')?.value || '').trim();
            const total = cart.reduce((sum, i) => sum + i.price * i.qty, 0);
            const userName = localStorage.getItem('user_name') || 'Guest';
            if (btn) { btn.disabled = true; btn.textContent = 'Mengirim Pesanan...'; }

            try {
                const res = await fetch('/project/orders', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        user_name: userName,
                        table_note: note || '-',
                        items: cart,
                        total_price: total
                    })
                });
                const json = await res.json().catch(() => ({}));
                const order = (res.ok && json.data) ? json.data : {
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
                showToast('Gagal mengirim pesanan ke server.', 'error');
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

        // Hydrate user info across sidebar & topbar
        (function hydrateUserLayout() {
            const name = localStorage.getItem('user_name') || 'Guest';
            const role = (localStorage.getItem('role') || 'user').toUpperCase();
            const navDash = document.getElementById('navDashboardLink');
            if (navDash && role !== 'ADMIN') {
                navDash.setAttribute('href', '/dashboard-user');
            }
            if (!isAdminUser()) {
                document.getElementById('cartTopbarBtn')?.classList.remove('hidden');
            }
            updateCartBadge();
            const nameEl = document.getElementById('sidebarUserName');
            const roleEl = document.getElementById('sidebarUserRole');
            const avatarEl = document.getElementById('sidebarAvatar');
            const badgeEl = document.getElementById('topbarRoleBadge');

            if (nameEl) nameEl.textContent = name;
            if (roleEl) roleEl.textContent = role;
            if (avatarEl) avatarEl.textContent = name.charAt(0).toUpperCase();
            if (badgeEl) badgeEl.textContent = role;
        })();
    </script>
    @stack('scripts')
</body>
</html>
