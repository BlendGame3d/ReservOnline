<?php

require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Helper.php';

class BookingController {
    private $db;
    private $auth;

    public function __construct() {
        $this->db = Database::getInstance();
        $this->auth = new Auth();
    }

    public function index() {
        $userId = $_SESSION['user_id'];

        // Récupérer toutes les réservations de l'utilisateur (sauf annulées)
        $bookings = $this->db->fetchAll(
            "SELECT * FROM bookings 
             WHERE user_id = ? AND status != 'cancelled'
             ORDER BY booking_date DESC",
            [$userId]
        );

        // Récupérer les détails pour chaque réservation
        foreach ($bookings as &$booking) {
            $items = $this->db->fetchAll(
                "SELECT bi.* FROM booking_items bi WHERE bi.booking_id = ?",
                [$booking['id']]
            );

            foreach ($items as &$it) {
                $it['extra_info'] = json_decode($it['additional_data'] ?? '{}', true);
                $it['item_description'] = 'Item indisponible'; // Default value
                $it['details'] = []; // Default empty details
                
                switch ($it['item_type']) {
                    case 'flight':
                        $f = $this->db->fetch("SELECT * FROM flights WHERE id = ?", [$it['item_id']]);
                        if ($f) {
                            $it['item_description'] = ($f['flight_number'] ?? '') . ' - ' . ($f['departure_city'] ?? '') . ' → ' . ($f['arrival_city'] ?? '');
                            $it['details'] = $f;
                        }
                        break;
                    case 'hotel':
                        $h = $this->db->fetch("SELECT * FROM hotels WHERE id = ?", [$it['item_id']]);
                        if ($h) {
                            $it['item_description'] = ($h['name'] ?? '') . ' - ' . ($h['city'] ?? '');
                            $it['details'] = $h;
                        }
                        break;
                    case 'activity':
                    case 'activities':
                    case 'activitie': // Fallback for rtrim bug
                        $a = $this->db->fetch("SELECT * FROM activities WHERE id = ?", [$it['item_id']]);
                        if ($a) {
                            $it['item_description'] = ($a['name'] ?? '') . ' - ' . ($a['city'] ?? '');
                            $it['details'] = $a;
                        }
                        break;
                }
            }
            $booking['items'] = $items;
        }
        unset($booking); // Break reference

        $flash = Helper::getFlash();
        include 'app/views/bookings.php';
    }

    public function details($id) {
        $userId = $_SESSION['user_id'];

        $booking = $this->db->fetch(
            "SELECT b.*, u.first_name, u.last_name, u.email, u.phone
             FROM bookings b
             JOIN users u ON b.user_id = u.id
             WHERE b.id = ? AND b.user_id = ?",
            [$id, $userId]
        );

        if (!$booking) {
            Helper::setFlash('error', 'Réservation non trouvée');
            Helper::redirect('index.php?action=bookings');
            return;
        }

        // Récupérer les items de la réservation
        $items = $this->db->fetchAll(
            "SELECT bi.* FROM booking_items bi WHERE bi.booking_id = ?",
            [$id]
        );

        // Build human-friendly description per item (works for both SQLite and MySQL)
        foreach ($items as &$it) {
            $it['item_description'] = '';
            switch ($it['item_type']) {
                case 'flight':
                    $f = $this->db->fetch("SELECT flight_number, departure_city, arrival_city FROM flights WHERE id = ?", [$it['item_id']]);
                    if ($f) $it['item_description'] = ($f['flight_number'] ?? '') . ' - ' . ($f['departure_city'] ?? '') . ' → ' . ($f['arrival_city'] ?? '');
                    break;
                case 'hotel':
                    $h = $this->db->fetch("SELECT name, city FROM hotels WHERE id = ?", [$it['item_id']]);
                    if ($h) $it['item_description'] = ($h['name'] ?? '') . ' - ' . ($h['city'] ?? '');
                    break;
                case 'activity':
                    $a = $this->db->fetch("SELECT name, city FROM activities WHERE id = ?", [$it['item_id']]);
                    if ($a) $it['item_description'] = ($a['name'] ?? '') . ' - ' . ($a['city'] ?? '');
                    break;
            }
        }
        unset($it);

        $flash = Helper::getFlash();
        include 'app/views/booking_details.php';
    }

    public function cancel($id) {
        $userId = $_SESSION['user_id'];

        $booking = $this->db->fetch(
            "SELECT * FROM bookings WHERE id = ? AND user_id = ?",
            [$id, $userId]
        );

        if (!$booking) {
            Helper::setFlash('error', 'Réservation non trouvée');
            Helper::redirect('index.php?action=bookings');
            return;
        }

        if ($booking['status'] === 'cancelled') {
            Helper::setFlash('error', 'Cette réservation est déjà annulée');
            Helper::redirect('index.php?action=bookings');
            return;
        }

        try {
            $this->db->beginTransaction();

            // Mettre à jour le statut
            $this->db->update(
                'bookings',
                [
                    'status' => 'cancelled',
                    'payment_status' => 'refunded'
                ],
                'id = ?',
                [$id]
            );

            // Restaurer les disponibilités
            $items = $this->db->fetchAll(
                "SELECT * FROM booking_items WHERE booking_id = ?",
                [$id]
            );

            foreach ($items as $item) {
                $this->restoreAvailability($item);
            }

            $this->db->commit();

            Helper::setFlash('success', 'Réservation annulée avec succès. Vous serez remboursé bientôt.');
            Helper::redirect('index.php?action=bookings');

        } catch (Exception $e) {
            $this->db->rollBack();
            Helper::setFlash('error', 'Erreur lors de l\'annulation: ' . $e->getMessage());
            Helper::redirect('index.php?action=bookings');
        }
    }

    private function restoreAvailability($item) {
        $itemType = $item['item_type'];
        $itemId = $item['item_id'];
        $quantity = $item['quantity'];

        switch ($itemType) {
            case 'flight':
                $this->db->query(
                    "UPDATE flights SET seats_available = seats_available + ? WHERE id = ?",
                    [$quantity, $itemId]
                );
                break;

            case 'hotel':
                $additionalData = json_decode($item['additional_data'], true);
                $roomId = $additionalData['room_id'] ?? null;
                if ($roomId) {
                    $this->db->query(
                        "UPDATE hotel_rooms SET quantity_available = quantity_available + ? WHERE id = ?",
                        [$quantity, $roomId]
                    );
                }
                break;
        }
    }

    public function downloadReceipt($id) {
        $userId = $_SESSION['user_id'];

        $booking = $this->db->fetch(
            "SELECT b.*, u.first_name, u.last_name, u.email
             FROM bookings b
             JOIN users u ON b.user_id = u.id
             WHERE b.id = ? AND b.user_id = ?",
            [$id, $userId]
        );

        if (!$booking) {
            Helper::setFlash('error', 'Réservation non trouvée');
            Helper::redirect('index.php?action=bookings');
            return;
        }

        $items = $this->db->fetchAll(
            "SELECT bi.* FROM booking_items bi WHERE bi.booking_id = ?",
            [$id]
        );

        foreach ($items as &$it) {
            $it['item_description'] = '';
            switch ($it['item_type']) {
                case 'flight':
                    $f = $this->db->fetch("SELECT flight_number, departure_city, arrival_city FROM flights WHERE id = ?", [$it['item_id']]);
                    if ($f) $it['item_description'] = ($f['flight_number'] ?? '') . ' - ' . ($f['departure_city'] ?? '') . ' → ' . ($f['arrival_city'] ?? '');
                    break;
                case 'hotel':
                    $h = $this->db->fetch("SELECT name, city FROM hotels WHERE id = ?", [$it['item_id']]);
                    if ($h) $it['item_description'] = ($h['name'] ?? '') . ' - ' . ($h['city'] ?? '');
                    break;
                case 'activity':
                    $a = $this->db->fetch("SELECT name, city FROM activities WHERE id = ?", [$it['item_id']]);
                    if ($a) $it['item_description'] = ($a['name'] ?? '') . ' - ' . ($a['city'] ?? '');
                    break;
            }
        }
        unset($it);

        // Générer le reçu en HTML
        ob_start();
        include 'app/views/receipt_template.php';
        $html = ob_get_clean();

        // Envoyer le HTML comme téléchargement
        header('Content-Type: text/html; charset=utf-8');
        header('Content-Disposition: attachment; filename="recu_' . $booking['reference_number'] . '.html"');
        echo $html;
        exit;
    }

    public function addReview() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Helper::redirect('index.php?action=bookings');
            return;
        }

        $userId = $_SESSION['user_id'];
        $itemType = $_POST['item_type'] ?? '';
        $itemId = intval($_POST['item_id'] ?? 0);
        $rating = intval($_POST['rating'] ?? 0);
        $comment = $_POST['comment'] ?? '';

        // Vérifier que l'utilisateur a bien réservé cet item
        $hasBooked = $this->db->fetch(
            "SELECT bi.id FROM booking_items bi
             JOIN bookings b ON bi.booking_id = b.id
             WHERE b.user_id = ? AND bi.item_type = ? AND bi.item_id = ?",
            [$userId, $itemType, $itemId]
        );

        if (!$hasBooked) {
            Helper::setFlash('error', 'Vous devez avoir réservé cet item pour laisser un avis');
            Helper::redirect('index.php?action=bookings');
            return;
        }

        // Vérifier si l'utilisateur n'a pas déjà laissé un avis
        $existing = $this->db->fetch(
            "SELECT id FROM reviews WHERE user_id = ? AND item_type = ? AND item_id = ?",
            [$userId, $itemType, $itemId]
        );

        if ($existing) {
            // Mettre à jour l'avis existant
            $this->db->update(
                'reviews',
                ['rating' => $rating, 'comment' => $comment],
                'id = ?',
                [$existing['id']]
            );
            Helper::setFlash('success', 'Votre avis a été mis à jour');
        } else {
            // Créer un nouvel avis
            $this->db->insert('reviews', [
                'user_id' => $userId,
                'item_type' => $itemType,
                'item_id' => $itemId,
                'rating' => $rating,
                'comment' => $comment
            ]);
            Helper::setFlash('success', 'Merci pour votre avis!');
        }

        Helper::redirect('index.php?action=bookings');
    }
}