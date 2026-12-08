# Fresh Consultant

Tema WordPress responsif untuk perusahaan pelatihan, sertifikasi K3, dan pengembangan kompetensi. Tema ini mereproduksi desain halaman beranda, halaman detail pelatihan, dan formulir pendaftaran tiga langkah, lengkap dengan animasi, validasi, dan notifikasi.

![Tampilan tema Fresh Consultant](screenshot.png)

## Fitur

- **Beranda**: hero foto gelap, kolom pencarian dan filter (kata kunci, jenis, metode, lokasi, urutan), bagian **Sertifikasi** dan **Non Sertifikasi**, serta pagination.
- **Direktori pelatihan**: arsip dengan filter, pencarian, jumlah hasil, dan pagination server-side.
- **Detail pelatihan**: breadcrumb, CTA "Ajukan Penawaran", bar meta, modul accordion, persyaratan, fasilitas, metode pelatihan, tabel jadwal, sidebar ringkasan sticky, dan pelatihan terkait.
- **Pendaftaran tiga langkah**: indikator progres, validasi per langkah, ringkasan konfirmasi, pengiriman AJAX, notifikasi sukses/gagal, serta fallback tanpa JavaScript.
- **Penyimpanan pendaftaran**: setiap kiriman disimpan sebagai CPT `pendaftaran` berstatus *private* dengan nomor referensi `FC-YYYYMMDD-NNNN` dan notifikasi email ke admin.
- **Demo sekali klik**: 48 pelatihan, halaman, 4 artikel, dan menu dibuat otomatis saat tema diaktifkan. Dapat diimpor ulang dari **Appearance → Demo FRESH**.
- **Responsif**: tata letak diuji pada lebar desktop, tablet, dan ponsel tanpa overflow horizontal.
- **Aksesibilitas**: skip link, navigasi keyboard, fokus yang terlihat, label formulir, `aria-invalid`, `aria-live`, dan dukungan `prefers-reduced-motion`.
- **Tanpa plugin wajib**. Font Plus Jakarta Sans disertakan secara lokal.

## Persyaratan

- WordPress 6.2 atau lebih baru (diuji pada WordPress 7.1.5)
- PHP 7.4 atau lebih baru
- Ekstensi PHP `mbstring` (umumnya sudah aktif)
- Fungsi email WordPress (`wp_mail`) yang berfungsi untuk notifikasi pendaftaran

## Instalasi

### 1. Unggah melalui dasbor WordPress

1. Masuk ke dasbor WordPress sebagai administrator.
2. Buka **Appearance → Themes → Add New → Upload Theme**.
3. Pilih berkas `fresh-consultant.zip`, lalu klik **Install Now**.
4. Setelah selesai, klik **Activate**.

### 2. Instalasi manual (FTP/cPanel)

1. Ekstrak `fresh-consultant.zip`.
2. Unggah folder `fresh-consultant` ke `wp-content/themes/`.
3. Buka **Appearance → Themes**, lalu aktifkan **Fresh Consultant**.

### 3. Setelah aktivasi

1. Tema otomatis membuat halaman contoh, 48 pelatihan, 4 artikel, dan menu. Jika konten belum muncul, buka **Appearance → Demo FRESH**, lalu klik **Impor Konten Demo**.
2. Buka **Settings → Permalinks**, pilih **Post name**, lalu klik **Save Changes** agar URL pelatihan dan pendaftaran bekerja dengan baik.
3. Buka **Appearance → Customize → Fresh Consultant — Kontak & Footer** untuk mengubah nama perusahaan, alamat, telepon, email, dan tautan media sosial.
4. Periksa **Appearance → Menus** dan pastikan menu ditugaskan ke lokasi **Navigasi Utama** dan **Navigasi Footer**.
5. Ganti foto contoh di `assets/img/` atau gunakan **Featured Image** pada setiap pelatihan.

> Catatan: jika tombol pendaftaran mengarah ke halaman yang salah, buka **Settings → Reading** dan pastikan halaman **Pendaftaran Pelatihan** menggunakan template **Pendaftaran Pelatihan**. Tema juga menyimpan halaman pendaftaran secara otomatis saat demo diimpor.

## Mengelola Konten

### Pelatihan

Buka **Pelatihan → Tambah Pelatihan**. Selain judul dan konten, tersedia kolom:

- Penyelenggara, tanggal, metode, lokasi, durasi, kuota, dan investasi
- Ringkasan singkat untuk sidebar
- Modul (satu modul per baris, format `Judul Modul|Poin 1;Poin 2;Poin 3`)
- Persyaratan, fasilitas, dan metode pengajaran (satu item per baris)
- Jadwal (satu baris per sesi, format `Tahapan|Tanggal|Waktu|Durasi`)

Jenis pelatihan diatur melalui taksonomi **Jenis Pelatihan** (*Sertifikasi* dan *Non Sertifikasi*).

### Pendaftaran

Kiriman formulir masuk ke menu **Pendaftaran** di dasbor dengan status *private*. Nomor referensi, data perusahaan, kontak, dan catatan tersimpan sebagai metadata. Email notifikasi dikirim ke alamat admin WordPress.

Formulir memakai `admin-ajax.php` untuk pengiriman tanpa reload. Jika JavaScript dimatikan, formulir tetap dapat dikirim melalui `admin-post.php` dan menampilkan halaman sukses atau pesan kesalahan.

## Kustomisasi

- **Warna dan token desain**: `assets/css/main.css` bagian `:root`.
- **Gaya tambahan**: `style.css` hanya berisi header tema; muat `assets/css/main.css` melalui `inc/setup.php`.
- **Foto**: ganti `assets/img/hero.jpg`, `training.jpg`, `registration.jpg`, dan `about.jpg`. Ukuran yang disarankan: hero 1920×1080, kartu 1280×960, pendaftaran 900×1400.
- **Font**: berkas `assets/fonts/*.woff2` dan `assets/css/fonts.css`.
- **Logo**: gunakan **Customizer → Site Identity → Logo**. Tanpa logo, tema menampilkan wordmark FRESH Consultant.
- **Menu**: lokasi `primary` dan `footer`.

## Struktur Berkas

```
fresh-consultant/
├── assets/
│   ├── css/          # fonts.css, main.css
│   ├── fonts/        # Plus Jakarta Sans 400–800
│   ├── img/          # foto contoh
│   └── js/           # main.js
├── inc/
│   ├── customizer.php
│   ├── demo-content.php
│   ├── forms.php
│   ├── meta-boxes.php
│   ├── post-types.php
│   ├── setup.php
│   └── template-tags.php
├── template-parts/
├── front-page.php
├── single-pelatihan.php
├── page-pendaftaran.php
├── archive-pelatihan.php
├── taxonomy-tipe_pelatihan.php
├── header.php / footer.php
├── functions.php
├── style.css
└── README.md
```

## Kredit

- **Foto**: Pexels — [Mikael Blomkvist](https://www.pexels.com/photo/8961131/) (hero dan foto pendaftaran), [Kindel Media](https://www.pexels.com/photo/8487408/) (kartu pelatihan), [Harrun Muhammad](https://www.pexels.com/photo/37198882/) (tentang). Lisensi Pexels: https://www.pexels.com/license/
- **Font**: [Plus Jakarta Sans](https://fonts.google.com/specimen/Plus+Jakarta+Sans) oleh Tokotype, lisensi SIL Open Font License 1.1.
- **Ikon**: SVG inline buatan tema.

## Lisensi

Tema ini dilisensikan di bawah GNU General Public License v2 atau lebih baru. Lihat https://www.gnu.org/licenses/gpl-2.0.html.

## Pengujian

Pengujian dilakukan pada WordPress 7.1.5 dengan PHP 8.x dan SQLite:

- `php -l` untuk seluruh berkas PHP: tidak ada kesalahan sintaks.
- 29 pemeriksaan UI otomatis (Playwright/Chromium): pagination beranda, panel pencarian, prefill pendaftaran, validasi tiga langkah, ringkasan konfirmasi, pengiriman AJAX, notifikasi sukses, navigasi mobile, dan overflow horizontal — seluruhnya lulus.
- Pengiriman formulir diuji melalui AJAX dan fallback `admin-post.php`; data tersimpan sebagai CPT private dengan nomor referensi.
