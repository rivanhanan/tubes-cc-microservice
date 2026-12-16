@extends('layouts.app')

@section('title', 'Admin Dashboard — Atelier Rasa')
@section('page_title', 'Overview Dashboard')

@section('content')
<script>
    if (localStorage.getItem('role') !== 'admin') {
        window.location.href = '/dashboard-user';
    }
</script>

<div class="space-y-8 animate-fade-up">
    <!-- Welcome Banner -->
    <section class="relative overflow-hidden rounded-3xl bg-white border border-stone-200/80 p-6 sm:p-10 shadow-xs">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 border border-amber-200/80 text-amber-800 text-xs font-semibold mb-4">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span>
                    Admin Control Center
                </span>
                <h1 class="text-2xl sm:text-4xl font-extrabold text-stone-900 tracking-tight">
                    Selamat datang kembali, <span id="heroUserName" class="text-amber-700">Admin</span>
                </h1>
                <p class="mt-2.5 text-sm sm:text-base text-stone-500 leading-relaxed">
                    Kelola seluruh kategori hidangan, katalog menu restoran, dan panduan resep dapur secara terpusat melalui layanan microservices.
                </p>
            </div>
            <div class="flex flex-wrap gap-3 shrink-0">
                <a href="/menus-page" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-stone-900 hover:bg-amber-700 text-white text-sm font-semibold shadow-xs transition-all duration-300">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    <span>Kelola Menu</span>
                </a>
                <a href="/recipes-page" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-stone-100 hover:bg-stone-200/80 text-stone-800 text-sm font-semibold transition-all duration-200">
                    <span>Lihat Resep</span>
                </a>
            </div>
        </div>
    </section>

    <!-- Live KPI Stats -->
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="bg-white rounded-2xl border border-stone-200/80 p-5 shadow-xs hover:shadow-md transition-all duration-300">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-stone-400">Total Kategori</span>
                <div class="w-9 h-9 rounded-xl bg-stone-100 text-stone-700 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                </div>
            </div>
            <p id="statCategories" class="mt-3 text-3xl font-extrabold text-stone-900">—</p>
            <p class="mt-1 text-xs text-stone-500">Klasifikasi hidangan aktif</p>
        </div>

        <div class="bg-white rounded-2xl border border-stone-200/80 p-5 shadow-xs hover:shadow-md transition-all duration-300">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-stone-400">Menu Tersedia</span>
                <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
            </div>
            <p id="statMenus" class="mt-3 text-3xl font-extrabold text-stone-900">—</p>
            <p class="mt-1 text-xs text-stone-500">Hidangan makanan & minuman</p>
        </div>

        <div class="bg-white rounded-2xl border border-stone-200/80 p-5 shadow-xs hover:shadow-md transition-all duration-300">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-stone-400">Panduan Resep</span>
                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
            </div>
            <p id="statRecipes" class="mt-3 text-3xl font-extrabold text-stone-900">—</p>
            <p class="mt-1 text-xs text-stone-500">Resep & langkah memasak</p>
        </div>

        <div class="bg-white rounded-2xl border border-stone-200/80 p-5 shadow-xs hover:shadow-md transition-all duration-300">
            <span class="text-xs font-semibold uppercase tracking-wider text-stone-400">Total Pesanan</span>
            <p id="statOrders" class="mt-3 text-3xl font-extrabold text-amber-700">—</p>
            <p id="statOrdersPending" class="mt-1 text-xs text-stone-500">Memuat status...</p>
        </div>

        <div class="bg-white rounded-2xl border border-stone-200/80 p-5 shadow-xs hover:shadow-md transition-all duration-300">
            <span class="text-xs font-semibold uppercase tracking-wider text-stone-400">Total Pendapatan</span>
            <p id="statRevenue" class="mt-3 text-2xl font-extrabold text-emerald-700 truncate">—</p>
            <p class="mt-1 text-xs text-stone-500">Akumulasi semua pesanan</p>
        </div>
    </section>

    <!-- Recent Orders Widget -->
    <section class="bg-white rounded-3xl border border-stone-200/80 p-6 shadow-xs">
        <div class="flex items-center justify-between gap-4 mb-4">
            <div>
                <h3 class="text-lg font-bold text-stone-900">Pesanan Terbaru</h3>
                <p class="text-xs text-stone-500">Pantau pesanan pelanggan yang masuk secara real-time</p>
            </div>
            <a href="/orders-page" class="text-xs font-semibold text-amber-700 hover:text-amber-800">Kelola Semua Pesanan →</a>
        </div>
        <div id="recentOrdersList" class="divide-y divide-stone-100 text-sm text-stone-500">
            <p class="py-4">Memuat pesanan terbaru...</p>
        </div>
    </section>

    <!-- Quick Management Modules -->
    <section>
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold text-stone-900">Modul Manajemen</h3>
            <span class="text-xs text-stone-400">Akses cepat ke setiap layanan</span>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <a href="/categories-page" class="group bg-white rounded-2xl border border-stone-200/80 p-6 hover:border-amber-300 hover:shadow-md transition-all duration-300 flex flex-col justify-between">
                <div>
                    <div class="w-11 h-11 rounded-xl bg-stone-100 group-hover:bg-amber-50 text-stone-700 group-hover:text-amber-700 flex items-center justify-center transition-colors mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                    </div>
                    <h4 class="text-lg font-bold text-stone-900">Categories</h4>
                    <p class="mt-1.5 text-sm text-stone-500">Atur pengelompokan menu makanan, minuman, dan spesial.</p>
                </div>
                <div class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-amber-700 group-hover:gap-2.5 transition-all">
                    <span>Kelola Kategori</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </div>
            </a>

            <a href="/menus-page" class="group bg-white rounded-2xl border border-stone-200/80 p-6 hover:border-amber-300 hover:shadow-md transition-all duration-300 flex flex-col justify-between">
                <div>
                    <div class="w-11 h-11 rounded-xl bg-stone-100 group-hover:bg-amber-50 text-stone-700 group-hover:text-amber-700 flex items-center justify-center transition-colors mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <h4 class="text-lg font-bold text-stone-900">Menu Catalog</h4>
                    <p class="mt-1.5 text-sm text-stone-500">Tampilan katalog visual hidangan lengkap dengan harga dan foto.</p>
                </div>
                <div class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-amber-700 group-hover:gap-2.5 transition-all">
                    <span>Buka Katalog</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </div>
            </a>

            <a href="/recipes-page" class="group bg-white rounded-2xl border border-stone-200/80 p-6 hover:border-amber-300 hover:shadow-md transition-all duration-300 flex flex-col justify-between">
                <div>
                    <div class="w-11 h-11 rounded-xl bg-stone-100 group-hover:bg-amber-50 text-stone-700 group-hover:text-amber-700 flex items-center justify-center transition-colors mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                    <h4 class="text-lg font-bold text-stone-900">Recipe Guide</h4>
                    <p class="mt-1.5 text-sm text-stone-500">Katalog bahan baku dan instruksi memasak untuk setiap menu.</p>
                </div>
                <div class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-amber-700 group-hover:gap-2.5 transition-all">
                    <span>Kelola Resep</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </div>
            </a>
        </div>
    </section>

    <!-- Microservices Flow -->
    <section class="bg-white rounded-3xl border border-stone-200/80 p-6 sm:p-8 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-6">
            <div>
                <h3 class="text-lg font-bold text-stone-900">Arsitektur Layanan Aktif</h3>
                <p class="text-xs text-stone-500">Alur komunikasi antar container Docker secara real-time</p>
            </div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold w-fit">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                All Services Connected
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="p-4 rounded-2xl bg-stone-50 border border-stone-200/60">
                <p class="text-xs font-bold text-amber-700 uppercase tracking-wider">01. Gateway</p>
                <p class="mt-1 font-semibold text-stone-900 text-sm">Port 8000</p>
                <p class="mt-1 text-xs text-stone-500">UI Blade & Reverse Proxy</p>
            </div>
            <div class="p-4 rounded-2xl bg-stone-50 border border-stone-200/60">
                <p class="text-xs font-bold text-emerald-700 uppercase tracking-wider">02. Auth Service</p>
                <p class="mt-1 font-semibold text-stone-900 text-sm">Port 8001</p>
                <p class="mt-1 text-xs text-stone-500">Sanctum Token & User Auth</p>
            </div>
            <div class="p-4 rounded-2xl bg-stone-50 border border-stone-200/60">
                <p class="text-xs font-bold text-stone-700 uppercase tracking-wider">03. Project Service</p>
                <p class="mt-1 font-semibold text-stone-900 text-sm">Port 8002</p>
                <p class="mt-1 text-xs text-stone-500">Categories, Menus & Recipes</p>
            </div>
            <div class="p-4 rounded-2xl bg-stone-50 border border-stone-200/60">
                <p class="text-xs font-bold text-stone-700 uppercase tracking-wider">04. Storage</p>
                <p class="mt-1 font-semibold text-stone-900 text-sm">SQLite</p>
                <p class="mt-1 text-xs text-stone-500">Isolated Service Database</p>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    const userName = localStorage.getItem('user_name');
    if (userName) {
        document.getElementById('heroUserName').textContent = userName;
    }

    // Load live stats
    Promise.all([
        fetch('/project/categories').then(r => r.json()).catch(() => []),
        fetch('/project/menus').then(r => r.json()).catch(() => []),
        fetch('/project/recipes').then(r => r.json()).catch(() => []),
        fetch('/project/orders').then(r => r.json()).catch(() => [])
    ]).then(([cats, menus, recipes, orders]) => {
        document.getElementById('statCategories').textContent = Array.isArray(cats) ? cats.length : 0;
        document.getElementById('statMenus').textContent = Array.isArray(menus) ? menus.length : 0;
        document.getElementById('statRecipes').textContent = Array.isArray(recipes) ? recipes.length : 0;

        const orderList = Array.isArray(orders) ? orders : [];
        document.getElementById('statOrders').textContent = orderList.length;
        const pendingCount = orderList.filter(o => o.status === 'Diproses').length;
        document.getElementById('statOrdersPending').textContent = `${pendingCount} pesanan sedang diproses`;
        const totalRev = orderList.reduce((acc, o) => acc + Number(o.total_price || 0), 0);
        document.getElementById('statRevenue').textContent = 'Rp ' + totalRev.toLocaleString('id-ID');

        const recentEl = document.getElementById('recentOrdersList');
        if (orderList.length === 0) {
            recentEl.innerHTML = '<p class="py-4 text-sm text-stone-400">Belum ada pesanan masuk.</p>';
        } else {
            const statusBadge = {
                'Diproses': 'bg-amber-50 text-amber-700 border-amber-200',
                'Siap Disajikan': 'bg-blue-50 text-blue-700 border-blue-200',
                'Selesai': 'bg-emerald-50 text-emerald-700 border-emerald-200'
            };
            recentEl.innerHTML = orderList.slice(0, 5).map(o => `
                <div class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-stone-900">${o.order_code || ('ORD-' + o.id)}</span>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold border ${statusBadge[o.status] || 'bg-stone-100 text-stone-700 border-stone-200'}">${o.status}</span>
                        </div>
                        <p class="text-xs text-stone-500 mt-0.5 truncate">${o.user_name || 'Pelanggan'} • ${(Array.isArray(o.items) ? o.items.length : 0)} item</p>
                    </div>
                    <div class="flex items-center gap-3 shrink-0">
                        <span class="font-bold text-stone-900">Rp ${Number(o.total_price || 0).toLocaleString('id-ID')}</span>
                        <a href="/orders-page" class="text-xs font-semibold text-amber-700 hover:underline">Detail</a>
                    </div>
                </div>
            `).join('');
        }
    });
</script>
@endpush
