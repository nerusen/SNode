# TUGAS: Audit Menyeluruh & Perombakan Struktur Layout/UI SNode (Pelican Panel)

Saya ingin kamu melakukan **audit menyeluruh** dan merombak total **rangka/struktur layout asli** (Blade views, Livewire/Filament components, dan CSS) pada project **SNode (Pelican Panel)** — bukan sekadar menambal CSS override saja.

**ATURAN UTAMA:**
- **DILARANG merusak backend**, route, controller, database, atau logic internal panel.
- Fokus utama saat ini adalah **LETAK, POSISI, LAYOUT, UKURAN, SPACING, DAN KEPADATAN (COMPACT)** di **Mobile maupun Desktop**. Urusan warna/tema dibahas belakangan.
- Lakukan **audit satu per satu di SEMUA halaman** (Console, Files, Databases, Backups, Schedules, Network, Startup, Settings, Admin Dashboard, Servers, Nodes, Users, Roles, Eggs, dll.).
- Jangan halusinasi class atau path. Periksa file asli di repo terlebih dahulu sebelum mengubahnya.

---

## 1. Masalah Kritis yang Ditemukan Saat Ini
- **Halaman Files (Toolbar Icon):** 6 ikon aksi di pojok kiri atas menempel terlalu rapat tanpa jarak/container yang jelas, sementara di sebelahnya ada ruang kosong besar sebelum kolom Search.
- **Inkonsistensi Global:** Hampir semua ikon, button, button group, dan row di berbagai halaman memiliki posisi, alignment, padding, dan jarak yang tidak seragam.
- **Pendekatan Sebelumnya Salah:** Hanya menggunakan CSS override parsial (`!important`) sehingga rangka asli Filament/Blade tidak berubah secara struktural dan hasilnya berantakan.

---

## 2. Konsep Layout & Referensi Visual (Wajib Diikuti)

Rangka dan proporsi UI harus mengadopsi gabungan 3 konsep dashboard modern berikut:

### A. Struktur Global & Bento Grid (Konsep 1 — Findexa Style)
- **Sidebar Kiri:** Terkelompok rapi dengan label kategori kecil uppercase/muted (misal: *MAIN MENU*, *MANAGEMENT*, *SYSTEM*). Item aktif menggunakan pill/highlight solid yang tegas dengan sudut membulat rapi.
- **Topbar:** Ramping & fungsional. Kolom **Search** berada di tengah/kiri-tengah dengan tinggi tipis, dan grup ikon aksi kecil (notifikasi, utilitas, avatar) sejajar rapi di kanan dengan jarak konsisten.
- **Page Header:** Kiri berisi judul halaman + subjudul singkat (1 baris muted), kanan berisi kontrol kontekstual (filter/date/status) dan tombol aksi utama (primary button) yang sejajar horizontal.
- **Grid Bento Rapi:** Kartu-kartu metrik/statistik disusun dalam grid proporsional (2-3 kolom di desktop, 2 kolom di mobile) dengan `gap` seragam. Tiap card punya header kecil (ikon + judul di kiri, menu titik tiga / pill kecil di kanan), nilai angka besar & tegas di tengah, dan info sekunder di bawah.
- **Aksi Utama di Dalam Card:** Jika ada aksi cepat, kelompokkan sejajar 2 tombol (primary & secondary/outline) yang seimbang.
- **Tabel Compact:** Header kolom bersih, jarak antar baris rapat tapi tetap mudah dibaca, tiap baris memiliki ikon/thumbnail kecil di kiri, teks rapi, pill status kecil, dan menu aksi di ujung kanan.

### B. Hierarchy, Toolbar & File/Docs Grid (Konsep 2 — Taskori/Docs Style)
- **Header & Toolbar Terpadu:** Judul halaman besar di kiri, sementara di kanan sejajar horizontal terdapat **Search bar kompak + tombol Filter + toggle view/ikon aksi** dengan jarak seragam (`gap-2` atau `8px`), bukan menempel di kiri.
- **Grid Card & Aksi:** Kartu item tersusun dalam grid rapi (3 kolom di desktop) dengan ikon kecil di dalam kotak sudut membulat di kiri atas, judul, deskripsi 2-3 baris compact, dan 1 tombol aksi kecil di kiri bawah.
- **Daftar Item / Folder Shortcut:** Menggunakan ikon folder/file proporsional dalam satu baris horizontal yang rapi dengan jarak simetris, bukan list memanjang yang boros ruang.
- **Panel Samping / Action Bar:** Jika ada ikon-ikon utilitas (edit, hapus, download, copy, dll.), wajib dibungkus dalam **container/bar khusus dengan jarak rata (`gap-2` / `space-x-2`)**, ukuran tombol seragam (misal `32px x 32px`), dan rata tengah vertikal.

### C. Density, Pill Navigation & Minimalist Spacing (Konsep 3 — Saasify Style)
- **Sidebar / Navigasi:** Sangat bersih dan ringan, item aktif menggunakan pill kontras tinggi dengan radius membulat penuh atau tegas.
- **Typography Scale Ketat:** Kontras ukuran yang jelas antara label kategori kecil (`10px–11px`), metadata (`11px–12px`), body/table (`12px–13px`), dan angka/metric besar.
- **Stacked List Compact:** Daftar antrean/item menggunakan layout horizontal padat: ikon/avatar kiri → judul + subteks 1 baris → metadata & badge status di kanan. Padding antar baris sangat efisien sehingga banyak data muat dalam 1 layar.
- **Mini Stat Cards:** Metric kecil ditampilkan 2 kolom berdampingan dengan judul di kiri atas, ikon kecil dalam lingkaran di kanan atas, dan angka + satuan di bawah.

---

## 3. Instruksi Eksekusi & Audit Berkala (Lakukan Bertahap)

### Tahap 1: Audit File & Rangka Asli
1. Petakan semua file **layout, Blade views, Filament resources/pages, dan CSS** yang mengatur:
   - Topbar, Sidebar, Page Header, Main Content Wrapper
   - Halaman **Console** (button group Start/Restart/Stop, stat cards, terminal wrapper)
   - Halaman **Files** (toolbar icon bar, search input, breadcrumb, tabel file, action icons)
   - Halaman **Databases, Backups, Schedules, Network, Startup, Settings**
   - Halaman **Admin** (Dashboard, Servers, Nodes, Users, Roles, Eggs, Settings)
2. Laporkan daftar file asli yang akan diubah sebelum melakukan perubahan besar.

### Tahap 2: Standarisasi Sistem Spacing, Button & Icon (Global)
- Buat sistem **design token** yang konsisten untuk seluruh panel (tanpa tambal sulam acak):
  - Ukuran ikon standar: `14px` (di dalam tombol/badge), `16px` (di tabel/toolbar), `18px–20px` (di header card/nav).
  - Ukuran tombol ikon (square icon button): seragam (misal `30px x 30px` di mobile, `32px x 32px` di desktop) dengan `border`, `border-radius`, dan `gap` antar tombol minimal `6px–8px` (tidak boleh saling menempel).
  - Standar button group & action bar agar selalu sejajar vertikal (`items-center`) dan tidak berantakan saat wrap di mobile.
  - Standar table density: padding sel rapi (`py-1.5 px-2.5` di mobile, `py-2 px-3` di desktop), checkbox proporsional, ikon aksi kanan diberi jarak yang rapi.

### Tahap 3: Perombakan Rangka per Halaman (Wajib Sentuh View Aslinya)
1. **Halaman Files (Prioritas #1):**
   - Perbaiki struktur toolbar atas: kelompokkan ikon aksi (create file, create folder, upload, pull, dll.) dalam 1 container flex/grid yang rapi dengan `gap-2` (`8px`) dan ukuran tombol seragam (tidak boleh rapat/dempet).
   - Sejajarkan toolbar ikon dan Search bar dengan rapi di desktop (1 baris: kiri/kanan proporsional) dan di mobile (2 baris rapi atau flex-wrap dengan `gap-2` yang seimbang, lebar search bar penuh/proporsional).
   - Rapikan jarak ikon folder, checkbox, nama file, serta 3 ikon aksi di kanan (`eye`, `ellipsis`, `trash`) agar simetris dan mudah ditekan.
2. **Halaman Console:**
   - Susun ulang layout agar seimbang antara tombol power (`Start/Restart/Stop`), grid stat cards (2 kolom di mobile, 3-6 kolom proporsional di desktop), dan area terminal console.
3. **Semua Halaman Lain (Server & Admin):**
   - Audit dan rapikan setiap tabel, form, tabs menu, card, modal, dan button header agar 100% mengikuti kepadatan dan struktur referensi di atas.

### Tahap 4: Verifikasi Akhir
- Pastikan tampilan **Desktop (`>= 1024px`)** dan **Mobile (`< 640px`)** sama-sama compact, proporsional, tidak ada ikon yang dempet/bertumpuk, dan tidak ada overflow horizontal.
- Berikan ringkasan file Blade/Filament/CSS apa saja yang diubah per halaman.
- Jalankan `npm run build` / laporkan perintah deploy yang perlu dijalankan.
