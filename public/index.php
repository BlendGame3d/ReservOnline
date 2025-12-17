<?php

session_start();
ini_set('display_errors', 0);

set_include_path('.' . PATH_SEPARATOR . __DIR__ . '/../');

require_once 'app/config.php';
require_once 'app/core/Database.php';
require_once 'app/core/Auth.php';
require_once 'app/core/Helper.php';

$auth = new Auth();
$isLoggedIn = $auth->isLoggedIn();
$user = $auth->getCurrentUser();
$flash = Helper::getFlash();

$action = $_GET['action'] ?? 'home';

try {
    switch ($action) {
        case 'register':
            require_once 'app/controllers/AuthController.php';
            $controller = new AuthController();
            $controller->register();
            break;

        case 'login':
            require_once 'app/controllers/AuthController.php';
            $controller = new AuthController();
            $controller->login();
            break;

        case 'logout':
            require_once 'app/controllers/AuthController.php';
            $controller = new AuthController();
            $controller->logout();
            break;

        case 'cart':
            $auth->requireLogin();
            require_once 'app/controllers/CartController.php';
            $controller = new CartController();
            $controller->index();
            break;

        case 'remove_from_cart':
            $auth->requireLogin();
            require_once 'app/controllers/CartController.php';
            $controller = new CartController();
            $controller->remove($_GET['id'] ?? 0);
            break;

        case 'checkout':
            $auth->requireLogin();
            require_once 'app/controllers/CheckoutController.php';
            $controller = new CheckoutController();
            $controller->index();
            break;

        case 'bookings':
            $auth->requireLogin();
            require_once 'app/controllers/BookingController.php';
            $controller = new BookingController();
            $controller->index();
            break;

        case 'profile':
            $auth->requireLogin();
            require_once 'app/controllers/ProfileController.php';
            $controller = new ProfileController();
            $controller->index();
            break;

        case 'search_flights':
            require_once 'app/controllers/FlightController.php';
            $controller = new FlightController();
            $controller->search();
            break;

        case 'search_hotels':
            require_once 'app/controllers/HotelController.php';
            $controller = new HotelController();
            $controller->search();
            break;

        case 'search_activities':
            require_once 'app/controllers/ActivityController.php';
            $controller = new ActivityController();
            $controller->search();
            break;

        case 'home':
        default:
            require_once 'app/controllers/HomeController.php';
            $controller = new HomeController();
            $controller->index();
            break;
    }
} catch (Exception $e) {
    Helper::setFlash('error', 'Erreur: ' . $e->getMessage());
    include 'app/views/home.php';
}
