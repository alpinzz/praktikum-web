<?php
require_once __DIR__ . '/../../config/config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'Booking Ruangan Kampus'; ?></title>
    <link rel="stylesheet" href="<?php echo Config::asset('/css/style.css'); ?>">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <h2>🏛️ Kampus Booking</h2>
            </div>
            <ul class="nav-menu">
                <li><a href="<?php echo Config::url(); ?>">Beranda</a></li>
                <li><a href="<?php echo Config::url('page=rooms'); ?>">Daftar Ruangan</a></li>
                <li><a href="<?php echo Config::url('page=booking'); ?>">Booking Ruangan</a></li>
                <?php if (isset($_SESSION['admin_id'])): ?>
                    <li><a href="<?php echo Config::url('page=admin_dashboard'); ?>">Dashboard</a></li>
                    <li><a href="<?php echo Config::url('page=admin_logout'); ?>">Logout</a></li>
                <?php else: ?>
                    <li><a href="<?php echo Config::url('page=admin_login'); ?>">Login Admin</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

