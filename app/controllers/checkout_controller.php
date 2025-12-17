<?php

require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Helper.php';

class CheckoutController {
    private $db;
    private $auth;

    public function __construct() {
        $this->db = Database::getInstance();
        $this->auth = new Auth();
    }

    public function index() {
        $userId = $_SESSION['user_id'];

        // Vérifier que le panier n'est pas vide
        $cartItems = $this->db->fetchAll(
            "SELECT * FROM cart_items WHERE user_id = ?",
            [$userId]
        );

        if (empty($cartItems)) {
            Helper::setFlash('error', 'Votre panier est vide');
            Helper::redirect('index.php?action=cart');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->processPayment($cartItems);
            return;
        }

        $flash = Helper::getFlash();
        include 'app/views/checkout.php';
    }

    private function processPayment($cartItems) {
        $userId = $_SESSION['user_id'];
        $paymentMethod = $_POST['payment_method'] ?? 'card';
        $cardholder = $_POST['cardholder'] ?? '';
        $cardNumber = $_POST['card_number'] ?? '';

        // Calculer le total
        $total = 0;
        foreach ($cartItems as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        // Ajouter frais et taxes
        $fees = $total * 0.05;
        $tax = $total * 0.20;
        $grandTotal = $total + $fees + $tax;

        try {
            $this->db->beginTransaction();

            // Créer la réservation
            $reference = Helper::generateReference();
            $bookingType = count($cartItems) === 1 ? 
                rtrim($cartItems[0]['item_type'], 's') : 'mixed';

            $bookingId = $this->db->insert('bookings', [
                'user_id' => $userId,
                'reference_number' => $reference,
                'booking_type' => $bookingType,
                'total_price' => $grandTotal,
                'status' => 'confirmed',
                'payment_status' => 'paid',
                'payment_method' => $paymentMethod
            ]);

            // Ajouter les items de la réservation
            foreach ($cartItems as $item) {
                $this->db->insert('booking_items', [
                    'booking_id' => $bookingId,
                    'item_type' => rtrim($item['item_type'], 's'),
                    'item_id' => $item['item_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'additional_data' => $item['additional_data']
                ]);

                // Mettre à jour les disponibilités
                $this->updateAvailability($item);
            }

            // Vider le panier
            $this->db->delete('cart_items', 'user_id = ?', [$userId]);

            $this->db->commit();

            // Envoyer email de confirmation (simulation)
            $this->sendConfirmationEmail($bookingId, $reference);

            Helper::setFlash('success', 'Paiement réussi! Référence: ' . $reference);
            Helper::redirect('index.php?action=bookings');

        } catch (Exception $e) {
            $this->db->rollBack();
            Helper::setFlash('error', 'Erreur lors du paiement: ' . $e->getMessage());
            Helper::redirect('index.php?action=checkout');
        }
    }

    private function updateAvailability($item) {
        $table = $item['item_type'];
        $itemId = $item['item_id'];
        $quantity = $item['quantity'];

        switch ($table) {
            case 'flights':
                $this->db->query(
                    "UPDATE flights SET seats_available = seats_available - ? WHERE id = ?",
                    [$quantity, $itemId]
                );
                break;

            case 'hotels':
                $additionalData = json_decode($item['additional_data'], true);
                $roomId = $additionalData['room_id'] ?? null;
                if ($roomId) {
                    $this->db->query(
                        "UPDATE hotel_rooms SET quantity_available = quantity_available - ? WHERE id = ?",
                        [$quantity, $roomId]
                    );
                }
                break;

            case 'activities':
                // Les activités ont généralement un max_participants plutôt qu'une quantité
                break;
        }
    }

    private function sendConfirmationEmail($bookingId, $reference) {
        // Simulation d'envoi d'email
        // Dans un vrai projet, utilisez une bibliothèque comme PHPMailer
        $user = $this->auth->getCurrentUser();
        
        $message = "Bonjour {$user['first_name']},\n\n";
        $message .= "Votre réservation a été confirmée.\n";
        $message .= "Référence: {$reference}\n\n";
        $message .= "Merci d'avoir choisi Reserv Online!\n";

        // Log de l'email (simulation)
        error_log("Email envoyé à {$user['email']}: {$message}");
    }

    public function receipt($bookingId) {
        $userId = $_SESSION['user_id'];
        
        $booking = $this->db->fetch(
            "SELECT * FROM bookings WHERE id = ? AND user_id = ?",
            [$bookingId, $userId]
        );

        if (!$booking) {
            Helper::setFlash('error', 'Réservation non trouvée');
            Helper::redirect('index.php?action=bookings');
            return;
        }

        $items = $this->db->fetchAll(
            "SELECT * FROM booking_items WHERE booking_id = ?",
            [$bookingId]
        );

        // Générer un PDF ou afficher un reçu HTML
        include 'app/views/receipt.php';
    }
}