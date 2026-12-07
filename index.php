<?php
session_start();
require __DIR__ . '/07-integrasi_datamahasiswa.php';

function e($s): string { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); }

// Data awal (sama dengan hasil Eksperimen 7) hanya saat session masih kosong.
if (!isset($_SESSION['mahasiswa'])) {
    $seed = new DataMahasiswa();
    $seed->tambah(new MahasiswaReguler('001', 'Andi', 'Informatika', 'Teknik'));
    $seed->tambah(new MahasiswaBeasiswa('002', 'Siti', 'Sistem Informasi', 'Teknik'));
    $seed->tambah(new MahasiswaReguler('003', 'Budi', 'Manajemen', 'Ekonomi'));
    $_SESSION['mahasiswa'] = $seed->semua();
}

$repo = new DataMahasiswa($_SESSION['mahasiswa']);
$_SESSION['token'] ??= bin2hex(random_bytes(32));

$error = '';
$edit = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (!hash_equals($_SESSION['token'], (string) ($_POST['token'] ?? ''))) {
            throw new InvalidArgumentException('Token tidak valid.');
        }
        $id = (int) ($_POST['id'] ?? 0);
        if (($_POST['aksi'] ?? '') === 'hapus') {
            $repo->hapus($id);
        } else {
            $m = buatMahasiswa($_POST);
            if ($id > 0) { $repo->ubah($id, $m); }
            else         { $repo->tambah($m); }
        }
        $_SESSION['mahasiswa'] = $repo->semua();
        header('Location: index.php');
        exit;
    } catch (InvalidArgumentException $ex) {
        $error = $ex->getMessage();
        // Pertahankan isian form agar pengguna tidak mengetik ulang.
        $edit = [
            'id'       => (int) ($_POST['id'] ?? 0),
            'nim'      => (string) ($_POST['nim'] ?? ''),
            'nama'     => (string) ($_POST['nama'] ?? ''),
            'prodi'    => (string) ($_POST['prodi'] ?? ''),
            'fakultas' => (string) ($_POST['fakultas'] ?? ''),
            'jenis'    => (string) ($_POST['jenis'] ?? 'reguler'),
        ];
    }
}

$edit ??= $repo->cari((int) ($_GET['edit'] ?? 0)) ?? [];
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>CRUD Mahasiswa</title>
<style>
body{font:16px Arial;max-width:1000px;margin:40px auto;padding:16px}
input,select,button{padding:8px;margin:4px}
table{border-collapse:collapse;width:100%}
td,th{border:1px solid #ddd;padding:10px;text-align:left}
th{background:#d8f1ef}
form.inline{display:inline}
.error{color:#b00020;font-weight:bold}
</style>
</head>
<body>
<h1>CRUD Data Mahasiswa</h1>
<p>Penyimpanan Array tanpa database (disimpan di session)</p>
<?php if ($error !== ''): ?><p class="error"><?= e($error) ?></p><?php endif; ?>

<form method="post">
    <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
    <input type="hidden" name="id" value="<?= (int) ($edit['id'] ?? 0) ?>">
    <input name="nim" placeholder="NIM" required maxlength="20" value="<?= e($edit['nim'] ?? '') ?>">
    <input name="nama" placeholder="Nama" required maxlength="100" value="<?= e($edit['nama'] ?? '') ?>">
    <input name="prodi" placeholder="Prodi" maxlength="100" value="<?= e($edit['prodi'] ?? '') ?>">
    <input name="fakultas" placeholder="Fakultas" maxlength="100" value="<?= e($edit['fakultas'] ?? '') ?>">
    <select name="jenis">
        <option value="reguler">Reguler</option>
        <option value="beasiswa" <?= ($edit['jenis'] ?? '') === 'beasiswa' ? 'selected' : '' ?>>Beasiswa</option>
    </select>
    <button>Simpan</button>
    <a href="index.php">Batal</a>
</form>

<table>
<tr><th>NIM / Nama / Prodi / Fakultas</th><th>Jenis</th><th>UKT</th><th>Aksi</th></tr>
<?php foreach ($repo->semua() as $row): $m = buatMahasiswa($row); ?>
<tr>
    <td><?= e($m->tampil('lengkap')) ?></td>
    <td><?= e($m->jenis()) ?></td>
    <td><?= e(tampilUKT($m)) ?></td>
    <td>
        <a href="?edit=<?= (int) $row['id'] ?>">Ubah</a>
        <form class="inline" method="post" onsubmit="return confirm('Hapus data?')">
            <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
            <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
            <button name="aksi" value="hapus">Hapus</button>
        </form>
    </td>
</tr>
<?php endforeach; ?>
</table>
</body>
</html>