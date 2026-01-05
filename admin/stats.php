<?php
require_once __DIR__ . '/../config/setup.php';

// Vérifier l'authentification admin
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

// Récupérer les statistiques globales
$stats = Statistiques::getStatistiquesGlobales();

// Récupérer les matches les plus populaires
$matchesPopulaires = Statistiques::getMatchesPlusPopulaires(10);

// Récupérer les utilisateurs les plus actifs
$utilisateursActifs = Statistiques::getUtilisateursPlusActifs(10);

// Statistiques mensuelles de l'année en cours
$anneeActuelle = date('Y');
$statsMensuelles = Statistiques::getStatistiquesMensuelles($anneeActuelle);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistiques détaillées - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-gray-50">
    <?php include __DIR__ . '/../includes/navbar.php'; ?>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold">Statistiques détaillées</h1>
            <a href="dashboard.php" class="text-blue-600 hover:underline">
                ← Retour au dashboard
            </a>
        </div>

        <!-- Statistiques globales -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg shadow-lg p-6 text-white">
                <p class="text-sm opacity-90">Utilisateurs actifs</p>
                <p class="text-4xl font-bold mt-2"><?= $stats['total_utilisateurs'] ?></p>
            </div>

            <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-lg shadow-lg p-6 text-white">
                <p class="text-sm opacity-90">Matches validés</p>
                <p class="text-4xl font-bold mt-2"><?= $stats['total_matches'] ?></p>
            </div>

            <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg shadow-lg p-6 text-white">
                <p class="text-sm opacity-90">Billets vendus</p>
                <p class="text-4xl font-bold mt-2"><?= $stats['total_billets'] ?></p>
            </div>

            <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-lg shadow-lg p-6 text-white">
                <p class="text-sm opacity-90">Chiffre d'affaires</p>
                <p class="text-3xl font-bold mt-2"><?= number_format($stats['chiffre_affaires_global'], 0, ',', ' ') ?> DH</p>
            </div>
        </div>

        <!-- Note moyenne globale -->
        <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
            <h2 class="text-xl font-bold mb-4">Satisfaction générale</h2>
            <div class="flex items-center space-x-4">
                <div class="text-6xl font-bold text-yellow-500"><?= number_format($stats['note_moyenne_globale'], 1) ?></div>
                <div>
                    <div class="flex items-center mb-2">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <span class="text-3xl <?= $i <= round($stats['note_moyenne_globale']) ? 'text-yellow-500' : 'text-gray-300' ?>">★</span>
                        <?php endfor; ?>
                    </div>
                    <p class="text-gray-600">Note moyenne sur tous les matches</p>
                </div>
            </div>
        </div>

        <!-- Graphique des ventes mensuelles -->
        <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
            <h2 class="text-xl font-bold mb-6">Évolution des ventes en <?= $anneeActuelle ?></h2>
            <canvas id="chartVentes" height="80"></canvas>
        </div>

        <!-- Top 10 matches les plus populaires -->
        <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
            <h2 class="text-xl font-bold mb-6">Top 10 des matches les plus populaires</h2>

            <?php if (empty($matchesPopulaires)): ?>
                <p class="text-gray-600 text-center py-8">Aucune donnée disponible.</p>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rang</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Match</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Lieu</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Billets vendus</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Revenus</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Note</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($matchesPopulaires as $index => $match): ?>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-2xl font-bold text-gray-400">#<?= $index + 1 ?></span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-medium text-gray-900">
                                            <?= htmlspecialchars($match['equipe_domicile'] . ' vs ' . $match['equipe_exterieur']) ?>
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            <?= date('d/m/Y', strtotime($match['date'])) ?>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                        <?= htmlspecialchars($match['lieu']) ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-lg font-bold text-blue-600"><?= $match['billets_vendus'] ?></span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-lg font-bold text-green-600"><?= number_format($match['revenus'], 2) ?> DH</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <?php if ($match['note_moyenne']): ?>
                                            <div class="flex items-center">
                                                <span class="text-yellow-500 mr-1">★</span>
                                                <span class="font-semibold"><?= number_format($match['note_moyenne'], 1) ?></span>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-gray-400">-</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <!-- Top 10 utilisateurs les plus actifs -->
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h2 class="text-xl font-bold mb-6">Top 10 des utilisateurs les plus actifs</h2>

            <?php if (empty($utilisateursActifs)): ?>
                <p class="text-gray-600 text-center py-8">Aucune donnée disponible.</p>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rang</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Utilisateur</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Billets achetés</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Montant dépensé</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($utilisateursActifs as $index => $user): ?>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-2xl font-bold text-gray-400">#<?= $index + 1 ?></span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">
                                            <?= htmlspecialchars($user['prenom'] . ' ' . $user['nom']) ?>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                        <?= htmlspecialchars($user['email']) ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-lg font-bold text-purple-600"><?= $user['total_billets'] ?></span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-lg font-bold text-green-600"><?= number_format($user['montant_depense'], 2) ?> DH</span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

    <script>
        // Graphique des ventes mensuelles
        const ctx = document.getElementById('chartVentes').getContext('2d');

        const mois = ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil', 'Août', 'Sep', 'Oct', 'Nov', 'Déc'];
        const billetsData = new Array(12).fill(0);
        const revenusData = new Array(12).fill(0);

        <?php foreach ($statsMensuelles as $stat): ?>
            billetsData[<?= $stat['mois'] - 1 ?>] = <?= $stat['billets_vendus'] ?>;
            revenusData[<?= $stat['mois'] - 1 ?>] = <?= $stat['revenus'] ?>;
        <?php endforeach; ?>

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: mois,
                datasets: [{
                    label: 'Billets vendus',
                    data: billetsData,
                    borderColor: 'rgb(59, 130, 246)',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    yAxisID: 'y',
                }, {
                    label: 'Revenus (DH)',
                    data: revenusData,
                    borderColor: 'rgb(34, 197, 94)',
                    backgroundColor: 'rgba(34, 197, 94, 0.1)',
                    yAxisID: 'y1',
                }]
            },
            options: {
                responsive: true,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                scales: {
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        title: {
                            display: true,
                            text: 'Billets vendus'
                        }
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        title: {
                            display: true,
                            text: 'Revenus (DH)'
                        },
                        grid: {
                            drawOnChartArea: false,
                        },
                    },
                }
            }
        });
    </script>
</body>

</html>