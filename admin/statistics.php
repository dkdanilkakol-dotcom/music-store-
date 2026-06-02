<?php
session_start();
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/check_auth.php';
require_role(['admin', 'employee']);

$db = Database::getInstance()->getConnection();

$sales = $db->query("
    SELECT s.name, s.color, COUNT(*) AS cnt
    FROM user_subscriptions us
    JOIN subscriptions s ON us.subscription_id = s.id
    GROUP BY us.subscription_id
")->fetchAll();

$topUsers = $db->query("
    SELECT u.username, COUNT(*) AS purchases
    FROM user_subscriptions us
    JOIN users u ON us.user_id = u.id
    GROUP BY us.user_id
    ORDER BY purchases DESC
    LIMIT 5
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Статистика — MusicSub</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<header>
    <div class="container nav-container">
        <a href="../index.php" class="logo"><i class="fa-solid fa-music"></i> MusicSub</a>
        <nav>
            <a href="../index.php">Подписки</a>
            <a href="statistics.php" class="active"><i class="fa-solid fa-screwdriver-wrench"></i> Панель</a>
            <a href="../profile.php"><i class="fa-solid fa-user"></i> <?= htmlspecialchars($_SESSION['username']) ?></a>
            <a href="../logout.php">Выйти</a>
        </nav>
    </div>
</header>

<div class="admin-layout">
    <aside class="admin-sidebar">
        <h3>Меню</h3>
        <ul class="admin-menu">
            <li><a href="index.php"><i class="fa-solid fa-gauge"></i> Дашборд</a></li>
            <?php if ($_SESSION['role'] === 'admin'): ?>
                <li><a href="manage_users.php"><i class="fa-solid fa-users"></i> Пользователи</a></li>
            <?php endif; ?>
            <li><a href="manage_subscriptions.php"><i class="fa-solid fa-music"></i> Подписки</a></li>
            <li><a href="statistics.php" class="active"><i class="fa-solid fa-chart-bar"></i> Статистика</a></li>
            <li><a href="../index.php"><i class="fa-solid fa-arrow-left"></i> На сайт</a></li>
        </ul>
    </aside>

    <main class="admin-content">
        <h1>Статистика</h1>

        <h2>Продажи по подпискам</h2>
        <div class="table-wrapper">
            <table>
                <thead><tr><th>Подписка</th><th>Количество продаж</th></tr></thead>
                <tbody>
                    <?php foreach ($sales as $sale): ?>
                    <tr>
                        <td><span style="color:<?= $sale['color'] ?>;">●</span> <?= htmlspecialchars($sale['name']) ?></td>
                        <td><?= $sale['cnt'] ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($sales)): ?>
                        <tr><td colspan="2">Нет данных.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <h2 style="margin-top:40px;">Топ-5 покупателей</h2>
        <div class="table-wrapper">
            <table>
                <thead><tr><th>Пользователь</th><th>Количество покупок</th></tr></thead>
                <tbody>
                    <?php foreach ($topUsers as $u): ?>
                    <tr>
                        <td><?= htmlspecialchars($u['username']) ?></td>
                        <td><?= $u['purchases'] ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<footer>
    <div class="container"><p>&copy; <?= date('Y') ?> MusicSub. Учебный проект.</p></div>
</footer>
</body>
</html>