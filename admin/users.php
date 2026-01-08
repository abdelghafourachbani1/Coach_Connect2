<?php
    require_once __DIR__ . '/../classes/Admin.php';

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

// Gérer les actions
if (isset($_GET['action']) && isset($_GET['user_id'])) {
    $userId = (int)$_GET['user_id'];
    $action = $_GET['action'];

    if ($action === 'activer' || $action === 'desactiver') {
        if (Admin::gererUtilisateur($userId, $action)) {
            $_SESSION['success'] = "Utilisateur " . ($action === 'activer' ? 'activé' : 'désactivé') . " avec succès.";
        } else {
            $_SESSION['error'] = "Erreur lors de la modification de l'utilisateur.";
        }
    }

    header('Location: users.php');
    exit;
}

// Filtre par rôle
$roleFilter = $_GET['role'] ?? '';
$users = Admin::getTousUtilisateurs($roleFilter);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des utilisateurs - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-gray-50">
    <?php include __DIR__ . '/../includes/navbar.php'; ?>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold">Gestion des utilisateurs</h1>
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
            <h3 class="text-lg font-semibold mb-4">Filtrer par rôle</h3>
            <div class="flex space-x-4">
                <a href="users.php"
                    class="px-4 py-2 rounded <?= empty($roleFilter) ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' ?>">
                    Tous
                </a>
                <a href="users.php?role=acheteur"
                    class="px-4 py-2 rounded <?= $roleFilter === 'acheteur' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' ?>">
                    Acheteurs
                </a>
                <a href="users.php?role=organisateur"
                    class="px-4 py-2 rounded <?= $roleFilter === 'organisateur' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' ?>">
                    Organisateurs
                </a>
                <a href="users.php?role=admin"
                    class="px-4 py-2 rounded <?= $roleFilter === 'admin' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' ?>">
                    Administrateurs
                </a>
            </div>
        </div>

        <!-- Liste des utilisateurs -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="p-6">
                <h2 class="text-xl font-bold mb-4">Liste des utilisateurs (<?= count($users) ?>)</h2>
            </div>

            <?php if (empty($users)): ?>
                <p class="text-gray-600 text-center py-8">Aucun utilisateur trouvé.</p>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nom</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rôle</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Inscription</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">
                                            <?= htmlspecialchars($user['prenom'] . ' ' . $user['nom']) ?>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                        <?= htmlspecialchars($user['email']) ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            <?php
                                            switch ($user['role']) {
                                                case 'admin':
                                                    echo 'bg-red-100 text-red-800';
                                                    break;
                                                case 'organisateur':
                                                    echo 'bg-blue-100 text-blue-800';
                                                    break;
                                                case 'acheteur':
                                                    echo 'bg-green-100 text-green-800';
                                                    break;
                                            }
                                            ?>">
                                            <?= ucfirst(htmlspecialchars($user['role'])) ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            <?= $user['statut'] === 'actif' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' ?>">
                                            <?= ucfirst(htmlspecialchars($user['statut'])) ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                        <?= date('d/m/Y', strtotime($user['date_creation'])) ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <?php if ($user['role'] !== 'admin'): ?>
                                            <?php if ($user['statut'] === 'actif'): ?>
                                                <a href="users.php?action=desactiver&user_id=<?= $user['id'] ?>"
                                                    onclick="return confirm('Désactiver cet utilisateur ?')"
                                                    class="text-red-600 hover:text-red-900">
                                                    Désactiver
                                                </a>
                                            <?php else: ?>
                                                <a href="users.php?action=activer&user_id=<?= $user['id'] ?>"
                                                    onclick="return confirm('Activer cet utilisateur ?')"
                                                    class="text-green-600 hover:text-green-900">
                                                    Activer
                                                </a>
                                            <?php endif; ?>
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
    </div>

    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>

</html>