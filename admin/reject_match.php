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

$error = '';
$success = '';

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $raison = Validation::sanitizeInput($_POST['raison'] ?? '');

    if (empty($raison)) {
        $error = "Veuillez préciser la raison du refus.";
    } elseif (strlen($raison) < 10) {
        $error = "La raison doit contenir au moins 10 caractères.";
    } else {
        if ($admin->refuserMatch($matchId, $raison)) {
            $_SESSION['success'] = "Match refusé. L'organisateur a été notifié par email.";
            header('Location: dashboard.php');
            exit;
        } else {
            $error = "Erreur lors du refus du match.";
        }
    }
}

// Charger le match
$match = MatchSport::findById($matchId);

if (!$match) {
    header('Location: dashboard.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Refuser un match - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-gray-50">
    <?php include __DIR__ . '/../includes/navbar.php'; ?>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <a href="dashboard.php" class="text-blue-600 hover:underline mb-4 inline-block">
            ← Retour au dashboard
        </a>

        <div class="bg-white rounded-lg shadow-lg p-8">
            <h1 class="text-3xl font-bold mb-6 text-red-600">Refuser un match</h1>

            <?php if ($error): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <!-- Info du match -->
            <div class="bg-gray-50 p-6 rounded-lg mb-6">
                <h2 class="font-semibold mb-4">Informations du match</h2>
                <div class="space-y-2">
                    <p><span class="font-semibold">Match:</span>
                        <?= htmlspecialchars($match->getEquipeDomicile()->getNom()) ?> vs
                        <?= htmlspecialchars($match->getEquipeExterieur()->getNom()) ?>
                    </p>
                    <p><span class="font-semibold">Date:</span> <?= $match->getDate()->format('d/m/Y à H:i') ?></p>
                    <p><span class="font-semibold">Lieu:</span> <?= htmlspecialchars($match->getLieu()) ?></p>
                </div>
            </div>

            <!-- Formulaire de refus -->
            <form method="POST" class="space-y-6">
                <div>
                    <label for="raison" class="block text-sm font-medium text-gray-700 mb-2">
                        Raison du refus *
                    </label>
                    <textarea name="raison" id="raison" rows="6" required
                        placeholder="Expliquez pourquoi ce match est refusé (minimum 10 caractères)..."
                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500"></textarea>
                    <p class="text-sm text-gray-500 mt-1">Cette raison sera envoyée par email à l'organisateur.</p>
                </div>

                <div class="flex space-x-4">
                    <button type="submit"
                        class="flex-1 bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700 font-semibold">
                        Confirmer le refus
                    </button>
                    <a href="dashboard.php"
                        class="flex-1 bg-gray-300 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-400 text-center font-semibold">
                        Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>

    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>

</html>