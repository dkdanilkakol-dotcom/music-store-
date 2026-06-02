<?php
require_once __DIR__ . '/header.php';

if (isset($_SESSION['user_id'])) {
    header('Location: profile.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email && $password) {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role']; // сохраняем роль
            header('Location: profile.php');
            exit;
        } else {
            $error = 'Неверный email или пароль.';
        }
    } else {
        $error = 'Пожалуйста, заполните все поля.';
    }
}
?>

<div class="container auth-container">
    <h1>Вход в аккаунт</h1>
    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="POST" class="auth-form">
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" required placeholder="you@example.com">
        </div>
        <div class="form-group">
            <label for="password">Пароль</label>
            <input type="password" name="password" id="password" required>
        </div>
        <button type="submit" class="btn-auth">Войти</button>
    </form>
    <p class="auth-switch">Нет аккаунта? <a href="register.php">Зарегистрироваться</a></p>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>