<?php

session_start();
ini_set('display_errors', 0);

set_include_path('.' . PATH_SEPARATOR . __DIR__ . '/../');

require_once 'app/config.php';

$auth = new Auth();
$isLoggedIn = $auth->isLoggedIn();
$user = $auth->getCurrentUser();
$flash = Helper::getFlash();

$action = $_GET['action'] ?? 'home';

try {
    switch ($action) {
        // Authentification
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

        // Panier
        case 'cart':
            $auth->requireLogin();
            require_once 'app/controllers/cart_controller.php';
            $controller = new CartController();
            $controller->index();
            break;

        case 'add_to_cart':
            $auth->requireLogin();
            require_once 'app/controllers/cart_controller.php';
            $controller = new CartController();
            $controller->add();
            break;

        case 'remove_from_cart':
            $auth->requireLogin();
            require_once 'app/controllers/cart_controller.php';
            $controller = new CartController();
            $controller->remove($_GET['id'] ?? 0);
            break;

        case 'clear_cart':
            $auth->requireLogin();
            require_once 'app/controllers/cart_controller.php';
            $controller = new CartController();
            $controller->clear();
            break;

        case 'update_cart_quantity':
            $auth->requireLogin();
            require_once 'app/controllers/cart_controller.php';
            $controller = new CartController();
            $controller->updateQuantity();
            break;

        // Paiement
        case 'checkout':
            $auth->requireLogin();
            require_once 'app/controllers/checkout_controller.php';
            $controller = new CheckoutController();
            $controller->index();
            break;

        // Réservations
        case 'bookings':
            $auth->requireLogin();
            require_once 'app/controllers/booking_controller.php';
            $controller = new BookingController();
            $controller->index();
            break;

        case 'booking_details':
            $auth->requireLogin();
            require_once 'app/controllers/booking_controller.php';
            $controller = new BookingController();
            $controller->details($_GET['id'] ?? 0);
            break;

        case 'cancel_booking':
            $auth->requireLogin();
            require_once 'app/controllers/booking_controller.php';
            $controller = new BookingController();
            $controller->cancel($_GET['id'] ?? 0);
            break;

        case 'download_receipt':
            $auth->requireLogin();
            require_once 'app/controllers/booking_controller.php';
            $controller = new BookingController();
            $controller->downloadReceipt($_GET['id'] ?? 0);
            break;

        case 'add_review':
            $auth->requireLogin();
            require_once 'app/controllers/booking_controller.php';
            $controller = new BookingController();
            $controller->addReview();
            break;

        // Profil
        case 'profile':
            $auth->requireLogin();
            require_once 'app/controllers/profile_controller.php';
            $controller = new ProfileController();
            $controller->index();
            break;

        case 'change_password':
            $auth->requireLogin();
            require_once 'app/controllers/profile_controller.php';
            $controller = new ProfileController();
            $controller->changePassword();
            break;

        case 'delete_account':
            $auth->requireLogin();
            require_once 'app/controllers/profile_controller.php';
            $controller = new ProfileController();
            $controller->deleteAccount();
            break;

        // Vols
        case 'search_flights':
            require_once 'app/controllers/flight_controller.php';
            $controller = new FlightController();
            $controller->search();
            break;

        case 'flight_details':
            require_once 'app/controllers/flight_controller.php';
            $controller = new FlightController();
            $controller->details($_GET['id'] ?? 0);
            break;

        case 'add_flight_to_cart':
            $auth->requireLogin();
            require_once 'app/controllers/flight_controller.php';
            $controller = new FlightController();
            $controller->addToCart();
            break;

        // Hôtels
        case 'search_hotels':
            require_once 'app/controllers/hotel_controller.php';
            $controller = new HotelController();
            $controller->search();
            break;

        case 'hotel_details':
            require_once 'app/controllers/hotel_controller.php';
            $controller = new HotelController();
            $controller->details($_GET['id'] ?? 0);
            break;

        case 'add_hotel_to_cart':
            $auth->requireLogin();
            require_once 'app/controllers/hotel_controller.php';
            $controller = new HotelController();
            $controller->addToCart();
            break;

        // Activités
        case 'search_activities':
            require_once 'app/controllers/activity_controller.php';
            $controller = new ActivityController();
            $controller->search();
            break;

        case 'activity_details':
            require_once 'app/controllers/activity_controller.php';
            $controller = new ActivityController();
            $controller->details($_GET['id'] ?? 0);
            break;

        case 'add_activity_to_cart':
            $auth->requireLogin();
            require_once 'app/controllers/activity_controller.php';
            $controller = new ActivityController();
            $controller->addToCart();
            break;

        // Admin
        case 'admin_dashboard':
            require_once 'app/controllers/AdminController.php';
            $controller = new AdminController();
            $controller->index();
            break;

        case 'admin_add_flight':
            require_once 'app/controllers/AdminController.php';
            $controller = new AdminController();
            $controller->addFlight();
            break;
            
        case 'admin_add_hotel':
            require_once 'app/controllers/AdminController.php';
            $controller = new AdminController();
            $controller->addHotel();
            break;

        case 'admin_add_activity':
            require_once 'app/controllers/AdminController.php';
            $controller = new AdminController();
            $controller->addActivity();
            break;

        case 'admin_delete_user':
            require_once 'app/controllers/AdminController.php';
            $controller = new AdminController();
            $controller->deleteUser($_GET['id'] ?? 0);
            break;

        case 'admin_delete_booking':
            require_once 'app/controllers/AdminController.php';
            $controller = new AdminController();
            $controller->deleteBooking($_GET['id'] ?? 0);
            break;

        // Accueil
        case 'home':
        default:
            require_once 'app/controllers/HomeController.php';
            $controller = new HomeController();
            $controller->index();
            break;
    }
} catch (Exception $e) {
    error_log("Error in index.php: " . $e->getMessage());
    Helper::setFlash('error', 'Une erreur est survenue: ' . $e->getMessage());
    include 'app/views/home.php';
}