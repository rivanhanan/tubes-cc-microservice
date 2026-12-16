@extends('layouts.app')

@section('title', 'Recipe Guide — Atelier Rasa')
@section('page_title', 'Katalog Resep')

@section('content')
<div class="space-y-6 animate-fade-up">
    <!-- Top Banner -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white rounded-3xl border border-stone-200/80 p-6 shadow-xs">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-amber-700">Culinary Playbook</span>
            <h1 class="mt-1 text-2xl font-extrabold text-stone-900 tracking-tight">Katalog Resep & Cara Memasak</h1>
            <p class="mt-1 text-sm text-stone-500">Jelajahi rincian bahan dan panduan langkah memasak untuk setiap sajian restoran.</p>
        </div>
        <button id="addRecipeBtn" onclick="openAddModal()"
                class="hidden inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-stone-900 hover:bg-amber-700 text-white text-sm font-semibold shadow-xs transition-all duration-300 shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            <span>Tambah Resep</span>
        </button>
    </div>

    <!-- Search & Filter Bar -->
    <div class="bg-white rounded-2xl border border-stone-200/80 p-4 shadow-xs flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
        <div class="relative flex-1 max-w-md">
            <svg class="w-4 h-4 text-stone-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input id="searchInput" type="text" oninput="renderRecipes()" placeholder="Cari resep berdasarkan menu atau bahan..."
                   class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-stone-50 border border-stone-200 text-sm text-stone-900 placeholder:text-stone-400 outline-none focus:bg-white focus:border-amber-600 focus:ring-4 focus:ring-amber-500/10 transition-all">
        </div>
        <p class="text-xs font-medium text-stone-500">
            Menampilkan <strong id="recipeCount" class="text-stone-900">0</strong> resep
        </p>
    </div>

    <!-- Hotel-Style Recipe Catalog Grid -->
    <div id="recipeGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-3xl border border-stone-200/80 p-4 animate-pulse h-80"></div>
        <div class="bg-white rounded-3xl border border-stone-200/80 p-4 animate-pulse h-80 hidden sm:block"></div>
        <div class="bg-white rounded-3xl border border-stone-200/80 p-4 animate-pulse h-80 hidden lg:block"></div>
    </div>
</div>

<!-- Recipe Detail Modal (Hotel Suite Detail Style) -->
<div id="detailModal" class="hidden fixed inset-0 z-50 bg-stone-900/45 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="modal-enter bg-white rounded-3xl border border-stone-200 w-full max-w-2xl overflow-hidden shadow-2xl max-h-[90vh] flex flex-col">
        <div class="relative aspect-[16/9] bg-stone-100 shrink-0">
            <img id="detailImage" src="" alt="" class="w-full h-full object-cover">
            <button onclick="closeDetailModal()" class="absolute top-4 right-4 w-9 h-9 rounded-full bg-white/90 backdrop-blur-sm text-stone-700 hover:text-stone-900 flex items-center justify-center shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
            <div class="absolute inset-x-0 bottom-0 p-5 bg-gradient-to-t from-stone-950/80 via-stone-950/30 to-transparent">
                <span class="text-[11px] font-bold uppercase tracking-wider text-amber-200">Panduan Dapur</span>
                <h2 id="detailTitle" class="text-2xl font-extrabold text-white">Nama Menu</h2>
            </div>
        </div>

        <div class="p-6 sm:p-8 overflow-y-auto space-y-6">
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-stone-400 mb-3">Bahan-Bahan</h3>
                <div id="detailIngredients" class="flex flex-wrap gap-2"></div>
            </div>

            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-stone-400 mb-2">Instruksi Memasak</h3>
                <div id="detailInstructions" class="p-4 rounded-2xl bg-stone-50 border border-stone-200/70 text-sm text-stone-700 leading-relaxed whitespace-pre-line"></div>
            </div>
        </div>

        <div class="px-6 py-4 bg-stone-50 border-t border-stone-200/70 flex items-center justify-end gap-2.5 shrink-0">
            <button id="detailEditBtn" class="hidden px-4 py-2 rounded-xl bg-white border border-stone-200 hover:bg-stone-100 text-stone-800 text-xs font-semibold transition-colors">
                Edit Resep
            </button>
            <button onclick="closeDetailModal()" class="px-5 py-2 rounded-xl bg-stone-900 hover:bg-amber-700 text-white text-xs font-semibold transition-colors">
                Tutup
            </button>
        </div>
    </div>
</div>

<!-- Add/Edit Recipe Modal -->
<div id="recipeModal" class="hidden fixed inset-0 z-50 bg-stone-900/45 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="modal-enter bg-white rounded-3xl border border-stone-200 w-full max-w-lg p-6 sm:p-8 shadow-xl max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between mb-6">
            <h2 id="modalTitle" class="text-xl font-bold text-stone-900">Tambah Resep</h2>
            <button onclick="closeModal()" class="p-1.5 rounded-lg text-stone-400 hover:text-stone-700 hover:bg-stone-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form id="recipeForm" class="space-y-4">
            <div>
                <label for="recipeMenu" class="block text-sm font-semibold text-stone-700 mb-1.5">Pilih Menu</label>
                <select id="recipeMenu" required
                        class="w-full px-4 py-2.5 rounded-xl bg-stone-50 border border-stone-200 text-sm text-stone-900 outline-none focus:bg-white focus:border-amber-600">
                    <option value="">Memuat menu...</option>
                </select>
            </div>

            <div>
                <label for="recipeIngredients" class="block text-sm font-semibold text-stone-700 mb-1.5">Bahan-bahan</label>
                <textarea id="recipeIngredients" rows="3" required placeholder="Pisahkan dengan koma, contoh: Nasi putih, Telur, Bawang merah, Kecap manis"
                          class="w-full px-4 py-2.5 rounded-xl bg-stone-50 border border-stone-200 text-sm text-stone-900 outline-none focus:bg-white focus:border-amber-600"></textarea>
            </div>

            <div>
                <label for="recipeInstructions" class="block text-sm font-semibold text-stone-700 mb-1.5">Langkah Memasak</label>
                <textarea id="recipeInstructions" rows="4" required placeholder="Tuliskan langkah demi langkah pembuatan hidangan..."
                          class="w-full px-4 py-2.5 rounded-xl bg-stone-50 border border-stone-200 text-sm text-stone-900 outline-none focus:bg-white focus:border-amber-600"></textarea>
            </div>

            <div class="flex justify-end gap-2.5 pt-2">
                <button type="button" onclick="closeModal()" class="px-4 py-2.5 rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-700 text-sm font-semibold transition-colors">
                    Batal
                </button>
                <button id="saveBtn" type="submit" class="px-5 py-2.5 rounded-xl bg-stone-900 hover:bg-amber-700 text-white text-sm font-semibold transition-colors">
                    Simpan Resep
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
let editId = null;
let recipesData = [];
let menusMap = {};
if (isAdminUser()) {
    document.getElementById('addRecipeBtn').classList.remove('hidden');
    document.getElementById('detailEditBtn').classList.remove('hidden');
}

Promise.all([
    fetch('/project/menus').then(r => r.json()).catch(() => []),
    fetch('/project/recipes').then(r => r.json()).catch(() => [])
]).then(([menus, recipes]) => {
    if (Array.isArray(menus)) {
        menus.forEach(m => { menusMap[m.id] = m; });
        document.getElementById('recipeMenu').innerHTML = menus
            .map(m => `<option value="${m.id}">${m.name}</option>`)
            .join('');
    }
    recipesData = Array.isArray(recipes) ? recipes : [];
    renderRecipes();
});

function loadRecipes() {
    fetch('/project/recipes')
        .then(res => res.json())
        .then(data => {
            recipesData = Array.isArray(data) ? data : [];
            renderRecipes();
        })
        .catch(() => {
            showToast('Gagal memuat daftar resep.', 'error');
        });
}

function renderRecipes() {
    const query = (document.getElementById('searchInput').value || '').toLowerCase();
    const filtered = recipesData.filter(item => {
        const menuName = item.menu ? item.menu.name : (menusMap[item.menu_id]?.name || '');
        return menuName.toLowerCase().includes(query) ||
               (item.ingredients || '').toLowerCase().includes(query) ||
               (item.instructions || '').toLowerCase().includes(query);
    });

    document.getElementById('recipeCount').textContent = filtered.length;
    const grid = document.getElementById('recipeGrid');

    if (filtered.length === 0) {
        grid.innerHTML = `
            <div class="col-span-full bg-white rounded-3xl border border-stone-200/80 p-12 text-center">
                <p class="text-base font-bold text-stone-800">Resep tidak ditemukan</p>
                <p class="text-xs text-stone-400 mt-1">Coba kata kunci lain atau tambahkan resep baru.</p>
            </div>
        `;
        return;
    }

    grid.innerHTML = filtered.map(item => {
        const linkedMenu = item.menu || menusMap[item.menu_id] || {};
        const menuName = linkedMenu.name || 'Menu #' + item.menu_id;
        const menuImage = linkedMenu.image || 'Nasi-Goreng-Spesial.jpg';
        const ingredientsCount = (item.ingredients || '').split(',').filter(s => s.trim()).length;

        return `
        <article class="group bg-white rounded-3xl border border-stone-200/80 overflow-hidden shadow-xs hover:shadow-lg hover:shadow-stone-200/60 hover:-translate-y-0.5 transition-all duration-300 flex flex-col">
            <div onclick="openDetailModal(${item.id})" class="relative aspect-[4/3] bg-stone-100 overflow-hidden cursor-pointer">
                <img src="/images/${menuImage}" alt="${menuName}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
                <span class="absolute top-3.5 left-3.5 px-3 py-1 rounded-full bg-white/90 backdrop-blur-sm text-stone-900 text-[11px] font-bold shadow-xs">
                    ${ingredientsCount} Bahan Utama
                </span>
                ${isAdminUser() ? `
                <div class="absolute top-3.5 right-3.5 flex gap-1.5 opacity-0 group-hover:opacity-100 transition-opacity duration-200" onclick="event.stopPropagation()">
                    <button onclick="editRecipe(${item.id})" title="Edit" class="w-8 h-8 rounded-full bg-white/90 backdrop-blur-sm text-stone-700 hover:text-amber-700 flex items-center justify-center shadow-xs">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </button>
                    <button onclick="deleteRecipe(${item.id})" title="Hapus" class="w-8 h-8 rounded-full bg-white/90 backdrop-blur-sm text-stone-700 hover:text-rose-600 flex items-center justify-center shadow-xs">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </div>` : ''}
            </div>

            <div class="p-5 flex-1 flex flex-col justify-between">
                <div>
                    <h3 onclick="openDetailModal(${item.id})" class="text-lg font-bold text-stone-900 group-hover:text-amber-700 transition-colors cursor-pointer">
                        ${menuName}
                    </h3>
                    <p class="mt-2 text-xs text-stone-500 line-clamp-2 leading-relaxed">
                        <strong class="text-stone-700">Bahan:</strong> ${item.ingredients || '-'}
                    </p>
                    <p class="mt-1 text-xs text-stone-400 line-clamp-2 leading-relaxed">
                        ${item.instructions || '-'}
                    </p>
                </div>

                <div class="mt-5 pt-4 border-t border-stone-100 flex items-center justify-between">
                    <span class="text-xs font-medium text-stone-400">Resep #${item.id}</span>
                    <button onclick="openDetailModal(${item.id})" class="px-4 py-2 rounded-xl bg-stone-900 hover:bg-amber-700 text-white text-xs font-semibold transition-colors duration-200">
                        Buka Resep
                    </button>
                </div>
            </div>
        </article>
        `;
    }).join('');
}

function openDetailModal(id) {
    const item = recipesData.find(r => r.id === id);
    if (!item) return;

    const linkedMenu = item.menu || menusMap[item.menu_id] || {};
    document.getElementById('detailImage').src = '/images/' + (linkedMenu.image || 'Nasi-Goreng-Spesial.jpg');
    document.getElementById('detailTitle').textContent = linkedMenu.name || ('Menu #' + item.menu_id);

    const ingredientsList = (item.ingredients || '').split(',').map(s => s.trim()).filter(Boolean);
    document.getElementById('detailIngredients').innerHTML = ingredientsList.length
        ? ingredientsList.map(ing => `<span class="px-3 py-1.5 rounded-xl bg-amber-50 border border-amber-200/70 text-amber-900 text-xs font-semibold">${ing}</span>`).join('')
        : '<span class="text-xs text-stone-400">Tidak ada bahan tercatat.</span>';

    document.getElementById('detailInstructions').textContent = item.instructions || '-';
    document.getElementById('detailEditBtn').onclick = function() {
        closeDetailModal();
        editRecipe(item.id);
    };
    document.getElementById('detailModal').classList.remove('hidden');
}

function closeDetailModal() {
    document.getElementById('detailModal').classList.add('hidden');
}

function openAddModal() {
    editId = null;
    document.getElementById('modalTitle').textContent = 'Tambah Resep';
    document.getElementById('recipeMenu').selectedIndex = 0;
    document.getElementById('recipeIngredients').value = '';
    document.getElementById('recipeInstructions').value = '';
    document.getElementById('recipeModal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('recipeModal').classList.add('hidden');
}

function editRecipe(id) {
    const item = recipesData.find(r => r.id === id);
    if (!item) return;
    editId = id;
    document.getElementById('modalTitle').textContent = 'Edit Resep';
    document.getElementById('recipeMenu').value = item.menu_id;
    document.getElementById('recipeIngredients').value = item.ingredients || '';
    document.getElementById('recipeInstructions').value = item.instructions || '';
    document.getElementById('recipeModal').classList.remove('hidden');
}

document.getElementById('recipeForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const data = {
        menu_id: document.getElementById('recipeMenu').value,
        ingredients: document.getElementById('recipeIngredients').value,
        instructions: document.getElementById('recipeInstructions').value
    };

    const url = editId == null ? '/project/recipes' : '/project/recipes/' + editId;
    const method = editId == null ? 'POST' : 'PUT';

    fetch(url, {
        method,
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
    })
    .then(res => res.json())
    .then(() => {
        showToast(editId == null ? 'Resep berhasil ditambahkan!' : 'Resep berhasil diperbarui!', 'success');
        closeModal();
        loadRecipes();
    })
    .catch(() => {
        showToast('Gagal menyimpan resep.', 'error');
    });
});

function deleteRecipe(id) {
    if (!confirm('Yakin ingin menghapus resep ini?')) return;

    fetch('/project/recipes/' + id, { method: 'DELETE' })
        .then(res => res.json())
        .then(() => {
            showToast('Resep berhasil dihapus.', 'success');
            loadRecipes();
        })
        .catch(() => {
            showToast('Gagal menghapus resep.', 'error');
        });
}
</script>
@endpush
