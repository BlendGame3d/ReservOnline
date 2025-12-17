<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Helper;
use App\Core\Database;

class AuthController {
    private $auth;
    private $db;

    public function __construct() {
        $this->auth = new Auth();
        $this->db = Database::getInstance();
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $result = $this->auth->register(
                $_POST['username'] ?? '',
                $_POST['email'] ?? '',
                $_POST['password'] ?? '',
                $_POST['first_name'] ?? '',
                $_POST['last_name'] ?? ''
            );

            if ($result['success']) {
                Helper::setFlash('success', 'Bienvenue ' . $_POST['first_name'] . '!');
                Helper::redirect('index.php');
            } else {
                Helper::setFlash('error', $result['message']);
            }
        }

        include 'app/views/auth/register.php';
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $result = $this->auth->login(
                $_POST['email'] ?? '',
                $_POST['password'] ?? ''
            );

            if ($result['success']) {
                Helper::setFlash('success', 'Connexion réussie!');
                Helper::redirect('index.php');
            } else {
                Helper::setFlash('error', $result['message']);
            }
        }

        include 'app/views/auth/login.php';
    }

    public function logout() {
        $this->auth->logout();
        Helper::setFlash('success', 'Déconnexion réussie');
        Helper::redirect('index.php');
    }
}
