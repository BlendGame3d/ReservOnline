<?php
include 'app/views/components/navbar.php';
?>

<div class="container mx-auto px-4 py-8">
    <div class="max-w-md mx-auto">
        <div class="card">
            <div class="card__body">
                <h1 class="text-3xl font-bold mb-6 text-center">Connexion</h1>

                <?php if ($flash = Helper::getFlash()): ?>
                    <div class="alert alert-<?php echo htmlspecialchars($flash['type']); ?> mb-4">
                        <?php echo htmlspecialchars($flash['message']); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="?action=login">
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="exemple@email.com" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Mot de passe</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>

                    <button type="submit" class="btn btn--primary btn--full-width mb-4">Se connecter</button>
                </form>

                <p class="text-center">
                    Pas encore inscrit? 
                    <a href="?action=register" class="text-blue-600 hover:underline">S'inscrire</a>
                </p>
            </div>
        </div>
    </div>
</div>

<?php include 'app/views/components/footer.php'; ?>