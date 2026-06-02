<?php
require_once __DIR__ . '/header.php';

if (isset($_SESSION['user_id'])) {
    header('Location: profile.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    if ($username && $email && $password && $password_confirm) {
        if ($password !== $password_confirm) {
            $error = 'Пароли не совпадают.';
        } elseif (strlen($password) < 6) {
            $error = 'Пароль должен содержать минимум 6 символов.';
        } else {
            $db = Database::getInstance()->getConnection();
            $check = $db->prepare("SELECT id FROM users WHERE email = :email OR username = :username");
            $check->execute(['email' => $email, 'username' => $username]);
            if ($check->fetch()) {
                $error = 'Пользователь с таким email или именем уже существует.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $db->prepare("INSERT INTO users (username, email, password_hash, role) VALUES (:username, :email, :hash, 'user')");
                $stmt->execute(['username' => $username, 'email' => $email, 'hash' => $hash]);
                $_SESSION['user_id'] = $db->lastInsertId();
                $_SESSION['username'] = $username;
                $_SESSION['role'] = 'user';
                header('Location: profile.php');
                exit;
            }
        }
    } else {
        $error = 'Пожалуйста, заполните все поля.';
    }
}
?>

<div class="container auth-container">
    <h1>Регистрация</h1>
    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="POST" class="auth-form">
        <div class="form-group">
            <label for="username">Имя пользователя</label>
            <input type="text" name="username" id="username" required>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" required>
        </div>
        <div class="form-group">
            <label for="password">Пароль</label>
            <input type="password" name="password" id="password" required>
        </div>
        <div class="form-group">
            <label for="password_confirm">Подтверждение пароля</label>
            <input type="password" name="password_confirm" id="password_confirm" required>
        </div>
        <button type="submit" class="btn-auth">Зарегистрироваться</button>
    </form>
    <p class="auth-switch">Уже есть аккаунт? <a href="login.php">Войти</a></p>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>