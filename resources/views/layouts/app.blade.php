<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    <title>@yield('title', 'SIM Monitoring SPMB')</title>

    {{-- Fonts (IBM Plex Sans & IBM Plex Mono) & Material Symbols --}}
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin=""/>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>

    {{-- Tailwind CSS CDN & Design Tokens --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        "surface": "#f8f9fa",
                        "on-surface-variant": "#334155",
                        "surface-container": "#edeeef",
                        "surface-container-low": "#f3f4f5",
                        "surface-container-lowest": "#ffffff",
                        "primary": "#091426",
                        "primary-container": "#1e293b",
                        "secondary": "#334155",
                        "outline-variant": "#cbd5e1",
                    },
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
            background-color: #f8f9fa;
            color: #091426;
            font-size: 14px;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }
        button:not(:disabled),
        [role="button"]:not([aria-disabled="true"]),
        select:not(:disabled) {
            cursor: pointer;
        }
        .tabular-nums {
            font-variant-numeric: tabular-nums;
            font-feature-settings: "tnum";
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 20;
            vertical-align: middle;
        }
        .table-scroll::-webkit-scrollbar { height: 6px; }
        .table-scroll::-webkit-scrollbar-track { background: #f1f5f9; }
        .table-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
    </style>
    @stack('styles')
</head>
<body class="bg-[#f8f9fa] text-[#091426] antialiased font-sans">

    {{-- SIDEBAR KIRI (260px) --}}
    <aside class="fixed left-0 top-0 h-full w-[260px] bg-blue-700 border-r border-blue-800 z-50 flex flex-col justify-between select-none text-white">
        <div class="flex flex-col min-h-0 overflow-y-auto">
            {{-- Brand / Header --}}
            <div class="min-h-[4.5rem] px-4 py-3.5 flex flex-col justify-center border-b border-blue-600/60">
                <span class="text-[18px] font-bold text-white leading-snug tracking-tight">MONITORING SPMB</span>
                @if(!Auth::user()->isKetua())
                    <span class="text-[14px] leading-snug text-blue-100 mt-0.5 font-semibold">
                        {{ Auth::user()->divisi?->nama_divisi ?? 'Panitia SPMB' }}
                    </span>
                @endif
            </div>

            {{-- Navigasi Menu --}}
            <nav class="p-2.5 space-y-1">
                @if(Auth::user()->isKetua())
                    {{-- Dashboard --}}
                    <a href="{{ route('admin.dashboard') }}"
                       class="flex items-center gap-2.5 px-3 py-2 rounded-md text-[14px] transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-blue-800 text-white font-semibold' : 'text-blue-100 hover:bg-blue-600/70 hover:text-white' }}">
                        <span class="material-symbols-outlined text-[19px]">grid_view</span>
                        <span>Dashboard</span>
                    </a>

                    {{-- Monitoring Capaian --}}
                    <a href="{{ route('admin.monitoring') }}"
                       class="flex items-center gap-2.5 px-3 py-2 rounded-md text-[14px] transition-colors {{ request()->routeIs('admin.monitoring') || request()->routeIs('admin.review') || request()->routeIs('admin.tugas.edit') ? 'bg-blue-800 text-white font-semibold' : 'text-blue-100 hover:bg-blue-600/70 hover:text-white' }}">
                        <span class="material-symbols-outlined text-[19px]">monitoring</span>
                        <span>Monitoring Capaian</span>
                    </a>

                    {{-- Master Divisi --}}
                    <a href="{{ route('admin.divisi.index') }}"
                       class="flex items-center gap-2.5 px-3 py-2 rounded-md text-[14px] transition-colors {{ request()->routeIs('admin.divisi.*') ? 'bg-blue-800 text-white font-semibold' : 'text-blue-100 hover:bg-blue-600/70 hover:text-white' }}">
                        <span class="material-symbols-outlined text-[19px]">groups</span>
                        <span>Master Divisi</span>
                    </a>

                    {{-- Buat Tugas --}}
                    <a href="{{ route('admin.tugas.create') }}"
                       class="flex items-center gap-2.5 px-3 py-2 rounded-md text-[14px] transition-colors {{ request()->routeIs('admin.tugas.create') ? 'bg-blue-800 text-white font-semibold' : 'text-blue-100 hover:bg-blue-600/70 hover:text-white' }}">
                        <span class="material-symbols-outlined text-[19px]">add_task</span>
                        <span>Buat Tugas</span>
                    </a>

                    {{-- Bukti Laporan --}}
                    @php
                        $pendingLaporanCount = \App\Models\PengumpulanTugas::where('status_verifikasi', 'menunggu')->count();
                    @endphp
                    <a href="{{ route('admin.bukti-laporan') }}"
                       class="flex items-center justify-between px-3 py-2 rounded-md text-[14px] transition-colors {{ request()->routeIs('admin.bukti-laporan') ? 'bg-blue-800 text-white font-semibold' : 'text-blue-100 hover:bg-blue-600/70 hover:text-white' }}">
                        <div class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-[19px]">description</span>
                            <span>Bukti Laporan</span>
                        </div>
                        @if($pendingLaporanCount > 0)
                            <span class="inline-flex items-center justify-center min-w-[24px] h-6 px-2 text-xs font-mono tabular-nums font-semibold rounded-md bg-white text-blue-800 border border-blue-200">
                                {{ $pendingLaporanCount }}
                            </span>
                        @endif
                    </a>

                    {{-- Ekspor LPJ --}}
                    <a href="{{ route('admin.laporan') }}"
                       class="flex items-center gap-2.5 px-3 py-2 rounded-md text-[14px] transition-colors {{ request()->routeIs('admin.laporan') ? 'bg-blue-800 text-white font-semibold' : 'text-blue-100 hover:bg-blue-600/70 hover:text-white' }}">
                        <span class="material-symbols-outlined text-[19px]">ios_share</span>
                        <span>Ekspor LPJ</span>
                    </a>
                @else
                    {{-- Navigasi Operasional Staff Panitia --}}
                    <div class="px-3 py-2 text-[13px] text-blue-200 font-semibold">Navigasi Operasional</div>
                    <a href="{{ route('staff.tugas-saya') }}"
                       class="flex items-center gap-2.5 px-3 py-2 rounded-md text-[14px] transition-colors {{ request()->routeIs('staff.tugas-saya') || request()->routeIs('staff.lapor') ? 'bg-blue-800 text-white font-semibold' : 'text-blue-100 hover:bg-blue-600/70 hover:text-white' }}">
                        <span class="material-symbols-outlined text-[19px]">assignment</span>
                        <span>Tugas Saya</span>
                    </a>
                    <a href="{{ route('staff.riwayat-laporan') }}"
                       class="flex items-center gap-2.5 px-3 py-2 rounded-md text-[14px] transition-colors {{ request()->routeIs('staff.riwayat-laporan') ? 'bg-blue-800 text-white font-semibold' : 'text-blue-100 hover:bg-blue-600/70 hover:text-white' }}">
                        <span class="material-symbols-outlined text-[19px]">history</span>
                        <span>Riwayat Laporan</span>
                    </a>
                    <a href="{{ route('staff.arsip-publikasi') }}"
                       class="flex items-center gap-2.5 px-3 py-2 rounded-md text-[14px] transition-colors {{ request()->routeIs('staff.arsip-publikasi') ? 'bg-blue-800 text-white font-semibold' : 'text-blue-100 hover:bg-blue-600/70 hover:text-white' }}">
                        <span class="material-symbols-outlined text-[19px]">folder_open</span>
                        <span>Arsip Publikasi</span>
                    </a>
                @endif
            </nav>
        </div>

        {{-- Profil Pengguna Bawah --}}
        <div class="p-3 border-t border-blue-600/60">
            <div class="flex items-center justify-between gap-2.5 p-2 rounded hover:bg-blue-600/50 transition-colors w-full">
                <div class="flex items-center gap-2.5 flex-1 min-w-0">
                    <div class="w-9 h-9 rounded-full bg-blue-900 flex items-center justify-center shrink-0">
                        <span class="text-[13px] font-bold text-white leading-none font-mono">
                            {{ strtoupper(substr(Auth::user()->nama_lengkap, 0, 2)) }}
                        </span>
                    </div>
                    <div class="flex flex-col flex-1 min-w-0">
                        <span class="text-[14px] text-white font-semibold leading-snug break-words" title="{{ Auth::user()->nama_lengkap }}">
                            {{ Auth::user()->nama_lengkap }}
                        </span>
                        <span class="text-[13px] text-blue-100 font-medium leading-snug mt-0.5">
                            {{ Auth::user()->isKetua() ? 'Administrator' : 'Panitia SPMB' }}
                        </span>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="m-0 shrink-0">
                    @csrf
                    <button type="submit" class="inline-flex items-center justify-center w-8 h-8 text-blue-100 hover:text-white transition-colors rounded hover:bg-blue-800" title="Keluar Sesi" aria-label="Keluar Sesi">
                        <span class="material-symbols-outlined text-[19px]">logout</span>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- MAIN WRAPPER (Offset sidebar 260px) --}}
    <div class="pl-[260px]">
        {{-- TOP HEADER BAR (h-16, 64px) --}}
        <header class="fixed top-0 left-[260px] right-0 h-16 bg-white border-b border-slate-200 z-40 px-6 lg:px-8 flex items-center justify-between">
            @if(Auth::user()->isKetua())
                @php
                    $adminTopbarTitle = match (true) {
                        request()->routeIs('admin.dashboard') => 'Dashboard',
                        request()->routeIs('admin.monitoring') => 'Monitoring Capaian',
                        request()->routeIs('admin.divisi.*') => 'Master Divisi',
                        request()->routeIs('admin.review') => 'Review Tugas',
                        request()->routeIs('admin.tugas.create') => 'Buat Tugas',
                        request()->routeIs('admin.tugas.edit') => 'Edit Tugas',
                        request()->routeIs('admin.bukti-laporan') => 'Bukti Laporan',
                        request()->routeIs('admin.laporan') => 'Ekspor LPJ',
                        default => 'Panel Ketua SPMB',
                    };
                @endphp
                <div class="flex items-center gap-2.5">
                    <span class="w-1.5 h-5 rounded-sm bg-blue-700"></span>
                    <span class="text-[15px] font-semibold text-slate-900 tracking-tight font-sans">{{ $adminTopbarTitle }}</span>
                </div>
            @else
                <div class="flex items-center gap-2.5 min-w-0 text-[14px] font-sans">
                    <span class="text-slate-900 font-semibold">Portal Panitia</span>
                    <span class="text-slate-600">/</span>
                    <span class="text-slate-600 font-medium truncate">{{ Auth::user()->divisi?->nama_divisi ?? 'Divisi Panitia' }}</span>
                    <div class="h-4 w-px bg-slate-200 hidden sm:block mx-1"></div>
                    <span class="hidden sm:inline-flex items-center gap-1 text-[13px] text-slate-600 font-medium">
                        <span>T.A.</span>
                        <span class="font-mono tabular-nums text-slate-900">2025/2026</span>
                        <span>&bull; Gelombang</span>
                        <span class="font-mono tabular-nums text-slate-900">1</span>
                    </span>
                </div>
            @endif

            <div class="flex items-center gap-4 shrink-0">
                @if(Auth::user()->isKetua())
                    <div class="flex items-center gap-2 text-slate-600 text-[13px] font-sans">
                        <span class="material-symbols-outlined text-[16px] text-slate-600">calendar_today</span>
                        <span class="font-semibold text-slate-900">T.A. <span class="font-mono tabular-nums">2025/2026</span></span>
                        <span class="text-slate-600">&bull;</span>
                        <span>Gelombang <span class="font-mono tabular-nums">1</span></span>
                    </div>
                @endif

                <div class="w-8 h-8 rounded-full bg-blue-700 flex items-center justify-center text-white" title="{{ Auth::user()->nama_lengkap }}">
                    <span class="material-symbols-outlined text-white text-[18px]">person</span>
                </div>
            </div>
        </header>

        {{-- MAIN CONTENT AREA --}}
        <main class="w-full pt-24 pb-8 px-6 lg:px-8 bg-[#f8f9fa] min-h-screen">
            {{-- Flash Messages --}}
            @if(session('success'))
                <div class="mb-4 p-3 rounded-md bg-emerald-50 border border-emerald-200 text-emerald-800 text-[13px] font-medium flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px] text-emerald-700">check_circle</span>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-800 hover:opacity-75 font-bold px-1">✕</button>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 p-3 rounded-md bg-rose-50 border border-rose-200 text-rose-800 text-[13px] font-medium flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px] text-rose-700">error</span>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-rose-800 hover:opacity-75 font-bold px-1">✕</button>
                </div>
            @endif

            @if(isset($errors) && $errors->any())
                <div class="mb-4 p-3 rounded-md bg-rose-50 border border-rose-200 text-rose-800 text-[13px] font-medium">
                    <div class="flex items-center gap-2 mb-1">
                        <span class="material-symbols-outlined text-[18px]">error</span>
                        <span class="font-semibold">Terjadi kesalahan input:</span>
                    </div>
                    <ul class="list-disc list-inside space-y-0.5 ps-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        window.spmbUi = (() => {
            const syncBodyLock = () => {
                const hasOpen = document.querySelector('[data-ui-overlay][aria-hidden="false"]');
                document.body.classList.toggle('overflow-hidden', Boolean(hasOpen));
            };

            const openModal = (id) => {
                const el = document.getElementById(id);
                if (!el) return;
                el.classList.remove('hidden');
                el.classList.add('flex');
                el.setAttribute('aria-hidden', 'false');
                syncBodyLock();
            };

            const closeModal = (id) => {
                const el = typeof id === 'string' ? document.getElementById(id) : id;
                if (!el) return;
                el.classList.add('hidden');
                el.classList.remove('flex');
                el.setAttribute('aria-hidden', 'true');
                syncBodyLock();
            };

            const openDrawer = (id) => {
                const el = document.getElementById(id);
                if (!el) return;
                const panel = el.querySelector('[data-drawer-panel]');
                el.classList.remove('hidden');
                el.setAttribute('aria-hidden', 'false');
                syncBodyLock();
                requestAnimationFrame(() => {
                    if (panel) panel.classList.remove('translate-x-full');
                });
            };

            const closeDrawer = (id) => {
                const el = typeof id === 'string' ? document.getElementById(id) : id;
                if (!el) return;
                const panel = el.querySelector('[data-drawer-panel]');
                if (panel) panel.classList.add('translate-x-full');
                el.setAttribute('aria-hidden', 'true');
                setTimeout(() => {
                    if (el.getAttribute('aria-hidden') === 'true') {
                        el.classList.add('hidden');
                        syncBodyLock();
                    }
                }, 200);
            };

            document.addEventListener('click', (event) => {
                const modalCloseBtn = event.target.closest('[data-modal-close]');
                if (modalCloseBtn) {
                    closeModal(modalCloseBtn.closest('[data-ui-overlay]'));
                    return;
                }

                const drawerCloseBtn = event.target.closest('[data-drawer-close]');
                if (drawerCloseBtn) {
                    closeDrawer(drawerCloseBtn.closest('[data-ui-overlay]'));
                    return;
                }

                const backdrop = event.target.closest('[data-ui-overlay]');
                if (backdrop && event.target === backdrop) {
                    if (backdrop.dataset.uiType === 'drawer') {
                        closeDrawer(backdrop);
                    } else {
                        closeModal(backdrop);
                    }
                }
            });

            document.addEventListener('keydown', (event) => {
                if (event.key !== 'Escape') return;
                const openOverlays = [...document.querySelectorAll('[data-ui-overlay][aria-hidden="false"]')];
                const topOverlay = openOverlays[openOverlays.length - 1];
                if (!topOverlay) return;
                if (topOverlay.dataset.uiType === 'drawer') {
                    closeDrawer(topOverlay);
                } else {
                    closeModal(topOverlay);
                }
            });

            return { openModal, closeModal, openDrawer, closeDrawer };
        })();
    </script>

    @stack('scripts')
</body>
</html>
