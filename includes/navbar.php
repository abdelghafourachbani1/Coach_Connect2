<?php
// Récupérer l'utilisateur connecté si disponible
$currentUser = null;
if (isset($_SESSION['user_id'])) {
    $currentUser = User::findById($_SESSION['user_id']);
}
?>

<nav class="bg-white shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Logo et navigation principale -->
            <div class="flex items-center">
                <a href="<?= BASE_URL ?>/pages/home.php" class="flex items-center">
                    <span class="text-2xl font-bold text-blue-600">⚽ Billetterie Sportive</span>
                </a>

                <div class="hidden md:ml-10 md:flex md:space-x-8">
                    <a href="<?= BASE_URL ?>/pages/home.php" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium">
                        Accueil
                    </a>
                    <a href="<?= BASE_URL ?>/pages/matches.php" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium">
                        Tous les matchs
                    </a>
                </div>
            </div>

            <!-- Menu utilisateur -->
            <div class="flex items-center space-x-4">
                <?php if ($currentUser): ?>
                    <!-- Menu selon le rôle -->
                    <?php if ($currentUser->getRole() === 'admin'): ?>
                        <a href="<?= BASE_URL ?>/admin/dashboard.php" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium">
                            📊 Administration
                        </a>
                    <?php elseif ($currentUser->getRole() === 'organisateur'): ?>
                        <a href="<?= BASE_URL ?>/organizer/my_matches.php" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium">
                            📋 Mes matches
                        </a>
                        <a href="<?= BASE_URL ?>/organizer/create_match.php" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium">
                            ➕ Créer un match
                        </a>
                    <?php endif; ?>

                    <!-- Profil -->
                    <a href="<?= BASE_URL ?>/pages/profile.php" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium">
                        👤 <?= htmlspecialchars($currentUser->getPrenom()) ?>
                    </a>

                    <!-- Déconnexion -->
                    <a href="<?= BASE_URL ?>/auth/logout.php" class="bg-red-500 text-white px-4 py-2 rounded-md hover:bg-red-600 text-sm font-medium">
                        Déconnexion
                    </a>
                <?php else: ?>
                    <!-- Non connecté -->
                    <a href="<?= BASE_URL ?>/auth/login.php" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium">
                        Connexion
                    </a>
                    <a href="<?= BASE_URL ?>/auth/register.php" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 text-sm font-medium">
                        Inscription
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>