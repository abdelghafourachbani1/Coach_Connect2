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

$error = '';
$success = '';

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Récupérer les données
        $dataMatch = [
            'equipe_domicile_nom' => Validation::sanitizeInput($_POST['equipe_domicile_nom'] ?? ''),
            'equipe_exterieur_nom' => Validation::sanitizeInput($_POST['equipe_exterieur_nom'] ?? ''),
            'date' => $_POST['date'] ?? '',
            'lieu' => Validation::sanitizeInput($_POST['lieu'] ?? ''),
            'places_totales' => (int)($_POST['places_totales'] ?? 0),
            'categories' => []
        ];

        // Upload des logos
        $uploadDir = __DIR__ . '/../uploads/logos/';
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        // Logo équipe domicile
        if (isset($_FILES['logo_domicile']) && $_FILES['logo_domicile']['error'] === UPLOAD_ERR_OK) {
            $validation = Validation::validerImage($_FILES['logo_domicile']);
            if (!$validation['valid']) {
                throw new Exception($validation['error']);
            }

            $extension = pathinfo($_FILES['logo_domicile']['name'], PATHINFO_EXTENSION);
            $filename = 'logo_' . uniqid() . '.' . $extension;
            move_uploaded_file($_FILES['logo_domicile']['tmp_name'], $uploadDir . $filename);
            $dataMatch['equipe_domicile_logo'] = 'uploads/logos/' . $filename;
        } else {
            $dataMatch['equipe_domicile_logo'] = 'uploads/default-logo.png';
        }

        // Logo équipe extérieur
        if (isset($_FILES['logo_exterieur']) && $_FILES['logo_exterieur']['error'] === UPLOAD_ERR_OK) {
            $validation = Validation::validerImage($_FILES['logo_exterieur']);
            if (!$validation['valid']) {
                throw new Exception($validation['error']);
            }

            $extension = pathinfo($_FILES['logo_exterieur']['name'], PATHINFO_EXTENSION);
            $filename = 'logo_' . uniqid() . '.' . $extension;
            move_uploaded_file($_FILES['logo_exterieur']['tmp_name'], $uploadDir . $filename);
            $dataMatch['equipe_exterieur_logo'] = 'uploads/logos/' . $filename;
        } else {
            $dataMatch['equipe_exterieur_logo'] = 'uploads/default-logo.png';
        }

        // Catégories (maximum 3)
        $nbCategories = (int)($_POST['nb_categories'] ?? 0);
        for ($i = 1; $i <= min($nbCategories, 3); $i++) {
            if (!empty($_POST["categorie_nom_$i"])) {
                $dataMatch['categories'][] = [
                    'nom' => Validation::sanitizeInput($_POST["categorie_nom_$i"]),
                    'prix' => (float)($_POST["categorie_prix_$i"] ?? 0),
                    'places_disponibles' => (int)($_POST["categorie_places_$i"] ?? 0)
                ];
            }
        }

        // Créer le match
        $match = $organisateur->creerMatch($dataMatch);

        if ($match) {
            $success = "Match créé avec succès ! Il sera visible après validation par l'administrateur.";
        } else {
            $error = "Erreur lors de la création du match.";
        }
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un match - Organisateur</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-gray-50">
    <?php include __DIR__ . '/../includes/navbar.php'; ?>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold">Créer un nouveau match</h1>
            <a href="my_matches.php" class="text-blue-600 hover:underline">
                Mes matches
            </a>
        </div>

        <?php if ($error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <div class="bg-white rounded-lg shadow-lg p-8">
            <form method="POST" enctype="multipart/form-data" class="space-y-8">
                <!-- Informations des équipes -->
                <div>
                    <h2 class="text-xl font-bold mb-4">Informations des équipes</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Équipe domicile -->
                        <div class="border p-4 rounded-lg">
                            <h3 class="font-semibold mb-3">Équipe à domicile</h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Nom de l'équipe *</label>
                                    <input type="text" name="equipe_domicile_nom" required
                                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Logo (optionnel)</label>
                                    <input type="file" name="logo_domicile" accept="image/*"
                                        class="w-full border-gray-300 rounded-md shadow-sm">
                                    <p class="text-xs text-gray-500 mt-1">JPG, PNG, GIF - Max 2MB</p>
                                </div>
                            </div>
                        </div>

                        <!-- Équipe extérieur -->
                        <div class="border p-4 rounded-lg">
                            <h3 class="font-semibold mb-3">Équipe à l'extérieur</h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Nom de l'équipe *</label>
                                    <input type="text" name="equipe_exterieur_nom" required
                                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Logo (optionnel)</label>
                                    <input type="file" name="logo_exterieur" accept="image/*"
                                        class="w-full border-gray-300 rounded-md shadow-sm">
                                    <p class="text-xs text-gray-500 mt-1">JPG, PNG, GIF - Max 2MB</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Informations du match -->
                <div>
                    <h2 class="text-xl font-bold mb-4">Informations du match</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Date et heure *</label>
                            <input type="datetime-local" name="date" required
                                min="<?= date('Y-m-d\TH:i', strtotime('+1 day')) ?>"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Lieu *</label>
                            <input type="text" name="lieu" required
                                placeholder="Nom du stade"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nombre total de places * (Max 2000)</label>
                            <input type="number" name="places_totales" required min="1" max="2000"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>
                </div>

                <!-- Catégories -->
                <div>
                    <h2 class="text-xl font-bold mb-4">Catégories de places (Maximum 3)</h2>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nombre de catégories *</label>
                        <select name="nb_categories" id="nb_categories" required onchange="afficherCategories()"
                            class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Sélectionnez...</option>
                            <option value="1">1 catégorie</option>
                            <option value="2">2 catégories</option>
                            <option value="3">3 catégories</option>
                        </select>
                    </div>

                    <div id="categories-container" class="space-y-4"></div>
                </div>

                <!-- Boutons -->
                <div class="flex space-x-4">
                    <button type="submit"
                        class="flex-1 bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 font-semibold">
                        Créer le match
                    </button>
                    <a href="my_matches.php"
                        class="flex-1 bg-gray-300 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-400 text-center font-semibold">
                        Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

    <script>
        function afficherCategories() {
            const nbCategories = parseInt(document.getElementById('nb_categories').value);
            const container = document.getElementById('categories-container');
            container.innerHTML = '';

            const nomsCategories = ['VIP', 'Tribune', 'Pelouse'];

            for (let i = 1; i <= nbCategories; i++) {
                const div = document.createElement('div');
                div.className = 'border p-4 rounded-lg bg-gray-50';
                div.innerHTML = `
                    <h3 class="font-semibold mb-3">Catégorie ${i}</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nom *</label>
                            <input type="text" name="categorie_nom_${i}" required
                                   value="${nomsCategories[i-1] || ''}"
                                   placeholder="Ex: VIP, Standard..."
                                   class="w-full border-gray-300 rounded-md shadow-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Prix (DH) *</label>
                            <input type="number" name="categorie_prix_${i}" required min="0" step="0.01"
                                   placeholder="0.00"
                                   class="w-full border-gray-300 rounded-md shadow-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Places disponibles *</label>
                            <input type="number" name="categorie_places_${i}" required min="1"
                                   placeholder="100"
                                   class="w-full border-gray-300 rounded-md shadow-sm">
                        </div>
                    </div>
                `;
                container.appendChild(div);
            }
        }
    </script>
</body>

</html>