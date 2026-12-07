
<?php
// Memulai session dan menyiapkan data siswa
session_start();
if (!isset($_SESSION['siswa'])) $_SESSION['siswa'] = [];

// Menyimpan data siswa dari form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $nilai = [
        (int)($_POST['matematika'] ?? -1),
        (int)($_POST['bahasa'] ?? -1),
        (int)($_POST['ipa'] ?? -1)
    ];

    // Memeriksa data sebelum disimpan
    if ($nama != '' && min($nilai) >= 0 && max($nilai) <= 100) {
        $_SESSION['siswa'][] = [
            'nama' => $nama,
            'matematika' => $nilai[0],
            'bahasa' => $nilai[1],
            'ipa' => $nilai[2]
        ];
    }

    header("Location: index.php");
    exit;
}

// Mengambil data detail siswa yang dipilih
$detail = isset($_GET['detail']) ? ($_SESSION['siswa'][(int)$_GET['detail']] ?? null) : null;
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manajemen Nilai Siswa</title>

<style>
/* Mengatur tampilan dasar halaman */
* { box-sizing: border-box; }
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f1f5f9;
    color: #243b53;
}
header {
    background: #243b53;
    color: white;
    text-align: center;
    padding: 25px;
}
main {
    width: 90%;
    max-width: 1100px;
    margin: 25px auto;
}
section {
    background: white;
    padding: 22px;
    margin-bottom: 22px;
    border-radius: 10px;
    box-shadow: 0 2px 8px #00000012;
}
h2 { margin-top: 0; }
form {
    display: grid;
    gap: 10px;
}
input {
    padding: 11px;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    width: 100%;
}
button, .tombol {
    background: #243b53;
    color: white;
    padding: 10px 16px;
    border: 0;
    border-radius: 6px;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
    width: fit-content;
}
button:hover, .tombol:hover { background: #3e5c7a; }
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}
th, td {
    padding: 11px;
    border: 1px solid #dbe2ea;
    text-align: center;
}
th { background: #e8eef5; }
@media (max-width: 700px) {
    main { width: 95%; overflow-x: auto; }
    table { min-width: 650px; }
}
</style>
</head>

<body>

<!-- Header website -->
<header>
    <h1>Manajemen Nilai Siswa</h1>
    <p>Website Pengelolaan Nilai Siswa</p>
</header>

<main>

<?php if ($detail !== null): ?>

<!-- Tampilan detail siswa pada halaman yang sama -->
<section>
    <h2>Detail Nilai Siswa</h2>
    <?php
    $nilai = [$detail['matematika'], $detail['bahasa'], $detail['ipa']];
    $total = array_sum($nilai);
    $rata = $total / 3;
    ?>
    <h3><?= htmlspecialchars($detail['nama']) ?></h3>
    <table>
        <tr><th>Mata Pelajaran</th><th>Nilai</th></tr>
        <tr><td>Matematika</td><td><?= $nilai[0] ?></td></tr>
        <tr><td>Bahasa Indonesia</td><td><?= $nilai[1] ?></td></tr>
        <tr><td>IPA</td><td><?= $nilai[2] ?></td></tr>
        <tr><th>Total Nilai</th><th><?= $total ?></th></tr>
        <tr><th>Rata-rata</th><th><?= number_format($rata, 2) ?></th></tr>
        <tr><th>Nilai Tertinggi</th><th><?= max($nilai) ?></th></tr>
        <tr><th>Nilai Terendah</th><th><?= min($nilai) ?></th></tr>
        <tr><th>Keterangan</th><th><?= $rata >= 70 ? 'Lulus' : 'Tidak Lulus' ?></th></tr>
    </table>
    <a href="index.php" class="tombol">Kembali</a>
</section>

<?php else: ?>

<!-- Form input nilai siswa -->
<section>
    <h2>Input Nilai Siswa</h2>
    <form method="POST">
        <label>Nama Siswa</label>
        <input type="text" name="nama" placeholder="Masukkan nama siswa" required>

        <label>Matematika</label>
        <input type="number" name="matematika" min="0" max="100" placeholder="Nilai Matematika" required>

        <label>Bahasa Indonesia</label>
        <input type="number" name="bahasa" min="0" max="100" placeholder="Nilai Bahasa Indonesia" required>

        <label>IPA</label>
        <input type="number" name="ipa" min="0" max="100" placeholder="Nilai IPA" required>

        <button type="submit">Simpan Data</button>
    </form>
</section>

<!-- Tabel daftar nilai siswa -->
<section>
    <h2>Daftar Nilai Siswa</h2>
    <table>
        <tr>
            <th>No</th><th>Nama</th><th>Matematika</th>
            <th>Bahasa</th><th>IPA</th><th>Total</th>
            <th>Rata-rata</th><th>Keterangan</th><th>Detail</th>
        </tr>

        <?php if (empty($_SESSION['siswa'])): ?>
            <tr><td colspan="9">Belum ada data siswa</td></tr>
        <?php else: ?>
            <?php foreach ($_SESSION['siswa'] as $i => $s): ?>
                <?php
                $nilai = [$s['matematika'], $s['bahasa'], $s['ipa']];
                $total = array_sum($nilai);
                $rata = $total / 3;
                ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($s['nama']) ?></td>
                    <td><?= $nilai[0] ?></td>
                    <td><?= $nilai[1] ?></td>
                    <td><?= $nilai[2] ?></td>
                    <td><?= $total ?></td>
                    <td><?= number_format($rata, 2) ?></td>
                    <td><?= $rata >= 70 ? 'Lulus' : 'Tidak Lulus' ?></td>
                    <td><a href="?detail=<?= $i ?>">Detail</a></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </table>
</section>

<?php endif; ?>

</main>
</body>
</html>
