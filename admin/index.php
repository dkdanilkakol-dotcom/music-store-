<?php
session_start();
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/check_auth.php';
require_role(['admin', 'employee']);

$db = Database::getInstance()->getConnection();
$totalUsers = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalSubscriptions = $db->query("SELECT COUNT(*) FROM subscriptions")->fetchColumn();
$totalSales = $db->query("SELECT COUNT(*) FROM user_subscriptions")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Панель управления — MusicSub</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<header>
    <div class="container nav-container">
        <a href="../index.php" class="logo">
            <i class="fa-solid fa-music"></i> MusicSub
        </a>
        <nav>
            <a href="../index.php">Подписки</a>
            <a href="index.php" class="active"><i class="fa-solid fa-screwdriver-wrench"></i> Панель</a>
            <a href="../profile.php"><i class="fa-solid fa-user"></i> <?= htmlspecialchars($_SESSION['username']) ?></a>
            <a href="../logout.php">Выйти</a>
        </nav>
    </div>
</header>

<div class="admin-layout">
    <aside class="admin-sidebar">
        <h3>Меню</h3>
        <ul class="admin-menu">
            <li><a href="index.php" class="active"><i class="fa-solid fa-gauge"></i> Дашборд</a></li>
            <?php if ($_SESSION['role'] === 'admin'): ?>
                <li><a href="manage_users.php"><i class="fa-solid fa-users"></i> Пользователи</a></li>
            <?php endif; ?>
            <li><a href="manage_subscriptions.php"><i class="fa-solid fa-music"></i> Подписки</a></li>
            <li><a href="statistics.php"><i class="fa-solid fa-chart-bar"></i> Статистика</a></li>
            <li><a href="../index.php"><i class="fa-solid fa-arrow-left"></i> На сайт</a></li>
        </ul>
    </aside>

    <main class="admin-content">
        <h1>Добро пожаловать, <?= htmlspecialchars($_SESSION['username']) ?>!</h1>
        <p>Панель управления подписками MusicSub</p>

        <div class="cards-grid" style="margin-top: 30px;">
            <div class="card" style="--card-color: #3498db;">
                <h2><?= $totalUsers ?></h2>
                <p>Пользователей</p>
            </div>
            <div class="card" style="--card-color: #2ecc71;">
                <h2><?= $totalSubscriptions ?></h2>
                <p>Типов подписок</p>
            </div>
            <div class="card" style="--card-color: #e67e22;">
                <h2><?= $totalSales ?></h2>
                <p>Продаж</p>
            </div>
        </div>
    </main>
</div>

<footer>
    <div class="container">
        <p>&copy; <?= date('Y') ?> MusicSub. Учебный проект.</p>
    </div>
</footer>
</body>
</html>