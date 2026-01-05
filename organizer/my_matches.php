<?php
require_once __DIR__ . '/../config/setup.php';

// Vérifier l'authentification organisateur
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'organisateur') {
    header('Location: ../auth/login.php');
    exit;
}

// Charger l'organisateur
$organisateur = Organisateur::findById($_SESSION['user_id']);

if (!$organisateur) {
    header('Location: ../auth/logout.php');
    exit;
}

// Filtre
$filtre = $_GET['filtre'] ?? 'tous';

// Récupérer les matches
$matches = $organisateur->getMesMatches($filtre);

// Dashboard de l'organisateur
$dashboard = $organisateur->getDashboard();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes matches - Organisateur</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-gray-50">
    <?php include __DIR__ . '/../includes/navbar.php'; ?>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold">Mes matches</h1>
            <a href="create_match.php" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 font-semibold">
                + Créer un nouveau match
            </a>
        </div>

        <!-- Statistiques rapides -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-lg p-6">
                <p class="text-sm text-gray-600 mb-1">Total matches</p>
                <p class="text-3xl font-bold text-blue-600"><?= $dashboard['total_matches'] ?></p>
            </div>
            <div class="bg-white rounded-lg shadow-lg p-6">
                <p class="text-sm text-gray-600 mb-1">Billets vendus</p>
                <p class="text-3xl font-bold text-purple-600"><?= $dashboard['total_billets_vendus'] ?></p>
            </div>
            <div class="bg-white rounded-lg shadow-lg p-6">
                <p class="text-sm text-gray-600 mb-1">Chiffre d'affaires</p>
                <p class="text-3xl font-bold text-green-600"><?= number_format($dashboard['chiffre_affaires_total'], 0) ?> DH</p>
            </div>
            <div class="bg-white rounded-lg shadow-lg p-6">
                <p class="text-sm text-gray-600 mb-1">Matches à venir</p>
                <p class="text-3xl font-bold text-orange-600"><?= $dashboard['matches_a_venir'] ?></p>
            </div>
        </div>

        <!-- Filtres -->
        <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
            <h3 class="text-lg font-semibold mb-4">Filtrer par statut</h3>
            <div class="flex space-x-4">
                <a href="my_matches.php?filtre=tous"
                    class="px-4 py-2 rounded <?= $filtre === 'tous' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' ?>">
                    Tous (<?= $dashboard['total_matches'] ?>)
                </a>
                <a href="my_matches.php?filtre=en_attente"
                    class="px-4 py-2 rounded <?= $filtre === 'en_attente' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' ?>">
                    En attente
                </a>
                <a href="my_matches.php?filtre=validé"
                    class="px-4 py-2 rounded <?= $filtre === 'validé' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' ?>">
                    Validés
                </a>
                <a href="my_matches.php?filtre=refusé"
                    class="px-4 py-2 rounded <?= $filtre === 'refusé' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' ?>">
                    Refusés
                </a>
            </div>
        </div>

        <!-- Liste des matches -->
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h2 class="text-xl font-bold mb-6">Mes matches (<?= count($matches) ?>)</h2>

            <?php if (empty($matches)): ?>
                <div class="text-center py-12">
                    <p class="text-gray-600 mb-4">Vous n'avez pas encore créé de match.</p>
                    <a href="create_match.php" class="text-blue-600 hover:underline">
                        Créer mon premier match
                    </a>
                </div>
            <?php else: ?>
                <div class="space-y-4">
                    <?php foreach ($matches as $match): ?>
                        <div class="border rounded-lg p-6 hover:shadow-md transition">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <div class="flex items-center space-x-4 mb-3">
                                        <img src="<?= BASE_URL . '/' . htmlspecialchars($match['logo_domicile']) ?>"
                                            alt="<?= htmlspecialchars($match['equipe_domicile']) ?>"
                                            class="w-12 h-12 object-contain"
                                            onerror="this.src='<?= BASE_URL ?>/uploads/default-logo.png'">
                                        <div class="text-xl font-bold">
                                            <?= htmlspecialchars($match['equipe_domicile']) ?>
                                        </div>
                                        <div class="text-gray-400 font-bold">VS</div>
                                        <div class="text-xl font-bold">
                                            <?= htmlspecialchars($match['equipe_exterieur']) ?>
                                        </div>
                                        <img src="<?= BASE_URL . '/' . htmlspecialchars($match['logo_exterieur']) ?>"
                                            alt="<?= htmlspecialchars($match['equipe_exterieur']) ?>"
                                            class="w-12 h-12 object-contain"
                                            onerror="this.src='<?= BASE_URL ?>/uploads/default-logo.png'">
                                    </div>

                                    <div class="grid grid-cols-3 gap-4 text-sm text-gray-600">
                                        <div>
                                            <span class="font-semibold">📅 Date:</span>
                                            <?= date('d/m/Y à H:i', strtotime($match['date'])) ?>
                                        </div>
                                        <div>
                                            <span class="font-semibold">📍 Lieu:</span>
                                            <?= htmlspecialchars($match['lieu']) ?>
                                        </div>
                                        <div>
                                            <span class="font-semibold">🎫 Places:</span>
                                            <?= $match['places_totales'] ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="text-right ml-4">
                                    <span class="inline-block px-3 py-1 rounded-full text-sm font-semibold mb-3
                                        <?php
                                        switch ($match['statut']) {
                                            case 'en_attente':
                                                echo 'bg-yellow-100 text-yellow-800';
                                                break;
                                            case 'validé':
                                                echo 'bg-green-100 text-green-800';
                                                break;
                                            case 'refusé':
                                                echo 'bg-red-100 text-red-800';
                                                break;
                                            case 'terminé':
                                                echo 'bg-gray-100 text-gray-800';
                                                break;
                                        }
                                        ?>">
                                        <?= ucfirst(htmlspecialchars($match['statut'])) ?>
                                    </span>

                                    <div class="space-y-2">
                                        <?php if ($match['statut'] === 'validé'): ?>
                                            <a href="stats.php?match_id=<?= $match['id'] ?>"
                                                class="block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm">
                                                📊 Statistiques
                                            </a>
                                            <a href="../pages/match_details.php?id=<?= $match['id'] ?>"
                                                class="block bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700 text-sm">
                                                👁️ Voir le match
                                            </a>
                                        <?php endif; ?>

                                        <?php if ($match['statut'] === 'en_attente'): ?>
                                            <button onclick="if(confirm('Supprimer ce match ?')) window.location.href='delete_match.php?id=<?= $match['id'] ?>'"
                                                class="block w-full bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 text-sm">
                                                🗑️ Supprimer
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>

</html>