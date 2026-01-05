<?php
require_once __DIR__ . '/../config/setup.php';

// Vérifier l'authentification organisateur
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'organisateur') {
    header('Location: ../auth/login.php');
    exit;
}

// Vérifier l'ID du match
if (!isset($_GET['id'])) {
    header('Location: my_matches.php');
    exit;
}

$matchId = (int)$_GET['id'];

// Charger l'organisateur
$organisateur = Organisateur::findById($_SESSION['user_id']);

if (!$organisateur) {
    header('Location: ../auth/logout.php');
    exit;
}

// Supprimer le match
try {
    if ($organisateur->supprimerMatch($matchId)) {
        $_SESSION['success'] = "Match supprimé avec succès.";
    } else {
        $_SESSION['error'] = "Impossible de supprimer ce match.";
    }
} catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();
}

header('Location: my_matches.php');
exit;
