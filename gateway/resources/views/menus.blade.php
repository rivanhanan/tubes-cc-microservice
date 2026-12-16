@extends('layouts.app')

@section('title', 'Menu Catalog — Atelier Rasa')
@section('page_title', 'Katalog Menu')

@section('content')
<div class="space-y-6 animate-fade-up">
    <!-- Top Banner -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white rounded-3xl border border-stone-200/80 p-6 shadow-xs">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-amber-700">Curated Selection</span>
            <h1 class="mt-1 text-2xl font-extrabold text-stone-900 tracking-tight">Katalog Hidangan & Minuman</h1>
            <p class="mt-1 text-sm text-stone-500">Pilih hidangan lengkap dengan estimasi waktu saji, kalori, ulasan, dan ketersediaan dapur.</p>
        </div>
        <button id="addMenuBtn" onclick="openAddModal()"
                class="hidden inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-stone-900 hover:bg-amber-700 text-white text-sm font-semibold shadow-xs transition-all duration-300 shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            <span>Tambah Menu</span>
        </button>
    </div>

    <!-- Search, Sort, Category & Tag Filters -->
    <div class="bg-white rounded-2xl border border-stone-200/80 p-4 shadow-xs space-y-3">
        <div class="flex flex-col md:flex-row gap-3 items-stretch md:items-center justify-between">
            <div class="relative flex-1 max-w-md">
                <svg class="w-4 h-4 text-stone-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input id="searchInput" type="text" oninput="renderMenus()" placeholder="Cari nama menu atau deskripsi..."
                       class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-stone-50 border border-stone-200 text-sm text-stone-900 placeholder:text-stone-400 outline-none focus:bg-white focus:border-amber-600 focus:ring-4 focus:ring-amber-500/10 transition-all">
            </div>

            <div class="flex items-center gap-3">
                <select id="sortSelect" onchange="renderMenus()"
                        class="px-3.5 py-2.5 rounded-xl bg-stone-50 border border-stone-200 text-sm font-medium text-stone-700 outline-none focus:border-amber-600">
                    <option value="default">Urutkan: Default</option>
                    <option value="price-asc">Harga: Termurah</option>
                    <option value="price-desc">Harga: Termahal</option>
                    <option value="rating-desc">Rating: Tertinggi</option>
                    <option value="name-asc">Nama: A - Z</option>
                </select>
                <span class="text-xs font-medium text-stone-500 whitespace-nowrap">
                    <strong id="menuCount" class="text-stone-900">0</strong> hidangan
                </span>
            </div>
        </div>

        <div id="categoryPills" class="flex flex-wrap items-center gap-2 pt-1"></div>
        <div id="tagPills" class="flex flex-wrap items-center gap-1.5 pt-1 border-t border-stone-100"></div>
    </div>

    <div id="menuGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-3xl border border-stone-200/80 p-4 animate-pulse h-80"></div>
        <div class="bg-white rounded-3xl border border-stone-200/80 p-4 animate-pulse h-80 hidden sm:block"></div>
        <div class="bg-white rounded-3xl border border-stone-200/80 p-4 animate-pulse h-80 hidden lg:block"></div>
    </div>
</div>

<!-- Detail & Reviews Modal -->
<div id="detailModal" class="hidden fixed inset-0 z-50 bg-stone-900/45 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="modal-enter bg-white rounded-3xl border border-stone-200 w-full max-w-2xl overflow-hidden shadow-2xl max-h-[90vh] flex flex-col">
        <div class="relative aspect-[16/9] bg-stone-100 shrink-0">
            <img id="detailImage" src="" alt="" class="w-full h-full object-cover">
            <button onclick="closeDetailModal()" class="absolute top-4 right-4 w-9 h-9 rounded-full bg-white/90 text-stone-700 flex items-center justify-center shadow-sm">✕</button>
            <div class="absolute bottom-4 left-4 flex items-center gap-2">
                <span id="detailCategory" class="px-3 py-1 rounded-full bg-white/90 text-stone-900 text-xs font-bold shadow-xs">Kategori</span>
                <span id="detailTag" class="hidden px-3 py-1 rounded-full bg-amber-500 text-white text-xs font-bold shadow-xs"></span>
            </div>
        </div>
        <div class="p-6 sm:p-8 overflow-y-auto space-y-5">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 id="detailName" class="text-2xl font-extrabold text-stone-900">Nama Menu</h2>
                    <div class="flex flex-wrap items-center gap-3 mt-1.5 text-xs text-stone-500">
                        <span id="detailPrepTime">⏱ 15 mnt</span>
                        <span>•</span>
                        <span id="detailCalories">🔥 350 kkal</span>
                        <span>•</span>
                        <span id="detailRating" class="font-semibold text-amber-700">★ 5.0</span>
                    </div>
                </div>
                <div class="text-right shrink-0">
                    <span id="detailPrice" class="text-xl font-extrabold text-amber-700">Rp 0</span>
                    <span class="block text-[11px] text-stone-400">per porsi</span>
                </div>
            </div>
            <p id="detailDescription" class="text-sm text-stone-600 leading-relaxed"></p>

            <div class="pt-4 border-t border-stone-100 space-y-3">
                <h3 class="text-xs font-bold uppercase tracking-wider text-stone-400">Ulasan Pelanggan</h3>
                <div id="detailReviewsList" class="space-y-2 max-h-36 overflow-y-auto"></div>

                <form id="reviewForm" class="pt-2 flex flex-col sm:flex-row gap-2">
                    <select id="reviewRating" class="px-3 py-2 rounded-xl bg-stone-50 border border-stone-200 text-xs font-semibold outline-none">
                        <option value="5">★★★★★ (5)</option>
                        <option value="4">★★★★☆ (4)</option>
                        <option value="3">★★★☆☆ (3)</option>
                        <option value="2">★★☆☆☆ (2)</option>
                        <option value="1">★☆☆☆☆ (1)</option>
                    </select>
                    <input id="reviewComment" type="text" placeholder="Tulis ulasan singkat Anda..." class="flex-1 px-3.5 py-2 rounded-xl bg-stone-50 border border-stone-200 text-xs outline-none focus:bg-white focus:border-amber-600">
                    <button type="submit" class="px-4 py-2 rounded-xl bg-stone-900 hover:bg-amber-700 text-white text-xs font-semibold">Kirim</button>
                </form>
            </div>
        </div>
        <div class="px-6 py-4 bg-stone-50 border-t border-stone-200/70 flex flex-wrap items-center justify-between gap-2 shrink-0">
            <a id="detailRecipeLink" href="/recipes-page" class="text-xs font-semibold text-amber-700 hover:text-amber-800">Lihat Resep Hidangan →</a>
            <div class="flex gap-2">
                <button id="detailBuyBtn" class="hidden px-4 py-2 rounded-xl bg-amber-700 hover:bg-amber-800 text-white text-xs font-semibold">+ Keranjang</button>
                <button id="detailEditBtn" class="hidden px-4 py-2 rounded-xl bg-white border border-stone-200 text-stone-800 text-xs font-semibold">Edit Menu</button>
                <button onclick="closeDetailModal()" class="px-5 py-2 rounded-xl bg-stone-900 text-white text-xs font-semibold">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Admin Add/Edit Menu Modal -->
<div id="menuModal" class="hidden fixed inset-0 z-50 bg-stone-900/45 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="modal-enter bg-white rounded-3xl border border-stone-200 w-full max-w-lg p-6 sm:p-8 shadow-xl max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between mb-6">
            <h2 id="modalTitle" class="text-xl font-bold text-stone-900">Tambah Menu</h2>
            <button onclick="closeModal()" class="p-1.5 rounded-lg text-stone-400 hover:text-stone-700">✕</button>
        </div>
        <form id="menuForm" class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="menuCategory" class="block text-sm font-semibold text-stone-700 mb-1.5">Kategori</label>
                    <select id="menuCategory" required class="w-full px-4 py-2.5 rounded-xl bg-stone-50 border border-stone-200 text-sm outline-none"></select>
                </div>
                <div>
                    <label for="menuTag" class="block text-sm font-semibold text-stone-700 mb-1.5">Label / Tag</label>
                    <select id="menuTag" class="w-full px-4 py-2.5 rounded-xl bg-stone-50 border border-stone-200 text-sm outline-none">
                        <option value="">Tanpa Label</option>
                        <option value="Best Seller">Best Seller</option>
                        <option value="Signature">Signature</option>
                        <option value="Pedas">Pedas</option>
                        <option value="Vegetarian">Vegetarian</option>
                        <option value="Segar">Segar</option>
                    </select>
                </div>
            </div>
            <div>
                <label for="menuName" class="block text-sm font-semibold text-stone-700 mb-1.5">Nama Hidangan</label>
                <input id="menuName" type="text" required class="w-full px-4 py-2.5 rounded-xl bg-stone-50 border border-stone-200 text-sm outline-none">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label for="menuPrice" class="block text-sm font-semibold text-stone-700 mb-1.5">Harga (Rp)</label>
                    <input id="menuPrice" type="number" required class="w-full px-3.5 py-2.5 rounded-xl bg-stone-50 border border-stone-200 text-sm outline-none">
                </div>
                <div>
                    <label for="menuPrepTime" class="block text-sm font-semibold text-stone-700 mb-1.5">Waktu (mnt)</label>
                    <input id="menuPrepTime" type="number" value="15" class="w-full px-3.5 py-2.5 rounded-xl bg-stone-50 border border-stone-200 text-sm outline-none">
                </div>
                <div>
                    <label for="menuCalories" class="block text-sm font-semibold text-stone-700 mb-1.5">Kalori (kkal)</label>
                    <input id="menuCalories" type="number" value="350" class="w-full px-3.5 py-2.5 rounded-xl bg-stone-50 border border-stone-200 text-sm outline-none">
                </div>
            </div>
            <div>
                <label for="menuImageSelect" class="block text-sm font-semibold text-stone-700 mb-1.5">Pilih Foto Hidangan</label>
                <div class="flex items-center gap-3">
                    <img id="menuImagePreview" src="/images/Nasi-Goreng-Spesial.jpg" class="w-12 h-12 rounded-xl object-cover border border-stone-200 shrink-0">
                    <select id="menuImageSelect" onchange="syncImagePreview()" class="flex-1 px-4 py-2.5 rounded-xl bg-stone-50 border border-stone-200 text-sm outline-none"></select>
                </div>
            </div>
            <div>
                <label for="menuDescription" class="block text-sm font-semibold text-stone-700 mb-1.5">Deskripsi</label>
                <textarea id="menuDescription" rows="3" class="w-full px-4 py-2.5 rounded-xl bg-stone-50 border border-stone-200 text-sm outline-none"></textarea>
            </div>
            <label class="flex items-center gap-2.5 text-sm font-semibold text-stone-700 cursor-pointer">
                <input id="menuAvailable" type="checkbox" checked class="w-4 h-4 rounded accent-amber-700">
                <span>Menu Tersedia (hilangkan centang jika Sold Out)</span>
            </label>
            <div class="flex justify-end gap-2.5 pt-2">
                <button type="button" onclick="closeModal()" class="px-4 py-2.5 rounded-xl bg-stone-100 text-stone-700 text-sm font-semibold">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-stone-900 hover:bg-amber-700 text-white text-sm font-semibold">Simpan Menu</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const uName = localStorage.getItem('user_name') || 'User';
    if (isAdminUser()) {
        document.getElementById('addMenuBtn').classList.remove('hidden');
        document.getElementById('detailEditBtn').classList.remove('hidden');
    } else {
        document.getElementById('detailBuyBtn').classList.remove('hidden');
    }

    document.getElementById('menuImageSelect').innerHTML = AVAILABLE_MENU_IMAGES
        .map(img => `<option value="${img}">${img}</option>`).join('');

    function syncImagePreview() {
        const img = document.getElementById('menuImageSelect').value || 'Nasi-Goreng-Spesial.jpg';
        document.getElementById('menuImagePreview').src = '/images/' + img;
    }

    let editId = null;
    let activeDetailMenuId = null;
    let menusData = [];
    let categoriesData = [];
    let activeCategory = 'all';
    let activeTag = 'all';

    loadCategories();
    loadMenus();

    function loadMenus() {
        fetch('/project/menus', { headers: { 'Accept': 'application/json' } })
            .then(r => r.json())
            .then(data => {
                menusData = Array.isArray(data) ? data : [];
                renderTagPills();
                renderMenus();
            })
            .catch(() => showToast('Gagal memuat katalog menu.', 'error'));
    }

    function loadCategories() {
        fetch('/project/categories', { headers: { 'Accept': 'application/json' } })
            .then(r => r.json())
            .then(data => {
                categoriesData = Array.isArray(data) ? data : [];
                document.getElementById('menuCategory').innerHTML = categoriesData.map(item => `<option value="${item.id}">${item.name}</option>`).join('');
                renderCategoryPills();
            });
    }

    function renderCategoryPills() {
        const pills = document.getElementById('categoryPills');
        let html = `<button onclick="setCategoryFilter('all')" class="px-4 py-1.5 rounded-full text-xs font-semibold transition-all ${activeCategory === 'all' ? 'bg-stone-900 text-white shadow-xs' : 'bg-stone-100 text-stone-600 hover:bg-stone-200'}">Semua Menu</button>`;
        categoriesData.forEach(cat => {
            const isActive = String(activeCategory) === String(cat.id);
            html += `<button onclick="setCategoryFilter('${cat.id}')" class="px-4 py-1.5 rounded-full text-xs font-semibold transition-all ${isActive ? 'bg-stone-900 text-white shadow-xs' : 'bg-stone-100 text-stone-600 hover:bg-stone-200'}">${cat.name}</button>`;
        });
        pills.innerHTML = html;
    }

    function renderTagPills() {
        const tags = ['all', 'wishlist', 'Best Seller', 'Signature', 'Pedas', 'Vegetarian', 'Segar'];
        const labels = { all: 'Semua Tag', wishlist: '♥ Favorit' };
        document.getElementById('tagPills').innerHTML = tags.map(t => {
            const isActive = activeTag === t;
            return `<button onclick="setTagFilter('${t}')" class="px-3 py-1 rounded-lg text-[11px] font-semibold transition-all ${isActive ? 'bg-amber-700 text-white' : 'bg-stone-50 text-stone-600 hover:bg-stone-100 border border-stone-200/70'}">${labels[t] || t}</button>`;
        }).join('');
    }

    function setCategoryFilter(catId) { activeCategory = catId; renderCategoryPills(); renderMenus(); }
    function setTagFilter(tag) { activeTag = tag; renderTagPills(); renderMenus(); }

    function getAvgRating(item) {
        const revs = item.reviews || [];
        if (revs.length === 0) return { avg: 5.0, count: 0 };
        const sum = revs.reduce((s, r) => s + Number(r.rating), 0);
        return { avg: (sum / revs.length).toFixed(1), count: revs.length };
    }

    function renderMenus() {
        const query = (document.getElementById('searchInput').value || '').toLowerCase();
        const sortBy = document.getElementById('sortSelect').value;

        let filtered = menusData.filter(item => {
            const matchCat = activeCategory === 'all' || String(item.category_id) === String(activeCategory);
            const matchQuery = (item.name || '').toLowerCase().includes(query) || (item.description || '').toLowerCase().includes(query);
            const matchTag = activeTag === 'all'
                ? true
                : (activeTag === 'wishlist' ? isWishlisted(item.id) : (item.tag || '') === activeTag);
            return matchCat && matchQuery && matchTag;
        });

        if (sortBy === 'price-asc') filtered.sort((a, b) => Number(a.price) - Number(b.price));
        if (sortBy === 'price-desc') filtered.sort((a, b) => Number(b.price) - Number(a.price));
        if (sortBy === 'rating-desc') filtered.sort((a, b) => getAvgRating(b).avg - getAvgRating(a).avg);
        if (sortBy === 'name-asc') filtered.sort((a, b) => (a.name || '').localeCompare(b.name || ''));

        document.getElementById('menuCount').textContent = filtered.length;
        const grid = document.getElementById('menuGrid');

        if (filtered.length === 0) {
            grid.innerHTML = '<div class="col-span-full bg-white rounded-3xl border border-stone-200/80 p-12 text-center text-sm text-stone-500">Tidak ada hidangan yang cocok dengan filter Anda.</div>';
            return;
        }

        grid.innerHTML = filtered.map(item => {
            const available = item.is_available !== false;
            const rating = getAvgRating(item);
            const fav = isWishlisted(item.id);

            return `
            <article class="group bg-white rounded-3xl border border-stone-200/80 overflow-hidden shadow-xs hover:shadow-lg hover:shadow-stone-200/60 hover:-translate-y-0.5 transition-all duration-300 flex flex-col ${!available ? 'opacity-80' : ''}">
                <div onclick="openDetailModal(${item.id})" class="relative aspect-[4/3] bg-stone-100 overflow-hidden cursor-pointer">
                    <img src="/images/${item.image || 'Nasi-Goreng-Spesial.jpg'}" alt="${item.name}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out ${!available ? 'grayscale-[40%]' : ''}">
                    <div class="absolute top-3.5 left-3.5 flex flex-wrap gap-1.5">
                        <span class="px-2.5 py-1 rounded-full bg-white/90 backdrop-blur-sm text-stone-900 text-[11px] font-bold shadow-xs">
                            ${item.category ? item.category.name : 'Menu'}
                        </span>
                        ${item.tag ? `<span class="px-2.5 py-1 rounded-full bg-amber-600/95 text-white text-[11px] font-bold shadow-xs">${item.tag}</span>` : ''}
                        ${!available ? `<span class="px-2.5 py-1 rounded-full bg-rose-600 text-white text-[11px] font-bold shadow-xs">Habis</span>` : ''}
                    </div>
                    <div class="absolute top-3.5 right-3.5 flex gap-1.5" onclick="event.stopPropagation()">
                        ${isAdminUser() ? `
                            <button onclick="toggleAvailability(${item.id}, ${available ? 'false' : 'true'})" class="px-2.5 py-1 rounded-full bg-white/90 text-stone-700 hover:text-amber-700 text-[11px] font-semibold shadow-xs">${available ? 'Tandai Habis' : 'Aktifkan'}</button>
                            <button onclick="editMenu(${item.id})" class="px-2.5 py-1 rounded-full bg-white/90 text-stone-700 hover:text-amber-700 text-[11px] font-semibold shadow-xs">Edit</button>
                            <button onclick="deleteMenu(${item.id})" class="px-2.5 py-1 rounded-full bg-white/90 text-stone-700 hover:text-rose-600 text-[11px] font-semibold shadow-xs">Hapus</button>
                        ` : `
                            <button onclick="handleWishlist(${item.id})" title="Favorit" class="w-8 h-8 rounded-full bg-white/90 backdrop-blur-sm flex items-center justify-center shadow-xs text-sm ${fav ? 'text-rose-500' : 'text-stone-400 hover:text-rose-500'}">
                                ${fav ? '♥' : '♡'}
                            </button>
                        `}
                    </div>
                </div>
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div>
                        <div class="flex items-start justify-between gap-2">
                            <h3 onclick="openDetailModal(${item.id})" class="text-lg font-bold text-stone-900 group-hover:text-amber-700 transition-colors cursor-pointer leading-snug">${item.name}</h3>
                            <span class="text-xs font-bold text-amber-600 shrink-0">★ ${rating.avg}</span>
                        </div>
                        <p class="mt-1.5 text-xs text-stone-500 line-clamp-2 leading-relaxed">${item.description || 'Sajian pilihan berkualitas dengan bahan segar setiap hari.'}</p>
                        <div class="mt-3 flex items-center gap-3 text-[11px] text-stone-400 font-medium">
                            <span>⏱ ${item.prep_time || 15} mnt</span>
                            <span>•</span>
                            <span>🔥 ${item.calories || 350} kkal</span>
                        </div>
                    </div>
                    <div class="mt-4 pt-4 border-t border-stone-100 flex items-center justify-between gap-2">
                        <div>
                            <span class="text-lg font-extrabold text-stone-900">Rp ${Number(item.price).toLocaleString('id-ID')}</span>
                            <span class="text-[11px] text-stone-400"> / porsi</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <button onclick="openDetailModal(${item.id})" class="px-3 py-2 rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-800 text-xs font-semibold transition-colors">Detail</button>
                            ${!isAdminUser() ? (available
                                ? `<button onclick="buyMenu(${item.id})" class="px-3.5 py-2 rounded-xl bg-stone-900 hover:bg-amber-700 text-white text-xs font-semibold transition-colors">+ Pesan</button>`
                                : `<button disabled class="px-3.5 py-2 rounded-xl bg-stone-200 text-stone-400 text-xs font-semibold cursor-not-allowed">Habis</button>`
                            ) : ''}
                        </div>
                    </div>
                </div>
            </article>
            `;
        }).join('');
    }

    function handleWishlist(id) {
        toggleWishlist(id);
        renderMenus();
    }

    function buyMenu(id) {
        const item = menusData.find(m => m.id === id);
        if (item) addToCart(item);
    }

    function toggleAvailability(id, nextState) {
        fetch('/project/menus/' + id, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ is_available: nextState })
        }).then(() => {
            showToast(nextState ? 'Menu diaktifkan kembali.' : 'Menu ditandai Habis.', 'info');
            loadMenus();
        });
    }

    function openDetailModal(id) {
        const item = menusData.find(m => m.id === id);
        if (!item) return;
        activeDetailMenuId = id;
        const rating = getAvgRating(item);

        document.getElementById('detailImage').src = '/images/' + (item.image || 'Nasi-Goreng-Spesial.jpg');
        document.getElementById('detailCategory').textContent = item.category ? item.category.name : 'Menu';
        const tagEl = document.getElementById('detailTag');
        if (item.tag) { tagEl.textContent = item.tag; tagEl.classList.remove('hidden'); } else { tagEl.classList.add('hidden'); }

        document.getElementById('detailName').textContent = item.name;
        document.getElementById('detailPrepTime').textContent = `⏱ ${item.prep_time || 15} mnt`;
        document.getElementById('detailCalories').textContent = `🔥 ${item.calories || 350} kkal`;
        document.getElementById('detailRating').textContent = `★ ${rating.avg} (${rating.count} ulasan)`;
        document.getElementById('detailPrice').textContent = 'Rp ' + Number(item.price).toLocaleString('id-ID');
        document.getElementById('detailDescription').textContent = item.description || 'Sajian pilihan berkualitas dari dapur Atelier Rasa.';
        document.getElementById('detailRecipeLink').href = `/recipes-page?menu_id=${item.id}`;

        const revs = item.reviews || [];
        document.getElementById('detailReviewsList').innerHTML = revs.length
            ? revs.map(r => `
                <div class="p-3 rounded-xl bg-stone-50 border border-stone-200/60 text-xs">
                    <div class="flex justify-between font-semibold text-stone-800">
                        <span>${r.user_name}</span>
                        <span class="text-amber-600">${'★'.repeat(r.rating)}</span>
                    </div>
                    ${r.comment ? `<p class="text-stone-600 mt-1">${r.comment}</p>` : ''}
                </div>
            `).join('')
            : '<p class="text-xs text-stone-400">Belum ada ulasan. Jadilah yang pertama mengulas!</p>';

        document.getElementById('detailEditBtn').onclick = () => { closeDetailModal(); editMenu(item.id); };
        const buyBtn = document.getElementById('detailBuyBtn');
        buyBtn.disabled = item.is_available === false;
        buyBtn.textContent = item.is_available === false ? 'Habis' : '+ Keranjang';
        buyBtn.onclick = () => { addToCart(item); closeDetailModal(); };

        document.getElementById('detailModal').classList.remove('hidden');
    }
    function closeDetailModal() { document.getElementById('detailModal').classList.add('hidden'); }

    document.getElementById('reviewForm').addEventListener('submit', function(e) {
        e.preventDefault();
        if (!activeDetailMenuId) return;
        const rating = Number(document.getElementById('reviewRating').value);
        const comment = document.getElementById('reviewComment').value.trim();

        fetch('/project/reviews', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ menu_id: activeDetailMenuId, user_name: uName, rating, comment })
        }).then(res => {
            if (!res.ok) throw new Error();
            document.getElementById('reviewComment').value = '';
            showToast('Terima kasih atas ulasan Anda!', 'success');
            loadMenus();
            setTimeout(() => openDetailModal(activeDetailMenuId), 400);
        }).catch(() => showToast('Gagal mengirim ulasan.', 'error'));
    });

    function openAddModal() {
        editId = null;
        document.getElementById('modalTitle').textContent = 'Tambah Menu';
        document.getElementById('menuCategory').selectedIndex = 0;
        document.getElementById('menuTag').value = '';
        document.getElementById('menuName').value = '';
        document.getElementById('menuPrice').value = '';
        document.getElementById('menuPrepTime').value = '15';
        document.getElementById('menuCalories').value = '350';
        document.getElementById('menuImageSelect').selectedIndex = 0;
        syncImagePreview();
        document.getElementById('menuDescription').value = '';
        document.getElementById('menuAvailable').checked = true;
        document.getElementById('menuModal').classList.remove('hidden');
    }
    function closeModal() { document.getElementById('menuModal').classList.add('hidden'); }
    function editMenu(id) {
        const item = menusData.find(m => m.id === id);
        if (!item) return;
        editId = id;
        document.getElementById('modalTitle').textContent = 'Edit Menu';
        document.getElementById('menuCategory').value = item.category_id;
        document.getElementById('menuTag').value = item.tag || '';
        document.getElementById('menuName').value = item.name || '';
        document.getElementById('menuPrice').value = item.price || '';
        document.getElementById('menuPrepTime').value = item.prep_time || 15;
        document.getElementById('menuCalories').value = item.calories || 350;
        document.getElementById('menuImageSelect').value = item.image || 'Nasi-Goreng-Spesial.jpg';
        syncImagePreview();
        document.getElementById('menuDescription').value = item.description || '';
        document.getElementById('menuAvailable').checked = item.is_available !== false;
        document.getElementById('menuModal').classList.remove('hidden');
    }

    document.getElementById('menuForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const payload = {
            category_id: document.getElementById('menuCategory').value,
            tag: document.getElementById('menuTag').value || null,
            name: document.getElementById('menuName').value,
            price: document.getElementById('menuPrice').value,
            prep_time: Number(document.getElementById('menuPrepTime').value) || 15,
            calories: Number(document.getElementById('menuCalories').value) || 350,
            image: document.getElementById('menuImageSelect').value,
            description: document.getElementById('menuDescription').value,
            is_available: document.getElementById('menuAvailable').checked
        };
        const url = editId == null ? '/project/menus' : '/project/menus/' + editId;
        const method = editId == null ? 'POST' : 'PUT';

        fetch(url, {
            method,
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify(payload)
        })
        .then(res => res.json())
        .then(() => {
            showToast(editId == null ? 'Menu berhasil ditambahkan!' : 'Menu diperbarui!', 'success');
            closeModal();
            loadMenus();
        })
        .catch(() => showToast('Gagal menyimpan menu.', 'error'));
    });

    function deleteMenu(id) {
        if (!confirm('Hapus menu ini?')) return;
        fetch('/project/menus/' + id, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(res => res.json())
        .then(() => {
            showToast('Menu berhasil dihapus.', 'success');
            loadMenus();
        })
        .catch(() => showToast('Gagal menghapus menu.', 'error'));
    }
</script>
@endpush
