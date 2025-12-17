<?php
/**
 * VIEWS/REGISTER.PHP - Page d'inscription
 */
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Reserv Online</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    </style>
</head>
<body class="bg-gray-100">
    <?php include 'app/views/components/navbar.php';?>

    <div class="min-h-screen flex items-center justify-center py-12 px-4">
        <div class="w-full max-w-md">
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <!-- Header -->
                <div class="gradient-bg text-white p-8 text-center">
                    <i class="fas fa-user-plus text-4xl mb-4"></i>
                    <h1 class="text-3xl font-bold">Inscription</h1>
                </div>

                <!-- Form -->
                <div class="p-8">
                    <?php if ($flash): ?>
                    <div class="mb-4 p-3 bg-<?php echo $flash['type'] === 'success' ? 'green' : 'red'; ?>-100 text-<?php echo $flash['type'] === 'success' ? 'green' : 'red'; ?>-700 rounded text-sm">
                        <?php echo htmlspecialchars($flash['message']); ?>
                    </div>
                    <?php endif; ?>

                    <form method="POST" action="?action=register" class="space-y-3">
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label for="first_name" class="block text-xs font-semibold text-gray-700 mb-1">Prénom</label>
                                <input type="text" id="first_name" name="first_name" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600" required>
                            </div>
                            <div>
                                <label for="last_name" class="block text-xs font-semibold text-gray-700 mb-1">Nom</label>
                                <input type="text" id="last_name" name="last_name" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600" required>
                            </div>
                        </div>

                        <div>
                            <label for="username" class="block text-xs font-semibold text-gray-700 mb-1">Nom d'utilisateur</label>
                            <input type="text" id="username" name="username" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600" required>
                        </div>

                        <div>
                            <label for="email" class="block text-xs font-semibold text-gray-700 mb-1">Email</label>
                            <input type="email" id="email" name="email" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600" required>
                        </div>

                        <div>
                            <label for="password" class="block text-xs font-semibold text-gray-700 mb-1">Mot de passe</label>
                            <input type="password" id="password" name="password" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600" required minlength="6">
                        </div>

                        <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg font-semibold hover:bg-blue-700 transition text-sm">
                            <i class="fas fa-user-plus mr-2"></i>S'inscrire
                        </button>
                    </form>

                    <div class="mt-4 text-center">
                        <p class="text-gray-600 text-sm">Déjà inscrit?</p>
                        <a href="?action=login">Connexion</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'components/footer.php'; ?>
</body>
</html>