@extends('layouts.guest')

@section('title', 'Daftar Akun — Atelier Rasa')

@section('content')
<div class="min-h-screen grid lg:grid-cols-2 bg-white">
    <!-- Left Form Column -->
    <div class="flex flex-col justify-between px-5 sm:px-10 lg:px-16 py-8 sm:py-12">
        <div>
            <a href="/" class="inline-flex items-center gap-2.5 group">
                <div class="w-9 h-9 rounded-xl bg-stone-900 text-white flex items-center justify-center shadow-sm group-hover:bg-amber-700 transition-colors duration-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                </div>
                <span class="font-bold text-stone-900 tracking-tight text-base">Atelier Rasa</span>
            </a>
        </div>

        <div class="w-full max-w-md mx-auto my-8 sm:my-10 animate-fade-up">
            <div class="mb-8">
                <span class="text-xs font-bold uppercase tracking-widest text-amber-700">Bergabung Bersama Kami</span>
                <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold text-stone-900 tracking-tight">Buat Akun Baru</h1>
                <p class="mt-2 text-sm text-stone-500">Daftar untuk menjelajahi katalog menu dan panduan resep eksklusif.</p>
            </div>

            <form id="registerForm" class="space-y-4">
                <div>
                    <label for="name" class="block text-sm font-semibold text-stone-700 mb-1.5">Nama Lengkap</label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        required
                        placeholder="Contoh: Rivan Hanan"
                        class="w-full px-4 py-3 rounded-xl bg-stone-50 border border-stone-200 text-stone-900 placeholder:text-stone-400 text-sm outline-none transition-all duration-200 focus:bg-white focus:border-amber-600 focus:ring-4 focus:ring-amber-500/10"
                    >
                </div>

                <div>
                    <label for="email" class="block text-sm font-semibold text-stone-700 mb-1.5">Alamat Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        required
                        placeholder="nama@restoran.com"
                        class="w-full px-4 py-3 rounded-xl bg-stone-50 border border-stone-200 text-stone-900 placeholder:text-stone-400 text-sm outline-none transition-all duration-200 focus:bg-white focus:border-amber-600 focus:ring-4 focus:ring-amber-500/10"
                    >
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-stone-700 mb-1.5">Kata Sandi</label>
                    <div class="relative">
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            minlength="6"
                            placeholder="Minimal 6 karakter"
                            class="w-full px-4 py-3 pr-11 rounded-xl bg-stone-50 border border-stone-200 text-stone-900 placeholder:text-stone-400 text-sm outline-none transition-all duration-200 focus:bg-white focus:border-amber-600 focus:ring-4 focus:ring-amber-500/10"
                        >
                        <button type="button" onclick="togglePassword('password')" class="absolute inset-y-0 right-3 flex items-center text-stone-400 hover:text-stone-700 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div id="message" class="hidden p-3.5 rounded-xl text-sm font-medium"></div>

                <button
                    id="submitBtn"
                    type="submit"
                    class="w-full py-3.5 px-6 rounded-xl bg-stone-900 hover:bg-amber-700 text-white font-semibold text-sm shadow-sm transition-all duration-300 flex items-center justify-center gap-2 disabled:opacity-60 disabled:cursor-not-allowed mt-2"
                >
                    <span id="btnText">Daftar Akun</span>
                    <svg id="btnSpinner" class="hidden w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                    </svg>
                </button>
            </form>

            <p class="mt-8 text-center text-sm text-stone-500">
                Sudah memiliki akun?
                <a href="/login-page" class="font-semibold text-amber-700 hover:text-amber-800 underline underline-offset-4">
                    Masuk di sini
                </a>
            </p>
        </div>

        <p class="text-xs text-stone-400 text-center lg:text-left">© 2026 Atelier Rasa • Cloud Computing Microservices</p>
    </div>

    <!-- Right Visual Panel -->
    <div class="hidden lg:flex relative bg-stone-100 p-6">
        <div class="relative w-full h-full rounded-3xl overflow-hidden shadow-sm">
            <img src="/images/cappuccino.jpg" alt="Artisan Coffee" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-stone-950/80 via-stone-950/20 to-transparent"></div>
            <div class="absolute bottom-10 left-10 right-10 text-white">
                <span class="inline-flex items-center px-3 py-1 rounded-full bg-white/15 backdrop-blur-md text-xs font-semibold tracking-wide mb-3">
                    Seamless Experience
                </span>
                <h2 class="text-3xl font-bold leading-snug">Mulai Eksplorasi Katalog Kuliner Pilihan.</h2>
                <p class="mt-2 text-sm text-stone-200 max-w-md">Daftar dalam hitungan detik dan temukan menu favorit beserta detail resep autentik.</p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    input.type = input.type === 'password' ? 'text' : 'password';
}

document.getElementById('registerForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    const btn = document.getElementById('submitBtn');
    const btnText = document.getElementById('btnText');
    const btnSpinner = document.getElementById('btnSpinner');
    const msgBox = document.getElementById('message');

    msgBox.classList.add('hidden');
    btn.disabled = true;
    btnText.textContent = 'Mendaftarkan...';
    btnSpinner.classList.remove('hidden');

    const name = document.querySelector('input[name="name"]').value;
    const email = document.querySelector('input[name="email"]').value;
    const password = document.querySelector('input[name="password"]').value;

    try {
        const response = await fetch('/register', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ name, email, password })
        });

        const data = await response.json();

        if (data.user || (response.ok && data.message)) {
            msgBox.className = 'p-3.5 rounded-xl text-sm font-medium bg-emerald-50 border border-emerald-200 text-emerald-700';
            msgBox.textContent = 'Pendaftaran berhasil! Mengalihkan ke halaman masuk...';
            msgBox.classList.remove('hidden');
            showToast('Akun berhasil dibuat!', 'success');

            setTimeout(() => {
                window.location.href = '/login-page';
            }, 1200);
        } else {
            let errText = data.message || 'Pendaftaran gagal. Periksa kembali data Anda.';
            if (data.errors) {
                errText = Object.values(data.errors).flat().join(' ');
            }
            msgBox.className = 'p-3.5 rounded-xl text-sm font-medium bg-rose-50 border border-rose-200 text-rose-700';
            msgBox.textContent = errText;
            msgBox.classList.remove('hidden');
            showToast(errText, 'error');
        }
    } catch (err) {
        msgBox.className = 'p-3.5 rounded-xl text-sm font-medium bg-rose-50 border border-rose-200 text-rose-700';
        msgBox.textContent = 'Gagal terhubung ke server.';
        msgBox.classList.remove('hidden');
        showToast('Terjadi kesalahan jaringan.', 'error');
    } finally {
        btn.disabled = false;
        btnText.textContent = 'Daftar Akun';
        btnSpinner.classList.add('hidden');
    }
});
</script>
@endpush
