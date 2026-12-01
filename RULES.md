# Refactoring & UI Rules: SIM Monitoring SPMB

## Context & Existing Architecture
- Proyek ini sudah memiliki autentikasi manual (`AuthController`), middleware `CheckRole` (`role:ketua_spmb` dan `role:panitia`), serta model `User`, `Divisi`, `Tugas`, `PengumpulanTugas`, dan `RiwayatAktivitas`.
- JANGAN membuat fitur registrasi publik. Pertahankan sistem login, route names, dan relasi database yang sudah ada (`nama_lengkap`, `nama_divisi`, `progres_persen`, `status_verifikasi`).

## Tech Stack Frontend (Full Tailwind CSS CDN - Tanpa Vite / Bootstrap)
- **TIDAK menggunakan Bootstrap** (`bootstrap.min.css`, `bootstrap.bundle.min.js`, `bootstrap-icons`, atau class utility Bootstrap seperti `.d-flex`, `.card`, `.btn-*`, `.badge`, `.modal`, `.offcanvas`) dan **TIDAK menggunakan Vite** (`vite.config.js` / `@vite`).
- Seluruh UI dibangun murni dengan **Tailwind CSS Play CDN** (`cdn.tailwindcss.com`), **Google Fonts (`IBM Plex Sans` & `IBM Plex Mono`)**, **Material Symbols Outlined** untuk ikon, **Chart.js** via CDN bila dibutuhkan analitik, dan **Vanilla JS** ringan (`window.spmbUi` di `layouts/app.blade.php`) untuk modal, slide-over drawer, tab filter, dan interaksi form.
- Karena memakai Tailwind CDN, perubahan class Tailwind di file Blade langsung berlaku tanpa langkah build (`npm run build`).

## UI/UX Rules (Minimalist & Data-Focused, Anti-AI Slop)
- Desain bergaya operational tool / SaaS analitik (seperti Linear/Stripe).
- Palet warna utama: Canvas `#F8F9FA`, Surface `#FFFFFF`, Hover/Container `#EDEEEF` / `#F3F4F5`, Text utama `#091426`, Text sekunder `#334155` / `#475569`, Border hairline `1px solid #E2E8F0` / `#CBD5E1` (tanpa drop-shadow tebal).
- Maksimal border-radius `6px`. Hindari gradient, warna neon, atau ilustrasi dekoratif.
- **Tipografi & Kontras (WCAG AA)**:
  - Gunakan `font-mono` dan `tabular-nums` pada angka statistik, persentase, target/capaian, dan tanggal.
  - Ukuran font teks fungsional/body/badge **minimal `12px–14px`** (hindari `10px–11px` atau class `.small` bawaan browser/framework).
  - Kontras teks terhadap latar belakang harus memenuhi standar WCAG AA (`>= 4.5:1`, hindari abu-abu terlalu pudar seperti `#94A3B8` atau `#CBD5E1` untuk teks/ikon fungsional).
- **Single-Surface Discipline**: Hindari *nested cards* (kotak berborder di dalam card atau drawer); gunakan pemisah hairline (`divide-y` / `border-t` / `border-l-2`) dan *sentence case* pada label status atau badge.
- Prioritaskan kepadatan informasi (`overflow-x-auto`, spacing konsisten) agar data mudah dipindai tanpa banyak scrolling.
