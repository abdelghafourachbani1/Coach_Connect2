<?php

require_once __DIR__ . '/../classes/Acheteur.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'acheteur') {
    header('Location: ../auth/login.php');
    exit;
}

// Vérifier l'ID du billet
if (!isset($_GET['id'])) {
    header('Location: profile.php');
    exit;
}

$billetId = (int)$_GET['id'];

// Charger l'acheteur
$acheteur = Acheteur::findById($_SESSION['user_id']);

if (!$acheteur) {
    header('Location: profile.php');
    exit;
}

try {
    // Télécharger le billet
    $pdfPath = $acheteur->telechargerBillet($billetId);

    if ($pdfPath && file_exists($pdfPath)) {
        // Télécharger le fichier
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="billet_' . $billetId . '.pdf"');
        header('Content-Length: ' . filesize($pdfPath));
        readfile($pdfPath);
        exit;
    } else {
        $_SESSION['error'] = "Billet introuvable ou vous n'avez pas les droits.";
        header('Location: profile.php');
        exit;
    }
} catch (Exception $e) {
    $_SESSION['error'] = "Erreur: " . $e->getMessage();
    header('Location: profile.php');
    exit;
}
