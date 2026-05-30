<?php

session_start();

require_once "../config/database.php";

if(!isset($_SESSION['user_id'])){

    header("Location: login.php");
    exit;
}

$total = $pdo->query("
    SELECT COUNT(*) as total
    FROM dosen
    WHERE deleted_at IS NULL
")->fetch();

$aktif = $pdo->query("
    SELECT COUNT(*) as total
    FROM dosen
    WHERE status='aktif'
    AND deleted_at IS NULL
")->fetch();

$nonaktif = $pdo->query("
    SELECT COUNT(*) as total
    FROM dosen
    WHERE status='nonaktif'
    AND deleted_at IS NULL
")->fetch();

?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard</title>

<link
rel="stylesheet"
href="/siakad-mini2/assets/css/style.css">

<style>

.card-container{
    display:flex;
    gap:20px;
    margin-top:20px;
}

.card{
    flex:1;
    background:white;
    padding:25px;
    border-radius:20px;
    box-shadow:0 5px 15px rgba(0,0,255,0.1);
    text-align:center;
}

.card h1{
    color:#1565c0;
    font-size:40px;
}

</style>

</head>
<body>

<div class="container">

<h2>Dashboard SIAKAD MINI 2</h2>

<br>

<a href="index.php">
Data Dosen
</a>

<a href="create.php">
Tambah Dosen
</a>

<a href="trash.php">
Trash
</a>

<a href="logout.php">
Logout
</a>

<div class="card-container">

<div class="card">

<h3>Total Dosen</h3>

<h1>
<?= $total['total']; ?>
</h1>

</div>

<div class="card">

<h3>Dosen Aktif</h3>

<h1>
<?= $aktif['total']; ?>
</h1>

</div>

<div class="card">

<h3>Dosen Nonaktif</h3>

<h1>
<?= $nonaktif['total']; ?>
</h1>

</div>

</div>

</div>

</body>
</html>