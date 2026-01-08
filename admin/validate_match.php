<?php
require_once __DIR__ . '/../classes/Admin.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: dashboard.php');
    exit;
}

$matchId = (int)$_GET['id'];

$admin = Admin::findById($_SESSION['user_id']);

if (!$admin) {
    header('Location: ../auth/logout.php');
    exit;
}

if (Admin::validerMatch($matchId)) {
    $_SESSION['success'] = "Match validé avec succès ! L'organisateur a été notifié par email.";
} else {
    $_SESSION['error'] = "Erreur lors de la validation du match.";
}

header('Location: dashboard.php');
exit;
