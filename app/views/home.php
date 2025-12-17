<?php
include 'app/views/components/navbar.php';
?>

<div class="container mx-auto px-4 py-8">
    <h1 class="text-4xl font-bold mb-8">Bienvenue sur Réserv Online</h1>
    
    <?php if ($flash = Helper::getFlash()): ?>
        <div class="alert alert-<?php echo htmlspecialchars($flash['type']); ?> mb-4">
            <?php echo htmlspecialchars($flash['message']); ?>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
        <!-- Recherche Vols -->
        <div class="card">
            <div class="card__body">
                <h2 class="text-2xl font-bold mb-4">✈️ Vols</h2>
                <form method="POST" action="?action=search_flights">
                    <div class="form-group">
                        <label class="form-label">Départ</label>
                        <input type="text" name="departure" class="form-control" placeholder="Ex: Paris" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Arrivée</label>
                        <input type="text" name="arrival" class="form-control" placeholder="Ex: Londres" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Date</label>
                        <input type="date" name="departure_date" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn--primary btn--full-width">Rechercher</button>
                </form>
            </div>
        </div>

        <!-- Recherche Hôtels -->
        <div class="card">
            <div class="card__body">
                <h2 class="text-2xl font-bold mb-4">🏨 Hôtels</h2>
                <form method="POST" action="?action=search_hotels">
                    <div class="form-group">
                        <label class="form-label">Ville</label>
                        <input type="text" name="city" class="form-control" placeholder="Ex: Paris" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Arrivée</label>
                        <input type="date" name="check_in" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Départ</label>
                        <input type="date" name="check_out" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn--primary btn--full-width">Rechercher</button>
                </form>
            </div>
        </div>

        <!-- Recherche Activités -->
        <div class="card">
            <div class="card__body">
                <h2 class="text-2xl font-bold mb-4">🎭 Activités</h2>
                <form method="POST" action="?action=search_activities">
                    <div class="form-group">
                        <label class="form-label">Ville</label>
                        <input type="text" name="city" class="form-control" placeholder="Ex: Paris" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Date</label>
                        <input type="date" name="activity_date" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Catégorie</label>
                        <select name="category" class="form-control">
                            <option value="">Toutes</option>
                            <option value="Visite">Visite</option>
                            <option value="Excursion">Excursion</option>
                            <option value="Sport">Sport</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn--primary btn--full-width">Rechercher</button>
                </form>
            </div>
        </div>
    </div>

    <section class="py-12">
        <h2 class="text-3xl font-bold mb-8">Nos meilleures offres</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="card">
                <div class="flex items-center justify-center bg-gray-50 p-4">
                    <img src="assets/images/logo_Reserv_Online.svg" alt="Logo" class="w-full h-36 object-contain mx-auto">
                </div>
                <div class="card__body">
                    <h3 class="text-xl font-bold mb-2">Découvrez nos destinations</h3>
                    <p>Les meilleures villes du monde vous attendent</p>
                </div>
            </div>
            <div class="card">
                <div class="flex items-center justify-center bg-gray-50 p-4">
                    <img src="assets/images/logo_Reserv_Online.svg" alt="Logo" class="w-full h-36 object-contain mx-auto">
                </div>
                <div class="card__body">
                    <h3 class="text-xl font-bold mb-2">Réservez en ligne</h3>
                    <p>Réservez vos vols, hôtels et activités facilement</p>
                </div>
            </div>
            <div class="card">
                <div class="flex items-center justify-center bg-gray-50 p-4">
                    <img src="assets/images/logo_Reserv_Online.svg" alt="Logo" class="w-full h-36 object-contain mx-auto">
                </div>
                <div class="card__body">
                    <h3 class="text-xl font-bold mb-2">Meilleurs prix</h3>
                    <p>Profitez de nos tarifs avantageux et offres spéciales</p>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include 'app/views/components/footer.php'; ?>
</body>
</html>