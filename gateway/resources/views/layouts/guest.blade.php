<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Atelier Rasa — Restaurant Catalog')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        cream: '#FAFAF9',
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(14px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-up {
            animation: fadeUp 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        .animate-fade-up-delay {
            opacity: 0;
            animation: fadeUp 0.55s cubic-bezier(0.16, 1, 0.3, 1) 0.1s forwards;
        }
        @keyframes toastIn {
            from { opacity: 0; transform: translateX(20px) scale(0.96); }
            to { opacity: 1; transform: translateX(0) scale(1); }
        }
        .toast-enter {
            animation: toastIn 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-stone-50 text-stone-900 antialiased selection:bg-amber-100 selection:text-amber-900">

    <!-- Toast Container -->
    <div id="toast-container" class="fixed top-5 right-5 z-[100] flex flex-col gap-2.5 max-w-sm w-full pointer-events-none px-4 sm:px-0"></div>

    @yield('content')

    <script>
        function showToast(message, type = 'success') {
            const container = document.getElementById('toast-container');
            if (!container) return;

            const toast = document.createElement('div');
            const isSuccess = type === 'success';
            const isError = type === 'error';

            const borderClass = isSuccess ? 'border-emerald-200 bg-white' : (isError ? 'border-rose-200 bg-white' : 'border-stone-200 bg-white');
            const iconBg = isSuccess ? 'bg-emerald-50 text-emerald-600' : (isError ? 'bg-rose-50 text-rose-600' : 'bg-amber-50 text-amber-600');
            const iconSvg = isSuccess
                ? '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>'
                : (isError
                    ? '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>'
                    : '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 100 20 10 10 0 000-20z"/></svg>');

            toast.className = `toast-enter pointer-events-auto flex items-center gap-3 px-4 py-3.5 rounded-2xl border ${borderClass} shadow-lg shadow-stone-200/70`;
            toast.innerHTML = `
                <div class="w-8 h-8 rounded-xl ${iconBg} flex items-center justify-center shrink-0">${iconSvg}</div>
                <p class="text-sm font-medium text-stone-800 flex-1">${message}</p>
            `;
            container.appendChild(toast);

            setTimeout(() => {
                toast.style.transition = 'all 0.25s ease-out';
                toast.style.opacity = '0';
                toast.style.transform = 'translateX(16px)';
                setTimeout(() => toast.remove(), 250);
            }, 3200);
        }
    </script>
    @stack('scripts')
</body>
</html>
