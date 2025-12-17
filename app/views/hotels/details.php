<?php include __DIR__ . '/../components/navbar.php'; ?>

    <div class="max-w-4xl mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-4"><?php echo htmlspecialchars($hotel['name']); ?></h1>
        <p class="text-sm text-gray-500 mb-4"><?php echo htmlspecialchars($hotel['address'] ?? ''); ?> - <?php echo htmlspecialchars($hotel['city']); ?></p>

        <?php if ($flash): ?>
        <div class="mb-4 p-4 bg-<?php echo $flash['type'] === 'success' ? 'green' : 'red'; ?>-100 text-<?php echo $flash['type'] === 'success' ? 'green' : 'red'; ?>-700 rounded-lg">
            <?php echo htmlspecialchars($flash['message']); ?>
        </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold mb-4">Chambres disponibles</h2>
                <?php if (!empty($rooms)): ?>
                <div class="space-y-4">
                    <?php foreach ($rooms as $room): ?>
                    <div class="border p-4 rounded">
                        <p class="font-semibold"><?php echo htmlspecialchars($room['room_type']); ?> - <?php echo number_format($room['price_per_night'], 2, ',', ' '); ?> € / nuit</p>
                        <p class="text-sm text-gray-500">Capacité: <?php echo $room['capacity']; ?> - Disponibles: <?php echo $room['quantity_available']; ?></p>

                        <form method="POST" action="index.php?action=add_hotel_to_cart" class="mt-3 grid grid-cols-1 md:grid-cols-3 gap-2">
                            <input type="hidden" name="room_id" value="<?php echo $room['id']; ?>">
                            <div>
                                <label class="text-sm">Nuits</label>
                                <input type="number" name="nights" value="1" min="1" class="w-full px-3 py-2 border rounded">
                            </div>
                            <div>
                                <label class="text-sm">Quantité</label>
                                <input type="number" name="quantity" value="1" min="1" max="<?php echo $room['quantity_available']; ?>" class="w-full px-3 py-2 border rounded">
                            </div>
                            <div class="flex items-end">
                                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Ajouter au panier</button>
                            </div>
                        </form>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <p class="text-gray-600">Aucune chambre disponible pour cet hôtel.</p>
                <?php endif; ?>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold mb-4">À propos</h2>
                <p class="text-gray-700 mb-4"><?php echo htmlspecialchars($hotel['description'] ?? ''); ?></p>

                <h3 class="text-lg font-semibold mb-2">Avis</h3>
                <?php if (!empty($reviews)): ?>
                    <?php foreach ($reviews as $r): ?>
                    <div class="border-b py-2">
                        <p class="font-semibold"><?php echo htmlspecialchars($r['first_name'] . ' ' . $r['last_name']); ?> <span class="text-yellow-500"><?php echo str_repeat('★', $r['rating']); ?></span></p>
                        <p class="text-sm text-gray-600"><?php echo htmlspecialchars($r['comment']); ?></p>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-gray-600">Aucun avis pour le moment.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

<?php include __DIR__ . '/../components/footer.php'; ?>
</body>
</html>