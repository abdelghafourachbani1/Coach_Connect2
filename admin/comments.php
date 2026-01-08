<?php
    require_once __DIR__ . '/../classes/Admin.php';

    session_start();

    if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

// Charger l'admin
$admin = Admin::findById($_SESSION['user_id']);

if (!$admin) {
    header('Location: ../auth/logout.php');
    exit;
}

// Gérer les actions
if (isset($_GET['action']) && isset($_GET['comment_id'])) {
    $commentId = (int)$_GET['comment_id'];
    $action = $_GET['action'];

    if ($action === 'valider' || $action === 'refuser') {
        if (Admin::modererCommentaire($commentId, $action)) {
            $_SESSION['success'] = "Commentaire " . ($action === 'valider' ? 'validé' : 'refusé') . " avec succès.";
        } else {
            $_SESSION['error'] = "Erreur lors de la modération du commentaire.";
        }
    }

    header('Location: comments.php');
    exit;
}

// Filtre par statut
$filtreStatut = $_GET['statut'] ?? 'en_attente';
$commentaires = Admin::consulterTousCommentaires($filtreStatut);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modération des commentaires - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .star {
            color: #fbbf24;
            font-size: 1rem;
        }

        .star.empty {
            color: #d1d5db;
        }
    </style>
</head>

<body class="bg-gray-50">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold">Modération des commentaires</h1>
            <a href="dashboard.php" class="text-blue-600 hover:underline">
                ← Retour au dashboard
            </a>
        </div>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                <?= htmlspecialchars($_SESSION['success']) ?>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                <?= htmlspecialchars($_SESSION['error']) ?>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <!-- Filtres -->
        <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
            <h3 class="text-lg font-semibold mb-4">Filtrer par statut</h3>
            <div class="flex space-x-4">
                <a href="comments.php?statut=en_attente"
                    class="px-4 py-2 rounded <?= $filtreStatut === 'en_attente' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' ?>">
                    En attente
                </a>
                <a href="comments.php?statut=validé"
                    class="px-4 py-2 rounded <?= $filtreStatut === 'validé' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' ?>">
                    Validés
                </a>
                <a href="comments.php?statut=refusé"
                    class="px-4 py-2 rounded <?= $filtreStatut === 'refusé' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' ?>">
                    Refusés
                </a>
                <a href="comments.php?statut=tous"
                    class="px-4 py-2 rounded <?= $filtreStatut === 'tous' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' ?>">
                    Tous
                </a>
            </div>
        </div>

        <!-- Liste des commentaires -->
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h2 class="text-xl font-bold mb-6">Commentaires (<?= count($commentaires) ?>)</h2>

            <?php if (empty($commentaires)): ?>
                <p class="text-gray-600 text-center py-8">Aucun commentaire trouvé.</p>
            <?php else: ?>
                <div class="space-y-6">
                    <?php foreach ($commentaires as $comment): ?>
                        <div class="border rounded-lg p-6 <?= $comment['statut'] === 'en_attente' ? 'bg-yellow-50 border-yellow-200' : '' ?>">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <p class="font-semibold text-lg"><?= htmlspecialchars($comment['prenom'] . ' ' . $comment['nom']) ?></p>
                                    <p class="text-sm text-gray-600"><?= htmlspecialchars($comment['email']) ?></p>
                                </div>
                                <div class="text-right">
                                    <div class="flex items-center mb-1">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <span class="star <?= $i <= $comment['note'] ? '' : 'empty' ?>">★</span>
                                        <?php endfor; ?>
                                    </div>
                                    <p class="text-sm text-gray-500"><?= date('d/m/Y', strtotime($comment['date_creation'])) ?></p>
                                </div>
                            </div>

                            <div class="mb-4">
                                <p class="text-sm text-gray-600 mb-1">
                                    <strong>Match:</strong> <?= htmlspecialchars($comment['equipe_domicile'] . ' vs ' . $comment['equipe_exterieur']) ?>
                                </p>
                                <p class="text-sm text-gray-600">
                                    <strong>Lieu:</strong> <?= htmlspecialchars($comment['lieu']) ?>
                                </p>
                            </div>

                            <div class="bg-white p-4 rounded border">
                                <p class="text-gray-700"><?= nl2br(htmlspecialchars($comment['texte'])) ?></p>
                            </div>

                            <div class="mt-4 flex justify-between items-center">
                                <span class="px-3 py-1 rounded-full text-sm font-semibold
                                    <?php
                                    switch ($comment['statut']) {
                                        case 'en_attente':
                                            echo 'bg-yellow-100 text-yellow-800';
                                            break;
                                        case 'validé':
                                            echo 'bg-green-100 text-green-800';
                                            break;
                                        case 'refusé':
                                            echo 'bg-red-100 text-red-800';
                                            break;
                                    }
                                    ?>">
                                    <?= ucfirst(htmlspecialchars($comment['statut'])) ?>
                                </span>

                                <?php if ($comment['statut'] === 'en_attente'): ?>
                                    <div class="space-x-4">
                                        <a href="comments.php?action=valider&comment_id=<?= $comment['id'] ?>"
                                            onclick="return confirm('Valider ce commentaire ?')"
                                            class="text-green-600 hover:text-green-900 font-semibold">
                                            ✓ Valider
                                        </a>
                                        <a href="comments.php?action=refuser&comment_id=<?= $comment['id'] ?>"
                                            onclick="return confirm('Refuser ce commentaire ?')"
                                            class="text-red-600 hover:text-red-900 font-semibold">
                                            ✗ Refuser
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

</body>

</html>