<?php
require_once __DIR__ . '/header.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$db = Database::getInstance()->getConnection();
$user_id = $_SESSION['user_id'];

$stmt = $db->prepare("
    SELECT s.name, s.color, s.icon_class, us.purchase_date
    FROM user_subscriptions us
    JOIN subscriptions s ON us.subscription_id = s.id
    WHERE us.user_id = :user_id
    ORDER BY us.purchase_date DESC
");
$stmt->execute(['user_id' => $user_id]);
$purchases = $stmt->fetchAll();

// Получаем текущую роль
$role = $_SESSION['role'] ?? 'user';
$roleNames = [
    'admin' => 'Администратор',
    'employee' => 'Сотрудник',
    'user' => 'Пользователь'
];
?>

<div class="container">
    <h1>Личный кабинет</h1>
    <p class="welcome">
        Добро пожаловать, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>!
        <br>Роль: <span class="role-badge role-<?= $role ?>"><?= $roleNames[$role] ?? $role ?></span>
    </p>

    <h2>Мои подписки</h2>
    <?php if (empty($purchases)): ?>
        <p>У вас пока нет купленных подписок. <a href="index.php">Перейти в каталог</a></p>
    <?php else: ?>
        <div class="purchases-list">
            <?php foreach ($purchases as $p): ?>
                <div class="purchase-item" style="border-left: 5px solid <?= htmlspecialchars($p['color']) ?>">
                    <i class="<?= htmlspecialchars($p['icon_class']) ?>" style="color: <?= htmlspecialchars($p['color']) ?>; font-size: 2rem;"></i>
                    <div>
                        <strong><?= htmlspecialchars($p['name']) ?></strong>
                        <br> Куплена: <?= date('d.m.Y', strtotime($p['purchase_date'])) ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>