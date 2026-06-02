<?php
session_start();
require_once __DIR__ . '/db.php';
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MusicSub — Подписки на музыку</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <div class="container nav-container">
        <a href="index.php" class="logo">
            <i class="fa-solid fa-music"></i> MusicSub
        </a>
        <nav>
            <a href="index.php" class="<?= $current_page == 'index.php' ? 'active' : '' ?>">Подписки</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <?php if ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'employee'): ?>
                    <a href="admin/index.php" class="<?= strpos($_SERVER['REQUEST_URI'], 'admin/') !== false ? 'active' : '' ?>">
                        <i class="fa-solid fa-screwdriver-wrench"></i> Панель управления
                    </a>
                <?php endif; ?>
                <a href="profile.php" class="<?= $current_page == 'profile.php' ? 'active' : '' ?>">
                    <i class="fa-solid fa-user"></i> <?= htmlspecialchars($_SESSION['username']) ?>
                </a>
                <a href="logout.php">Выйти</a>
            <?php else: ?>
                <a href="login.php" class="<?= $current_page == 'login.php' ? 'active' : '' ?>">Войти</a>
                <a href="register.php" class="<?= $current_page == 'register.php' ? 'active' : '' ?>">Регистрация</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main>