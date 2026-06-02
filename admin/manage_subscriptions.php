<?php
session_start();
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/check_auth.php';
require_role(['admin', 'employee']);

$db = Database::getInstance()->getConnection();
$message = '';

// Добавление / редактирование подписки
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $name = trim($_POST['name'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $color = $_POST['color'] ?? '#000000';
    $icon = $_POST['icon_class'] ?? '';
    $features = $_POST['features'] ?? '';

    if ($_POST['action'] === 'add') {
        $stmt = $db->prepare("INSERT INTO subscriptions (name, description, price, color, icon_class, features) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $desc, $price, $color, $icon, $features]);
        $message = "Подписка добавлена.";
    } elseif ($_POST['action'] === 'edit' && isset($_POST['id'])) {
        $id = (int)$_POST['id'];
        $stmt = $db->prepare("UPDATE subscriptions SET name=?, description=?, price=?, color=?, icon_class=?, features=? WHERE id=?");
        $stmt->execute([$name, $desc, $price, $color, $icon, $features, $id]);
        $message = "Подписка обновлена.";
    }
}

// Удаление
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $db->prepare("DELETE FROM subscriptions WHERE id=?")->execute([$id]);
    $message = "Подписка удалена.";
}

$subscriptions = $db->query("SELECT * FROM subscriptions ORDER BY id")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Управление подписками — MusicSub</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<header>
    <div class="container nav-container">
        <a href="../index.php" class="logo"><i class="fa-solid fa-music"></i> MusicSub</a>
        <nav>
            <a href="../index.php">Подписки</a>
            <a href="manage_subscriptions.php" class="active"><i class="fa-solid fa-screwdriver-wrench"></i> Панель</a>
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
            <li><a href="manage_subscriptions.php" class="active"><i class="fa-solid fa-music"></i> Подписки</a></li>
            <li><a href="statistics.php"><i class="fa-solid fa-chart-bar"></i> Статистика</a></li>
            <li><a href="../index.php"><i class="fa-solid fa-arrow-left"></i> На сайт</a></li>
        </ul>
    </aside>

    <main class="admin-content">
        <h1>Подписки</h1>
        <?php if ($message): ?>
            <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Название</th>
                        <th>Цена</th>
                        <th>Цвет</th>
                        <th>Иконка</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($subscriptions as $sub): ?>
                    <tr>
                        <td><?= $sub['id'] ?></td>
                        <td><?= htmlspecialchars($sub['name']) ?></td>
                        <td><?= number_format($sub['price'], 2, ',', ' ') ?> ₽</td>
                        <td><span style="display:inline-block; width:20px; height:20px; background:<?= $sub['color'] ?>; border-radius:50%;"></span> <?= $sub['color'] ?></td>
                        <td><i class="<?= htmlspecialchars($sub['icon_class']) ?>" style="color:<?= $sub['color'] ?>;"></i></td>
                        <td>
                            <button class="btn-sm btn-primary" onclick="editSub(<?= htmlspecialchars(json_encode($sub)) ?>)">Изменить</button>
                            <a href="?delete=<?= $sub['id'] ?>" class="btn-sm btn-danger" onclick="return confirm('Удалить подписку?')">Удалить</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <h2 style="margin-top:40px;" id="form-title">Добавить подписку</h2>
        <form method="POST" id="sub-form" class="auth-form" style="max-width:500px;">
            <input type="hidden" name="action" id="form-action" value="add">
            <input type="hidden" name="id" id="sub-id">
            <div class="form-group">
                <label>Название</label>
                <input type="text" name="name" id="sub-name" required>
            </div>
            <div class="form-group">
                <label>Описание</label>
                <textarea name="description" id="sub-desc" rows="2" style="width:100%; padding:10px; border-radius:10px; border:1px solid #ddd;"></textarea>
            </div>
            <div class="form-group">
                <label>Цена (₽)</label>
                <input type="number" step="0.01" name="price" id="sub-price" required>
            </div>
            <div class="form-group">
                <label>Цвет (hex)</label>
                <input type="color" name="color" id="sub-color" value="#1DB954">
            </div>
            <div class="form-group">
                <label>Класс иконки Font Awesome</label>
                <input type="text" name="icon_class" id="sub-icon" placeholder="fa-brands fa-spotify" required>
            </div>
            <div class="form-group">
                <label>Особенности (каждая с новой строки)</label>
                <textarea name="features" id="sub-features" rows="4" style="width:100%; padding:10px; border-radius:10px; border:1px solid #ddd;"></textarea>
            </div>
            <button type="submit" class="btn-auth" id="form-submit">Добавить</button>
            <button type="button" class="btn-sm btn-danger" id="cancel-edit" style="display:none; margin-top:10px;" onclick="resetForm()">Отмена</button>
        </form>
    </main>
</div>

<footer>
    <div class="container"><p>&copy; <?= date('Y') ?> MusicSub. Учебный проект.</p></div>
</footer>

<script>
function editSub(sub) {
    document.getElementById('form-title').textContent = 'Редактировать подписку';
    document.getElementById('form-action').value = 'edit';
    document.getElementById('sub-id').value = sub.id;
    document.getElementById('sub-name').value = sub.name;
    document.getElementById('sub-desc').value = sub.description || '';
    document.getElementById('sub-price').value = sub.price;
    document.getElementById('sub-color').value = sub.color;
    document.getElementById('sub-icon').value = sub.icon_class;
    document.getElementById('sub-features').value = sub.features || '';
    document.getElementById('form-submit').textContent = 'Сохранить';
    document.getElementById('cancel-edit').style.display = 'inline-block';
}

function resetForm() {
    document.getElementById('form-title').textContent = 'Добавить подписку';
    document.getElementById('form-action').value = 'add';
    document.getElementById('sub-id').value = '';
    document.getElementById('form-submit').textContent = 'Добавить';
    document.getElementById('cancel-edit').style.display = 'none';
    document.getElementById('sub-form').reset();
}
</script>
</body>
</html>