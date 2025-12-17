<?php
// Footer component - closes body/html
?>

<footer class="bg-gray-800 text-white mt-12 py-8">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
            <div>
                <h3 class="font-bold mb-4">À propos</h3>
                <ul class="space-y-2">
                    <li><a href="?action=home" class="hover:text-blue-400">Accueil</a></li>
                    <li><a href="#" class="hover:text-blue-400">Qui sommes-nous</a></li>
                    <li><a href="#" class="hover:text-blue-400">Contact</a></li>
                </ul>
            </div>

            <div>
                <h3 class="font-bold mb-4">Services</h3>
                <ul class="space-y-2">
                    <li><a href="?action=home" class="hover:text-blue-400">Vols</a></li>
                    <li><a href="?action=home" class="hover:text-blue-400">Hôtels</a></li>
                    <li><a href="?action=home" class="hover:text-blue-400">Activités</a></li>
                </ul>
            </div>

            <div>
                <h3 class="font-bold mb-4">Utilisateur</h3>
                <ul class="space-y-2">
                    <?php 
                    $auth = new Auth();
                    if ($auth->isLoggedIn()): 
                    ?>
                        <li><a href="?action=profile" class="hover:text-blue-400">Mon profil</a></li>
                        <li><a href="?action=bookings" class="hover:text-blue-400">Mes réservations</a></li>
                        <li><a href="?action=logout" class="hover:text-blue-400">Déconnexion</a></li>
                    <?php else: ?>
                        <li><a href="?action=login" class="hover:text-blue-400">Connexion</a></li>
                        <li><a href="?action=register" class="hover:text-blue-400">S'inscrire</a></li>
                    <?php endif; ?>
                </ul>
            </div>

            <div>
                <h3 class="font-bold mb-4">Légal</h3>
                <ul class="space-y-2">
                    <li><a href="#" class="hover:text-blue-400">Conditions d'utilisation</a></li>
                    <li><a href="#" class="hover:text-blue-400">Politique de confidentialité</a></li>
                    <li><a href="#" class="hover:text-blue-400">Cookies</a></li>
                </ul>
            </div>
        </div>

        <hr class="border-gray-700 mb-4">

        <div class="flex justify-between items-center">
            <p>&copy; 2025 Réserv Online. Tous droits réservés.</p>
            <div class="flex space-x-4">
                <a href="#" class="hover:text-blue-400">Facebook</a>
                <a href="#" class="hover:text-blue-400">Twitter</a>
                <a href="#" class="hover:text-blue-400">Instagram</a>
            </div>
        </div>
    </div>
</footer>
