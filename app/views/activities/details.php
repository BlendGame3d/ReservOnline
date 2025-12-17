<?php include __DIR__ . '/../components/navbar.php'; ?>

    <div class="max-w-4xl mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-4"><?php echo htmlspecialchars($activity['name']); ?></h1>
        <p class="text-sm text-gray-500 mb-4"><?php echo htmlspecialchars($activity['city'] ?? ''); ?> - <?php echo htmlspecialchars($activity['duration'] ?? ''); ?></p>

        <?php if ($flash): ?>
        <div class="mb-4 p-4 bg-<?php echo $flash['type'] === 'success' ? 'green' : 'red'; ?>-100 text-<?php echo $flash['type'] === 'success' ? 'green' : 'red'; ?>-700 rounded-lg">
            <?php echo htmlspecialchars($flash['message']); ?>
        </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white rounded-lg shadow p-6">
                <p class="text-gray-700 mb-4"><?php echo htmlspecialchars($activity['description'] ?? ''); ?></p>

                <form method="POST" action="index.php?action=add_activity_to_cart" class="grid grid-cols-1 md:grid-cols-3 gap-2">
                    <input type="hidden" name="activity_id" value="<?php echo $activity['id']; ?>">
                    <div>
                        <label class="text-sm">Participants</label>
                        <input type="number" name="participants" value="1" min="1" class="w-full px-3 py-2 border rounded">
                    </div>
                    <div class="md:col-span-2 flex items-end">
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Ajouter au panier</button>
                    </div>
                </form>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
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