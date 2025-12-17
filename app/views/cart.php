<?php
/**
 * VIEWS/CART.PHP - Page du panier
 */
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Panier - Reserv Online</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <?php include 'app/views/components/navbar.php';?>

    <div class="max-w-7xl mx-auto px-4 py-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">
                <i class="fas fa-shopping-cart text-blue-600 mr-2"></i>Mon Panier
            </h1>
        </div>

        <?php if (!empty($cartItems)): ?>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Items -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <div class="p-6">
                        <h2 class="text-xl font-semibold mb-4">Articles du panier (<?php echo count($cartItems); ?>)</h2>
                        
                        <div class="space-y-4">
                            <?php foreach ($cartItems as $item): ?>
                            <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition">
                                <div class="flex-1">
                                    <p class="text-sm text-gray-500 uppercase">
                                        <?php 
                                            $typeLabel = [
                                                'flights' => '✈️ Vol',
                                                'hotels' => '🏨 Hôtel',
                                                'activities' => '🎯 Activité'
                                            ];
                                            echo $typeLabel[$item['item_type']] ?? ucfirst($item['item_type']);
                                        ?>
                                    </p>
                                    <p class="font-semibold text-gray-900">Article #<?php echo htmlspecialchars($item['item_id']); ?></p>
                                    <p class="text-sm text-gray-600">Quantité: <?php echo htmlspecialchars($item['quantity']); ?></p>
                                </div>
                                <div class="text-right mr-4">
                                    <p class="text-lg font-bold text-blue-600">
                                        <?php echo number_format($item['price'] * $item['quantity'], 2, ',', ' '); ?> €
                                    </p>
                                    <p class="text-sm text-gray-500"><?php echo number_format($item['price'], 2, ',', ' '); ?> € x <?php echo $item['quantity']; ?></p>
                                </div>
                                <a href="index.php?action=remove_from_cart&id=<?php echo htmlspecialchars($item['id']); ?>" 
                                   class="text-red-500 hover:text-red-700 transition" title="Supprimer">
                                    <i class="fas fa-trash-alt text-lg"></i>
                                </a>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow p-6 sticky top-24">
                    <h3 class="text-xl font-semibold mb-6">Résumé de la commande</h3>
                    
                    <div class="space-y-3 mb-6 pb-6 border-b">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Sous-total</span>
                            <span class="font-semibold"><?php echo number_format($total, 2, ',', ' '); ?> €</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Frais de service</span>
                            <span class="font-semibold"><?php echo number_format($total * 0.05, 2, ',', ' '); ?> €</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">TVA (20%)</span>
                            <span class="font-semibold"><?php echo number_format($total * 0.20, 2, ',', ' '); ?> €</span>
                        </div>
                    </div>

                    <div class="flex justify-between items-center mb-6">
                        <span class="text-lg font-bold">Total</span>
                        <span class="text-2xl font-bold text-blue-600">
                            <?php echo number_format($total * 1.25, 2, ',', ' '); ?> €
                        </span>
                    </div>

                    <form action="index.php?action=checkout" method="POST" class="space-y-3">
                        <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                            <i class="fas fa-lock mr-2"></i>Procéder au paiement
                        </button>
                        <a href="index.php" class="block w-full text-center bg-gray-100 text-gray-700 py-2 rounded-lg hover:bg-gray-200 transition">
                            Continuer les achats
                        </a>
                    </form>

                    <div class="mt-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                        <p class="text-sm text-green-800">
                            <i class="fas fa-check-circle mr-2"></i>
                            <strong>Paiement sécurisé</strong><br>
                            Vos données sont protégées
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <?php else: ?>
        <div class="bg-white rounded-lg shadow p-12 text-center">
            <i class="fas fa-shopping-cart text-6xl text-gray-300 mb-4"></i>
            <h2 class="text-2xl font-bold text-gray-900 mb-4">Votre panier est vide</h2>
            <p class="text-gray-600 mb-6">Découvrez nos incroyables offres de voyages</p>
            <a href="index.php" class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-search mr-2"></i>Commencer une recherche
            </a>
        </div>
        <?php endif; ?>
    </div>

    <?php include 'components/footer.php'; ?>
</body>
</html>