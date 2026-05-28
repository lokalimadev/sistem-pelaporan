<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPP DISHUB Bojonegoro - Buat Sandi Baru</title>
    @vite(['resources/css/app.css'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: Inter, ui-sans-serif, system-ui, sans-serif; }
        .field {
            width: 100%;
            border-radius: 9999px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            padding: 0.75rem 1.25rem;
            font-size: 0.8125rem;
            font-weight: 600;
            outline: none;
            transition: 0.2s ease;
        }
        .field:focus {
            border-color: #cbd5e1;
            background: white;
            box-shadow: 0 0 0 2px #0f172a;
        }
    </style>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">
    <!-- iOS Preloader -->
    <div id="ios-preloader" class="fixed inset-0 z-[99999] flex items-center justify-center bg-slate-50 transition-opacity duration-500">
        <div class="flex flex-col items-center animate-pulse">
            <img src="{{ asset('images/logo-sipp.png') }}" alt="SIPP Logo" class="h-20 w-auto object-contain drop-shadow-sm mb-5">
            <div class="h-1 w-16 overflow-hidden rounded-full bg-slate-200">
                <div class="h-full rounded-full bg-slate-900" style="animation: ios-loading 1.2s ease-in-out infinite;"></div>
            </div>
        </div>
    </div>
    <style>
        @keyframes ios-loading {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }
    </style>
    <script>
        window.addEventListener('load', function() {
            const preloader = document.getElementById('ios-preloader');
            if (preloader) {
                preloader.style.opacity = '0';
                setTimeout(() => { preloader.style.display = 'none'; }, 500);
            }
        });
    </script>
    <!-- End iOS Preloader -->
    <header class="sticky top-0 z-50 px-4 pt-4 sm:px-6">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between rounded-full border border-slate-200/80 bg-white/80 px-6 shadow-sm backdrop-blur-lg">
            <a href="{{ route('beranda') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/logo-sipp.png') }}" alt="Logo SIPP" class="h-8 w-auto object-contain drop-shadow-sm">
                <div>
                    <p class="text-lg font-bold leading-none tracking-tight text-slate-900">SIPP</p>
                    <p class="mt-0.5 text-[8px] font-bold uppercase tracking-wider text-slate-500">Dishub Bojonegoro</p>
                </div>
            </a>
            <a href="{{ route('beranda') }}#login" class="rounded-full bg-slate-900 px-5 py-2 text-[12px] font-bold text-white shadow-sm transition hover:bg-slate-800">Login</a>
        </div>
    </header>

    <main class="px-4 py-8 sm:px-6">
        <div class="mx-auto grid min-h-[calc(100vh-112px)] max-w-6xl items-center gap-6 lg:grid-cols-[1fr_1fr]">
            <section class="ios-card border border-slate-100 bg-slate-900 p-8 text-white shadow-sm sm:p-10">
                <div class="relative">
                    <p class="inline-flex rounded-full bg-slate-800 border border-slate-700 px-4 py-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-300">Buat Sandi Baru</p>
                    <h1 class="mt-5 text-4xl font-bold leading-tight tracking-tight lg:text-5xl">Gunakan kata sandi yang kuat.</h1>
                    <p class="mt-4 max-w-xl text-[14px] font-medium leading-relaxed text-slate-400">
                        Silakan buat kata sandi baru untuk akun Anda. Jangan gunakan kata sandi yang pernah Anda gunakan sebelumnya.
                    </p>
                </div>
            </section>

            <section class="ios-card border border-slate-100 bg-white p-6 shadow-sm sm:p-10">
                <div class="mb-8 border-b border-slate-100 pb-5">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-blue-600">Form Reset</p>
                    <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Buat Sandi Baru</h2>
                </div>

                @if ($errors->any())
                    <div class="mb-6 rounded-3xl border border-rose-100 bg-rose-50 p-5">
                        <p class="mb-2 text-[13px] font-bold text-rose-800">Permintaan gagal</p>
                        <ul class="list-disc space-y-1 pl-4 text-[12px] font-semibold text-rose-700">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('password.update') }}" method="POST" class="space-y-6">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">
                    <div>
                        <label for="email" class="mb-2 block text-[11px] font-bold uppercase tracking-wider text-slate-500">Alamat Email Terdaftar</label>
                        <input type="email" id="email" name="email" value="{{ $request->email ?? old('email') }}" required readonly class="field text-slate-700 opacity-70 cursor-not-allowed bg-slate-100">
                    </div>

                    <div class="grid gap-5 md:grid-cols-2">
                        <div>
                            <label for="password" class="mb-2 block text-[11px] font-bold uppercase tracking-wider text-slate-500">Kata Sandi Baru</label>
                            <input type="password" id="password" name="password" required class="field text-slate-700" placeholder="Minimal 8 karakter">
                        </div>
                        <div>
                            <label for="password_confirmation" class="mb-2 block text-[11px] font-bold uppercase tracking-wider text-slate-500">Konfirmasi Kata Sandi</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" required class="field text-slate-700" placeholder="Ulangi kata sandi">
                        </div>
                    </div>

                    <button type="submit" class="w-full rounded-full bg-slate-900 px-5 py-4 text-[13px] font-bold uppercase tracking-wider text-white shadow-sm transition hover:bg-slate-800">
                        Simpan Kata Sandi
                    </button>
                </form>
            </section>
        </div>
    </main>
</body>
</html>
