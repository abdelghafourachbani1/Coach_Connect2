<?php
require_once __DIR__ . '/../config/setup.php';

// Vérifier l'authentification organisateur
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'organisateur') {
    header('Location: ../auth/login.php');
    exit;
}

// Vérifier l'ID du match
if (!isset($_GET['match_id'])) {
    header('Location: my_matches.php');
    exit;
}

$matchId = (int)$_GET['match_id'];

// Charger l'organisateur
$organisateur = Organisateur::findById($_SESSION['user_id']);

if (!$organisateur) {
    header('Location: ../auth/logout.php');
    exit;
}

// Charger le match
$match = MatchSport::findById($matchId);

if (!$match) {
    header('Location: my_matches.php');
    exit;
}

// Récupérer les statistiques du match
try {
    $stats = $organisateur->consulterStatistiques($matchId);
    $commentaires = $organisateur->consulterCommentaires($matchId);
} catch (Exception $e) {
    header('Location: my_matches.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistiques du match - Organisateur</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-gray-50">
    <?php include __DIR__ . '/../includes/navbar.php'; ?>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <a href="my_matches.php" class="text-blue-600 hover:underline mb-4 inline-block">
            ← Retour à mes matches
        </a>

        <!-- Info du match -->
        <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-6">
                    <img src="<?= BASE_URL . '/' . htmlspecialchars($match->getEquipeDomicile()->getLogo()) ?>"
                        alt="<?= htmlspecialchars($match->getEquipeDomicile()->getNom()) ?>"
                        class="w-20 h-20 object-contain"
                        onerror="this.src='<?= BASE_URL ?>/uploads/default-logo.png'">
                    <div>
                        <h1 class="text-3xl font-bold mb-2">
                            <?= htmlspecialchars($match->getEquipeDomicile()->getNom()) ?> vs
                            <?= htmlspecialchars($match->getEquipeExterieur()->getNom()) ?>
                        </h1>
                        <p class="text-gray-600">
                            📅 <?= $match->getDate()->format('d/m/Y à H:i') ?> |
                            📍 <?= htmlspecialchars($match->getLieu()) ?>
                        </p>
                    </div>
                    <img src="<?= BASE_URL . '/' . htmlspecialchars($match->getEquipeExterieur()->getLogo()) ?>"
                        alt="<?= htmlspecialchars($match->getEquipeExterieur()->getNom()) ?>"
                        class="w-20 h-20 object-contain"
                        onerror="this.src='<?= BASE_URL ?>/uploads/default-logo.png'">
                </div>
            </div>
        </div>

        <!-- Statistiques globales -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg shadow-lg p-6 text-white">
                <p class="text-sm opacity-90 mb-1">Billets vendus</p>
                <p class="text-4xl font-bold"><?= $stats['match']['billets_vendus'] ?></p>
                <p class="text-sm mt-2">sur <?= $match->getPlacesTotales() ?> places</p>
            </div>

            <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-lg shadow-lg p-6 text-white">
                <p class="text-sm opacity-90 mb-1">Chiffre d'affaires</p>
                <p class="text-4xl font-bold"><?= number_format($stats['match']['chiffre_affaires'], 0) ?></p>
                <p class="text-sm mt-2">DH</p>
            </div>

            <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-lg shadow-lg p-6 text-white">
                <p class="text-sm opacity-90 mb-1">Note moyenne</p>
                <p class="text-4xl font-bold">
                    <?= $stats['match']['note_moyenne'] ? number_format($stats['match']['note_moyenne'], 1) : '-' ?>
                </p>
                <p class="text-sm mt-2"><?= $stats['match']['note_moyenne'] ? '/ 5 étoiles' : 'Pas encore de notes' ?></p>
            </div>
        </div>

        <!-- Statistiques par catégorie -->
        <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
            <h2 class="text-xl font-bold mb-6">Ventes par catégorie</h2>

            <?php if (empty($stats['categories'])): ?>
                <p class="text-gray-600 text-center py-8">Aucune catégorie disponible.</p>
            <?php else: ?>
                <div class="space-y-4">
                    <?php foreach ($stats['categories'] as $cat): ?>
                        <?php
                        $totalPlaces = $cat['billets_vendus'] + $cat['places_disponibles'];
                        $pourcentage = $totalPlaces > 0 ? ($cat['billets_vendus'] / $totalPlaces) * 100 : 0;
                        ?>
                        <div class="border rounded-lg p-4">
                            <div class="flex justify-between items-center mb-2">
                                <h3 class="text-lg font-semibold"><?= htmlspecialchars($cat['nom']) ?></h3>
                                <span class="text-2xl font-bold text-green-600"><?= number_format($cat['revenus'], 2) ?> DH</span>
                            </div>
                            <div class="grid grid-cols-3 gap-4 text-sm text-gray-600 mb-2">
                                <div>
                                    <span class="font-semibold">Vendus:</span> <?= $cat['billets_vendus'] ?>
                                </div>
                                <div>
                                    <span class="font-semibold">Disponibles:</span> <?= $cat['places_disponibles'] ?>
                                </div>
                                <div>
                                    <span class="font-semibold">Total:</span> <?= $totalPlaces ?>
                                </div>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-4">
                                <div class="bg-blue-600 h-4 rounded-full" style="width: <?= $pourcentage ?>%"></div>
                            </div>
                            <p class="text-sm text-gray-600 mt-1 text-right"><?= number_format($pourcentage, 1) ?>% vendus</p>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Graphique -->
                <div class="mt-8">
                    <canvas id="chartCategories" height="80"></canvas>
                </div>
            <?php endif; ?>
        </div>

        <!-- Revenus globaux (Procédure stockée) -->
        <?php if (isset($stats['revenus_globaux'])): ?>
            <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
                <h2 class="text-xl font-bold mb-6">Mes revenus globaux (tous les matches)</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="border rounded-lg p-4 text-center">
                        <p class="text-gray-600 mb-2">Revenus totaux</p>
                        <p class="text-3xl font-bold text-green-600"><?= number_format($stats['revenus_globaux']['revenus_totaux'], 2) ?> DH</p>
                    </div>
                    <div class="border rounded-lg p-4 text-center">
                        <p class="text-gray-600 mb-2">Nombre de matches</p>
                        <p class="text-3xl font-bold text-blue-600"><?= $stats['revenus_globaux']['nombre_matches'] ?></p>
                    </div>
                    <div class="border rounded-lg p-4 text-center">
                        <p class="text-gray-600 mb-2">Billets vendus (total)</p>
                        <p class="text-3xl font-bold text-purple-600"><?= $stats['revenus_globaux']['billets_vendus'] ?></p>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Commentaires -->
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h2 class="text-xl font-bold mb-6">Commentaires des spectateurs (<?= count($commentaires) ?>)</h2>

            <?php if (empty($commentaires)): ?>
                <p class="text-gray-600 text-center py-8">Aucun commentaire pour ce match.</p>
            <?php else: ?>
                <div class="space-y-4">
                    <?php foreach ($commentaires as $comment): ?>
                        <div class="border rounded-lg p-4">
                            <div class="flex justify-between items-start mb-2">
                                <div>
                                    <p class="font-semibold"><?= htmlspecialchars($comment['prenom'] . ' ' . $comment['nom']) ?></p>
                                    <div class="flex items-center mt-1">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <span class="<?= $i <= $comment['note'] ? 'text-yellow-500' : 'text-gray-300' ?>">★</span>
                                        <?php endfor; ?>
                                    </div>
                                </div>
                                <p class="text-sm text-gray-500"><?= date('d/m/Y', strtotime($comment['date_creation'])) ?></p>
                            </div>
                            <p class="text-gray-700"><?= nl2br(htmlspecialchars($comment['texte'])) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

    <script>
        // Graphique des catégories
        const ctx = document.getElementById('chartCategories').getContext('2d');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: [
                    <?php foreach ($stats['categories'] as $cat): ?> '<?= addslashes($cat['nom']) ?>',
                    <?php endforeach; ?>
                ],
                datasets: [{
                    label: 'Billets vendus',
                    data: [
                        <?php foreach ($stats['categories'] as $cat): ?>
                            <?= $cat['billets_vendus'] ?>,
                        <?php endforeach; ?>
                    ],
                    backgroundColor: 'rgba(59, 130, 246, 0.8)',
                    borderColor: 'rgba(59, 130, 246, 1)',
                    borderWidth: 1
                }, {
                    label: 'Places disponibles',
                    data: [
                        <?php foreach ($stats['categories'] as $cat): ?>
                            <?= $cat['places_disponibles'] ?>,
                        <?php endforeach; ?>
                    ],
                    backgroundColor: 'rgba(209, 213, 219, 0.8)',
                    borderColor: 'rgba(209, 213, 219, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>

</html>