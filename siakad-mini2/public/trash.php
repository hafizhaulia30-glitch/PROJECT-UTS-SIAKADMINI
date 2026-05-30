<?php

session_start();

require_once "../config/database.php";

if(!isset($_SESSION['user_id'])){

    header("Location: login.php");
    exit;
}

if(isset($_GET['restore'])){

    $restore = $pdo->prepare("
        UPDATE dosen
        SET deleted_at = NULL
        WHERE id = ?
    ");

    $restore->execute([
        $_GET['restore']
    ]);

    header("Location: trash.php");
    exit;
}

$stmt = $pdo->query("
    SELECT * FROM dosen
    WHERE deleted_at IS NOT NULL
");

$data = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html>
<head>

<title>Trash Dosen</title>

<link
rel="stylesheet"
href="/siakad-mini2/assets/css/style.css">

</head>
<body>

<div class="container">

<h2>🗑️ Trash Dosen 🗑️</h2>

<br>

<a href="index.php">
Kembali
</a>

<br><br>

<table>

<tr>

<th>No</th>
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

<a href="?restore=<?= $d['id']; ?>">
Restore
</a>

</td>

</tr>

<?php endforeach; ?>

</table>

</div>

</body>
</html>