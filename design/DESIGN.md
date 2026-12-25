# Banua Sehat — Design System

Dokumen sistem desain resmi untuk portal web publik dan dashboard admin **Akademi Keperawatan Banua Sehat**, diekstrak dari proyek Stitch **`portal-akper-11`** (`projects/15942515023641683581`).

---

## 1. Gambaran Umum

Gaya visual memadukan **Corporate Modern** yang terstruktur dengan **Humanist Warmth**: resmi, bersih, dan ramah.

- **Latar dominan:** putih bersih (`#FFFFFF`) dengan lapisan kontainer teal sangat lembut (`#F4F8F7`, `#EAF2F0`) untuk memisahkan hierarki tanpa garis tepi berat.
- **Identitas warna:** teal tua (`#004541` / `#0F5E59`) sebagai warna utama institusional, dipadukan aksen hijau muda (`#006D36` / `#4DE082`) untuk lencana akreditasi dan status positif.
- **Bentuk kontrol:** tombol aksi, lencana status, dan chip filter berbentuk kapsul (*pill*, `9999px`); kartu, panel form, dan gambar menggunakan sudut membulat lembut (`12px`–`16px`).
- **Tipografi:** keluarga tunggal **Source Sans 3** untuk keterbacaan konsisten di desktop dan mobile, serta **Source Code Pro** untuk kode pelatihan, nomor sertifikat, NIP/NIM, dan angka tabular.
- **Fotografi:** dokumenter kampus dan praktik keperawatan bercahaya alami (sudah tersemat langsung di HTML sebagai data URI base64).

---

## 2. Warna (Colors)

### 2.1 Warna Merek & Status Fungsional

| Token | Hex | Kegunaan |
| :--- | :--- | :--- |
| `accent-light` | `#4DE082` | Aksen hijau muda (dot notifikasi, tombol aksen, sorotan positif) |
| `on-accent-light` | `#003919` | Teks/ikon di atas `accent-light` |
| `success` | `#15803D` | Status berhasil / aktif |
| `on-success` | `#FFFFFF` | Teks di atas `success` |
| `success-container` | `#DCFCE7` | Latar lembut status berhasil |
| `on-success-container` | `#14532D` | Teks di atas `success-container` |
| `warning` | `#B45309` | Peringatan (mis. sisa kuota terbatas) |
| `on-warning` | `#FFFFFF` | Teks di atas `warning` |
| `warning-container` | `#FEF3C7` | Latar lencana peringatan |
| `on-warning-container` | `#78350F` | Teks di atas `warning-container` |

### 2.2 Tema Terang (Light Mode — Default Portal & Admin)

| Token | Hex | Kegunaan |
| :--- | :--- | :--- |
| `light-primary` | `#004541` | Tombol aksi utama, tautan aktif, header/sidebar admin |
| `light-on-primary` | `#FFFFFF` | Teks/ikon di atas `light-primary` |
| `light-primary-container` | `#0F5E59` | State hover tombol utama / kontainer aksen utama |
| `light-on-primary-container` | `#FFFFFF` | Teks di atas `light-primary-container` |
| `light-primary-tint` | `#E6F4F2` | Hover tombol sekunder, highlight kartu interaktif, focus ring |
| `light-on-primary-tint` | `#004541` | Teks di atas `light-primary-tint` |
| `light-secondary` | `#006D36` | Aksen hijau tua sekunder |
| `light-on-secondary` | `#FFFFFF` | Teks di atas `light-secondary` |
| `light-secondary-container` | `#C4FFCD` | Latar lencana "Pendaftaran Dibuka" / akreditasi |
| `light-on-secondary-container` | `#003919` | Teks di atas `light-secondary-container` |
| `light-error` | `#BA1A1A` | Validasi error / aksi berbahaya |
| `light-on-error` | `#FFFFFF` | Teks di atas `light-error` |
| `light-error-container` | `#FFDAD6` | Latar lencana "Kuota Penuh" / pesan error |
| `light-on-error-container` | `#93000A` | Teks di atas `light-error-container` |
| `light-background` | `#FFFFFF` | Latar belakang utama halaman |
| `light-on-background` | `#191C1C` | Teks utama di atas background |
| `light-surface` | `#FFFFFF` | Permukaan kartu, input, tabel, modal |
| `light-on-surface` | `#191C1C` | Teks utama di atas surface |
| `light-surface-container-lowest` | `#FFFFFF` | Permukaan paling rendah |
| `light-surface-container-low` | `#F4F8F7` | Latar halaman login/admin, header tabel, hover baris tabel |
| `light-surface-container` | `#EAF2F0` | Kontainer seksi sekunder / placeholder media kartu |
| `light-surface-container-high` | `#E0EBE8` | Permukaan elevasi menengah |
| `light-surface-container-highest` | `#D5E2DF` | Permukaan elevasi tinggi |
| `light-surface-variant` | `#DAE5E2` | Varian permukaan |
| `light-on-surface-variant` | `#3F4947` | Teks sekunder, label kolom tabel, metadata, hint |
| `light-outline` | `#6F7977` | Placeholder input, garis penekanan |
| `light-outline-variant` | `#D0DCD9` | Border tipis kartu, input, tabel, tombol sekunder |
| `light-inverse-surface` | `#1E2928` | Permukaan kontras terbalik (mis. toast/tooltip) |
| `light-inverse-on-surface` | `#EFF1F0` | Teks di atas `inverse-surface` |

### 2.3 Tema Gelap (Dark Mode Token Reference)

| Token | Hex |
| :--- | :--- |
| `dark-primary` | `#8FD3CC` |
| `dark-on-primary` | `#003734` |
| `dark-primary-container` | `#0F5E59` |
| `dark-on-primary-container` | `#AAEFE8` |
| `dark-primary-tint` | `#003734` |
| `dark-on-primary-tint` | `#AAEFE8` |
| `dark-secondary` | `#4DE082` |
| `dark-on-secondary` | `#003919` |
| `dark-secondary-container` | `#005227` |
| `dark-on-secondary-container` | `#C4FFCD` |
| `dark-error` | `#FFB4AB` |
| `dark-on-error` | `#690005` |
| `dark-error-container` | `#93000A` |
| `dark-on-error-container` | `#FFDAD6` |
| `dark-background` | `#101414` |
| `dark-on-background` | `#E1E3E2` |
| `dark-surface` | `#101414` |
| `dark-on-surface` | `#E1E3E2` |
| `dark-surface-container-lowest` | `#0B0F0E` |
| `dark-surface-container-low` | `#191C1C` |
| `dark-surface-container` | `#1D2020` |
| `dark-surface-container-high` | `#272B2A` |
| `dark-surface-container-highest` | `#323535` |
| `dark-surface-variant` | `#3F4947` |
| `dark-on-surface-variant` | `#BEC9C7` |
| `dark-outline` | `#899391` |
| `dark-outline-variant` | `#3F4947` |
| `dark-inverse-surface` | `#E1E3E2` |
| `dark-inverse-on-surface` | `#191C1C` |

---

## 3. Tipografi (Typography)

### 3.1 Keluarga Font & Ikon

- **Display / Headline / Title / Body / Label:** `Source Sans 3`, sans-serif (bobot `400`, `600`, `700`).
- **Monospace:** `Source Code Pro`, monospace (bobot `500`) — untuk kode pelatihan (`PLT-2027-01`), nomor sertifikat, NIP/NIM, dan angka tabular.
- **Ikon:** `Material Symbols Outlined` (`wght 100..700`, `FILL 0..1`).
- **Angka:** gunakan `tabular-nums` pada nominal rupiah, tanggal di tabel, dan kuota.

```html
<link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Source+Code+Pro:wght@500&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
```

### 3.2 Skala Tipografi

| Token | Font Family | Size | Weight | Line Height | Letter Spacing |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `display-lg` | Source Sans 3 | `44px` | `700` | `52px` | `-0.5px` |
| `display-lg-mobile` | Source Sans 3 | `30px` | `700` | `38px` | `-0.25px` |
| `headline-lg` | Source Sans 3 | `32px` | `700` | `40px` | `-0.25px` |
| `headline-md` | Source Sans 3 | `24px` | `600` | `32px` | `0px` |
| `headline-sm` | Source Sans 3 | `20px` | `600` | `28px` | `0px` |
| `title-lg` | Source Sans 3 | `18px` | `600` | `26px` | `0px` |
| `title-md` | Source Sans 3 | `16px` | `600` | `24px` | `0px` |
| `body-lg` | Source Sans 3 | `16px` | `400` | `26px` | `0px` |
| `body-md` | Source Sans 3 | `14px` | `400` | `22px` | `0px` |
| `body-sm` | Source Sans 3 | `12px` | `400` | `18px` | `0px` |
| `label-lg` | Source Sans 3 | `14px` | `600` | `20px` | `0.1px` |
| `label-md` | Source Sans 3 | `12px` | `600` | `16px` | `0.2px` |
| `label-sm` | Source Sans 3 | `12px` | `600` | `14px` | `0.3px` |
| `mono-md` | Source Code Pro | `13px` | `500` | `20px` | `0px` |

---

## 4. Tata Letak, Jarak, Bentuk & Gerak

### 4.1 Tata Letak (Layout)

- **Portal publik:** *Fixed-Max-Width Grid* maksimal **`1280px`**, padding horizontal **`24px`–`32px`** di desktop dan **`16px`** di mobile.
- **Panel admin:** sidebar kiri tetap selebar **`260px`** berwarna teal tua (`#004541`) di desktop, berubah menjadi *drawer* geser di layar **`<= 768px`**.
- **Viewport acuan Stitch:** Desktop `1280px`, Mobile `390px`.

### 4.2 Skala Jarak (Spacing)

Mengikuti kelipatan **`4px`** dan **`8px`**:

| Token | Nilai | Kegunaan Umum |
| :--- | :--- | :--- |
| `gutter-xs` | `4px` | Jarak mikro antar elemen inline |
| `gutter-sm` | `8px` | Jarak label-ikon, item compact |
| `gutter-md` | `16px` | Jarak antar kolom mobile, padding horizontal halaman mobile |
| `gutter-lg` | `24px` | Padding kartu, jarak grid desktop (`gap-6`), margin halaman |
| `gutter-xl` | `32px` | Jarak antar kelompok konten besar |
| `section` | `64px` | Jarak vertikal antar seksi desktop |
| `section-mobile` | `40px` | Jarak vertikal antar seksi mobile |
| `page-margin` | `24px` | Margin tepi halaman standar |

### 4.3 Sudut Membulat (Border Radius)

| Token | Nilai | Kegunaan |
| :--- | :--- | :--- |
| `sm` | `6px` | Elemen kecil / badge kotak bila diperlukan |
| `DEFAULT` | `10px` | Input field dan elemen kontrol form |
| `md` | `12px` | Panel kecil dan media |
| `lg` | `16px` | Kartu konten, tabel container, ikon brand kotak |
| `xl` | `24px` | Panel utama / kartu login / hero container |
| `full` | `9999px` | Tombol aksi, badge status, chip filter, tombol ikon |

### 4.4 Elevasi & Bayangan (Elevation)

Hierarki menggunakan *Diffuse White-on-White Floating Cards* dan *Tonal Layers*:

- **Border standar:** `1px solid #D0DCD9` (`border-light-outline-variant`)
- **Bayangan kartu ambient:** `0 4px 20px -2px rgba(0, 69, 65, 0.06)`
- Hindari bayangan gelap pekat dan hindari garis tepi aksen samping tebal (`border-l-4`) pada kartu.

### 4.5 Transisi & Gerak (Motion)

Hanya menganimasikan `transform`, `opacity`, dan warna:

| Token | Durasi | Delay | Timing Function |
| :--- | :--- | :--- | :--- |
| `state-change` | `150ms` | `0ms` | `ease-out` |
| `surface-enter` | `240ms` | `0ms` | `cubic-bezier(0.2, 0, 0, 1)` |
| `surface-exit` | `150ms` | `0ms` | `cubic-bezier(0.3, 0, 1, 1)` |

---

## 5. Komponen Kanonis

### 5.1 Badge (Feedback)

- **`badge-status-success`** — kapsul `rounded-full bg-light-secondary-container text-light-on-secondary-container px-3 py-1` (contoh: *Pendaftaran Dibuka*).
- **`badge-status-warning`** — kapsul `rounded-full bg-warning-container text-on-warning-container px-3 py-1` (contoh: *Sisa 4 Kursi*).
- **`badge-status-error`** — kapsul `rounded-full bg-light-error-container text-light-on-error-container px-3 py-1` (contoh: *Kuota Penuh*).
- **`badge-numeric`** — lingkaran/kapsul `h-6 min-w-[24px] rounded-full bg-light-primary text-light-on-primary px-2 tabular-nums`.
- **`badge-dot`** — titik indikator `h-2.5 w-2.5 rounded-full bg-accent-light`.

### 5.2 Button (Actions)

- **`button-primary`** — `rounded-full bg-light-primary px-6 py-2.5 text-light-on-primary shadow-sm hover:bg-light-primary-container active:scale-[0.99]`.
- **`button-secondary`** — `rounded-full border border-light-outline-variant bg-light-surface px-6 py-2.5 text-light-primary hover:bg-light-primary-tint`.
- **`button-accent`** — `rounded-full bg-accent-light px-6 py-2.5 text-on-accent-light hover:bg-light-secondary-container`.
- **`button-primary-disabled`** — `button-primary` dengan `opacity-50 pointer-events-none`.
- **`button-icon`** — `h-10 w-10 rounded-full border border-light-outline-variant bg-light-surface text-light-on-surface hover:bg-light-surface-container-low`.
- **`button-with-icon`** — `button-primary` dengan `px-5` dan ikon Material Symbols `18px` (`gap-2`).

### 5.3 Card (Containment)

Semua kartu menggunakan `rounded-lg border border-light-outline-variant bg-light-surface shadow-[0_4px_20px_-2px_rgba(0,69,65,0.06)]`:

- **`card-elevated`** — header media `h-44` (`bg-light-surface-container`) + area konten `p-6` (contoh: kartu fasilitas/laboratorium).
- **`card-action`** — header judul/meta + ringkasan + footer `pt-3 border-t border-light-outline-variant` berisi harga (`tabular-nums`) dan tombol kapsul (contoh: kartu pelatihan).
- **`card-interactive`** — tautan kartu berita dengan hover `hover:border-light-primary` dan judul berubah ke `text-light-primary`.
- **`card-interactive-2`** — kartu aksi cepat admin (`role="button"`) dengan hover `hover:bg-light-primary-tint`.

### 5.4 Input Field (Forms)

- **`input-field-text`** — `<label>` vertikal (`gap-1.5`), label `label-md`, input `rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary-tint`, teks bantuan `body-sm text-light-on-surface-variant`.
- **`input-field-icon`** — sama seperti di atas, dengan ikon `material-symbols-outlined text-[20px]` di posisi `absolute left-3.5` dan input menggunakan `pl-11 pr-3.5`.

### 5.5 Table (Data)

- Container: `overflow-x-auto rounded-lg border border-light-outline-variant bg-light-surface`.
- Header (`thead`): `bg-light-surface-container-low border-b border-light-outline-variant`, sel `px-4 py-3 text-light-on-surface-variant` dengan `label-md`.
- Baris (`tbody`): `divide-y divide-light-outline-variant`, sel `px-4 py-3.5 text-light-on-surface`, hover baris `hover:bg-light-surface-container-low`.
- **`table-standard`** — kode memakai `font-mono text-mono-md tabular-nums`, kuota `tabular-nums`.
- **`table-interactive`** — header mendukung `aria-sort` (`ascending` disorot `text-light-primary`).

---

## 6. Gaya Bahasa & Aturan Visual

- **Nada suara:** resmi, jelas, informatif, dan ramah.
- **Kapitalisasi:** *Title Case* untuk navigasi, judul halaman, dan nama program studi; *Sentence case* untuk paragraf, label formulir, dan deskripsi.
- **Terminologi baku:** *"Pelatihan & Sertifikasi"*, *"Program Studi"*, *"Berita Kampus"*, *"Pengumuman Resmi"*, *"Panel Admin"*.
- **Label tombol spesifik:** *Daftar Pelatihan*, *Lihat Jadwal*, *Simpan Pelatihan*, *Masuk ke Dashboard*.
- **Format lokal:** `25 Desember 2026`, `Rp 1.500.000`, `08.00 – 16.00 WITA`.
- **Do:** jaga konsistensi komponen antara desktop dan mobile; gunakan token warna Tailwind dari sistem desain ini.
- **Don't:** jangan gunakan gradien ungu/biru, teks gradien, border aksen samping (`border-l-4`) pada kartu, atau warna hex di luar token.

---

## 7. Daftar Halaman yang Disimpan (`design/`)

| No | Halaman | Desktop | Mobile |
| :--- | :--- | :--- | :--- |
| 1 | Beranda | `01-beranda-desktop.html` / `.png` (`1280×4141`) | `01-beranda-mobile.html` / `.png` (`390×3850`) |
| 2 | Daftar & Detail Berita | `02-berita-desktop.html` / `.png` (`1280×1024`) | `02-berita-mobile.html` / `.png` (`390×970`) |
| 3 | Jadwal Pelatihan & Sertifikasi | `03-jadwal-pelatihan-desktop.html` / `.png` (`1280×1111`) | `03-jadwal-pelatihan-mobile.html` / `.png` (`390×971`) |
| 4 | Detail Pelatihan | `04-detail-pelatihan-desktop.html` / `.png` (`1280×1113`) | `04-detail-pelatihan-mobile.html` / `.png` (`390×975`) |
| 5 | Login Admin | `05-login-admin-desktop.html` / `.png` (`1280×1024`) | `05-login-admin-mobile.html` / `.png` (`390×884`) |
| 6 | Dashboard Admin | `06-dashboard-admin-desktop.html` / `.png` (`1280×1024`) | `06-dashboard-admin-mobile.html` / `.png` (`390×884`) |
| 7 | Kelola Pelatihan | `07-kelola-pelatihan-desktop.html` / `.png` (`1280×1024`) | `07-kelola-pelatihan-mobile.html` / `.png` (`390×884`) |

> **Catatan tangkapan layar:** Respons API Stitch (`list_screens` dan `get_screen`) untuk proyek `portal-akper-11` tidak menyertakan referensi gambar `screenshot.name` (`screenshot: {}`), sehingga tangkapan layar PNG di folder `design/` dirender langsung dari masing-masing file HTML hasil ekspor Stitch menggunakan Chrome headless sesuai ukuran viewport proyek (`1280px` desktop, `390px` mobile).
