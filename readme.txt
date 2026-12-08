=== Fresh Consultant ===
Contributors: freshconsultant
Requires at least: 6.2
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Tags: business, education, one-column, two-columns, custom-logo, custom-menu, featured-images, threaded-comments, translation-ready

Tema pelatihan dan sertifikasi K3 dengan direktori pelatihan, halaman detail, serta formulir pendaftaran tiga langkah.

== Description ==

Fresh Consultant adalah tema WordPress responsif untuk perusahaan pelatihan dan sertifikasi. Tema menyediakan:

* Beranda dengan hero, pencarian dan filter pelatihan, bagian Sertifikasi dan Non Sertifikasi, serta pagination.
* Direktori pelatihan dengan filter jenis, metode, lokasi, dan urutan.
* Halaman detail pelatihan dengan modul accordion, persyaratan, fasilitas, metode, jadwal, dan sidebar ringkasan.
* Formulir pendaftaran tiga langkah dengan validasi, ringkasan konfirmasi, pengiriman AJAX, fallback tanpa JavaScript, dan notifikasi email.
* Konten demo otomatis: 6 halaman, 48 pelatihan, 4 artikel, dan 2 menu.
* Tanpa plugin wajib dan tanpa framework eksternal.

== Installation ==

1. Buka Appearance → Themes → Add New → Upload Theme.
2. Unggah fresh-consultant.zip, klik Install Now, lalu Activate.
3. Buka Settings → Permalinks, pilih Post name, dan simpan.
4. Jika konten demo belum muncul, buka Appearance → Demo FRESH dan klik Impor Konten Demo.
5. Atur kontak dan media sosial di Appearance → Customize → Fresh Consultant — Kontak & Footer.

== Frequently Asked Questions ==

= Apakah tema membutuhkan plugin? =

Tidak. Semua fitur berjalan dengan WordPress inti.

= Bagaimana cara mengganti foto? =

Ganti berkas di assets/img/ atau gunakan Featured Image pada masing-masing pelatihan. Ukuran yang disarankan: hero 1920×1080, kartu 1280×960, pendaftaran 900×1400.

= Mengapa email pendaftaran tidak terkirim? =

Tema memakai wp_mail(). Jika server belum mendukung email, gunakan plugin SMTP atau konfigurasi mail server.

= Di mana data pendaftaran disimpan? =

Di menu Pendaftaran pada dasbor WordPress sebagai CPT private, lengkap dengan nomor referensi FC-YYYYMMDD-NNNN.

== Credits ==

* Foto: Pexels — Mikael Blomkvist (8961131, 8961001), Kindel Media (8487408), Harrun Muhammad (37198882). https://www.pexels.com/license/
* Font: Plus Jakarta Sans oleh Tokotype, SIL Open Font License 1.1.
* Ikon: SVG inline buatan tema.

== Changelog ==

= 1.0.0 =
* Rilis awal: beranda, direktori pelatihan, detail pelatihan, pendaftaran tiga langkah, demo content, dan pengaturan Customizer.
