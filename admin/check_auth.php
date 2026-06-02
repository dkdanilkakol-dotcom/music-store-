<?php
/**
 * Функция проверки роли пользователя.
 * Используйте session_start() и подключение к БД ДО вызова этой функции.
 *
 * @param string|array $allowed_roles
 */
function require_role($allowed_roles) {
    if (!isset($_SESSION['role'])) {
        http_response_code(403);
        die("<h1>403 Доступ запрещён</h1><p>Вы не авторизованы или сессия истекла.</p>");
    }
    $user_role = $_SESSION['role'];
    $allowed = (array)$allowed_roles;
    if (!in_array($user_role, $allowed)) {
        http_response_code(403);
        die("<h1>403 Доступ запрещён</h1><p>У вас недостаточно прав.</p>");
    }
}