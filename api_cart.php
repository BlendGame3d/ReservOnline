<?php
/**
 * API/CART.PHP - API de gestion du panier
 */

require_once __DIR__ . '/../config.php';

header('Content-Type: application/json');

$auth = new Auth();
if (!$auth->isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Non authentifié']);
    exit;
}

$db = Database::getInstance();
$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {
    case 'add':
        $item_id = $_POST['item_id'] ?? 0;
        $item_type = $_POST['item_type'] ?? '';
        $quantity = $_POST['quantity'] ?? 1;
        $price = $_POST['price'] ?? 0;
        
        try {
            $db->insert('cart_items', [
                'user_id' => $_SESSION['user_id'],
                'item_type' => $item_type,
                'item_id' => $item_id,
                'quantity' => $quantity,
                'price' => $price
            ]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Article ajouté au panier'
            ]);
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ]);
        }
        break;

    case 'update':
        $item_id = $_POST['item_id'] ?? 0;
        $quantity = $_POST['quantity'] ?? 1;
        
        try {
            $db->update('cart_items', 
                ['quantity' => $quantity],
                'id = ? AND user_id = ?',
                [$item_id, $_SESSION['user_id']]
            );
            
            echo json_encode([
                'success' => true,
                'message' => 'Panier mis à jour'
            ]);
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ]);
        }
        break;

    case 'remove':
        $item_id = $_POST['item_id'] ?? 0;
        
        try {
            $db->delete('cart_items', 
                'id = ? AND user_id = ?',
                [$item_id, $_SESSION['user_id']]
            );
            
            echo json_encode([
                'success' => true,
                'message' => 'Article supprimé du panier'
            ]);
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ]);
        }
        break;

    case 'count':
        $count = $db->fetch(
            "SELECT COUNT(*) as count FROM cart_items WHERE user_id = ?",
            [$_SESSION['user_id']]
        );
        
        echo json_encode([
            'success' => true,
            'count' => $count['count'] ?? 0
        ]);
        break;

    default:
        echo json_encode([
            'success' => false,
            'message' => 'Action non reconnue'
        ]);
}
