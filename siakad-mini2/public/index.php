<?php

session_start();

require_once "../config/database.php";

if(!isset($_SESSION['user_id'])){

    header("Location: login.php");
    exit;
}

$search = $_GET['search'] ?? '';

$stmt = $pdo->prepare("
    SELECT * FROM dosen
    WHERE deleted_at IS NULL
    AND nama LIKE ?
");

$stmt->execute([
    "%$search%"
]);

$data = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html>
<head>

<title>Data Dosen</title>

<link
rel="stylesheet"
href="/siakad-mini2/assets/css/style.css">

</head>
<body>

<div class="container">

<h2>Sistem Informasi Akademik</h2>

<p>
Selamat datang,
<b><?= $_SESSION['username']; ?></b>
</p>

<br>

<a href="dashboard.php">
Dashboard
</a>

<a href="create.php">
Tambah Dosen
</a>

<a href="trash.php">
Trash
</a>

<a href="export.php">
Export CSV
</a>

<a href="logout.php">
Logout
</a>

<br><br>

<form method="GET">

<input
type="text"
name="search"
placeholder="Cari nama dosen..."
value="<?= $search; ?>">

<br><br>

<button type="submit">
Cari
</button>

</form>

<br>

<table>

<tr>

<th>No</th>
<th>Foto</th>
<th>NIDN</th>
<th>Nama</th>
<th>Email</th>
<th>Program Studi</th>
<th>Status</th>
<th>Aksi</th>

</tr>

<?php
$no = 1;
foreach($data as $d):
?>

<tr>

<td>
<?= $no++; ?>
</td>

<td>

<?php if($d['foto']): ?>

<img
src="/siakad-mini2/uploads/<?= $d['foto']; ?>"
width="80"
height="80">

<?php else: ?>

Tidak ada foto

<?php endif; ?>

</td>

<td>
<?= $d['nidn']; ?>
</td>

<td>
<?= $d['nama']; ?>
</td>

<td>
<?= $d['email']; ?>
</td>

<td>
<?= $d['program_studi']; ?>
</td>

<td>
<?= $d['status']; ?>
</td>

<td>

<a href="edit.php?id=<?= $d['id']; ?>">
Edit
</a>

<a
href="delete.php?id=<?= $d['id']; ?>"
onclick="return confirm('Yakin hapus data?')">
Hapus
</a>

</td>

</tr>

<?php endforeach; ?>

</table>

</div>

</body>
</html>