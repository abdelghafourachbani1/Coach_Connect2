<?php
require_once __DIR__ . '/../classes/Organisateur.php';
require_once __DIR__ . '/../classes/validation.php';

session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'organisateur') {
    header('Location: ../auth/login.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: my_matches.php');
    exit;
}

$matchId = (int)$_GET['id'];

$organisateur = Organisateur::findById($_SESSION['user_id']);

if (!$organisateur) {
    header('Location: ../auth/logout.php');
    exit;
}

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
