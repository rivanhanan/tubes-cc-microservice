@extends('layouts.app')

@section('title', 'Categories — Atelier Rasa')
@section('page_title', 'Manajemen Kategori')

@section('content')
<div class="space-y-6 animate-fade-up">
    <!-- Header & Action -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white rounded-3xl border border-stone-200/80 p-6 shadow-xs">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-amber-700">Klasifikasi Menu</span>
            <h1 class="mt-1 text-2xl font-extrabold text-stone-900 tracking-tight">Daftar Kategori</h1>
            <p class="mt-1 text-sm text-stone-500">Kelola kategori hidangan untuk memudahkan pengelompokan katalog menu.</p>
        </div>
        <button id="addCategoryBtn" onclick="openAddModal()"
                class="hidden inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-stone-900 hover:bg-amber-700 text-white text-sm font-semibold shadow-xs transition-all duration-300 shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            <span>Tambah Kategori</span>
        </button>
    </div>

    <!-- Search & Count -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="relative w-full sm:max-w-xs">
            <svg class="w-4 h-4 text-stone-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input id="searchInput" type="text" oninput="renderCategories()" placeholder="Cari kategori..."
                   class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-white border border-stone-200 text-sm text-stone-900 placeholder:text-stone-400 outline-none focus:border-amber-600 focus:ring-4 focus:ring-amber-500/10 transition-all">
        </div>
        <p class="text-xs font-medium text-stone-500">Total: <span id="categoryCount" class="font-bold text-stone-900">0</span> kategori</p>
    </div>

    <!-- Category Grid (Clean White Cards) -->
    <div id="categoryGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        <div class="bg-white rounded-2xl border border-stone-200/80 p-6 animate-pulse h-40"></div>
        <div class="bg-white rounded-2xl border border-stone-200/80 p-6 animate-pulse h-40 hidden sm:block"></div>
    </div>
</div>

<!-- Add/Edit Modal -->
<div id="categoryModal" class="hidden fixed inset-0 z-50 bg-stone-900/40 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="modal-enter bg-white rounded-3xl border border-stone-200 w-full max-w-md p-6 sm:p-8 shadow-xl">
        <div class="flex items-center justify-between mb-6">
            <h2 id="modalTitle" class="text-xl font-bold text-stone-900">Tambah Kategori</h2>
            <button onclick="closeModal()" class="p-1.5 rounded-lg text-stone-400 hover:text-stone-700 hover:bg-stone-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form id="categoryForm" class="space-y-4">
            <div>
                <label for="categoryName" class="block text-sm font-semibold text-stone-700 mb-1.5">Nama Kategori</label>
                <input id="categoryName" type="text" required placeholder="Contoh: Makanan Utama"
                       class="w-full px-4 py-2.5 rounded-xl bg-stone-50 border border-stone-200 text-sm text-stone-900 outline-none focus:bg-white focus:border-amber-600 focus:ring-4 focus:ring-amber-500/10">
            </div>

            <div>
                <label for="categoryDescription" class="block text-sm font-semibold text-stone-700 mb-1.5">Deskripsi</label>
                <textarea id="categoryDescription" rows="3" placeholder="Deskripsi singkat kategori..."
                          class="w-full px-4 py-2.5 rounded-xl bg-stone-50 border border-stone-200 text-sm text-stone-900 outline-none focus:bg-white focus:border-amber-600 focus:ring-4 focus:ring-amber-500/10"></textarea>
            </div>

            <div class="flex justify-end gap-2.5 pt-2">
                <button type="button" onclick="closeModal()" class="px-4 py-2.5 rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-700 text-sm font-semibold transition-colors">
                    Batal
                </button>
                <button id="saveBtn" type="submit" class="px-5 py-2.5 rounded-xl bg-stone-900 hover:bg-amber-700 text-white text-sm font-semibold transition-colors">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
let editId = null;
let categoriesData = [];
if (isAdminUser()) document.getElementById('addCategoryBtn').classList.remove('hidden');

loadCategories();

function loadCategories() {
    fetch('/project/categories')
        .then(res => res.json())
        .then(data => {
            categoriesData = Array.isArray(data) ? data : [];
            renderCategories();
        })
        .catch(() => {
            showToast('Gagal memuat data kategori.', 'error');
        });
}

function renderCategories() {
    const query = (document.getElementById('searchInput').value || '').toLowerCase();
    const filtered = categoriesData.filter(c =>
        (c.name || '').toLowerCase().includes(query) ||
        (c.description || '').toLowerCase().includes(query)
    );

    document.getElementById('categoryCount').textContent = filtered.length;
    const grid = document.getElementById('categoryGrid');

    if (filtered.length === 0) {
        grid.innerHTML = `
            <div class="col-span-full bg-white rounded-2xl border border-stone-200/80 p-10 text-center">
                <p class="text-sm font-semibold text-stone-700">Kategori tidak ditemukan</p>
                <p class="text-xs text-stone-400 mt-1">Coba kata kunci lain atau tambahkan kategori baru.</p>
            </div>
        `;
        return;
    }

    grid.innerHTML = filtered.map(item => `
        <div class="group bg-white rounded-2xl border border-stone-200/80 p-6 shadow-xs hover:shadow-md hover:border-amber-300/80 transition-all duration-300 flex flex-col justify-between">
            <div>
                <div class="flex items-start justify-between gap-3">
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-amber-50 text-amber-800 border border-amber-200/70 text-xs font-semibold">
                        #${item.id}
                    </span>
                    ${isAdminUser() ? `
                    <div class="flex items-center gap-1">
                        <button onclick="editCategory(${item.id})" title="Edit" class="p-2 rounded-lg text-stone-400 hover:text-amber-700 hover:bg-amber-50 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </button>
                        <button onclick="deleteCategory(${item.id})" title="Hapus" class="p-2 rounded-lg text-stone-400 hover:text-rose-600 hover:bg-rose-50 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </div>` : ''}
                </div>
                <h3 class="mt-4 text-lg font-bold text-stone-900">${item.name}</h3>
                <p class="mt-1.5 text-sm text-stone-500 leading-relaxed">${item.description || 'Tidak ada deskripsi.'}</p>
            </div>
            <div class="mt-5 pt-4 border-t border-stone-100 flex items-center justify-between text-xs text-stone-400">
                <span>Kategori Aktif</span>
                <a href="/menus-page" class="font-semibold text-amber-700 hover:text-amber-800">Lihat Menu →</a>
            </div>
        </div>
    `).join('');
}

function openAddModal() {
    editId = null;
    document.getElementById('modalTitle').textContent = 'Tambah Kategori';
    document.getElementById('categoryName').value = '';
    document.getElementById('categoryDescription').value = '';
    document.getElementById('categoryModal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('categoryModal').classList.add('hidden');
}

function editCategory(id) {
    const item = categoriesData.find(c => c.id === id);
    if (!item) return;
    editId = id;
    document.getElementById('modalTitle').textContent = 'Edit Kategori';
    document.getElementById('categoryName').value = item.name || '';
    document.getElementById('categoryDescription').value = item.description || '';
    document.getElementById('categoryModal').classList.remove('hidden');
}

document.getElementById('categoryForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const data = {
        name: document.getElementById('categoryName').value,
        description: document.getElementById('categoryDescription').value
    };

    const url = editId == null ? '/project/categories' : '/project/categories/' + editId;
    const method = editId == null ? 'POST' : 'PUT';

    fetch(url, {
        method,
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
    })
    .then(res => res.json())
    .then(() => {
        showToast(editId == null ? 'Kategori berhasil ditambahkan!' : 'Kategori berhasil diperbarui!', 'success');
        closeModal();
        loadCategories();
    })
    .catch(() => {
        showToast('Gagal menyimpan kategori.', 'error');
    });
});

function deleteCategory(id) {
    if (!confirm('Hapus kategori ini?')) return;

    fetch('/project/categories/' + id, { method: 'DELETE' })
        .then(res => res.json())
        .then(() => {
            showToast('Kategori berhasil dihapus.', 'success');
            loadCategories();
        })
        .catch(() => {
            showToast('Gagal menghapus kategori.', 'error');
        });
}
</script>
@endpush
