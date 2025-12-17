<?php

require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Helper.php';

class ActivityController {
    private $db;
    private $auth;

    public function __construct() {
        $this->db = Database::getInstance();
        $this->auth = new Auth();
    }

    public function search() {
        $activities = [];
        $filters = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $city = $_POST['city'] ?? '';
            $name = $_POST['name'] ?? '';
            $maxPrice = floatval($_POST['max_price'] ?? 0);

            $sql = "SELECT a.*, (SELECT AVG(rating) FROM reviews WHERE item_type = 'activity' AND item_id = a.id) as avg_rating, (SELECT COUNT(*) FROM reviews WHERE item_type = 'activity' AND item_id = a.id) as review_count FROM activities a WHERE 1=1 ORDER BY price DESC";
            $params = [];

            if ($city) {
                $sql .= " AND LOWER(a.city) LIKE LOWER(?)";
                $params[] = "%{$city}%";
                $filters['city'] = $city;
            }

            if ($name) {
                $sql .= " AND LOWER(a.name) LIKE LOWER(?)";
                $params[] = "%{$name}%";
                $filters['name'] = $name;
            }

            if ($maxPrice > 0) {
                $sql .= " AND a.price <= ?";
                $params[] = $maxPrice;
                $filters['max_price'] = $maxPrice;
            }

            $activities = $this->db->fetchAll($sql, $params);
        }

        $flash = Helper::getFlash();
        include 'app/views/activities/search.php';
    }

    public function details($id) {
        $activity = $this->db->fetch("SELECT * FROM activities WHERE id = ?", [$id]);

        if (!$activity) {
            Helper::setFlash('error', 'Activité non trouvée');
            Helper::redirect('index.php');
            return;
        }

        $reviews = $this->db->fetchAll(
            "SELECT r.*, u.first_name, u.last_name, u.username FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.item_type = 'activity' AND r.item_id = ? ORDER BY r.created_at DESC",
            [$id]
        );

        $flash = Helper::getFlash();
        include 'app/views/activities/details.php';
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

        $activityId = intval($_POST['activity_id'] ?? 0);
        $participants = max(1, intval($_POST['participants'] ?? 1));

        $activity = $this->db->fetch("SELECT * FROM activities WHERE id = ?", [$activityId]);

        if (!$activity) {
            Helper::setFlash('error', 'Activité non trouvée');
            Helper::redirect('index.php?action=search_activities');
            return;
        }

        $unitPrice = floatval($activity['price']);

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
                'item_type' => 'activities',
                'item_id' => $activityId,
                'quantity' => $participants,
                'price' => $unitPrice
            ]);

            Helper::setFlash('success', 'Activité ajoutée au panier');
            Helper::redirect('index.php?action=cart');
        } catch (Exception $e) {
            error_log('Failed to add activity to cart: ' . $e->getMessage());
            Helper::setFlash('error', 'Impossible d\'ajouter l\'activité au panier.');
            Helper::redirect('index.php?action=search_activities');
        }
    }
}
