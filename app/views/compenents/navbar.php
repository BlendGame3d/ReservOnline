<?php
$auth = new Auth();
$isLoggedIn = $auth->isLoggedIn();
$user = $auth->getCurrentUser();
?>

<nav class="navbar bg-gray-800 text-white shadow-md">
    <div class="container mx-auto px-4 py-4 flex justify-between items-center">
        <div class="flex items-center">
            <a href="?action=home" class="text-xl font-bold">
                <img src="assets/images/logo_Reserv_Online.svg" alt="Réserv Online" class="h-10 inline mr-2">
                Réserv Online
            </a>
        </div>

        <div class="hidden md:flex space-x-6">
            <a href="?action=home" class="hover:text-blue-400 transition">Accueil</a>
            
            <?php if ($isLoggedIn): ?>
                <a href="?action=cart" class="hover:text-blue-400 transition">Panier</a>
                <a href="?action=bookings" class="hover:text-blue-400 transition">Réservations</a>
                <a href="?action=profile" class="hover:text-blue-400 transition">Profil</a>
                <span class="text-sm">Bienvenue <?php echo htmlspecialchars($user['first_name']); ?></span>
                <a href="?action=logout" class="hover:text-red-400 transition">Déconnexion</a>
            <?php else: ?>
                <a href="?action=login" class="hover:text-blue-400 transition">Connexion</a>
                <a href="?action=register" class="hover:text-blue-400 transition">S'inscrire</a>
            <?php endif; ?>
        </div>

        <div class="md:hidden">
            <button class="text-white" onclick="toggleMenu()">☰</button>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden md:hidden bg-gray-700 px-4 py-2">
        <a href="?action=home" class="block py-2 hover:text-blue-400">Accueil</a>
        <?php if ($isLoggedIn): ?>
            <a href="?action=cart" class="block py-2 hover:text-blue-400">Panier</a>
            <a href="?action=bookings" class="block py-2 hover:text-blue-400">Réservations</a>
            <a href="?action=profile" class="block py-2 hover:text-blue-400">Profil</a>
            <a href="?action=logout" class="block py-2 hover:text-red-400">Déconnexion</a>
        <?php else: ?>
            <a href="?action=login" class="block py-2 hover:text-blue-400">Connexion</a>
            <a href="?action=register" class="block py-2 hover:text-blue-400">S'inscrire</a>
        <?php endif; ?>
    </div>
</nav>

<script>
function toggleMenu() {
    const menu = document.getElementById('mobile-menu');
    menu.classList.toggle('hidden');
}
</script>