<?php
// Memproses data form buku tamu: validasi lalu simpan.
declare(strict_types=1);

// 1. Hanya terima method POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Allow: POST");
    http_response_code(405);
    exit("Gunakan form untuk mengirim data.");
}

// 2. Pastikan ekstensi mbstring tersedia
if (!function_exists("mb_strlen")) {
    http_response_code(500);
    exit("Ekstensi mbstring belum tersedia.");
}

function e(string $teks): string
{
    return htmlspecialchars($teks, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}

// 3. Ambil data (nilai default string kosong jika tidak dikirim)
$nama  = $_POST["nama"]  ?? "";
$email = $_POST["email"] ?? "";
$pesan = $_POST["pesan"] ?? "";

// 4. Pastikan semua input bertipe teks (bukan array)
if (!is_string($nama)) {
    http_response_code(400);
    exit("Nama harus berupa teks.");
}
if (!is_string($email)) {
    http_response_code(400);
    exit("Email harus berupa teks.");
}
if (!is_string($pesan)) {
    http_response_code(400);
    exit("Pesan harus berupa teks.");
}

$nama  = trim($nama);
$email = trim($email);
$pesan = trim($pesan);

// 5. Validasi isi
$errors = [];

if ($nama === "") {
    $errors[] = "Nama wajib diisi.";
} elseif (mb_strlen($nama, "UTF-8") > 50) {
    $errors[] = "Nama maksimal 50 karakter.";
}

if ($email === "") {
    $errors[] = "Email wajib diisi.";
} elseif (mb_strlen($email, "UTF-8") > 100) {
    $errors[] = "Email maksimal 100 karakter.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Format email tidak valid.";
}

if ($pesan === "") {
    $errors[] = "Pesan wajib diisi.";
} elseif (mb_strlen($pesan, "UTF-8") > 500) {
    $errors[] = "Pesan maksimal 500 karakter.";
}

// 6. Jika ada error, tampilkan daftar error
if (count($errors) > 0) {
    http_response_code(422);
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Gagal Mengirim</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
    <main>
        <h1>Data belum valid</h1>
        <ul class="error">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></li>
            <?php endforeach; ?>
        </ul>
        <p><a href="index.php">&larr; Kembali ke form</a></p>
    </main>
    </body>
    </html>
    <?php
    exit;
}

// 7. Simpan (satu baris JSON per tamu)
$dir = __DIR__ . "/data";
if (!is_dir($dir)) {
    mkdir($dir, 0775, true);
    // Cegah akses langsung ke file data lewat browser (Apache)
    file_put_contents($dir . "/.htaccess", "Require all denied" . PHP_EOL);
}

$data = [
    "nama"  => $nama,
    "email" => $email,
    "pesan" => $pesan,
    "waktu" => date("d-m-Y H:i"),
];

$ok = file_put_contents(
    $dir . "/tamu.txt",
    json_encode($data, JSON_UNESCAPED_UNICODE) . PHP_EOL,
    FILE_APPEND | LOCK_EX
);

if ($ok === false) {
    http_response_code(500);
    exit("Gagal menyimpan data. Periksa izin folder data/.");
}

// 8. Redirect agar refresh tidak mengirim ulang data
header("Location: index.php?status=ok");
exit;
