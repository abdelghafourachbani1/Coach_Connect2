<?php
require_once __DIR__ . '/../classes/Acheteur.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Vérifier l'authentification
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'acheteur') {
    header('Location: ../auth/login.php');
    exit;
}

// Charger l'acheteur
$acheteur = Acheteur::findById($_SESSION['user_id']);

if (!$acheteur) {
    header('Location: profile.php');
    exit;
}

try {
    // Générer le PDF récapitulatif
    // $pdfPath = $acheteur->genererPDFRecapitulatif();

    if ($pdfPath && file_exists($pdfPath)) {
        // Télécharger le fichier
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="recapitulatif_billets_' . date('Y-m-d') . '.pdf"');
        header('Content-Length: ' . filesize($pdfPath));
        readfile($pdfPath);
        exit;
    } else {
        $_SESSION['error'] = "Erreur lors de la génération du PDF.";
        header('Location: profile.php');
        exit;
    }
} catch (Exception $e) {
    $_SESSION['error'] = "Erreur: " . $e->getMessage();
    header('Location: profile.php');
    exit;
}
