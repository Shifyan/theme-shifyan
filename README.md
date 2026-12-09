# Fresh Consultant — Tema WordPress

Saya membangun tema WordPress untuk situs pelatihan dan sertifikasi K3 PT Fresh
Galang Mandiri. Tema mencakup beranda, arsip pelatihan dengan filter, detail
pelatihan, dan form pendaftaran tiga langkah.

Saya memakai foto desain sebagai acuan desain: token warna, tipografi,
spacing, komponen, aturan halaman, dan catatan implementasi. Nilai visual di
tema mengikuti dokumen tersebut.

## Fitur

- Beranda dengan hero, statistik, CTA, dan daftar pelatihan terbaru.
- Arsip pelatihan dengan pencarian, filter kategori/lokasi/metode, dan pagination.
- Detail pelatihan dengan tab, accordion modul, jadwal, dan form pendaftaran.
- Form pendaftaran tiga langkah dengan validasi server dan dialog hasil.
- Custom post type `pelatihan` dan `pendaftaran`, empat taksonomi, serta meta box.
- Konten teks dan gambar utama dapat diubah lewat Customizer.

## Kebutuhan

- WordPress 6.5 atau lebih baru
- PHP 8.0 atau lebih baru
- MySQL atau MariaDB
- Tidak ada proses build; CSS dan JavaScript dipakai langsung dari `assets/`.

## Instalasi

Tema bisa dipasang lewat ZIP atau dengan menyalin foldernya langsung.

### Lewat ZIP

1. Kompres folder tema menjadi ZIP. Pastikan `style.css` berada di dalam folder di ZIP, bukan di root ZIP.
2. Di WordPress, buka Appearance > Themes > Add New > Upload Theme, pilih ZIP, lalu Install Now.
3. Aktifkan tema.

Folder teratas di dalam ZIP akan menjadi nama folder tema di WordPress.

### Lewat copy folder

1. Salin folder tema apa adanya ke `wp-content/themes/`.
2. Aktifkan tema di Appearance > Themes.

### Setelah aktivasi

- Buka Settings > Permalinks dan simpan jika halaman pelatihan menghasilkan 404.
- `inc/demo-content.php` membuat konten awal jika belum ada: 10 pelatihan contoh
  (5 sertifikasi dan 5 non sertifikasi), taksonomi, halaman Beranda sebagai front
  page, halaman Pendaftaran, dan menu utama. Saya memakai data ini untuk
  memastikan tema langsung bisa dilihat, lalu menggantinya dengan konten asli
  sebelum situs dipakai.

## Mengatur konten

Saya menempatkan teks dan gambar yang perlu diubah admin di Appearance >
Customize > Pengaturan Fresh Consultant:

| Bagian            | Isi                                                              |
| ----------------- | ---------------------------------------------------------------- |
| Beranda           | Teks hero, CTA, judul section, statistik, gambar hero            |
| Halaman Pelatihan | Eyebrow, headline, dan gambar hero arsip                         |
| Footer            | Identitas perusahaan, kontak, label legalitas, copyright, sosial |
| Badge Legalitas   | Logo header/footer dan badge ALPK3, ISO 9001, ISO 45001          |
| Kontak            | Email tujuan pendaftaran dan nomor WhatsApp                      |

Menu `primary` dan `footer` diatur di Appearance > Menus.

Saya mengisi detail pelatihan lewat meta box "Detail Pelatihan" dengan format:

- Modul: satu kelompok per baris, `Nama Kelompok | Item satu; Item dua`
- Jadwal: satu jadwal per baris, `Tanggal | Tempat | Kota`
- Persyaratan, fasilitas, metode training: satu item per baris

Pendaftaran tersimpan sebagai entri `pendaftaran` di admin dan dikirim ke email
tujuan di Customizer. Pengiriman email bergantung pada konfigurasi mail host;
gunakan plugin SMTP jika perlu menguji email.

## Pengujian

Jalankan dari root instalasi WordPress:

```bash
php wp-content/themes/fresh-consultant/tests/helpers.php
```

Saya menambahkan skrip ini untuk memeriksa helper konten, format tanggal,
validasi nomor HP, query pelatihan, filter dropdown, dan jumlah data contoh.
Skrip keluar dengan kode bukan nol jika ada pemeriksaan yang gagal.

Yang saya cek manual: tampilan desktop dan mobile, navigasi keyboard, alur form
pendaftaran sampai dialog hasil, dan pengiriman email.

## Struktur

```
theme/
  style.css                  metadata tema
  functions.php              memuat modul di inc/
  front-page.php             beranda
  archive-pelatihan.php      daftar pelatihan, filter, pagination
  single-pelatihan.php       detail pelatihan
  template-pendaftaran.php   form pendaftaran tiga langkah
  header.php, footer.php
  template-parts/            kartu, hero, form, dialog, empty state
  inc/
    setup.php                theme support, menu, ukuran gambar
    assets.php               enqueue CSS/JS
    post-types.php           CPT dan taksonomi
    meta.php                 meta box pelatihan dan pendaftar
    customizer.php           teks dan gambar yang dapat diubah admin
    helpers.php              query, format tanggal, parsing, validasi
    registration.php         handler form dan email
    demo-content.php         konten contoh saat aktivasi
    editor.php               penyesuaian editor
  assets/css/                base, layout, components, pages, print
  assets/js/main.js          pencarian, filter, accordion, tab, form, dialog
  assets/img/                gambar dan ikon
  tests/helpers.php          self-check
```

## Penggunaan AI

Saya memakai AI sebagai agent yang menulis kode. Peran saya adalah orkestrator:
merancang produk, menetapkan batasan, dan mengevaluasi hasil. Implementasi
dipercepat oleh AI, tetapi keputusan produk dan tanggung jawab akhir tetap saya
pegang.

### Pembagian peran

| Saya                                                            | AI                                                      |
| --------------------------------------------------------------- | ------------------------------------------------------- |
| Menentukan kebutuhan, struktur halaman, alur, dan design system | Menulis implementasi PHP, CSS, JavaScript, dan template |
| Menyusun `Design.md` sebagai acuan kerja                        | Mengikuti token, komponen, dan state dari acuan         |
| Menguji hasil di browser dan memeriksa edge case                | Memperbaiki temuan review                               |
| Menilai kesesuaian desain dan memutuskan kelayakan rilis        | Tidak mengambil keputusan produk                        |

### Alur kerja

1. Saya menerjemahkan kebutuhan dan desain menjadi `Design.md`.
2. AI mengimplementasikan tema berdasarkan dokumen tersebut.
3. Saya mereview hasilnya terhadap desain, perilaku, dan data.
4. Saya mengembalikan temuan review sebagai instruksi perbaikan.
5. Saya memakai `tests/helpers.php` untuk mengecek helper dan aturan validasi.

Dengan cara ini, saya tetap memegang keputusan produk, validasi, dan tanggung
jawab akhir.
