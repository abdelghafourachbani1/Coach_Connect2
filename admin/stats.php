<?php

if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        require_once __DIR__ . '/../classes/Admin.php';
require_once __DIR__ . '/../classes/statistiques.php';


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

$stats = Statistiques::getStatistiquesGlobales();

$matchesPopulaires = Statistiques::getMatchesPlusPopulaires(10);

$utilisateursActifs = Statistiques::getUtilisateursPlusActifs(10);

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

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold">Statistiques détaillées</h1>
            <a href="dashboard.php" class="text-blue-600 hover:underline">
                ← Retour au dashboard
            </a>
        </div>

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


    </div>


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