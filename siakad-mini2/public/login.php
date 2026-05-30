<?php

session_start();

require_once "../src/Auth.php";

$error = "";

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    if(
        Auth::login(
            $_POST['username'],
            $_POST['password']
        )
    ){

        header("Location: index.php");
        exit;

    }else{

        $error = "Login gagal!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Login</title>

<link
rel="stylesheet"
href="/siakad-mini2/assets/css/style.css">

</head>
<body>

<div class="login-container">

<div class="login-card">

<h1> SISTEM INFORMASI MANAJEMEN DOSEN DAN MATA KULIAH </h1>

<?php if($error): ?>

<p><?= $error; ?></p>

<?php endif; ?>

<form method="POST">

<input
type="text"
name="username"
placeholder="Username"
required
>

<br><br>

<input
type="password"
name="password"
placeholder="Password"
required
>

<br><br>

<button type="submit">
Login
</button>

</form>

</div>

</div>

</body>
</html>