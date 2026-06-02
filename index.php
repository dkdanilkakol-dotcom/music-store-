<?php
require_once __DIR__ . '/header.php';

$db = Database::getInstance()->getConnection();
$stmt = $db->query("SELECT * FROM subscriptions ORDER BY id");
$subscriptions = $stmt->fetchAll();
?>

<div class="container">
    <h1>Выберите подписку</h1>
    <p class="subtitle">Слушайте любимую музыку без ограничений</p>

    <div class="cards-grid">
        <?php foreach ($subscriptions as $sub): ?>
            <div class="card" style="--card-color: <?= htmlspecialchars($sub['color']) ?>">
                <div class="card-icon">
                    <i class="<?= htmlspecialchars($sub['icon_class']) ?>" style="color: <?= htmlspecialchars($sub['color']) ?>"></i>
                </div>
                <h2 class="card-title"><?= htmlspecialchars($sub['name']) ?></h2>
                <p class="card-description"><?= nl2br(htmlspecialchars($sub['description'])) ?></p>
                <div class="card-features">
                    <?php foreach (explode("\n", $sub['features']) as $feature): ?>
                        <span class="feature-item"><i class="fa-solid fa-check"></i> <?= htmlspecialchars(trim($feature)) ?></span>
                    <?php endforeach; ?>
                </div>
                <div class="card-price"><?= number_format($sub['price'], 2, ',', ' ') ?> ₽ / мес.</div>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <form action="purchase.php" method="POST">
                        <input type="hidden" name="subscription_id" value="<?= $sub['id'] ?>">
                        <button type="submit" class="btn-purchase" style="background: <?= htmlspecialchars($sub['color']) ?>">
                            <i class="fa-solid fa-cart-shopping"></i> Купить
                        </button>
                    </form>
                <?php else: ?>
                    <a href="login.php" class="btn-purchase" style="background: <?= htmlspecialchars($sub['color']) ?>">
                        <i class="fa-solid fa-right-to-bracket"></i> Войдите, чтобы купить
                    </a>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>