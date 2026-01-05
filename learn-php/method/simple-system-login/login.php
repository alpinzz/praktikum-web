<?php

// Cek apakah tombol login sudah diklik
if (isset($_POST["login"])) {
    if ($_POST["name"] == "admin" && $_POST["password"] == "admin123") {
        header("Location: admin.php");
        exit;
    } else {
        $error = true;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Login</title>
</head>
<body>
    <h1>Form Login</h1>

    <?php if(isset($error)) : ?>
        <p style="color: red;">username atau password salah!</p>
    <?php endif; ?>

    <form action="" method="post">
        <label for="name">Username: </label>
        <input type="text" name="name" id="name" autofocus autocomplete="off"> <br>
        <label for="password">Password: </label>
        <input type="password" name="password" id="password"> <br>
        <button type="submit" name="login">Login</button>
    </form>
</body>
</html>