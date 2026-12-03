<?php
// Halaman utama buku tamu: form input + daftar tamu.
declare(strict_types=1);

function e(string $teks): string
{
    return htmlspecialchars($teks, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}

// Baca data tamu (satu baris = satu data JSON)
$berkas = __DIR__ . "/data/tamu.txt";
$daftar = [];
if (is_file($berkas)) {
    $baris = file($berkas, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
    foreach ($baris as $b) {
        $item = json_decode($b, true);
        if (is_array($item)) {
            $daftar[] = $item;
        }
    }
    $daftar = array_reverse($daftar); // terbaru di atas
}

$sukses = ($_GET["status"] ?? "") === "ok";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Buku Tamu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <h1>Buku Tamu</h1>

    <?php if ($sukses): ?>
        <p class="ok">Terima kasih, pesan kamu sudah tersimpan.</p>
    <?php endif; ?>

    <form action="proses.php" method="post">
        <label for="nama">Nama</label>
        <input type="text" id="nama" name="nama" maxlength="50" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" maxlength="100" required>

        <label for="pesan">Pesan</label>
        <textarea id="pesan" name="pesan" rows="4" maxlength="500" required></textarea>

        <button type="submit">Kirim</button>
    </form>

    <h2>Daftar Tamu (<?= count($daftar) ?>)</h2>

    <?php if (count($daftar) === 0): ?>
        <p>Belum ada pesan.</p>
    <?php endif; ?>

    <?php foreach ($daftar as $tamu): ?>
        <article class="kartu">
            <strong><?= e((string)($tamu["nama"] ?? "")) ?></strong>
            <small><?= e((string)($tamu["email"] ?? "")) ?> &middot; <?= e((string)($tamu["waktu"] ?? "")) ?></small>
            <p><?= nl2br(e((string)($tamu["pesan"] ?? ""))) ?></p>
        </article>
    <?php endforeach; ?>
</main>
</body>
</html>
