<footer class="bg-gray-800 text-white py-12 mt-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <!-- À propos -->
            <div>
                <h3 class="text-xl font-bold mb-4">⚽ Billetterie Sportive</h3>
                <p class="text-gray-400 text-sm">
                    Votre plateforme de réservation de billets pour les événements sportifs au Maroc.
                </p>
            </div>

            <!-- Liens rapides -->
            <div>
                <h4 class="text-lg font-semibold mb-4">Liens rapides</h4>
                <ul class="space-y-2">
                    <li><a href="<?= BASE_URL ?>/pages/home.php" class="text-gray-400 hover:text-white">Accueil</a></li>
                    <li><a href="<?= BASE_URL ?>/pages/matches.php" class="text-gray-400 hover:text-white">Tous les matchs</a></li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li><a href="<?= BASE_URL ?>/pages/profile.php" class="text-gray-400 hover:text-white">Mon profil</a></li>
                    <?php endif; ?>
                </ul>
            </div>

            <!-- Compte -->
            <div>
                <h4 class="text-lg font-semibold mb-4">Mon compte</h4>
                <ul class="space-y-2">
                    <?php if (!isset($_SESSION['user_id'])): ?>
                        <li><a href="<?= BASE_URL ?>/auth/login.php" class="text-gray-400 hover:text-white">Connexion</a></li>
                        <li><a href="<?= BASE_URL ?>/auth/register.php" class="text-gray-400 hover:text-white">Inscription</a></li>
                    <?php else: ?>
                        <li><a href="<?= BASE_URL ?>/pages/profile.php" class="text-gray-400 hover:text-white">Mon profil</a></li>
                        <li><a href="<?= BASE_URL ?>/auth/logout.php" class="text-gray-400 hover:text-white">Déconnexion</a></li>
                    <?php endif; ?>
                </ul>
            </div>
            <!-- Contact -->
            <div>
                <h4 class="text-lg font-semibold mb-4">Contact</h4>
                <ul class="space-y-2 text-gray-400 text-sm">
                    <li>📧 contact@billetterie.ma</li>
                    <li>📱 +212 6XX XX XX XX</li>
                    <li>📍 Casablanca, Maroc</li>
                </ul>
            </div>
        </div>

        <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400 text-sm">
            <p>&copy; <?= date('Y') ?> Billetterie Sportive. Tous droits réservés.</p>
        </div>
    </div>
</footer>