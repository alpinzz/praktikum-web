<?php
// -------------------------------------------------
// Logout Admin
// -------------------------------------------------
session_start();
$_SESSION = [];
session_unset();
session_destroy();

header('Location: /sibora/login.php');
exit;

