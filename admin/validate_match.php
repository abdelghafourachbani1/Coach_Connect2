<?php
require_once __DIR__ . '/../config/setup.php';

// Vérifier l'authentification admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

// Vérifier l'ID du match
if (!isset($_GET['id'])) {
    header('Location: dashboard.php');
    exit;
}

$matchId = (int)$_GET['id'];

// Charger l'admin
$admin = Admin::findById($_SESSION['user_id']);

if (!$admin) {
    header('Location: ../auth/logout.php');
    exit;
}

// Valider le match
if ($admin->validerMatch($matchId)) {
    $_SESSION['success'] = "Match validé avec succès ! L'organisateur a été notifié par email.";
} else {
    $_SESSION['error'] = "Erreur lors de la validation du match.";
}

header('Location: dashboard.php');
exit;
