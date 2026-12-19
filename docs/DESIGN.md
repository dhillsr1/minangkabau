# DESIGN.md: Fondasi Visual & Tema
## Desktop Environment (Hyprland) di Dalam Browser

Dokumen ini adalah acuan visual untuk semua anggota tim. Semua komponen harus memakai token di dokumen ini, bukan nilai warna/font/radius hardcode.

**Referensi konsep:** SekaiPop (https://github.com/Blapples/SekaiPop). Yang diambil hanya konsep visualnya: nuansa desktop Hyprland yang rapi, blok bergaya "keycap/soft 2.5D" (outline gelap, edge/ring terang, shadow keras ke bawah), palet pastel yang terkontrol, dan motion yang halus. Tidak ada config/asset mentah SekaiPop yang disalin.

**Arah desain (Design Read):**
- Jenis halaman: desktop environment di dalam browser (single-page shell).
- Audiens: pengunjung web yang menjelajah konten lewat metafora desktop.
- Bahasa visual: Hyprland-inspired, pastel gelap, blok keycap/soft 2.5D, bersih dan fungsional.
- Dial: ENERGY 2 / RHYTHM 2 / MOTION 2 (hidup dan jelas, tidak senyap tapi tidak berlebihan).

---

## 1. Palet Warna (Token)

Palet memakai peran (role), bukan nama warna di komponen. Nilai hex di bawah adalah nilai default tema "Sekai Slate" (gelap). Semua nilai ini wajib dipindahkan ke CSS variables di `resources/css/app.css` (Fase B).

### 1.1 Token inti

| Token CSS variable | Hex | Peran | Pemakaian |
|---|---|---|---|
| `--color-bg` | `#1A2332` | Latar utama | Background area desktop, lapisan dasar |
| `--color-bg-deep` | `#121A27` | Latar terdalam | Shadow ambience, layer belakang |
| `--color-surface` | `#243247` | Permukaan panel | Window body, dock, launcher panel |
| `--color-surface-alt` | `#2C3D56` | Permukaan naik | Hover surface, input, item aktif |
| `--color-surface-high` | `#F4F8FC` | Permukaan terang | Tombol/keycap terang, chip, highlight kontras |
| `--color-border` | `#3A4E68` | Garis/border utama | Outline window, pemisah, border komponen |
| `--color-border-dark` | `#0F1824` | Outline gelap (keycap) | Outline luar gaya keycap, shadow stroke |
| `--color-edge` | `#DCEAF6` | Ring/edge terang | Ring dalam tipis (efek keycap), highlight tepi atas |
| `--color-text` | `#EAF2FA` | Teks utama | Teks primer di atas permukaan gelap |
| `--color-text-muted` | `#9FB2C9` | Teks sekunder | Label, caption, metadata |
| `--color-text-inverse` | `#1A2332` | Teks di permukaan terang | Teks di atas `--color-surface-high` / accent terang |
| `--color-accent` | `#7DD9C8` | Aksen utama (mint/teal) | Tombol utama, indikator aktif, focus ring, workspace aktif |
| `--color-accent-soft` | `#A8E8DC` | Aksen lembut | Hover accent, glow halus, badge |
| `--color-accent-alt` | `#F2A7C2` | Aksen sekunder (pink) | Notifikasi/alert lembut, penanda sekunder, detail dekoratif kecil |
| `--color-success` | `#86D9A0` | Status sukses | Toast sukses, indikator ok |
| `--color-warning` | `#F2D08A` | Status peringatan | Toast warning |
| `--color-danger` | `#F28B9A` | Status error | Toast error, aksi destruktif |
| `--color-overlay` | `rgba(15, 24, 36, 0.45)` | Overlay | Scrim di belakang launcher/modal |
| `--color-glass` | `rgba(36, 50, 71, 0.78)` | Permukaan kaca | Topbar/dock semi-transparan |

### 1.2 Aturan pakai warna

- Komponen hanya boleh memakai `var(--color-*)` atau kelas Tailwind yang sudah dimap ke token. Tidak boleh hex/rgb langsung di komponen.
- Kontras teks: teks normal minimal 4.5:1, teks besar minimal 3:1 (WCAG AA). Pasangan aman default: `--color-text` di atas `--color-surface`/`--color-bg`; `--color-text-inverse` di atas `--color-accent`/`--color-surface-high`.
- Aksen (`--color-accent`) dipakai untuk status aktif/fokus/aksi utama, bukan untuk mewarnai seluruh permukaan.
- Aksen sekunder (`--color-accent-alt`) dipakai hemat (penanda, detail kecil), bukan warna dominan.

---

## 2. Tipografi

Tujuan: sans-serif geometris yang modern, mudah dibaca di UI, terasa "desktop" (bukan font dekoratif).

| Peran | Font | Fallback | Alasan |
|---|---|---|---|
| UI utama (`--font-ui`) | `Plus Jakarta Sans` | `ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, sans-serif` | Geometris, ramah layar, bobot beragam; dekat dengan nuansa sans modern yang dipakai referensi, tersedia bebas untuk web |
| Monospace (`--font-mono`) | `JetBrains Mono` | `ui-monospace, SFMono-Regular, Menlo, Consolas, monospace` | Untuk label teknis kecil (jam, indikator), tetap terbaca |

**Skala ukuran (token):**
- `--text-xs`: `0.75rem` (12px) : label kecil/tray
- `--text-sm`: `0.875rem` (14px) : body kecil, item menu
- `--text-base`: `1rem` (16px) : body default
- `--text-lg`: `1.125rem` (18px) : judul window
- `--text-xl`: `1.25rem` (20px) : heading section

**Bobot:** 400 (regular), 500 (medium), 600 (semibold), 700 (bold). Default UI: 500.

**Aset font:** disimpan lokal di `public/fonts/` (atau `resources/fonts/` lalu diproses Vite) saat Fase B, format woff2. Jangan bergantung pada CDN saat runtime.

---

## 3. Radius, Spacing, Border, Shadow, Blur

### 3.1 Radius

| Token | Nilai | Pemakaian |
|---|---|---|
| `--radius-sm` | `6px` | Badge kecil, chip, scrollbar |
| `--radius-md` | `10px` | Tombol, input, item menu |
| `--radius-lg` | `14px` | Window, card, panel launcher |
| `--radius-xl` | `18px` | Dock container, topbar pill (jika dipakai) |
| `--radius-full` | `9999px` | Hanya untuk dot indikator / avatar bulat |

Aturan: radius konsisten per jenis komponen. Jangan membuat semua elemen pill.

### 3.2 Spacing (basis 4px)

| Token | Nilai |
|---|---|
| `--space-1` | `4px` |
| `--space-2` | `8px` |
| `--space-3` | `12px` |
| `--space-4` | `16px` |
| `--space-5` | `20px` |
| `--space-6` | `24px` |
| `--space-8` | `32px` |

### 3.3 Border & efek "keycap"

Gaya khas (diambil dari konsep SekaiPop, diterjemahkan ke CSS):
- Outline luar: `1px solid var(--color-border-dark)` (atau `--color-border` untuk varian lembut).
- Ring/edge atas: `1px solid var(--color-edge)` tipis di sisi dalam atas (bisa via `box-shadow: inset 0 1px 0 var(--color-edge)`).
- Shadow keras ke bawah (bukan blur lebar): `box-shadow: 0 3px 0 var(--color-border-dark), 0 6px 14px rgba(0,0,0,0.22)`.
- State tekan (active): turun 2px (`transform: translateY(2px)`) dan shadow bawah mengecil.

Ini dipakai untuk tombol utama, item dock, dan elemen interaktif bergaya keycap. Window/panel besar memakai shadow lebih lembut (lihat bawah).

### 3.4 Shadow

| Token | Nilai | Pemakaian |
|---|---|---|
| `--shadow-keycap` | `0 3px 0 var(--color-border-dark), 0 6px 14px rgba(0,0,0,0.22)` | Tombol/keycap |
| `--shadow-window` | `0 8px 24px rgba(0,0,0,0.28), 0 2px 0 rgba(15,24,36,0.5)` | Window/card besar |
| `--shadow-float` | `0 12px 32px rgba(0,0,0,0.32)` | Launcher/toast mengambang |

### 3.5 Blur / transparansi

- Topbar & dock: `background: var(--color-glass)` + `backdrop-filter: blur(10px)` (dengan fallback warna solid jika blur tidak didukung).
- Launcher overlay: `--color-overlay` tanpa blur berat pada seluruh halaman.
- Window body: solid (`--color-surface`), bukan kaca penuh, agar konten terbaca.
- Blur hanya untuk 1-2 lapisan permukaan (topbar/dock/overlay), bukan semua komponen.

---

## 4. Gaya Icon

- **Set icon:** Material Symbols Rounded (gaya rounded, konsisten dengan radius UI).
- **Mode:** outlined sebagai default, filled untuk state aktif/terpilih.
- **Ukuran:** 18px (kecil/tray), 20px (menu), 24px (dock/topbar aksi).
- **Warna:** mengikuti `currentColor` (mewarisi token teks/accent), bukan warna hardcode.
- **Sumber aset:** font icon lokal (woff2) di `public/fonts/` saat Fase B; fallback ke SVG inline jika perlu.
- **Aturan:** icon hanya dipakai bila memperjelas fungsi (bukan dekorasi acak). Label teks tetap ada untuk aksi penting.

---

## 5. Gaya Animasi & Motion

Prinsip: motion memberi arah/orientasi, bukan dekorasi. Semua animasi non-esensial menghormati `prefers-reduced-motion: reduce`.

| Token | Nilai | Pemakaian |
|---|---|---|
| `--ease-out` | `cubic-bezier(0.2, 0.8, 0.2, 1)` | Masuk/expand |
| `--ease-in` | `cubic-bezier(0.4, 0, 1, 1)` | Keluar/close |
| `--ease-snap` | `cubic-bezier(0.2, 1.2, 0.4, 1)` | Pop kecil (keycap) |
| `--dur-fast` | `120ms` | Hover, press |
| `--dur-base` | `200ms` | Perpindahan kecil, fade |
| `--dur-med` | `280ms` | Window/launcher open-close |

**Pola animasi:**
- Hover tombol/keycap: naik 1px halus atau perubahan warna permukaan, `--dur-fast`.
- Press keycap: `translateY(2px)` + shadow mengecil, `--dur-fast`.
- Window open: fade + scale dari 0.96 ke 1, `--dur-med`, `--ease-out`.
- Window close/minimize: fade + scale ke 0.96, `--dur-base`, `--ease-in`.
- Launcher/toast: slide + fade (dari tepi/bawah), `--dur-med`.
- Transisi workspace: konten bergeser horizontal/fade singkat, `--dur-med`, `--ease-out`.
- Tidak ada bounce berlebihan, tidak ada animasi loop dekoratif.

---

## 6. Pemetaan Komponen Desktop -> Web

Ini adalah peta acuan utama. Nama komponen Blade dan perilakunya mengikuti kontrak tim.

| Komponen desktop (Hyprland/SekaiPop) | Komponen web (Blade/JS) | Fungsi | Catatan visual/perilaku |
|---|---|---|---|
| Wallpaper (hyprpaper/swww) | Background `layouts/desktop.blade.php` | Latar desktop full-screen | Gambar `public/wallpapers/default.jpg` (atau webp), cover, posisi center, fixed; di bawah semua layer |
| Waybar (bar atas) | `<x-topbar>` | Bar status atas | Tinggi tetap (~40px), glass (`--color-glass` + blur), berisi jam, indikator workspace, tray/status; teks `--text-sm` |
| Hyprland workspaces | `<x-workspace-switcher>` | Navigasi workspace 1-9 | Tombol nomor/pill kecil; aktif pakai `--color-accent`; terhubung `Alpine.store('ws')`; klik memanggil `switch(n)`; transisi konten area window |
| Hyprland window | `<x-window>` | Container aplikasi/konten | Card draggable (Orang 2) dengan header (title + kontrol minimize/close), body slot konten; gaya surface + `--shadow-window` + radius-lg; state dikelola `Alpine.store('wm')` |
| Rofi/Wofi (launcher) | `<x-launcher>` | Panel buka aplikasi/window | Panel overlay tengah, muncul via event `launcher:toggle`, daftar item yang memicu `wm:open` / event; surface gelap + shadow-float |
| Swaync/Mako (notifikasi) | `<x-notification>` | Toast notifikasi | Stack toast pojok (kanan atas), muncul via event `notify` (`title, body, type, timeout`); warna status sesuai type (info/success/error) |
| Dock (opsional desktop) | `<x-dock>` | Akses cepat aplikasi | Bar bawah tengah, glass, ikon+label ringkas, memicu `wm:open`/launcher; item gaya keycap kecil |
| Area kerja (tiling area) | Slot `main` di layout | Tempat window dirender | Area relatif full viewport di bawah topbar; jadi boundary window (Orang 2) |

### 6.1 Kontrak teknis yang wajib diikuti komponen

**Store Alpine (nama & shape tetap):**
- `Alpine.store('wm')`: state `windows` = array `{id, title, url/slot, minimized, z, x, y, w, h}`; method `open(id)`, `close(id)`, `minimize(id)`, `focus(id)`, `toggle(id)`.
- `Alpine.store('ws')`: state `current` (1-9); method `switch(n)`.

**Event global (window.dispatchEvent):**
- `launcher:toggle` (tanpa detail) : buka/tutup launcher.
- `wm:open` detail `{id}` : buka window.
- `notify` detail `{title, body, type: 'info'|'success'|'error', timeout}` : tampilkan toast.

**Aturan token:** semua warna/font/radius/shadow/motion di komponen memakai CSS variables/token Tailwind dari dokumen ini. Jangan hardcode hex.

---

## 7. Struktur Aset (Fase B)

```
public/
  wallpapers/
    default.webp        (wallpaper utama)
  fonts/
    plus-jakarta-sans/  (woff2, 400/500/600/700)
    jetbrains-mono/     (woff2, 400/500)
    material-symbols-rounded.woff2
  icons/                (svg tambahan jika perlu, optional)
resources/
  css/
    app.css             (CSS variables + base layer)
  js/
    app.js
    window-manager.js   (stub, milik Orang 2)
    shortcuts.js        (stub, milik Orang 3)
    notifications.js    (stub, milik Orang 3)
  views/
    layouts/
      desktop.blade.php
    components/
      topbar.blade.php
      workspace-switcher.blade.php
      window.blade.php        (stub)
      launcher.blade.php      (stub)
      dock.blade.php          (stub)
      notification.blade.php  (stub)
    pages/
      home.blade.php          (dummy /)
```

Nama file/folder: huruf kecil, kebab-case, tanpa spasi.

---

## 8. Catatan untuk Tim

- **Orang 2 (window system):** pakai `--shadow-window`, `--radius-lg`, `--color-surface/border`; animasi open/close ikuti token motion. Boundary drag = area `main`.
- **Orang 3 (launcher/dock/notification):** launcher pakai `--shadow-float` + `--color-overlay`; dock pakai `--color-glass` + blur; toast pakai warna status token. Dengarkan/dispatch event sesuai kontrak.
- **Orang 4 (konten):** render konten di dalam slot window; jangan hardcode warna, pakai token. Route `/` dummy akan dibuat Orang 1 untuk test layout (lihat catatan fase C).
- Jika butuh token baru, tambahkan dulu di `app.css` + `tailwind.config.js` lewat kesepakatan (pemilik: Orang 1), jangan tambah hex lokal di komponen.
