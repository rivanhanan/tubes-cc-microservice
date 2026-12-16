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
            <p class="mt-1 text-sm text-stone-500">Jelajahi rincian bahan dengan kalkulator porsi otomatis dan panduan langkah memasak.</p>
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

    <div id="recipeGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-3xl border border-stone-200/80 p-4 animate-pulse h-80"></div>
        <div class="bg-white rounded-3xl border border-stone-200/80 p-4 animate-pulse h-80 hidden sm:block"></div>
        <div class="bg-white rounded-3xl border border-stone-200/80 p-4 animate-pulse h-80 hidden lg:block"></div>
    </div>
</div>

<!-- Detail Modal with Portion Calculator -->
<div id="detailModal" class="hidden fixed inset-0 z-50 bg-stone-900/45 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="modal-enter bg-white rounded-3xl border border-stone-200 w-full max-w-2xl overflow-hidden shadow-2xl max-h-[90vh] flex flex-col">
        <div class="relative aspect-[16/9] bg-stone-100 shrink-0">
            <img id="detailImage" src="" alt="" class="w-full h-full object-cover">
            <button onclick="closeDetailModal()" class="absolute top-4 right-4 w-9 h-9 rounded-full bg-white/90 text-stone-700 flex items-center justify-center shadow-sm">✕</button>
            <div class="absolute inset-x-0 bottom-0 p-5 bg-gradient-to-t from-stone-950/80 via-stone-950/30 to-transparent">
                <span class="text-[11px] font-bold uppercase tracking-wider text-amber-200">Panduan Dapur</span>
                <h2 id="detailTitle" class="text-2xl font-extrabold text-white">Nama Menu</h2>
            </div>
        </div>
        <div class="p-6 sm:p-8 overflow-y-auto space-y-6">
            <div>
                <div class="flex items-center justify-between gap-3 mb-3">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-stone-400">Bahan-Bahan</h3>
                    <div class="flex items-center gap-1.5">
                        <span class="text-[11px] text-stone-400 mr-1">Porsi:</span>
                        <button onclick="setPortionScale(1)" id="scaleBtn1" class="px-2.5 py-1 rounded-lg text-xs font-bold bg-stone-900 text-white">1x</button>
                        <button onclick="setPortionScale(2)" id="scaleBtn2" class="px-2.5 py-1 rounded-lg text-xs font-bold bg-stone-100 text-stone-700">2x</button>
                        <button onclick="setPortionScale(4)" id="scaleBtn4" class="px-2.5 py-1 rounded-lg text-xs font-bold bg-stone-100 text-stone-700">4x</button>
                    </div>
                </div>
                <div id="detailIngredients" class="flex flex-wrap gap-2"></div>
            </div>
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-stone-400 mb-2">Instruksi Memasak</h3>
                <div id="detailInstructions" class="p-4 rounded-2xl bg-stone-50 border border-stone-200/70 text-sm text-stone-700 leading-relaxed whitespace-pre-line"></div>
            </div>
        </div>
        <div class="px-6 py-4 bg-stone-50 border-t border-stone-200/70 flex items-center justify-end gap-2.5 shrink-0">
            <button id="detailEditBtn" class="hidden px-4 py-2 rounded-xl bg-white border border-stone-200 text-stone-800 text-xs font-semibold">Edit Resep</button>
            <button onclick="closeDetailModal()" class="px-5 py-2 rounded-xl bg-stone-900 text-white text-xs font-semibold">Tutup</button>
        </div>
    </div>
</div>

<!-- Add/Edit Modal -->
<div id="recipeModal" class="hidden fixed inset-0 z-50 bg-stone-900/45 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="modal-enter bg-white rounded-3xl border border-stone-200 w-full max-w-lg p-6 sm:p-8 shadow-xl max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between mb-6">
            <h2 id="modalTitle" class="text-xl font-bold text-stone-900">Tambah Resep</h2>
            <button onclick="closeModal()" class="p-1.5 rounded-lg text-stone-400 hover:text-stone-700">✕</button>
        </div>
        <form id="recipeForm" class="space-y-4">
            <div>
                <label for="recipeMenu" class="block text-sm font-semibold text-stone-700 mb-1.5">Pilih Menu</label>
                <select id="recipeMenu" required class="w-full px-4 py-2.5 rounded-xl bg-stone-50 border border-stone-200 text-sm outline-none"></select>
            </div>
            <div>
                <label for="recipeIngredients" class="block text-sm font-semibold text-stone-700 mb-1.5">Bahan-bahan</label>
                <textarea id="recipeIngredients" rows="3" required class="w-full px-4 py-2.5 rounded-xl bg-stone-50 border border-stone-200 text-sm outline-none"></textarea>
            </div>
            <div>
                <label for="recipeInstructions" class="block text-sm font-semibold text-stone-700 mb-1.5">Langkah Memasak</label>
                <textarea id="recipeInstructions" rows="4" required class="w-full px-4 py-2.5 rounded-xl bg-stone-50 border border-stone-200 text-sm outline-none"></textarea>
            </div>
            <div class="flex justify-end gap-2.5 pt-2">
                <button type="button" onclick="closeModal()" class="px-4 py-2.5 rounded-xl bg-stone-100 text-stone-700 text-sm font-semibold">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-stone-900 hover:bg-amber-700 text-white text-sm font-semibold">Simpan Resep</button>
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
    let currentRecipeDetail = null;
    let portionScale = 1;

    if (isAdminUser()) {
        document.getElementById('addRecipeBtn').classList.remove('hidden');
        document.getElementById('detailEditBtn').classList.remove('hidden');
    }

    Promise.all([
        fetch('/project/menus', { headers: { 'Accept': 'application/json' } }).then(r => r.json()).catch(() => []),
        fetch('/project/recipes', { headers: { 'Accept': 'application/json' } }).then(r => r.json()).catch(() => [])
    ]).then(([menus, recipes]) => {
        if (Array.isArray(menus)) {
            menus.forEach(m => { menusMap[m.id] = m; });
            document.getElementById('recipeMenu').innerHTML = menus.map(m => `<option value="${m.id}">${m.name}</option>`).join('');
        }
        recipesData = Array.isArray(recipes) ? recipes : [];
        renderRecipes();

        const menuIdParam = new URLSearchParams(window.location.search).get('menu_id');
        if (menuIdParam) {
            const match = recipesData.find(r => String(r.menu_id) === String(menuIdParam));
            if (match) openDetailModal(match.id);
        }
    });

    function loadRecipes() {
        fetch('/project/recipes', { headers: { 'Accept': 'application/json' } })
            .then(r => r.json())
            .then(data => {
                recipesData = Array.isArray(data) ? data : [];
                renderRecipes();
            })
            .catch(() => showToast('Gagal memuat daftar resep.', 'error'));
    }

    function renderRecipes() {
        const query = (document.getElementById('searchInput').value || '').toLowerCase();
        const filtered = recipesData.filter(item => {
            const menuName = item.menu ? item.menu.name : (menusMap[item.menu_id]?.name || '');
            return menuName.toLowerCase().includes(query) || (item.ingredients || '').toLowerCase().includes(query) || (item.instructions || '').toLowerCase().includes(query);
        });
        document.getElementById('recipeCount').textContent = filtered.length;
        const grid = document.getElementById('recipeGrid');

        if (filtered.length === 0) {
            grid.innerHTML = '<div class="col-span-full bg-white rounded-3xl border border-stone-200/80 p-12 text-center text-sm text-stone-500">Resep tidak ditemukan.</div>';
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
                    <span class="absolute top-3.5 left-3.5 px-3 py-1 rounded-full bg-white/90 backdrop-blur-sm text-stone-900 text-[11px] font-bold shadow-xs">${ingredientsCount} Bahan Utama</span>
                    ${isAdminUser() ? `
                    <div class="absolute top-3.5 right-3.5 flex gap-1.5 opacity-0 group-hover:opacity-100 transition-opacity duration-200" onclick="event.stopPropagation()">
                        <button onclick="editRecipe(${item.id})" class="px-2.5 py-1 rounded-full bg-white/90 text-stone-700 hover:text-amber-700 text-[11px] font-semibold shadow-xs">Edit</button>
                        <button onclick="deleteRecipe(${item.id})" class="px-2.5 py-1 rounded-full bg-white/90 text-stone-700 hover:text-rose-600 text-[11px] font-semibold shadow-xs">Hapus</button>
                    </div>` : ''}
                </div>
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div>
                        <h3 onclick="openDetailModal(${item.id})" class="text-lg font-bold text-stone-900 group-hover:text-amber-700 transition-colors cursor-pointer">${menuName}</h3>
                        <p class="mt-2 text-xs text-stone-500 line-clamp-2"><strong class="text-stone-700">Bahan:</strong> ${item.ingredients || '-'}</p>
                        <p class="mt-1 text-xs text-stone-400 line-clamp-2">${item.instructions || '-'}</p>
                    </div>
                    <div class="mt-5 pt-4 border-t border-stone-100 flex items-center justify-between">
                        <span class="text-xs font-medium text-stone-400">Resep #${item.id}</span>
                        <button onclick="openDetailModal(${item.id})" class="px-4 py-2 rounded-xl bg-stone-900 hover:bg-amber-700 text-white text-xs font-semibold">Buka Resep</button>
                    </div>
                </div>
            </article>
            `;
        }).join('');
    }

    function setPortionScale(scale) {
        portionScale = scale;
        [1, 2, 4].forEach(s => {
            const btn = document.getElementById('scaleBtn' + s);
            if (s === scale) {
                btn.className = 'px-2.5 py-1 rounded-lg text-xs font-bold bg-stone-900 text-white';
            } else {
                btn.className = 'px-2.5 py-1 rounded-lg text-xs font-bold bg-stone-100 text-stone-700';
            }
        });
        renderDetailIngredients();
    }

    function renderDetailIngredients() {
        if (!currentRecipeDetail) return;
        const list = (currentRecipeDetail.ingredients || '').split(',').map(s => s.trim()).filter(Boolean);
        document.getElementById('detailIngredients').innerHTML = list.length
            ? list.map(ing => {
                const scaled = portionScale === 1
                    ? ing
                    : ing.replace(/(\d+(?:\.\d+)?)/g, (m) => Number(m) * portionScale);
                return `<span class="px-3 py-1.5 rounded-xl bg-amber-50 border border-amber-200/70 text-amber-900 text-xs font-semibold">${scaled}</span>`;
            }).join('')
            : '<span class="text-xs text-stone-400">Tidak ada bahan tercatat.</span>';
    }

    function openDetailModal(id) {
        const item = recipesData.find(r => r.id === id);
        if (!item) return;
        currentRecipeDetail = item;
        const linkedMenu = item.menu || menusMap[item.menu_id] || {};
        document.getElementById('detailImage').src = '/images/' + (linkedMenu.image || 'Nasi-Goreng-Spesial.jpg');
        document.getElementById('detailTitle').textContent = linkedMenu.name || ('Menu #' + item.menu_id);
        setPortionScale(1);
        document.getElementById('detailInstructions').textContent = item.instructions || '-';
        document.getElementById('detailEditBtn').onclick = () => { closeDetailModal(); editRecipe(item.id); };
        document.getElementById('detailModal').classList.remove('hidden');
    }
    function closeDetailModal() { document.getElementById('detailModal').classList.add('hidden'); }
    function openAddModal() {
        editId = null;
        document.getElementById('modalTitle').textContent = 'Tambah Resep';
        document.getElementById('recipeMenu').selectedIndex = 0;
        document.getElementById('recipeIngredients').value = '';
        document.getElementById('recipeInstructions').value = '';
        document.getElementById('recipeModal').classList.remove('hidden');
    }
    function closeModal() { document.getElementById('recipeModal').classList.add('hidden'); }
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
        const payload = {
            menu_id: document.getElementById('recipeMenu').value,
            ingredients: document.getElementById('recipeIngredients').value,
            instructions: document.getElementById('recipeInstructions').value
        };
        const url = editId == null ? '/project/recipes' : '/project/recipes/' + editId;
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
            showToast(editId == null ? 'Resep berhasil ditambahkan!' : 'Resep diperbarui!', 'success');
            closeModal();
            loadRecipes();
        })
        .catch(() => showToast('Gagal menyimpan resep.', 'error'));
    });

    function deleteRecipe(id) {
        if (!confirm('Yakin ingin menghapus resep ini?')) return;
        fetch('/project/recipes/' + id, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(res => res.json())
        .then(() => {
            showToast('Resep berhasil dihapus.', 'success');
            loadRecipes();
        })
        .catch(() => showToast('Gagal menghapus resep.', 'error'));
    }
</script>
@endpush
