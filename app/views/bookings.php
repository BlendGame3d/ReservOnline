<?php
/**
 * VIEWS/BOOKINGS.PHP - Page des réservations
 */
?>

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
                            $statusClass = [
                                'confirmed' => 'bg-green-100 text-green-800',
                                'pending' => 'bg-yellow-100 text-yellow-800',
                                'cancelled' => 'bg-red-100 text-red-800'
                            ];
                            echo $statusClass[$booking['status']] ?? 'bg-gray-100 text-gray-800';
                        ?>">
                            <?php echo ucfirst($booking['status']); ?>
                        </span>

                        <span class="inline-block px-3 py-1 rounded-full text-sm font-semibold <?php 
                            $payClass = [
                                'paid' => 'bg-green-100 text-green-800',
                                'pending' => 'bg-yellow-100 text-yellow-800',
                                'refunded' => 'bg-red-100 text-red-800'
                            ];
                            echo $payClass[$booking['payment_status']] ?? 'bg-gray-100 text-gray-800';
                        ?>">
                            <?php echo ucfirst($booking['payment_status']); ?>
                        </span>
                    </div>
                </div>

                <!-- Details Section (Hidden by default) -->
                <div id="details-<?php echo $booking['id']; ?>" class="hidden mt-6 border-t pt-4">
                    <h4 class="font-semibold text-gray-700 mb-2">Détails de la réservation</h4>
                    <?php if (!empty($booking['items'])): ?>
                    <ul class="space-y-3">
                        <?php foreach ($booking['items'] as $item): ?>
                        <li class="bg-gray-50 p-3 rounded flex justify-between items-center">
                            <div>
                                <span class="font-medium text-gray-800">
                                    <?php 
                                        $icon = $item['item_type'] === 'flight' ? '✈️' : ($item['item_type'] === 'hotel' ? '🏨' : '🎯');
                                        echo $icon . ' ' . $item['item_description'];
                                    ?>
                                </span>
                                <?php if($item['item_type'] === 'flight' && isset($item['details'])): ?>
                                    <div class="text-xs text-gray-500 mt-1">
                                        Vol n°<?php echo $item['details']['flight_number'] ?? 'N/A'; ?> • 
                                        <?php echo $item['details']['departure_city']; ?> → <?php echo $item['details']['arrival_city']; ?> •
                                        <?php echo date('d/m/Y H:i', strtotime($item['details']['departure_date'])); ?>
                                    </div>
                                <?php elseif($item['item_type'] === 'hotel' && isset($item['details'])): ?>
                                    <div class="text-xs text-gray-500 mt-1">
                                        <?php echo $item['details']['name']; ?> (<?php echo $item['details']['stars_rating']; ?> étoiles) • <?php echo $item['details']['city']; ?>
                                        <br>
                                        Check-in: <?php echo $item['details']['check_in_time']; ?> • Check-out: <?php echo $item['details']['check_out_time']; ?> • Durée: <?php echo $item['extra_info']['nights'] ?? 1; ?> nuit(s)
                                    </div>
                                <?php elseif(in_array($item['item_type'], ['activity', 'activities', 'activitie']) && isset($item['details'])): ?>
                                    <div class="text-xs text-gray-500 mt-1">
                                        <?php echo $item['details']['name']; ?> • <?php echo $item['details']['city']; ?>
                                        <br>
                                        Date: <?php echo date('d/m/Y', strtotime($booking['booking_date'])); ?> • Début: <?php echo $item['details']['start_time']; ?> • Durée: <?php echo $item['details']['duration']; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="text-gray-600 font-semibold">
                                <?php echo number_format($item['price'], 2, ',', ' '); ?> € 
                                <span class="text-sm font-normal text-gray-500">x<?php echo $item['quantity']; ?></span>
                            </div>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    <?php else: ?>
                        <p class="text-gray-500 text-sm">Aucun détail disponible.</p>
                    <?php endif; ?>
                </div>

                <div class="mt-4 flex gap-2">
                    <button onclick="window.location.href='index.php?action=download_receipt&id=<?php echo $booking['id']; ?>'" 
                        class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition text-sm">
                        <i class="fas fa-download mr-2"></i>Télécharger reçu
                    </button>
                    
                    <button onclick="toggleDetails(<?php echo $booking['id']; ?>)" 
                        class="bg-gray-200 text-gray-700 px-4 py-2 rounded hover:bg-gray-300 transition text-sm">
                        <i class="fas fa-eye mr-2"></i>Détails
                    </button>

                    <?php if ($booking['status'] !== 'cancelled'): ?>
                    <button onclick="confirmCancel(<?php echo $booking['id']; ?>)"
                        class="bg-red-100 text-red-700 px-4 py-2 rounded hover:bg-red-200 transition text-sm">
                        <i class="fas fa-times mr-2"></i>Annuler
                    </button>
                    <?php endif; ?>
                </div>
            </div>

            <script>
            function toggleDetails(id) {
                const el = document.getElementById('details-' + id);
                if (el.classList.contains('hidden')) {
                    el.classList.remove('hidden');
                } else {
                    el.classList.add('hidden');
                }
            }

            function confirmCancel(id) {
                // Show popup as requested
                alert('Votre réservation va être annulée. Vous serez remboursé bientôt.');
                // Redirect to cancel action
                window.location.href = 'index.php?action=cancel_booking&id=' + id;
            }
            </script>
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

    <?php include 'app/views/components/footer.php'; ?>
</body>
</html>