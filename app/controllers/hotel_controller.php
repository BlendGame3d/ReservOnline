<?php

require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Helper.php';

class HotelController {
    private $db;
    private $auth;

    public function __construct() {
        $this->db = Database::getInstance();
        $this->auth = new Auth();
    }

    public function search() {
        $hotels = [];
        $filters = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $city = $_POST['city'] ?? '';
            $name = $_POST['name'] ?? '';
            $maxPrice = floatval($_POST['max_price'] ?? 0);

            $sql = "SELECT h.*, (SELECT AVG(rating) FROM reviews WHERE item_type = 'hotel' AND item_id = h.id) as avg_rating, (SELECT COUNT(*) FROM reviews WHERE item_type = 'hotel' AND item_id = h.id) as review_count, (SELECT MIN(price_per_night) FROM hotel_rooms hr WHERE hr.hotel_id = h.id) as min_price FROM hotels h WHERE 1=1";
            $params = [];

            if ($city) {
                $sql .= " AND LOWER(h.city) LIKE LOWER(?)";
                $params[] = "%{$city}%";
                $filters['city'] = $city;
            }

            if ($name) {
                $sql .= " AND LOWER(h.name) LIKE LOWER(?)";
                $params[] = "%{$name}%";
                $filters['name'] = $name;
            }

            if ($maxPrice > 0) {
                $sql .= " AND (SELECT MIN(price_per_night) FROM hotel_rooms hr WHERE hr.hotel_id = h.id) <= ?";
                $params[] = $maxPrice;
                $filters['max_price'] = $maxPrice;
            }

            $hotels = $this->db->fetchAll($sql, $params);
        }

        $flash = Helper::getFlash();
        include 'app/views/hotels/search.php';
    }

    public function details($id) {
        $hotel = $this->db->fetch("SELECT * FROM hotels WHERE id = ?", [$id]);

        if (!$hotel) {
            Helper::setFlash('error', 'Hôtel non trouvé');
            Helper::redirect('index.php');
            return;
        }

        $rooms = $this->db->fetchAll("SELECT * FROM hotel_rooms WHERE hotel_id = ?", [$id]);

        $reviews = $this->db->fetchAll(
            "SELECT r.*, u.first_name, u.last_name, u.username FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.item_type = 'hotel' AND r.item_id = ? ORDER BY r.created_at DESC",
            [$id]
        );

        $flash = Helper::getFlash();
        include 'app/views/hotels/details.php';
    }

    public function addToCart() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Helper::redirect('index.php');
            return;
        }

        if (!$this->auth->isLoggedIn()) {
            Helper::setFlash('error', 'Veuillez vous connecter pour réserver');
            Helper::redirect('index.php?action=login');
            return;
        }

        $roomId = intval($_POST['room_id'] ?? 0);
        $nights = max(1, intval($_POST['nights'] ?? 1));
        $quantity = max(1, intval($_POST['quantity'] ?? 1));

        $room = $this->db->fetch("SELECT * FROM hotel_rooms WHERE id = ?", [$roomId]);

        if (!$room) {
            Helper::setFlash('error', 'Chambre non trouvée');
            Helper::redirect('index.php?action=search_hotels');
            return;
        }

        if ($room['quantity_available'] < $quantity) {
            Helper::setFlash('error', 'Pas assez de chambres disponibles');
            Helper::redirect('index.php?action=hotel_details&id=' . $room['hotel_id']);
            return;
        }

        $hotelId = $room['hotel_id'];
        // Store unit price as price_per_night * nights, quantity is number of rooms
        $unitPrice = floatval($room['price_per_night']) * $nights;

        $currentUser = $this->auth->getCurrentUser();
        $userId = $currentUser['id'] ?? $_SESSION['user_id'] ?? null;
        if (!$userId) {
            Helper::setFlash('error', 'Impossible de déterminer l\'utilisateur connecté');
            Helper::redirect('index.php?action=login');
            return;
        }

        try {
            $this->db->insert('cart_items', [
                'user_id' => $userId,
                'item_type' => 'hotels',
                'item_id' => $hotelId,
                'quantity' => $quantity,
                'price' => $unitPrice,
                'additional_data' => json_encode(['room_id' => $roomId, 'nights' => $nights, 'room_type' => $room['room_type']])
            ]);
        } catch (Exception $e) {
            // Try fallback without additional_data if column missing (older DB schema)
            if (stripos($e->getMessage(), 'additional_data') !== false || stripos($e->getMessage(), 'unknown column') !== false) {
                try {
                    $this->db->insert('cart_items', [
                        'user_id' => $userId,
                        'item_type' => 'hotels',
                        'item_id' => $hotelId,
                        'quantity' => $quantity,
                        'price' => $unitPrice
                    ]);
                } catch (Exception $e2) {
                    error_log('Failed to add hotel to cart (fallback): ' . $e2->getMessage());
                    Helper::setFlash('error', 'Impossible d\'ajouter la chambre au panier.');
                    Helper::redirect('index.php?action=hotel_details&id=' . $hotelId);
                    return;
                }
            } else {
                error_log('Failed to add hotel to cart: ' . $e->getMessage());
                Helper::setFlash('error', 'Impossible d\'ajouter la chambre au panier.');
                Helper::redirect('index.php?action=hotel_details&id=' . $hotelId);
                return;
            }
        }

        Helper::setFlash('success', 'Chambre ajoutée au panier');
        Helper::redirect('index.php?action=cart');
    }
}
