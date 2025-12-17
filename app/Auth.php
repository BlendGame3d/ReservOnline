<?php
/**
 * AUTH.PHP - Classe de gestion de l'authentification
 */

class Auth {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function register($username, $email, $password, $first_name, $last_name) {
        // Vérifier si l'utilisateur existe déjà
        $existing = $this->db->fetch("SELECT id FROM users WHERE email = ? OR username = ?", [$email, $username]);
        
        if ($existing) {
            return ['success' => false, 'message' => 'Cet utilisateur existe déjà'];
        }

        // Insérer le nouvel utilisateur
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        
        try {
            $userId = $this->db->insert('users', [
                'username' => $username,
                'email' => $email,
                'password' => $hashedPassword,
                'first_name' => $first_name,
                'last_name' => $last_name
            ]);

            $_SESSION['user_id'] = $userId;
            $_SESSION['username'] = $username;
            $_SESSION['email'] = $email;

            return ['success' => true, 'message' => 'Inscription réussie'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Erreur lors de l\'inscription'];
        }
    }

    public function login($email, $password) {
        $user = $this->db->fetch("SELECT id, username, email, password, first_name, last_name FROM users WHERE email = ?", [$email]);

        if (!$user) {
            return ['success' => false, 'message' => 'Email ou mot de passe incorrect'];
        }

        if (!password_verify($password, $user['password'])) {
            return ['success' => false, 'message' => 'Email ou mot de passe incorrect'];
        }

        // Authentification réussie
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['first_name'] = $user['first_name'];
        $_SESSION['last_name'] = $user['last_name'];

        return ['success' => true, 'message' => 'Connexion réussie'];
    }

    public function logout() {
        session_destroy();
        return ['success' => true, 'message' => 'Déconnexion réussie'];
    }

    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    public function getCurrentUser() {
        if (!$this->isLoggedIn()) {
            return null;
        }

        return $this->db->fetch("SELECT * FROM users WHERE id = ?", [$_SESSION['user_id']]);
    }

    public function requireLogin() {
        if (!$this->isLoggedIn()) {
            header('Location: index.php?action=login');
            exit;
        }
    }

    public function isAdmin() {
        if (!$this->isLoggedIn()) return false;
        $user = $this->getCurrentUser();
        return ($user['role'] ?? 'user') === 'admin';
    }

    public function requireAdmin() {
        $this->requireLogin();
        if (!$this->isAdmin()) {
            header('Location: index.php');
            exit;
        }
    }
}