<?php
/**
 * VIEWS/CHECKOUT.PHP - Page de paiement
 */
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paiement - Reserv Online</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <?php include 'app/views/components/navbar.php';?>

    <div class="max-w-4xl mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">
            <i class="fas fa-credit-card text-blue-600 mr-2"></i>Paiement sécurisé
        </h1>

        <form method="POST" class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Payment Form -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold mb-6">Informations de paiement</h2>

                <div class="space-y-4">
                    <div>
                        <label for="payment_method" class="block text-sm font-semibold text-gray-700 mb-2">Méthode de paiement</label>
                        <select id="payment_method" name="payment_method" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600" required>
                            <option value="card">Carte bancaire</option>
                            <option value="paypal">PayPal</option>
                            <option value="apple_pay">Apple Pay</option>
                            <option value="google_pay">Google Pay</option>
                        </select>
                    </div>

                    <div>
                        <label for="cardholder" class="block text-sm font-semibold text-gray-700 mb-2">Titulaire de la carte</label>
                        <input type="text" id="cardholder" name="cardholder" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600" placeholder="Nom complet" required>
                    </div>

                    <div>
                        <label for="card_number" class="block text-sm font-semibold text-gray-700 mb-2">Numéro de carte</label>
                        <input type="text" id="card_number" name="card_number" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600" placeholder="1234 5678 9012 3456" maxlength="19" pattern="[0-9 ]*" required>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="expiry" class="block text-sm font-semibold text-gray-700 mb-2">Expiration</label>
                            <input type="text" id="expiry" name="expiry" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600" placeholder="MM/YY" maxlength="5" pattern="[0-9/]*" required>
                        </div>
                        <div>
                            <label for="cvv" class="block text-sm font-semibold text-gray-700 mb-2">CVV</label>
                            <input type="text" id="cvv" name="cvv" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600" placeholder="123" maxlength="4" pattern="[0-9]*" required>
                        </div>
                    </div>

                    <div class="p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                        <p class="text-sm text-yellow-800">
                            <i class="fas fa-info-circle mr-2"></i>
                            À titre de démonstration, utilisez n'importe quel numéro de carte valide. 
                        </p>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow p-6 sticky top-24">
                    <h2 class="text-xl font-semibold mb-6">Résumé de la commande</h2>

                    <div class="space-y-3 mb-6 pb-6 border-b">
                        <?php
                        $db = Database::getInstance();
                        $cartItems = $db->fetchAll(
                            "SELECT * FROM cart_items WHERE user_id = ?",
                            [$_SESSION['user_id']]
                        );
                        $total = 0;
                        foreach ($cartItems as $item) {
                            $subtotal = $item['price'] * $item['quantity'];
                            $total += $subtotal;
                        }

                        $tax = $total * 0.20;
                        $fees = $total * 0.05;
                        $grand_total = $total + $tax + $fees;
                        ?>

                        <div class="flex justify-between">
                            <span class="text-gray-600">Sous-total</span>
                            <span><?php echo number_format($total, 2, ',', ' '); ?> €</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Frais de service</span>
                            <span><?php echo number_format($fees, 2, ',', ' '); ?> €</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">TVA (20%)</span>
                            <span><?php echo number_format($tax, 2, ',', ' '); ?> €</span>
                        </div>
                    </div>

                    <div class="flex justify-between items-center mb-6">
                        <span class="text-lg font-bold">Total à payer</span>
                        <span class="text-2xl font-bold text-blue-600">
                            <?php echo number_format($grand_total, 2, ',', ' '); ?> €
                        </span>
                    </div>

                    <div class="space-y-3">
                        <input type="hidden" name="booking_type" value="mixed">
                        <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                            <i class="fas fa-lock mr-2"></i>Payer <?php echo number_format($grand_total, 2, ',', ' '); ?> €
                        </button>
                        <a href="index.php?action=cart" class="block w-full text-center bg-gray-100 text-gray-700 py-2 rounded-lg hover:bg-gray-200 transition">
                            Retour au panier
                        </a>
                    </div>

                    <div class="mt-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                        <p class="text-sm text-green-800">
                            <i class="fas fa-shield-alt mr-2"></i>
                            <strong>Paiement sécurisé SSL/TLS</strong><br>
                            Vos informations de paiement sont cryptées
                        </p>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <?php include 'components/footer.php'; ?>

    <script>
        // Format card number
        document.getElementById('card_number').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\s/g, '');
            let formatted = value.match(/.{1,4}/g)?.join(' ') || value;
            e.target.value = formatted;
        });

        // Format expiry
        document.getElementById('expiry').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length >= 2) {
                value = value.substring(0, 2) + '/' + value.substring(2, 4);
            }
            e.target.value = value;
        });

        // Allow only numbers for CVV
        document.getElementById('cvv').addEventListener('input', function(e) {
            e.target.value = e.target.value.replace(/\D/g, '');
        });
    </script>
</body>
</html>