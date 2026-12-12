# Buku Tamu Kampus (PjBL 1 PWD)

## Identitas
- **Nama:** Roihan Syafiq Al Aziz
- **NIM:** A12.2025.07389
- **Kelompok:** A12.6301
- **Tema:** Buku Tamu Kampus

## Tujuan dan Batas Sistem
Aplikasi web sederhana untuk menerima tiga input (Nama, Email, Pesan) melalui metode POST, memvalidasinya di sisi server PHP, lalu menampilkan kembali hasilnya dengan *output encoding*. Data belum disimpan secara permanen (tanpa database) dan tidak mengirim email sungguhan.

## Cara Menjalankan
- **Kebutuhan:** XAMPP (Apache + PHP 8.x dengan ekstensi `mbstring` aktif)
- **Lokasi Folder:** `C:\xampp\htdocs\buku-tamu`
- **URL:** `http://localhost/buku-tamu/index.php`

## Aturan Input
- **Nama:** Wajib diisi, maksimal 80 karakter setelah `trim`.
- **Email:** Format email valid, maksimal 120 karakter.
- **Pesan:** Wajib diisi, maksimal 500 karakter setelah `trim`.

## Hasil Uji Aktual
| ID Uji | Input / Tindakan | Harapan | Hasil Aktual | Status |
| :--- | :--- | :--- | :--- | :--- |
| W12-01 | Nama: Rani, Email: rani@example.com, Pesan: Halo kampus | Sukses, data tampil (200) | *(Isi setelah kamu tes)* | L/G |
| W12-02 | Nama: spasi saja (pakai `novalidate` sementara) | Ditolak, pesan error nama (422) | *(Isi setelah kamu tes)* | L/G |
| W12-03 | Email: `rani@` (pakai `novalidate` sementara) | Ditolak, pesan error email (422) | *(Isi setelah kamu tes)* | L/G |
| W12-04 | Pesan: `<b>Halo</b>` | Tampil literal `<b>Halo</b>`, tidak tebal | *(Isi setelah kamu tes)* | L/G |
| W12-05 | Akses langsung `proses.php` lewat address bar (GET) | Ditolak, pesan gunakan form (405) | *(Isi setelah kamu tes)* | L/G |

## Luaran Akhir
- **Repository GitHub:** *(isi link repo kamu)*
- **Video Demonstrasi:** *(isi link YouTube unlisted / Google Drive)*
