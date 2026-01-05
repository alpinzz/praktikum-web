<?php

include '../connection/koneksi.php';
include '../controller/query.php';

$userErr = $passErr = "";
$username = $password = "";

if (isset($_POST['login'])) {


    if (empty($_POST['username'])) {
        $userErr = "Username kosong";
    } else {
        $username = $_POST['username'];
    }

    if (empty($_POST['password'])) {
        $passErr = "Password kosong";
    } else {
        $password = $_POST['password'];
    }

    if ($userErr === "" && $passErr === "") {
        $result = login("SELECT username, password FROM users WHERE username = '$username'");

        if (count($result) === 0) {
            $userErr = "Username salah";
        } else {
            $user = $result[0];

            if (!password_verify($password, $user['password'])) {
                $passErr = "Password salah";
            } else {
                session_start();
                $_SESSION['login'] = $user['username'];
                header('Location: ../admin');
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <link rel="stylesheet" href="../assets/style/style.css">

</head>

<body>
    <section class="container-login">
        <h2>Login</h2>

        <form action="" method="post">

            <label>Username</label>
            <span class="error" style="color: red; display: block; font-size: 12px;"><?= $userErr ?></span>
            <input type="text" name="username" placeholder="Masukkan username">


            <label>Password</label>
            <span class="error" style="color: red; display: block; font-size: 12px;"><?= $passErr ?></span>
            <input type="password" name="password" placeholder="Masukkan password">


            <button type="submit" name="login">Login</button>
        </form>

    </section>
</body>

</html>