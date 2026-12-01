<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Login - SIM Monitoring Kinerja Panitia SPMB">
    <title>Login - SIM Monitoring SPMB</title>

    {{-- Fonts (IBM Plex Sans & IBM Plex Mono) & Material Symbols --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">

    {{-- Tailwind CSS CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ["'IBM Plex Sans'", "-apple-system", "BlinkMacSystemFont", "sans-serif"],
                        mono: ["'IBM Plex Mono'", "ui-monospace", "SFMono-Regular", "monospace"],
                    }
                }
            }
        };
    </script>
    <style>
        body {
            font-family: 'IBM Plex Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            font-size: 14px;
            line-height: 1.5;
        }
        button:not(:disabled) { cursor: pointer; }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 20;
            vertical-align: middle;
        }
    </style>
</head>
<body class="bg-[#f8f9fa] text-slate-900 min-h-screen font-sans antialiased">

    <div class="min-h-screen flex flex-col lg:flex-row">
        {{-- Div Kiri: Form Login --}}
        <div class="w-full lg:w-1/2 min-h-screen flex items-center justify-center p-4 sm:p-8">
            <div class="w-full max-w-[440px]">
        {{-- Logo & Header --}}
        <div class="text-center mb-6">
            <div class="w-11 h-11 mx-auto mb-3 rounded-md bg-blue-700 text-white inline-flex items-center justify-center">
                <span class="material-symbols-outlined text-[24px]">analytics</span>
            </div>
            <h1 class="text-[20px] font-bold text-slate-900 tracking-tight mb-1">SIM Monitoring SPMB</h1>
        </div>

        {{-- Login Card --}}
        <div class="bg-white border border-slate-200 rounded-lg p-6 mb-4">
            <h2 class="text-[16px] font-semibold text-slate-900 mb-4">Masuk ke Akun Anda</h2>

            @if($errors->any())
                <div class="flex items-start gap-2 p-3 mb-4 rounded-md bg-rose-50 border border-rose-200 text-rose-800 text-[13px] font-medium" role="alert">
                    <span class="material-symbols-outlined text-[18px] text-rose-700 shrink-0 mt-0.5">error</span>
                    <div>{{ $errors->first() }}</div>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-[13px] font-semibold text-slate-900 mb-1.5">Alamat Email</label>
                    <div class="flex items-stretch">
                        <span class="inline-flex items-center px-3 bg-slate-50 text-slate-600 border border-r-0 border-slate-300 rounded-l-md">
                            <span class="material-symbols-outlined text-[18px]">mail</span>
                        </span>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                            class="flex-1 min-w-0 px-3 py-2 text-[14px] text-slate-900 bg-white border border-slate-300 rounded-r-md focus:outline-none focus:border-blue-700"
                            placeholder="nama@sekolah.sch.id">
                    </div>
                </div>

                {{-- Password --}}
                <div>
                    <label for="password" class="block text-[13px] font-semibold text-slate-900 mb-1.5">Password</label>
                    <div class="flex items-stretch">
                        <span class="inline-flex items-center px-3 bg-slate-50 text-slate-600 border border-r-0 border-slate-300 rounded-l-md">
                            <span class="material-symbols-outlined text-[18px]">lock</span>
                        </span>
                        <input id="password" name="password" type="password" required
                            class="flex-1 min-w-0 px-3 py-2 text-[14px] text-slate-900 bg-white border-y border-slate-300 focus:outline-none focus:border-blue-700"
                            placeholder="••••••••">
                        <button type="button" onclick="togglePasswordVisibility()" id="toggle-password-btn"
                            class="inline-flex items-center px-3 bg-white text-slate-600 hover:text-slate-900 hover:bg-slate-50 border border-l-0 border-slate-300 rounded-r-md transition-colors"
                            title="Tampilkan / Sembunyikan Password" aria-label="Tampilkan atau sembunyikan password">
                            <span id="eye-icon" class="material-symbols-outlined text-[18px] hidden">visibility</span>
                            <span id="eye-slash-icon" class="material-symbols-outlined text-[18px]">visibility_off</span>
                        </button>
                    </div>
                </div>

                {{-- Remember Me --}}
                <label class="flex items-center gap-2 cursor-pointer select-none" for="remember">
                    <input class="h-4 w-4 rounded border-slate-300 text-blue-700" type="checkbox" name="remember" id="remember">
                    <span class="text-[13px] text-slate-600">Ingat saya</span>
                </label>

                {{-- Submit Button --}}
                <button type="submit"
                    class="w-full py-2.5 px-4 text-[14px] font-medium text-white bg-blue-700 hover:bg-blue-800 rounded-md transition-colors">
                    Masuk
                </button>
            </form>

            {{-- Demo Accounts Quick-Fill Widget --}}
            <div class="mt-5 pt-4 border-t border-slate-200">
                <div class="flex items-center justify-between gap-2 mb-2">
                    <span class="text-xs font-semibold text-slate-600">Akun Demo (Pengujian)</span>
                    <button type="button" class="text-xs font-semibold text-blue-700 hover:text-blue-800 hover:underline" onclick="toggleDemoCredentials()">
                        <span id="demo-toggle-text">Lihat Kredensial &darr;</span>
                    </button>
                </div>

                <div id="demo-credentials" class="hidden space-y-2.5 pt-1">
                    {{-- Ketua / Admin --}}
                    <div class="flex items-center justify-between gap-2 p-2.5 rounded-md bg-slate-50 border border-slate-200">
                        <div class="min-w-0">
                            <div class="text-[13px] font-semibold text-slate-900">Ketua SPMB / Admin</div>
                            <div class="text-xs font-mono text-slate-600 truncate">adminspmb@smkwikrama.sch.id</div>
                            <div class="text-xs text-slate-600">Pass: <span class="font-mono font-semibold text-slate-900">adminspmb2026</span></div>
                        </div>
                        <button type="button" onclick="fillLogin('adminspmb@smkwikrama.sch.id', 'adminspmb2026')"
                            class="shrink-0 px-2.5 py-1 text-xs font-medium text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 rounded-md transition-colors">
                            Pilih
                        </button>
                    </div>

                    {{-- Panitia Divisi --}}
                    <div class="text-xs text-slate-600">
                        Panitia Tiap Divisi (Password: <code class="font-mono font-semibold text-slate-900">password123</code>):
                    </div>

                    <div class="border border-slate-200 rounded-md divide-y divide-slate-200 bg-white overflow-hidden">
                        <div class="flex items-center justify-between gap-2 px-3 py-2 hover:bg-slate-50">
                            <div class="min-w-0">
                                <span class="block text-[13px] font-medium text-slate-900"><span class="font-mono">1.</span> Sosialisasi &amp; Publikasi</span>
                                <span class="block text-xs font-mono text-slate-600 truncate">panitia.publikasi@smkwikrama.sch.id</span>
                            </div>
                            <button type="button" onclick="fillLogin('panitia.publikasi@smkwikrama.sch.id', 'password123')"
                                class="shrink-0 px-2.5 py-1 text-xs font-medium text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 rounded-md">
                                Gunakan
                            </button>
                        </div>

                        <div class="flex items-center justify-between gap-2 px-3 py-2 hover:bg-slate-50">
                            <div class="min-w-0">
                                <span class="block text-[13px] font-medium text-slate-900"><span class="font-mono">2.</span> Pendaftaran &amp; Berkas</span>
                                <span class="block text-xs font-mono text-slate-600 truncate">panitia.pendaftaran@smkwikrama.sch.id</span>
                            </div>
                            <button type="button" onclick="fillLogin('panitia.pendaftaran@smkwikrama.sch.id', 'password123')"
                                class="shrink-0 px-2.5 py-1 text-xs font-medium text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 rounded-md">
                                Gunakan
                            </button>
                        </div>

                        <div class="flex items-center justify-between gap-2 px-3 py-2 hover:bg-slate-50">
                            <div class="min-w-0">
                                <span class="block text-[13px] font-medium text-slate-900"><span class="font-mono">3.</span> Seleksi &amp; Ujian</span>
                                <span class="block text-xs font-mono text-slate-600 truncate">panitia.seleksi@smkwikrama.sch.id</span>
                            </div>
                            <button type="button" onclick="fillLogin('panitia.seleksi@smkwikrama.sch.id', 'password123')"
                                class="shrink-0 px-2.5 py-1 text-xs font-medium text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 rounded-md">
                                Gunakan
                            </button>
                        </div>

                        <div class="flex items-center justify-between gap-2 px-3 py-2 hover:bg-slate-50">
                            <div class="min-w-0">
                                <span class="block text-[13px] font-medium text-slate-900"><span class="font-mono">4.</span> Keuangan &amp; Administrasi</span>
                                <span class="block text-xs font-mono text-slate-600 truncate">panitia.keuangan@smkwikrama.sch.id</span>
                            </div>
                            <button type="button" onclick="fillLogin('panitia.keuangan@smkwikrama.sch.id', 'password123')"
                                class="shrink-0 px-2.5 py-1 text-xs font-medium text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 rounded-md">
                                Gunakan
                            </button>
                        </div>

                        <div class="flex items-center justify-between gap-2 px-3 py-2 hover:bg-slate-50">
                            <div class="min-w-0">
                                <span class="block text-[13px] font-medium text-slate-900"><span class="font-mono">5.</span> Logistik &amp; Sarpras</span>
                                <span class="block text-xs font-mono text-slate-600 truncate">panitia.logistik@smkwikrama.sch.id</span>
                            </div>
                            <button type="button" onclick="fillLogin('panitia.logistik@smkwikrama.sch.id', 'password123')"
                                class="shrink-0 px-2.5 py-1 text-xs font-medium text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 rounded-md">
                                Gunakan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Footer --}}
        <p class="text-center text-xs text-slate-600 m-0">
            &copy; <span class="font-mono">{{ date('Y') }}</span> SIM Monitoring SPMB &middot; Panitia Penerimaan Peserta Didik Baru
        </p>
            </div>
        </div>

        {{-- Div Kanan: Full Setengah Layar (Tempat Gambar) --}}
        <div class="hidden lg:flex lg:w-1/2 min-h-screen bg-slate-200 relative overflow-hidden">
            <img src="{{ asset('images/login-bg.jpg') }}" alt="Gedung Sekolah" class="w-full h-full object-cover">
        </div>
    </div>

    <script>
        function fillLogin(email, password) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = password;
        }

        function togglePasswordVisibility() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eye-icon');
            const eyeSlashIcon = document.getElementById('eye-slash-icon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('hidden');
                eyeSlashIcon.classList.add('hidden');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.add('hidden');
                eyeSlashIcon.classList.remove('hidden');
            }
        }

        function toggleDemoCredentials() {
            const demoCreds = document.getElementById('demo-credentials');
            const toggleText = document.getElementById('demo-toggle-text');
            if (demoCreds.classList.contains('hidden')) {
                demoCreds.classList.remove('hidden');
                toggleText.innerHTML = 'Sembunyikan &uarr;';
            } else {
                demoCreds.classList.add('hidden');
                toggleText.innerHTML = 'Lihat Kredensial &darr;';
            }
        }
    </script>
</body>
</html>
