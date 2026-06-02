<?php
session_start();
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/check_auth.php';
require_role('admin');

$db = Database::getInstance()->getConnection();
$message = '';

// Обновление роли
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id'], $_POST['new_role'])) {
    $userId = (int)$_POST['user_id'];
    $newRole = $_POST['new_role'];
    if (in_array($newRole, ['user', 'employee', 'admin'])) {
        $stmt = $db->prepare("UPDATE users SET role = :role WHERE id = :id");
        $stmt->execute(['role' => $newRole, 'id' => $userId]);
        $message = "Роль обновлена.";
    }
}

// Удаление пользователя
if (isset($_GET['delete'])) {
    $delId = (int)$_GET['delete'];
    if ($delId != $_SESSION['user_id']) {
        $db->prepare("DELETE FROM users WHERE id = :id")->execute(['id' => $delId]);
        $message = "Пользователь удалён.";
    } else {
        $message = "Нельзя удалить самого себя.";
    }
}

$users = $db->query("SELECT id, username, email, role, created_at FROM users ORDER BY id")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Управление пользователями — MusicSub</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<header>
    <div class="container nav-container">
        <a href="../index.php" class="logo"><i class="fa-solid fa-music"></i> MusicSub</a>
        <nav>
            <a href="../index.php">Подписки</a>
            <a href="manage_users.php" class="active"><i class="fa-solid fa-screwdriver-wrench"></i> Панель</a>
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
            <li><a href="manage_users.php" class="active"><i class="fa-solid fa-users"></i> Пользователи</a></li>
            <li><a href="manage_subscriptions.php"><i class="fa-solid fa-music"></i> Подписки</a></li>
            <li><a href="statistics.php"><i class="fa-solid fa-chart-bar"></i> Статистика</a></li>
            <li><a href="../index.php"><i class="fa-solid fa-arrow-left"></i> На сайт</a></li>
        </ul>
    </aside>

    <main class="admin-content">
        <h1>Пользователи</h1>
        <?php if ($message): ?>
            <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Имя</th>
                        <th>Email</th>
                        <th>Роль</th>
                        <th>Дата регистрации</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= $user['id'] ?></td>
                        <td><?= htmlspecialchars($user['username']) ?></td>
                        <td><?= htmlspecialchars($user['email']) ?></td>
                        <td><span class="role-badge role-<?= $user['role'] ?>"><?= $user['role'] ?></span></td>
                        <td><?= date('d.m.Y H:i', strtotime($user['created_at'])) ?></td>
                        <td>
                            <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                <form method="POST" class="form-inline" style="display: inline-flex;">
                                    <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                    <select name="new_role">
                                        <option value="user" <?= $user['role'] == 'user' ? 'selected' : '' ?>>user</option>
                                        <option value="employee" <?= $user['role'] == 'employee' ? 'selected' : '' ?>>employee</option>
                                        <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>admin</option>
                                    </select>
                                    <button type="submit" class="btn-sm btn-primary">Сохранить</button>
                                </form>
                                <a href="?delete=<?= $user['id'] ?>" class="btn-sm btn-danger" onclick="return confirm('Удалить пользователя?')">Удалить</a>
                            <?php else: ?>
                                <small>Это вы</small>
                            <?php endif; ?>
                        </td>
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