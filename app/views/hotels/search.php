<?php include __DIR__ . '/../components/navbar.php'; ?>

    <div class="max-w-7xl mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">
            <i class="fas fa-hotel text-blue-600 mr-2"></i>Recherche d'Hôtels
        </h1>

        <?php if ($flash): ?>
        <div class="mb-4 p-4 bg-<?php echo $flash['type'] === 'success' ? 'green' : 'red'; ?>-100 text-<?php echo $flash['type'] === 'success' ? 'green' : 'red'; ?>-700 rounded-lg">
            <?php echo htmlspecialchars($flash['message']); ?>
        </div>
        <?php endif; ?>

        <div class="bg-white rounded-lg shadow p-6 mb-8">
            <form method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Ville</label>
                    <input type="text" name="city" value="<?php echo htmlspecialchars($filters['city'] ?? ''); ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg" placeholder="Ville">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nom</label>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($filters['name'] ?? ''); ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg" placeholder="Nom d'hôtel">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Prix max (€/nuit)</label>
                    <input type="number" name="max_price" value="<?php echo htmlspecialchars($filters['max_price'] ?? ''); ?>" step="0.01" class="w-full px-4 py-2 border border-gray-300 rounded-lg" placeholder="€">
                </div>

                <div class="md:col-span-3 flex gap-4 mt-2">
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition"><i class="fas fa-search mr-2"></i>Rechercher</button>
                    <a href="index.php?action=search_hotels" class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300 transition">Réinitialiser</a>
                </div>
            </form>
        </div>

        <?php if (!empty($hotels)): ?>
        <div class="mb-4 text-gray-600"><?php echo count($hotels); ?> hôtel(s) trouvé(s)</div>

        <div class="space-y-4">
            <?php foreach ($hotels as $hotel): ?>
            <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <p class="text-lg font-bold text-gray-900"><?php echo htmlspecialchars($hotel['name']); ?></p>
                        <p class="text-sm text-gray-500"><?php echo htmlspecialchars($hotel['city']); ?>, <?php echo htmlspecialchars($hotel['country']); ?></p>
                    </div>

                    <div>
                        <?php if ($hotel['min_price']): ?>
                        <p class="text-2xl font-bold text-blue-600"><?php echo number_format($hotel['min_price'], 2, ',', ' '); ?> €</p>
                        <p class="text-sm text-gray-500">Prix à partir de</p>
                        <?php else: ?>
                        <p class="text-sm text-gray-500">Aucune chambre</p>
                        <?php endif; ?>
                    </div>

                    <div class="text-right">
                        <?php if ($hotel['avg_rating']): ?>
                        <p class="text-sm text-yellow-500"><?php echo str_repeat('★', round($hotel['avg_rating'])); ?> <?php echo number_format($hotel['avg_rating'], 1); ?> (<?php echo $hotel['review_count']; ?>)</p>
                        <?php endif; ?>
                        <a href="index.php?action=hotel_details&id=<?php echo $hotel['id']; ?>" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">Voir</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
        <div class="bg-white rounded-lg shadow p-12 text-center">
            <i class="fas fa-search text-6xl text-gray-300 mb-4"></i>
            <h2 class="text-2xl font-bold text-gray-900 mb-4">Aucun hôtel trouvé</h2>
            <p class="text-gray-600">Essayez de modifier vos critères de recherche</p>
        </div>
        <?php endif; ?>
    </div>

<?php include __DIR__ . '/../components/footer.php'; ?>
</body>
</html>