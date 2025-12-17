<?php include __DIR__ . '/../components/navbar.php'; ?>

    <div class="max-w-7xl mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">
            <i class="fas fa-plane-departure text-blue-600 mr-2"></i>Recherche de Vols
        </h1>

        <?php if ($flash): ?>
        <div class="mb-4 p-4 bg-<?php echo $flash['type'] === 'success' ? 'green' : 'red'; ?>-100 text-<?php echo $flash['type'] === 'success' ? 'green' : 'red'; ?>-700 rounded-lg">
            <?php echo htmlspecialchars($flash['message']); ?>
        </div>
        <?php endif; ?>

        <!-- Formulaire de recherche -->
        <div class="bg-white rounded-lg shadow p-6 mb-8">
            <form method="POST" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Départ</label>
                    <input type="text" name="departure" value="<?php echo htmlspecialchars($filters['departure'] ?? ''); ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg" placeholder="Ville de départ">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Arrivée</label>
                    <input type="text" name="arrival" value="<?php echo htmlspecialchars($filters['arrival'] ?? ''); ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg" placeholder="Ville d'arrivée">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Date de départ</label>
                    <input type="date" name="departure_date" value="<?php echo htmlspecialchars($filters['departure_date'] ?? ''); ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Passagers</label>
                    <input type="number" name="passengers" value="<?php echo htmlspecialchars($filters['passengers'] ?? 1); ?>" min="1" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Prix maximum</label>
                    <input type="number" name="max_price" value="<?php echo htmlspecialchars($filters['max_price'] ?? ''); ?>" step="0.01" class="w-full px-4 py-2 border border-gray-300 rounded-lg" placeholder="€">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Compagnie</label>
                    <select name="airline" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                        <option value="">Toutes</option>
                        <?php foreach ($airlines as $airline): ?>
                        <option value="<?php echo htmlspecialchars($airline['airline']); ?>" <?php echo ($filters['airline'] ?? '') === $airline['airline'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($airline['airline']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Escales</label>
                    <select name="stops" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                        <option value="">Toutes</option>
                        <option value="0" <?php echo ($filters['stops'] ?? '') === '0' ? 'selected' : ''; ?>>Direct</option>
                        <option value="1" <?php echo ($filters['stops'] ?? '') === '1' ? 'selected' : ''; ?>>1 escale</option>
                        <option value="2" <?php echo ($filters['stops'] ?? '') === '2' ? 'selected' : ''; ?>>2 escales</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Trier par</label>
                    <select name="sort_by" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                        <option value="price" <?php echo ($filters['sort_by'] ?? 'price') === 'price' ? 'selected' : ''; ?>>Prix</option>
                        <option value="departure_date" <?php echo ($filters['sort_by'] ?? '') === 'departure_date' ? 'selected' : ''; ?>>Date</option>
                        <option value="duration" <?php echo ($filters['sort_by'] ?? '') === 'duration' ? 'selected' : ''; ?>>Durée</option>
                        <option value="avg_rating" <?php echo ($filters['sort_by'] ?? '') === 'avg_rating' ? 'selected' : ''; ?>>Note</option>
                    </select>
                </div>

                <div class="md:col-span-2 lg:col-span-4 flex gap-4">
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                        <i class="fas fa-search mr-2"></i>Rechercher
                    </button>
                    <a href="index.php?action=search_flights" class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300 transition">
                        Réinitialiser
                    </a>
                </div>
            </form>
        </div>

        <!-- Résultats -->
        <?php if (!empty($flights)): ?>
        <div class="mb-4 text-gray-600">
            <?php echo count($flights); ?> vol(s) trouvé(s)
        </div>

        <div class="space-y-4">
            <?php foreach ($flights as $flight): ?>
            <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <p class="text-sm text-gray-500"><?php echo htmlspecialchars($flight['airline']); ?></p>
                        <p class="text-lg font-bold text-gray-900"><?php echo htmlspecialchars($flight['flight_number']); ?></p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Départ</p>
                        <p class="font-semibold"><?php echo htmlspecialchars($flight['departure_city']); ?></p>
                        <p class="text-sm"><?php echo date('d/m/Y H:i', strtotime($flight['departure_date'])); ?></p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Arrivée</p>
                        <p class="font-semibold"><?php echo htmlspecialchars($flight['arrival_city']); ?></p>
                        <p class="text-sm"><?php echo date('d/m/Y H:i', strtotime($flight['arrival_date'])); ?></p>
                    </div>

                    <div class="text-right">
                        <p class="text-2xl font-bold text-blue-600"><?php echo number_format($flight['price'], 2, ',', ' '); ?> €</p>
                        <p class="text-sm text-gray-500">Durée: <?php echo htmlspecialchars($flight['duration']); ?></p>
                        <p class="text-sm text-gray-500"><?php echo $flight['seats_available']; ?> places</p>
                        <?php if ($flight['avg_rating']): ?>
                        <p class="text-sm text-yellow-500">
                            <?php echo str_repeat('★', round($flight['avg_rating'])); ?>
                            <?php echo number_format($flight['avg_rating'], 1); ?> (<?php echo $flight['review_count']; ?>)
                        </p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="mt-4 flex gap-2 justify-end">
                    <form method="POST" action="index.php?action=add_flight_to_cart" class="inline">
                        <input type="hidden" name="flight_id" value="<?php echo $flight['id']; ?>">
                        <input type="hidden" name="passengers" value="<?php echo $filters['passengers'] ?? 1; ?>">
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                            <i class="fas fa-cart-plus mr-2"></i>Ajouter au panier
                        </button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
        <div class="bg-white rounded-lg shadow p-12 text-center">
            <i class="fas fa-search text-6xl text-gray-300 mb-4"></i>
            <h2 class="text-2xl font-bold text-gray-900 mb-4">Aucun vol trouvé</h2>
            <p class="text-gray-600">Essayez de modifier vos critères de recherche</p>
        </div>
        <?php endif; ?>
    </div>

    <?php include __DIR__ . '/../components/footer.php'; ?>
</body>
</html>