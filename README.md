# Buku Tamu (PHP)

Aplikasi buku tamu sederhana: form HTML, method POST, validasi di sisi server, dan penyimpanan ke file teks (tanpa database).

## Fitur
- Form dengan input ber-atribut `name` (nama, email, pesan)
- Hanya menerima method POST (405 + header `Allow: POST` jika tidak)
- Validasi tipe data (`is_string`), panjang teks (`mb_strlen` UTF-8), format email
- Output di-escape dengan `htmlspecialchars` (cegah XSS)
- Pola Post/Redirect/Get setelah berhasil menyimpan

## Cara menjalankan
1. Pastikan PHP terpasang (atau pakai XAMPP/Laragon), ekstensi `mbstring` aktif.
2. Di folder proyek jalankan: `php -S localhost:8000`
3. Buka http://localhost:8000

## Struktur
- `index.php`  : form + daftar tamu
- `proses.php` : validasi dan penyimpanan
- `style.css`  : tampilan
- `data/`      : dibuat otomatis saat ada data pertama (berisi `tamu.txt`)
