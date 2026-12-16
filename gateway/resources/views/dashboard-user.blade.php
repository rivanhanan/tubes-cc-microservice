@extends('layouts.app')

@section('title', 'Beranda — Atelier Rasa')
@section('page_title', 'Beranda Kuliner')

@section('content')
<script>
    if (localStorage.getItem('role') === 'admin') {
        window.location.href = '/dashboard';
    }
</script>

<div class="space-y-8 animate-fade-up">
    <!-- Hero Greeting -->
    <section class="rounded-3xl bg-white border border-stone-200/80 p-6 sm:p-10 shadow-xs">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 border border-amber-200/80 text-amber-800 text-xs font-semibold mb-4">
            <span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span>
            Member Experience
        </span>
        <h1 class="text-2xl sm:text-4xl font-extrabold text-stone-900 tracking-tight">
            Selamat datang, <span id="heroUserName" class="text-amber-700">Tamu</span>
        </h1>
        <p class="mt-2.5 text-sm sm:text-base text-stone-500 max-w-2xl leading-relaxed">
            Jelajahi pilihan menu restoran bergaya katalog modern, temukan kategori favorit, dan pelajari resep autentik di balik setiap hidangan.
        </p>

        <div class="mt-6 flex flex-wrap gap-3">
            <a href="/menus-page" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-stone-900 hover:bg-amber-700 text-white text-sm font-semibold shadow-xs transition-all duration-300">
                <span>Jelajahi Katalog Menu</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
            <a href="/recipes-page" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-stone-100 hover:bg-stone-200/80 text-stone-800 text-sm font-semibold transition-all duration-200">
                <span>Lihat Panduan Resep</span>
            </a>
        </div>
    </section>

    <!-- Chef's Recommendation (Hotel-style Featured Suite Card) -->
    <section>
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-bold text-stone-900">Rekomendasi Hari Ini</h2>
            <a href="/menus-page" class="text-xs font-semibold text-amber-700 hover:text-amber-800">Lihat Semua →</a>
        </div>

        <div class="group bg-white rounded-3xl border border-stone-200/80 overflow-hidden shadow-xs hover:shadow-md transition-all duration-300 grid md:grid-cols-12">
            <div class="md:col-span-5 relative aspect-[4/3] md:aspect-auto overflow-hidden bg-stone-100">
                <img src="/images/Nasi-Goreng-Spesial.jpg" alt="Nasi Goreng Spesial" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
                <span class="absolute top-4 left-4 px-3 py-1 rounded-full bg-white/90 backdrop-blur-sm text-stone-900 text-xs font-bold shadow-xs">
                    Chef's Choice
                </span>
            </div>
            <div class="md:col-span-7 p-6 sm:p-8 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-semibold uppercase tracking-wider text-amber-700">Makanan Utama</span>
                        <div class="flex items-center gap-1 text-amber-500 text-xs font-bold">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            <span class="text-stone-700">4.9</span>
                        </div>
                    </div>
                    <h3 class="mt-2 text-2xl font-extrabold text-stone-900">Nasi Goreng Spesial</h3>
                    <p class="mt-2 text-sm text-stone-500 leading-relaxed">
                        Nasi goreng khas restoran yang dimasak dengan bumbu rempah pilihan, telur mata sapi, ayam suwir gurih, dan acar segar.
                    </p>
                </div>

                <div class="mt-6 pt-5 border-t border-stone-100 flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <span class="text-xs text-stone-400 block">Harga sajian</span>
                        <span class="text-2xl font-extrabold text-stone-900">Rp 25.000</span>
                        <span class="text-xs text-stone-400">/ porsi</span>
                    </div>
                    <a href="/menus-page" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-stone-900 hover:bg-amber-700 text-white text-sm font-semibold transition-colors duration-300">
                        <span>Lihat Detail Menu</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Live Menu Preview Grid -->
    <section>
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-bold text-stone-900">Pilihan Menu Populer</h2>
            <a href="/menus-page" class="text-xs font-semibold text-amber-700 hover:text-amber-800">Buka Katalog Lengkap →</a>
        </div>
        <div id="userMenuPreview" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            <!-- Skeletons -->
            <div class="bg-white rounded-2xl border border-stone-200/80 p-4 animate-pulse">
                <div class="aspect-[4/3] rounded-xl bg-stone-200 mb-4"></div>
                <div class="h-4 bg-stone-200 rounded w-2/3 mb-2"></div>
                <div class="h-3 bg-stone-100 rounded w-1/2"></div>
            </div>
            <div class="bg-white rounded-2xl border border-stone-200/80 p-4 animate-pulse hidden sm:block">
                <div class="aspect-[4/3] rounded-xl bg-stone-200 mb-4"></div>
                <div class="h-4 bg-stone-200 rounded w-2/3 mb-2"></div>
                <div class="h-3 bg-stone-100 rounded w-1/2"></div>
            </div>
            <div class="bg-white rounded-2xl border border-stone-200/80 p-4 animate-pulse hidden lg:block">
                <div class="aspect-[4/3] rounded-xl bg-stone-200 mb-4"></div>
                <div class="h-4 bg-stone-200 rounded w-2/3 mb-2"></div>
                <div class="h-3 bg-stone-100 rounded w-1/2"></div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    const n = localStorage.getItem('user_name');
    if (n) {
        document.getElementById('heroUserName').textContent = n;
    }

    fetch('/project/menus')
        .then(res => res.json())
        .then(data => {
            const container = document.getElementById('userMenuPreview');
            if (!Array.isArray(data) || data.length === 0) {
                container.innerHTML = '<p class="text-sm text-stone-500 col-span-full">Belum ada menu tersedia.</p>';
                return;
            }
            const items = data.slice(0, 3);
            container.innerHTML = items.map(item => `
                <div class="group bg-white rounded-2xl border border-stone-200/80 overflow-hidden shadow-xs hover:shadow-md hover:-translate-y-0.5 transition-all duration-300 flex flex-col">
                    <a href="/menus-page" class="relative aspect-[4/3] bg-stone-100 overflow-hidden block">
                        <img src="/images/${item.image || 'Nasi-Goreng-Spesial.jpg'}" alt="${item.name}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
                        <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-white/90 backdrop-blur-sm text-stone-800 text-[11px] font-semibold">
                            ${item.category ? item.category.name : 'Menu'}
                        </span>
                    </a>
                    <div class="p-4 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="font-bold text-stone-900 group-hover:text-amber-700 transition-colors">${item.name}</h3>
                            <p class="mt-1 text-xs text-stone-500 line-clamp-2">${item.description || 'Hidangan spesial restoran.'}</p>
                        </div>
                        <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between gap-2">
                            <span class="font-extrabold text-stone-900 text-sm">Rp ${Number(item.price).toLocaleString('id-ID')}</span>
                            <button onclick='addToCart(${JSON.stringify({id: item.id, name: item.name, price: item.price, image: item.image})})' class="px-3 py-1.5 rounded-xl bg-stone-900 hover:bg-amber-700 text-white text-xs font-semibold transition-colors">+ Pesan</button>
                        </div>
                    </div>
                </div>
            `).join('');
        })
        .catch(() => {
            document.getElementById('userMenuPreview').innerHTML = '<p class="text-sm text-stone-500 col-span-full">Gagal memuat preview menu.</p>';
        });
</script>
@endpush
