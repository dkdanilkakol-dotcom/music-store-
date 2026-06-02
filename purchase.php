<?php
session_start();
require_once __DIR__ . '/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['subscription_id'])) {
    $subscription_id = (int)$_POST['subscription_id'];
    $user_id = $_SESSION['user_id'];

    $db = Database::getInstance()->getConnection();
    // Проверим, существует ли подписка
    $check = $db->prepare("SELECT id FROM subscriptions WHERE id = :id");
    $check->execute(['id' => $subscription_id]);
    if ($check->fetch()) {
        $insert = $db->prepare("INSERT INTO user_subscriptions (user_id, subscription_id) VALUES (:uid, :sid)");
        $insert->execute(['uid' => $user_id, 'sid' => $subscription_id]);
    }
}

header('Location: profile.php');
exit;