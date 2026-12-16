@extends('layouts.app')

@section('title', 'Pesanan — Atelier Rasa')
@section('page_title', 'Pesanan')

@section('content')
<div class="space-y-6 animate-fade-up">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white rounded-3xl border border-stone-200/80 p-6 shadow-xs">
        <div>
            <span id="orderBadge" class="text-xs font-bold uppercase tracking-widest text-amber-700">Order Tracker</span>
            <h1 id="orderHeading" class="mt-1 text-2xl font-extrabold text-stone-900 tracking-tight">Riwayat Pesanan</h1>
            <p id="orderSubtitle" class="mt-1 text-sm text-stone-500">Pantau status pesanan hidangan Anda secara real-time dari dapur.</p>
        </div>
        <button onclick="loadOrders()" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-800 text-xs font-semibold transition-colors shrink-0">
            ↻ Muat Ulang
        </button>
    </div>

    <div id="ordersList" class="space-y-4">
        <div class="bg-white rounded-2xl border border-stone-200/80 p-6 animate-pulse h-32"></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const uName = localStorage.getItem('user_name') || 'User';

    if (isAdminUser()) {
        document.getElementById('orderHeading').textContent = 'Daftar Pesanan Masuk';
        document.getElementById('orderSubtitle').textContent = 'Kelola pesanan pelanggan dan perbarui status penyajian dapur.';
    }

    loadOrders();

    function loadOrders() {
        const query = isAdminUser() ? '' : `?user_name=${encodeURIComponent(uName)}`;
        fetch('/project/orders' + query, { headers: { 'Accept': 'application/json' } })
            .then(res => res.json())
            .then(data => renderOrders(Array.isArray(data) ? data : []))
            .catch(() => {
                document.getElementById('ordersList').innerHTML = '<div class="bg-white rounded-2xl border border-stone-200 p-8 text-center text-sm text-stone-500">Gagal memuat pesanan.</div>';
            });
    }

    function getStatusStyle(status) {
        if (status === 'Selesai') return 'bg-emerald-50 text-emerald-700 border-emerald-200';
        if (status === 'Siap Disajikan') return 'bg-sky-50 text-sky-700 border-sky-200';
        return 'bg-amber-50 text-amber-800 border-amber-200';
    }

    function renderOrders(orders) {
        const container = document.getElementById('ordersList');
        if (orders.length === 0) {
            container.innerHTML = `
                <div class="bg-white rounded-3xl border border-stone-200/80 p-12 text-center">
                    <p class="text-base font-bold text-stone-800">Belum ada pesanan</p>
                    <p class="text-xs text-stone-400 mt-1">Pesan hidangan favorit dari Katalog Menu untuk melihatnya di sini.</p>
                    <a href="/menus-page" class="inline-block mt-4 px-5 py-2.5 rounded-xl bg-stone-900 text-white text-xs font-semibold">Buka Katalog Menu</a>
                </div>
            `;
            return;
        }

        container.innerHTML = orders.map(order => {
            const itemsHtml = (order.items || []).map(i => `
                <div class="flex items-center justify-between text-xs py-1">
                    <span class="text-stone-700">${i.name} <strong class="text-stone-900">x${i.qty}</strong></span>
                    <span class="font-medium text-stone-700">Rp ${(Number(i.price) * Number(i.qty)).toLocaleString('id-ID')}</span>
                </div>
            `).join('');

            const adminActions = isAdminUser() ? `
                <div class="flex flex-wrap gap-2">
                    ${['Diproses', 'Siap Disajikan', 'Selesai'].map(st => `
                        <button onclick="updateOrderStatus(${order.id}, '${st}')"
                            class="px-3 py-1.5 rounded-xl text-xs font-semibold border transition-colors ${order.status === st ? 'bg-stone-900 text-white border-stone-900' : 'bg-white text-stone-600 border-stone-200 hover:bg-stone-100'}">
                            ${st}
                        </button>
                    `).join('')}
                </div>
            ` : `<button onclick='showReceiptModal(${JSON.stringify(order).replace(/'/g, "&apos;")})' class="px-4 py-2 rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-800 text-xs font-semibold">Lihat Struk</button>`;

            return `
                <div class="bg-white rounded-2xl border border-stone-200/80 p-6 shadow-xs space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-stone-100">
                        <div>
                            <div class="flex items-center gap-2.5">
                                <span class="font-extrabold text-stone-900 text-base">${order.order_code}</span>
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold border ${getStatusStyle(order.status)}">${order.status}</span>
                            </div>
                            <p class="text-xs text-stone-400 mt-1">Pemesan: <strong class="text-stone-700">${order.user_name}</strong> • Catatan: ${order.table_note || '-'}</p>
                        </div>
                        <div class="text-right">
                            <span class="text-xs text-stone-400 block">Total</span>
                            <span class="text-lg font-extrabold text-amber-700">Rp ${Number(order.total_price).toLocaleString('id-ID')}</span>
                        </div>
                    </div>
                    <div class="space-y-1">${itemsHtml}</div>
                    <div class="pt-3 border-t border-stone-100 flex flex-wrap items-center justify-between gap-3">
                        <span class="text-[11px] text-stone-400">${order.created_at ? new Date(order.created_at).toLocaleString('id-ID') : ''}</span>
                        ${adminActions}
                    </div>
                </div>
            `;
        }).join('');
    }

    function updateOrderStatus(id, status) {
        fetch('/project/orders/' + id, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ status })
        })
        .then(res => {
            if (!res.ok) throw new Error();
            showToast(`Status pesanan diubah ke "${status}"`, 'success');
            loadOrders();
        })
        .catch(() => showToast('Gagal mengubah status pesanan.', 'error'));
    }
</script>
@endpush
