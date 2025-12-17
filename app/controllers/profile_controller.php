<?php

require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Helper.php';

class ProfileController {
    private $db;
    private $auth;

    public function __construct() {
        $this->db = Database::getInstance();
        $this->auth = new Auth();
    }

    public function index() {
        $userId = $_SESSION['user_id'];
        $user = $this->auth->getCurrentUser();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->update($userId);
            return;
        }

        $flash = Helper::getFlash();
        include 'app/views/profile.php';
    }

    private function update($userId) {
        $data = [
            'first_name' => $_POST['first_name'] ?? '',
            'last_name' => $_POST['last_name'] ?? '',
            'phone' => $_POST['phone'] ?? null,
            'address' => $_POST['address'] ?? null,
            'city' => $_POST['city'] ?? null,
            'postal_code' => $_POST['postal_code'] ?? null,
            'country' => $_POST['country'] ?? null,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        try {
            $this->db->update('users', $data, 'id = ?', [$userId]);

            // Mettre à jour la session
            $_SESSION['first_name'] = $data['first_name'];
            $_SESSION['last_name'] = $data['last_name'];

            Helper::setFlash('success', 'Profil mis à jour avec succès');
            Helper::redirect('index.php?action=profile');

        } catch (Exception $e) {
            Helper::setFlash('error', 'Erreur lors de la mise à jour: ' . $e->getMessage());
            Helper::redirect('index.php?action=profile');
        }
    }

    public function changePassword() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Helper::redirect('index.php?action=profile');
            return;
        }

        $userId = $_SESSION['user_id'];
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        $user = $this->auth->getCurrentUser();

        // Vérifier le mot de passe actuel
        if (!password_verify($currentPassword, $user['password'])) {
            Helper::setFlash('error', 'Mot de passe actuel incorrect');
            Helper::redirect('index.php?action=profile');
            return;
        }

        // Vérifier la correspondance des nouveaux mots de passe
        if ($newPassword !== $confirmPassword) {
            Helper::setFlash('error', 'Les nouveaux mots de passe ne correspondent pas');
            Helper::redirect('index.php?action=profile');
            return;
        }

        // Vérifier la longueur minimale
        if (strlen($newPassword) < 6) {
            Helper::setFlash('error', 'Le mot de passe doit contenir au moins 6 caractères');
            Helper::redirect('index.php?action=profile');
            return;
        }

        try {
            $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
            $this->db->update(
                'users',
                ['password' => $hashedPassword],
                'id = ?',
                [$userId]
            );

            Helper::setFlash('success', 'Mot de passe modifié avec succès');
            Helper::redirect('index.php?action=profile');

        } catch (Exception $e) {
            Helper::setFlash('error', 'Erreur lors du changement de mot de passe');
            Helper::redirect('index.php?action=profile');
        }
    }

    public function deleteAccount() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Helper::redirect('index.php?action=profile');
            return;
        }

        $userId = $_SESSION['user_id'];
        $password = $_POST['password'] ?? '';

        $user = $this->auth->getCurrentUser();

        // Vérifier le mot de passe
        if (!password_verify($password, $user['password'])) {
            Helper::setFlash('error', 'Mot de passe incorrect');
            Helper::redirect('index.php?action=profile');
            return;
        }

        try {
            $this->db->beginTransaction();

            // Annuler toutes les réservations actives
            $this->db->update(
                'bookings',
                ['status' => 'cancelled', 'payment_status' => 'refunded'],
                'user_id = ? AND status != ?',
                [$userId, 'cancelled']
            );

            // Supprimer l'utilisateur (cascade supprimera les dépendances)
            $this->db->delete('users', 'id = ?', [$userId]);

            $this->db->commit();

            // Déconnecter l'utilisateur
            $this->auth->logout();

            Helper::setFlash('success', 'Votre compte a été supprimé');
            Helper::redirect('index.php');

        } catch (Exception $e) {
            $this->db->rollBack();
            Helper::setFlash('error', 'Erreur lors de la suppression du compte');
            Helper::redirect('index.php?action=profile');
        }
    }
}