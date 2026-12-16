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
            <p class="mt-1 text-sm text-stone-500">Pilih hidangan layaknya menjelajahi katalog kamar butik—bersih, terstruktur, dan informatif.</p>
        </div>
        <button id="addMenuBtn" onclick="openAddModal()"
                class="hidden inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-stone-900 hover:bg-amber-700 text-white text-sm font-semibold shadow-xs transition-all duration-300 shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            <span>Tambah Menu</span>
        </button>
    </div>

    <!-- Search, Filter Pills & Sort Bar (Hotel Catalog Style) -->
    <div class="bg-white rounded-2xl border border-stone-200/80 p-4 shadow-xs space-y-4">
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
                    <option value="name-asc">Nama: A - Z</option>
                </select>
                <span class="text-xs font-medium text-stone-500 whitespace-nowrap">
                    <strong id="menuCount" class="text-stone-900">0</strong> hidangan
                </span>
            </div>
        </div>

        <!-- Category Filter Pills -->
        <div id="categoryPills" class="flex flex-wrap items-center gap-2 pt-1">
            <button onclick="setCategoryFilter('all')" class="px-3.5 py-1.5 rounded-full text-xs font-semibold bg-stone-900 text-white transition-all">
                Semua
            </button>
        </div>
    </div>

    <!-- Hotel-Style Menu Catalog Grid -->
    <div id="menuGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-3xl border border-stone-200/80 p-4 animate-pulse h-80"></div>
        <div class="bg-white rounded-3xl border border-stone-200/80 p-4 animate-pulse h-80 hidden sm:block"></div>
        <div class="bg-white rounded-3xl border border-stone-200/80 p-4 animate-pulse h-80 hidden lg:block"></div>
    </div>
</div>

<!-- Detail Modal (Hotel Room Preview Style) -->
<div id="detailModal" class="hidden fixed inset-0 z-50 bg-stone-900/45 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="modal-enter bg-white rounded-3xl border border-stone-200 w-full max-w-xl overflow-hidden shadow-2xl">
        <div class="relative aspect-[16/10] bg-stone-100">
            <img id="detailImage" src="" alt="" class="w-full h-full object-cover">
            <button onclick="closeDetailModal()" class="absolute top-4 right-4 w-9 h-9 rounded-full bg-white/90 backdrop-blur-sm text-stone-700 hover:text-stone-900 flex items-center justify-center shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
            <span id="detailCategory" class="absolute bottom-4 left-4 px-3 py-1 rounded-full bg-white/90 backdrop-blur-sm text-stone-900 text-xs font-bold shadow-xs">
                Kategori
            </span>
        </div>
        <div class="p-6 sm:p-8">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 id="detailName" class="text-2xl font-extrabold text-stone-900">Nama Menu</h2>
                    <p class="mt-1 text-xs font-medium text-stone-400">Tersedia untuk disajikan segar</p>
                </div>
                <div class="text-right shrink-0">
                    <span id="detailPrice" class="text-xl font-extrabold text-amber-700">Rp 0</span>
                    <span class="block text-[11px] text-stone-400">per porsi</span>
                </div>
            </div>
            <p id="detailDescription" class="mt-4 text-sm text-stone-600 leading-relaxed"></p>

            <div class="mt-6 pt-5 border-t border-stone-100 flex flex-wrap items-center justify-between gap-3">
                <a href="/recipes-page" class="text-xs font-semibold text-amber-700 hover:text-amber-800">
                    Lihat Panduan Resep →
                </a>
                <div class="flex items-center gap-2">
                    <button id="detailBuyBtn" class="hidden px-4 py-2 rounded-xl bg-amber-700 hover:bg-amber-800 text-white text-xs font-semibold transition-colors">
                        + Keranjang
                    </button>
                    <button id="detailEditBtn" class="hidden px-4 py-2 rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-800 text-xs font-semibold transition-colors">
                        Edit Menu
                    </button>
                    <button onclick="closeDetailModal()" class="px-5 py-2 rounded-xl bg-stone-900 hover:bg-amber-700 text-white text-xs font-semibold transition-colors">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add/Edit Menu Modal -->
<div id="menuModal" class="hidden fixed inset-0 z-50 bg-stone-900/45 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="modal-enter bg-white rounded-3xl border border-stone-200 w-full max-w-lg p-6 sm:p-8 shadow-xl max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between mb-6">
            <h2 id="modalTitle" class="text-xl font-bold text-stone-900">Tambah Menu</h2>
            <button onclick="closeModal()" class="p-1.5 rounded-lg text-stone-400 hover:text-stone-700 hover:bg-stone-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form id="menuForm" class="space-y-4">
            <div>
                <label for="menuCategory" class="block text-sm font-semibold text-stone-700 mb-1.5">Kategori</label>
                <select id="menuCategory" required
                        class="w-full px-4 py-2.5 rounded-xl bg-stone-50 border border-stone-200 text-sm text-stone-900 outline-none focus:bg-white focus:border-amber-600">
                    <option value="">Memuat kategori...</option>
                </select>
            </div>

            <div>
                <label for="menuName" class="block text-sm font-semibold text-stone-700 mb-1.5">Nama Hidangan</label>
                <input id="menuName" type="text" required placeholder="Contoh: Nasi Goreng Spesial"
                       class="w-full px-4 py-2.5 rounded-xl bg-stone-50 border border-stone-200 text-sm text-stone-900 outline-none focus:bg-white focus:border-amber-600">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="menuPrice" class="block text-sm font-semibold text-stone-700 mb-1.5">Harga (Rp)</label>
                    <input id="menuPrice" type="number" required placeholder="25000"
                           class="w-full px-4 py-2.5 rounded-xl bg-stone-50 border border-stone-200 text-sm text-stone-900 outline-none focus:bg-white focus:border-amber-600">
                </div>
                <div>
                    <label for="menuImage" class="block text-sm font-semibold text-stone-700 mb-1.5">Nama File Gambar</label>
                    <input id="menuImage" type="text" placeholder="Nasi-Goreng-Spesial.jpg"
                           class="w-full px-4 py-2.5 rounded-xl bg-stone-50 border border-stone-200 text-sm text-stone-900 outline-none focus:bg-white focus:border-amber-600">
                </div>
            </div>

            <div>
                <label for="menuDescription" class="block text-sm font-semibold text-stone-700 mb-1.5">Deskripsi</label>
                <textarea id="menuDescription" rows="3" placeholder="Jelaskan cita rasa dan keistimewaan menu..."
                          class="w-full px-4 py-2.5 rounded-xl bg-stone-50 border border-stone-200 text-sm text-stone-900 outline-none focus:bg-white focus:border-amber-600"></textarea>
            </div>

            <div class="flex justify-end gap-2.5 pt-2">
                <button type="button" onclick="closeModal()" class="px-4 py-2.5 rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-700 text-sm font-semibold transition-colors">
                    Batal
                </button>
                <button id="saveBtn" type="submit" class="px-5 py-2.5 rounded-xl bg-stone-900 hover:bg-amber-700 text-white text-sm font-semibold transition-colors">
                    Simpan Menu
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
let editId = null;
let menusData = [];
let categoriesData = [];
let activeCategory = 'all';

if (isAdminUser()) {
    document.getElementById('addMenuBtn').classList.remove('hidden');
    document.getElementById('detailEditBtn').classList.remove('hidden');
} else {
    document.getElementById('detailBuyBtn').classList.remove('hidden');
}

loadCategories();
loadMenus();

function loadMenus() {
    fetch('/project/menus')
        .then(res => res.json())
        .then(data => {
            menusData = Array.isArray(data) ? data : [];
            renderMenus();
        })
        .catch(() => {
            showToast('Gagal memuat katalog menu.', 'error');
        });
}

function loadCategories() {
    fetch('/project/categories')
        .then(res => res.json())
        .then(data => {
            categoriesData = Array.isArray(data) ? data : [];

            // Populate select
            document.getElementById('menuCategory').innerHTML = categoriesData
                .map(item => `<option value="${item.id}">${item.name}</option>`)
                .join('');

            // Populate filter pills
            renderCategoryPills();
        });
}

function renderCategoryPills() {
    const pills = document.getElementById('categoryPills');
    let html = `
        <button onclick="setCategoryFilter('all')" class="px-4 py-1.5 rounded-full text-xs font-semibold transition-all ${activeCategory === 'all' ? 'bg-stone-900 text-white shadow-xs' : 'bg-stone-100 text-stone-600 hover:bg-stone-200'}">
            Semua Menu
        </button>
    `;
    categoriesData.forEach(cat => {
        const isActive = String(activeCategory) === String(cat.id);
        html += `
            <button onclick="setCategoryFilter('${cat.id}')" class="px-4 py-1.5 rounded-full text-xs font-semibold transition-all ${isActive ? 'bg-stone-900 text-white shadow-xs' : 'bg-stone-100 text-stone-600 hover:bg-stone-200'}">
                ${cat.name}
            </button>
        `;
    });
    pills.innerHTML = html;
}

function setCategoryFilter(catId) {
    activeCategory = catId;
    renderCategoryPills();
    renderMenus();
}

function renderMenus() {
    const query = (document.getElementById('searchInput').value || '').toLowerCase();
    const sortBy = document.getElementById('sortSelect').value;

    let filtered = menusData.filter(item => {
        const matchCat = activeCategory === 'all' || String(item.category_id) === String(activeCategory);
        const matchQuery = (item.name || '').toLowerCase().includes(query) || (item.description || '').toLowerCase().includes(query);
        return matchCat && matchQuery;
    });

    if (sortBy === 'price-asc') filtered.sort((a, b) => Number(a.price) - Number(b.price));
    if (sortBy === 'price-desc') filtered.sort((a, b) => Number(b.price) - Number(a.price));
    if (sortBy === 'name-asc') filtered.sort((a, b) => (a.name || '').localeCompare(b.name || ''));

    document.getElementById('menuCount').textContent = filtered.length;
    const grid = document.getElementById('menuGrid');

    if (filtered.length === 0) {
        grid.innerHTML = `
            <div class="col-span-full bg-white rounded-3xl border border-stone-200/80 p-12 text-center">
                <p class="text-base font-bold text-stone-800">Tidak ada hidangan yang cocok</p>
                <p class="text-xs text-stone-400 mt-1">Ubah filter kategori atau kata kunci pencarian Anda.</p>
            </div>
        `;
        return;
    }

    grid.innerHTML = filtered.map(item => `
        <article class="group bg-white rounded-3xl border border-stone-200/80 overflow-hidden shadow-xs hover:shadow-lg hover:shadow-stone-200/60 hover:-translate-y-0.5 transition-all duration-300 flex flex-col">
            <!-- Photo Header (Hotel Card Style) -->
            <div onclick="openDetailModal(${item.id})" class="relative aspect-[4/3] bg-stone-100 overflow-hidden cursor-pointer">
                <img src="/images/${item.image || 'Nasi-Goreng-Spesial.jpg'}" alt="${item.name}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
                <span class="absolute top-3.5 left-3.5 px-3 py-1 rounded-full bg-white/90 backdrop-blur-sm text-stone-900 text-[11px] font-bold shadow-xs">
                    ${item.category ? item.category.name : 'Menu'}
                </span>
                ${isAdminUser() ? `
                <div class="absolute top-3.5 right-3.5 flex gap-1.5 opacity-0 group-hover:opacity-100 transition-opacity duration-200" onclick="event.stopPropagation()">
                    <button onclick="editMenu(${item.id})" title="Edit" class="w-8 h-8 rounded-full bg-white/90 backdrop-blur-sm text-stone-700 hover:text-amber-700 flex items-center justify-center shadow-xs">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </button>
                    <button onclick="deleteMenu(${item.id})" title="Hapus" class="w-8 h-8 rounded-full bg-white/90 backdrop-blur-sm text-stone-700 hover:text-rose-600 flex items-center justify-center shadow-xs">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </div>` : ''}
            </div>

            <!-- Card Body -->
            <div class="p-5 flex-1 flex flex-col justify-between">
                <div>
                    <div class="flex items-start justify-between gap-2">
                        <h3 onclick="openDetailModal(${item.id})" class="text-lg font-bold text-stone-900 group-hover:text-amber-700 transition-colors cursor-pointer leading-snug">
                            ${item.name}
                        </h3>
                    </div>
                    <p class="mt-1.5 text-xs text-stone-500 line-clamp-2 leading-relaxed">
                        ${item.description || 'Sajian pilihan berkualitas dengan bahan segar setiap hari.'}
                    </p>
                </div>

                <div class="mt-5 pt-4 border-t border-stone-100 flex items-center justify-between gap-2">
                    <div>
                        <span class="text-lg font-extrabold text-stone-900">Rp ${Number(item.price).toLocaleString('id-ID')}</span>
                        <span class="text-[11px] text-stone-400"> / porsi</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <button onclick="openDetailModal(${item.id})" class="px-3 py-2 rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-800 text-xs font-semibold transition-colors duration-200">
                            Detail
                        </button>
                        ${!isAdminUser() ? `<button onclick="buyMenu(${item.id})" class="px-3.5 py-2 rounded-xl bg-stone-900 hover:bg-amber-700 text-white text-xs font-semibold transition-colors duration-200">+ Pesan</button>` : ''}
                    </div>
                </div>
            </div>
        </article>
    `).join('');
}

function buyMenu(id) {
    const item = menusData.find(m => m.id === id);
    if (item) addToCart(item);
}

function openDetailModal(id) {
    const item = menusData.find(m => m.id === id);
    if (!item) return;

    document.getElementById('detailImage').src = '/images/' + (item.image || 'Nasi-Goreng-Spesial.jpg');
    document.getElementById('detailCategory').textContent = item.category ? item.category.name : 'Menu';
    document.getElementById('detailName').textContent = item.name;
    document.getElementById('detailPrice').textContent = 'Rp ' + Number(item.price).toLocaleString('id-ID');
    document.getElementById('detailDescription').textContent = item.description || 'Sajian pilihan berkualitas dari dapur Atelier Rasa.';
    document.getElementById('detailEditBtn').onclick = function() {
        closeDetailModal();
        editMenu(item.id);
    };
    document.getElementById('detailBuyBtn').onclick = function() {
        addToCart(item);
        closeDetailModal();
    };
    document.getElementById('detailModal').classList.remove('hidden');
}

function closeDetailModal() {
    document.getElementById('detailModal').classList.add('hidden');
}

function openAddModal() {
    editId = null;
    document.getElementById('modalTitle').textContent = 'Tambah Menu';
    document.getElementById('menuCategory').selectedIndex = 0;
    document.getElementById('menuName').value = '';
    document.getElementById('menuPrice').value = '';
    document.getElementById('menuImage').value = '';
    document.getElementById('menuDescription').value = '';
    document.getElementById('menuModal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('menuModal').classList.add('hidden');
}

function editMenu(id) {
    const item = menusData.find(m => m.id === id);
    if (!item) return;
    editId = id;
    document.getElementById('modalTitle').textContent = 'Edit Menu';
    document.getElementById('menuCategory').value = item.category_id;
    document.getElementById('menuName').value = item.name || '';
    document.getElementById('menuPrice').value = item.price || '';
    document.getElementById('menuImage').value = item.image || '';
    document.getElementById('menuDescription').value = item.description || '';
    document.getElementById('menuModal').classList.remove('hidden');
}

document.getElementById('menuForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const data = {
        category_id: document.getElementById('menuCategory').value,
        name: document.getElementById('menuName').value,
        price: document.getElementById('menuPrice').value,
        image: document.getElementById('menuImage').value,
        description: document.getElementById('menuDescription').value
    };

    const url = editId == null ? '/project/menus' : '/project/menus/' + editId;
    const method = editId == null ? 'POST' : 'PUT';

    fetch(url, {
        method,
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
    })
    .then(res => res.json())
    .then(() => {
        showToast(editId == null ? 'Menu berhasil ditambahkan!' : 'Menu berhasil diperbarui!', 'success');
        closeModal();
        loadMenus();
    })
    .catch(() => {
        showToast('Gagal menyimpan menu.', 'error');
    });
});

function deleteMenu(id) {
    if (!confirm('Hapus menu ini?')) return;

    fetch('/project/menus/' + id, { method: 'DELETE' })
        .then(res => res.json())
        .then(() => {
            showToast('Menu berhasil dihapus.', 'success');
            loadMenus();
        })
        .catch(() => {
            showToast('Gagal menghapus menu.', 'error');
        });
}
</script>
@endpush
