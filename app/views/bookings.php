<?php
/**
 * VIEWS/BOOKINGS.PHP - Page des réservations
 */
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Réservations - Reserv Online</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <?php include 'app/views/components/navbar.php'; ?>

    <div class="max-w-7xl mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">
            <i class="fas fa-bookmark text-blue-600 mr-2"></i>Mes Réservations
        </h1>

        <?php if (!empty($bookings)): ?>
        <div class="space-y-4">
            <?php foreach ($bookings as $booking): ?>
            <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <p class="text-sm text-gray-500">Référence: <strong><?php echo htmlspecialchars($booking['reference_number']); ?></strong></p>
                        <p class="text-sm text-gray-500">Date: <?php echo date('d/m/Y H:i', strtotime($booking['booking_date'])); ?></p>
                    </div>
                    
                    <div class="text-right">
                        <div class="text-2xl font-bold text-blue-600">
                            <?php echo number_format($booking['total_price'], 2, ',', ' '); ?> €
                        </div>
                    </div>
                </div>

                <div class="flex gap-4 items-center">
                    <div>
                        <p class="font-semibold text-gray-900 mb-1">Type: 
                            <span class="text-blue-600">
                                <?php
                                    $typeLabel = [
                                        'flight' => '✈️ Vol',
                                        'hotel' => '🏨 Hôtel',
                                        'activity' => '🎯 Activité',
                                        'mixed' => '🎒 Package'
                                    ];
                                    echo $typeLabel[$booking['booking_type']] ?? ucfirst($booking['booking_type']);
                                ?>
                            </span>
                        </p>
                    </div>

                    <div class="ml-auto flex gap-2">
                        <span class="inline-block px-3 py-1 rounded-full text-sm font-semibold <?php 
                            echo match($booking['status']) {
                                'confirmed' => 'bg-green-100 text-green-800',
                                'pending' => 'bg-yellow-100 text-yellow-800',
                                'cancelled' => 'bg-red-100 text-red-800',
                                default => 'bg-gray-100 text-gray-800'
                            };
                        ?>">
                            <?php echo ucfirst($booking['status']); ?>
                        </span>

                        <span class="inline-block px-3 py-1 rounded-full text-sm font-semibold <?php 
                            echo match($booking['payment_status']) {
                                'paid' => 'bg-green-100 text-green-800',
                                'pending' => 'bg-yellow-100 text-yellow-800',
                                'refunded' => 'bg-red-100 text-red-800',
                                default => 'bg-gray-100 text-gray-800'
                            };
                        ?>">
                            <?php echo ucfirst($booking['payment_status']); ?>
                        </span>
                    </div>
                </div>

                <div class="mt-4 flex gap-2">
                    <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition text-sm">
                        <i class="fas fa-download mr-2"></i>Télécharger reçu
                    </button>
                    <button class="bg-gray-200 text-gray-700 px-4 py-2 rounded hover:bg-gray-300 transition text-sm">
                        <i class="fas fa-eye mr-2"></i>Détails
                    </button>
                    <?php if ($booking['status'] !== 'cancelled'): ?>
                    <button class="bg-red-100 text-red-700 px-4 py-2 rounded hover:bg-red-200 transition text-sm">
                        <i class="fas fa-times mr-2"></i>Annuler
                    </button>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="bg-white rounded-lg shadow p-12 text-center">
            <i class="fas fa-inbox text-6xl text-gray-300 mb-4"></i>
            <h2 class="text-2xl font-bold text-gray-900 mb-4">Aucune réservation</h2>
            <p class="text-gray-600 mb-6">Vous n'avez pas encore fait de réservation</p>
            <a href="index.php" class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-search mr-2"></i>Découvrir nos offres
            </a>
        </div>
        <?php endif; ?>
    </div>

    <?php include 'components/footer.php'; ?>
</body>
</html>