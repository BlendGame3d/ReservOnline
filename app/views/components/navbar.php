<?php
$auth = new Auth();
$isLoggedIn = $auth->isLoggedIn();
$user = $auth->getCurrentUser();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réserv Online</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', Arial, sans-serif; }
        .card { background: #fff; border-radius: .5rem; box-shadow: 0 6px 18px rgba(0,0,0,0.06); overflow: hidden; }
        .card__body { padding: 1rem; }
        .form-control { width: 100%; padding: .5rem .75rem; border: 1px solid #e5e7eb; border-radius: .375rem; }
        .form-label { display: block; margin-bottom: .375rem; font-weight: 600; }
        .btn { display: inline-block; padding: .6rem 1rem; border-radius: .375rem; }
        .btn--primary { background: #2563eb; color: #fff; }
        .btn--full-width { width: 100%; }
        .alert { padding: .75rem; border-radius: .375rem; }
        .alert-error { background: #fee2e2; color: #991b1b; }
        .alert-success { background: #dcfce7; color: #065f46; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">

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
            <a href="?action=search_flights" class="hover:text-blue-400 transition">Vols</a>
            <a href="?action=search_hotels" class="hover:text-blue-400 transition">Hôtels</a>
            <a href="?action=search_activities" class="hover:text-blue-400 transition">Activités</a>
            
            <?php if ($isLoggedIn): ?>
                <?php if (($user['role'] ?? 'user') === 'admin'): ?>
                    <a href="?action=admin_dashboard" class="text-purple-300 hover:text-purple-100 font-bold transition">Admin</a>
                <?php endif; ?>
                <a href="?action=cart" class="hover:text-blue-400 transition">Panier</a>
                <a href="?action=bookings" class="hover:text-blue-400 transition">Réservations</a>
                <a href="?action=profile" class="hover:text-blue-400 transition">Profil</a>
                <span class="text-sm">Bienvenue <?php echo htmlspecialchars($user['first_name'] ?? ''); ?></span>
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
        <a href="?action=search_flights" class="block py-2 hover:text-blue-400">Vols</a>
        <a href="?action=search_hotels" class="block py-2 hover:text-blue-400">Hôtels</a>
        <a href="?action=search_activities" class="block py-2 hover:text-blue-400">Activités</a>
        <?php if ($isLoggedIn): ?>
            <?php if (($user['role'] ?? 'user') === 'admin'): ?>
                <a href="?action=admin_dashboard" class="block py-2 text-purple-300 font-bold">Admin Dashboard</a>
            <?php endif; ?>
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

