<?php

require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Helper.php';

class CartController {
    private $db;
    private $auth;

    public function __construct() {
        $this->db = Database::getInstance();
        $this->auth = new Auth();
    }

    public function index() {
        $this->auth->requireLogin();
        $userId = $_SESSION['user_id'];

        $cartItems = $this->db->fetchAll(
            "SELECT ci.*, u.username, 
                CASE WHEN ci.item_type = 'flights' THEN (SELECT flight_number FROM flights WHERE id = ci.item_id) 
                     WHEN ci.item_type = 'hotels' THEN (SELECT name FROM hotels WHERE id = ci.item_id)
                     ELSE (SELECT name FROM activities WHERE id = ci.item_id) END as title
             FROM cart_items ci
             JOIN users u ON ci.user_id = u.id
             WHERE ci.user_id = ?",
            [$userId]
        );

        $total = 0;
        foreach ($cartItems as $ci) {
            $total += floatval($ci['price']) * intval($ci['quantity']);
        }

        $flash = Helper::getFlash();
        include 'app/views/cart.php';
    }

    public function add() {
        $this->auth->requireLogin();
        $userId = $_SESSION['user_id'];
        $itemType = $_POST['item_type'] ?? '';
        $itemId = intval($_POST['item_id'] ?? 0);
        $quantity = intval($_POST['quantity'] ?? 1);
        $price = floatval($_POST['price'] ?? 0);

        if (!$itemType || !$itemId) {
            Helper::setFlash('error', 'Paramètres invalides');
            Helper::redirect('index.php');
            return;
        }

        $existing = $this->db->fetch("SELECT id, quantity FROM cart_items WHERE user_id = ? AND item_type = ? AND item_id = ?", [$userId, $itemType, $itemId]);

        if ($existing) {
            $this->db->update('cart_items', ['quantity' => $existing['quantity'] + $quantity], 'id = ?', [$existing['id']]);
        } else {
            $this->db->insert('cart_items', [
                'user_id' => $userId,
                'item_type' => $itemType,
                'item_id' => $itemId,
                'quantity' => $quantity,
                'price' => $price
            ]);
        }

        Helper::setFlash('success', 'Article ajouté au panier');
        Helper::redirect('index.php?action=cart');
    }

    public function remove($id) {
        $this->auth->requireLogin();
        $userId = $_SESSION['user_id'];

        $this->db->delete('cart_items', 'id = ? AND user_id = ?', [$id, $userId]);
        Helper::setFlash('success', 'Article retiré du panier');
        Helper::redirect('index.php?action=cart');
    }

    public function clear() {
        $this->auth->requireLogin();
        $userId = $_SESSION['user_id'];

        $this->db->delete('cart_items', 'user_id = ?', [$userId]);
        Helper::setFlash('success', 'Panier vidé');
        Helper::redirect('index.php?action=cart');
    }

    public function updateQuantity() {
        $this->auth->requireLogin();
        $userId = $_SESSION['user_id'];

        foreach ($_POST['quantities'] ?? [] as $id => $qty) {
            $id = intval($id);
            $qty = max(1, intval($qty));
            $this->db->update('cart_items', ['quantity' => $qty], 'id = ? AND user_id = ?', [$id, $userId]);
        }

        Helper::setFlash('success', 'Quantités mises à jour');
        Helper::redirect('index.php?action=cart');
    }
}
