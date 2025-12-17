<?php

require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Helper.php';

class FlightController {
    private $db;
    private $auth;

    public function __construct() {
        $this->db = Database::getInstance();
        $this->auth = new Auth();
    }

    public function search() {
        $flights = [];
        $filters = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $departure = $_POST['departure'] ?? '';
            $arrival = $_POST['arrival'] ?? '';
            $departureDate = $_POST['departure_date'] ?? '';
            $passengers = intval($_POST['passengers'] ?? 1);
            $maxPrice = floatval($_POST['max_price'] ?? 0);
            $airline = $_POST['airline'] ?? '';
            $stops = $_POST['stops'] ?? '';

            // Construction de la requête avec filtres
            $sql = "SELECT f.*, 
                    (SELECT AVG(rating) FROM reviews WHERE item_type = 'flight' AND item_id = f.id) as avg_rating,
                    (SELECT COUNT(*) FROM reviews WHERE item_type = 'flight' AND item_id = f.id) as review_count
                    FROM flights f 
                    WHERE 1=1";
            $params = [];

            if ($departure) {
                $sql .= " AND LOWER(f.departure_city) LIKE LOWER(?)";
                $params[] = "%{$departure}%";
                $filters['departure'] = $departure;
            }

            if ($arrival) {
                $sql .= " AND LOWER(f.arrival_city) LIKE LOWER(?)";
                $params[] = "%{$arrival}%";
                $filters['arrival'] = $arrival;
            }

            if ($departureDate) {
                $sql .= " AND DATE(f.departure_date) = ?";
                $params[] = $departureDate;
                $filters['departure_date'] = $departureDate;
            }

            if ($passengers > 0) {
                $sql .= " AND f.seats_available >= ?";
                $params[] = $passengers;
                $filters['passengers'] = $passengers;
            }

            if ($maxPrice > 0) {
                $sql .= " AND f.price <= ?";
                $params[] = $maxPrice;
                $filters['max_price'] = $maxPrice;
            }

            if ($airline) {
                $sql .= " AND LOWER(f.airline) LIKE LOWER(?)";
                $params[] = "%{$airline}%";
                $filters['airline'] = $airline;
            }

            if ($stops !== '') {
                $sql .= " AND f.stops = ?";
                $params[] = intval($stops);
                $filters['stops'] = $stops;
            }

            // Tri
            $sortBy = $_POST['sort_by'] ?? 'price';
            $sortOrder = $_POST['sort_order'] ?? 'ASC';
            
            $allowedSort = ['price', 'departure_date', 'duration', 'avg_rating'];
            $allowedOrder = ['ASC', 'DESC'];
            
            if (in_array($sortBy, $allowedSort) && in_array($sortOrder, $allowedOrder)) {
                $sql .= " ORDER BY f.{$sortBy} {$sortOrder}";
                $filters['sort_by'] = $sortBy;
                $filters['sort_order'] = $sortOrder;
            }

            $flights = $this->db->fetchAll($sql, $params);
        }

        // Récupérer les compagnies disponibles pour le filtre
        $airlines = $this->db->fetchAll("SELECT DISTINCT airline FROM flights ORDER BY airline");

        $flash = Helper::getFlash();
        include 'app/views/flights/search.php';
    }

    public function details($id) {
        $flight = $this->db->fetch(
            "SELECT f.*,
             (SELECT AVG(rating) FROM reviews WHERE item_type = 'flight' AND item_id = f.id) as avg_rating,
             (SELECT COUNT(*) FROM reviews WHERE item_type = 'flight' AND item_id = f.id) as review_count
             FROM flights f WHERE f.id = ?",
            [$id]
        );

        if (!$flight) {
            Helper::setFlash('error', 'Vol non trouvé');
            Helper::redirect('index.php?action=search_flights');
            return;
        }

        // Récupérer les avis
        $reviews = $this->db->fetchAll(
            "SELECT r.*, u.first_name, u.last_name, u.username 
             FROM reviews r
             JOIN users u ON r.user_id = u.id
             WHERE r.item_type = 'flight' AND r.item_id = ?
             ORDER BY r.created_at DESC",
            [$id]
        );

        $flash = Helper::getFlash();
        include 'app/views/flights/details.php';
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

        $flightId = intval($_POST['flight_id'] ?? 0);
        $passengers = intval($_POST['passengers'] ?? 1);

        $flight = $this->db->fetch("SELECT * FROM flights WHERE id = ?", [$flightId]);

        if (!$flight) {
            Helper::setFlash('error', 'Vol non trouvé');
            Helper::redirect('index.php?action=search_flights');
            return;
        }

        if ($flight['seats_available'] < $passengers) {
            Helper::setFlash('error', 'Pas assez de places disponibles');
            Helper::redirect('index.php?action=flight_details&id=' . $flightId);
            return;
        }

        $currentUser = $this->auth->getCurrentUser();
        $userId = $currentUser['id'] ?? $_SESSION['user_id'] ?? null;
        if (!$userId) {
            Helper::setFlash('error', 'Impossible de déterminer l\'utilisateur connecté');
            Helper::redirect('index.php?action=login');
            return;
        }

        // Vérifier si déjà dans le panier
        $existing = $this->db->fetch(
            "SELECT id, quantity FROM cart_items WHERE user_id = ? AND item_type = 'flights' AND item_id = ?",
            [$userId, $flightId]
        );

        try {
            if ($existing) {
                $this->db->update(
                    'cart_items',
                    ['quantity' => $existing['quantity'] + $passengers],
                    'id = ?',
                    [$existing['id']]
                );
            } else {
                $this->db->insert('cart_items', [
                    'user_id' => $userId,
                    'item_type' => 'flights',
                    'item_id' => $flightId,
                    'quantity' => $passengers,
                    'price' => $flight['price']
                ]);
            }

            Helper::setFlash('success', 'Vol ajouté au panier');
            Helper::redirect('index.php?action=cart');
        } catch (Exception $e) {
            error_log('Failed to add flight to cart: ' . $e->getMessage());
            Helper::setFlash('error', 'Impossible d\'ajouter le vol au panier.');
            Helper::redirect('index.php?action=search_flights');
        }
    }
}