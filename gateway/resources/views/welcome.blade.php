@extends('layouts.guest')

@section('title', 'Atelier Rasa — Restaurant Catalog & Recipe System')

@section('content')
<!-- Navbar -->
<header class="sticky top-0 z-40 bg-white/85 backdrop-blur-md border-b border-stone-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
        <a href="/" class="flex items-center gap-2.5 group">
            <div class="w-9 h-9 rounded-xl bg-stone-900 text-white flex items-center justify-center shadow-sm group-hover:bg-amber-700 transition-colors duration-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
            </div>
            <div>
                <span class="font-bold text-stone-900 tracking-tight text-base block leading-none">Atelier Rasa</span>
                <span class="text-[11px] font-medium text-stone-400">Culinary Microservices</span>
            </div>
        </a>

        <div class="flex items-center gap-2.5 sm:gap-3">
            <a href="/login-page"
               class="px-4 py-2 rounded-xl text-sm font-semibold text-stone-700 hover:text-stone-900 hover:bg-stone-100 transition-colors">
                Masuk
            </a>
            <a href="/register-page"
               class="px-4 sm:px-5 py-2 rounded-xl text-sm font-semibold bg-stone-900 text-white hover:bg-amber-700 shadow-sm transition-all duration-300">
                Daftar
            </a>
        </div>
    </div>
</header>

<!-- Hero -->
<section class="relative overflow-hidden bg-white border-b border-stone-200/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20 lg:py-24">
        <div class="grid lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <div class="lg:col-span-6 animate-fade-up">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-50 border border-amber-200/80 text-amber-800 text-xs font-semibold mb-6">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span>
                    Curated Restaurant Catalog & Recipe Suite
                </div>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-stone-900 tracking-tight leading-[1.1]">
                    Kelola Menu & Resep Restoran Secara
                    <span class="text-amber-700">Elegan.</span>
                </h1>

                <p class="mt-5 text-base sm:text-lg text-stone-500 leading-relaxed max-w-xl">
                    Platform manajemen katalog hidangan, kategori, dan panduan resep berbasis arsitektur Laravel Microservices dengan pengalaman visual yang bersih dan responsif.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3.5">
                    <a href="/dashboard"
                       class="inline-flex items-center gap-2 px-6 py-3.5 rounded-2xl bg-stone-900 hover:bg-amber-700 text-white text-sm font-semibold shadow-sm transition-all duration-300">
                        <span>Buka Dashboard</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                    <a href="/menus-page"
                       class="inline-flex items-center gap-2 px-6 py-3.5 rounded-2xl bg-stone-100 hover:bg-stone-200/70 text-stone-800 text-sm font-semibold transition-all duration-300">
                        <span>Lihat Katalog Menu</span>
                    </a>
                </div>
            </div>

            <!-- Curated Photo Grid -->
            <div class="lg:col-span-6 animate-fade-up-delay">
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-4">
                        <div class="group relative rounded-3xl overflow-hidden bg-stone-100 border border-stone-200/70 shadow-sm aspect-[4/3]">
                            <img src="/images/Nasi-Goreng-Spesial.jpg" alt="Nasi Goreng Spesial" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
                            <div class="absolute inset-x-0 bottom-0 p-4 bg-gradient-to-t from-stone-900/75 via-stone-900/20 to-transparent">
                                <span class="text-[11px] font-semibold uppercase tracking-wider text-amber-200">Signature</span>
                                <p class="text-sm font-bold text-white">Nasi Goreng Spesial</p>
                            </div>
                        </div>
                        <div class="group relative rounded-3xl overflow-hidden bg-stone-100 border border-stone-200/70 shadow-sm aspect-square">
                            <img src="/images/cappuccino.jpg" alt="Cappuccino" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
                            <div class="absolute inset-x-0 bottom-0 p-4 bg-gradient-to-t from-stone-900/75 via-stone-900/20 to-transparent">
                                <span class="text-[11px] font-semibold uppercase tracking-wider text-amber-200">Beverage</span>
                                <p class="text-sm font-bold text-white">Artisan Cappuccino</p>
                            </div>
                        </div>
                    </div>
                    <div class="space-y-4 pt-6 sm:pt-8">
                        <div class="group relative rounded-3xl overflow-hidden bg-stone-100 border border-stone-200/70 shadow-sm aspect-square">
                            <img src="/images/ayam-geprek.jpg" alt="Ayam Geprek" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
                            <div class="absolute inset-x-0 bottom-0 p-4 bg-gradient-to-t from-stone-900/75 via-stone-900/20 to-transparent">
                                <span class="text-[11px] font-semibold uppercase tracking-wider text-amber-200">Main Course</span>
                                <p class="text-sm font-bold text-white">Ayam Geprek Sambal</p>
                            </div>
                        </div>
                        <div class="group relative rounded-3xl overflow-hidden bg-stone-100 border border-stone-200/70 shadow-sm aspect-[4/3]">
                            <img src="/images/soto-ayam.jpg" alt="Soto Ayam" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
                            <div class="absolute inset-x-0 bottom-0 p-4 bg-gradient-to-t from-stone-900/75 via-stone-900/20 to-transparent">
                                <span class="text-[11px] font-semibold uppercase tracking-wider text-amber-200">Traditional</span>
                                <p class="text-sm font-bold text-white">Soto Ayam Lamongan</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Architecture -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20">
    <div class="max-w-2xl mb-10">
        <span class="text-xs font-bold uppercase tracking-widest text-amber-700">Arsitektur Sistem</span>
        <h2 class="mt-2 text-2xl sm:text-3xl font-extrabold text-stone-900 tracking-tight">Terstruktur dalam Layanan Microservices</h2>
        <p class="mt-2 text-stone-500 text-sm sm:text-base">Setiap komponen berjalan terisolasi di dalam container Docker untuk skalabilitas dan keandalan.</p>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="bg-white p-6 rounded-2xl border border-stone-200/80 shadow-xs hover:shadow-md hover:-translate-y-0.5 transition-all duration-300">
            <div class="w-10 h-10 rounded-xl bg-stone-100 text-stone-800 flex items-center justify-center mb-4">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9"/></svg>
            </div>
            <h3 class="text-base font-bold text-stone-900">Client Browser</h3>
            <p class="mt-1.5 text-sm text-stone-500 leading-relaxed">Antarmuka responsif berbasis Blade & Tailwind CSS.</p>
            <span class="mt-4 inline-flex items-center gap-1.5 text-xs font-semibold text-stone-600">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Frontend UI
            </span>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-stone-200/80 shadow-xs hover:shadow-md hover:-translate-y-0.5 transition-all duration-300">
            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center mb-4">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
            <h3 class="text-base font-bold text-stone-900">Gateway Service</h3>
            <p class="mt-1.5 text-sm text-stone-500 leading-relaxed">Routing request, API proxy, dan penyajian tampilan.</p>
            <span class="mt-4 inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Port 8000
            </span>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-stone-200/80 shadow-xs hover:shadow-md hover:-translate-y-0.5 transition-all duration-300">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center mb-4">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
            </div>
            <h3 class="text-base font-bold text-stone-900">Auth Service</h3>
            <p class="mt-1.5 text-sm text-stone-500 leading-relaxed">Autentikasi aman untuk Login, Register, dan token.</p>
            <span class="mt-4 inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Port 8001
            </span>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-stone-200/80 shadow-xs hover:shadow-md hover:-translate-y-0.5 transition-all duration-300">
            <div class="w-10 h-10 rounded-xl bg-stone-100 text-stone-800 flex items-center justify-center mb-4">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
            </div>
            <h3 class="text-base font-bold text-stone-900">Project Service</h3>
            <p class="mt-1.5 text-sm text-stone-500 leading-relaxed">REST API untuk manajemen Category, Menu, dan Recipe.</p>
            <span class="mt-4 inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Port 8002
            </span>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="bg-white border-t border-stone-200/80 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-center gap-3 text-sm text-stone-500">
        <span class="font-semibold text-stone-900">Atelier Rasa</span>
        <span>Telkom University • Cloud Computing Microservices Project • 2026</span>
    </div>
</footer>
@endsection
