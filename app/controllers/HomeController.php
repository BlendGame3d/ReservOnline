<?php

require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Helper.php';

class HomeController {
    private $db;
    private $auth;

    public function __construct() {
        $this->db = Database::getInstance();
        $this->auth = new Auth();
    }

    public function index() {
        // Récupérer quelques éléments à afficher sur la page d'accueil
        $flights = $this->db->fetchAll("SELECT * FROM flights ORDER BY departure_date ASC LIMIT 6");
        $hotels = $this->db->fetchAll("SELECT * FROM hotels LIMIT 6");
        $activities = $this->db->fetchAll("SELECT * FROM activities LIMIT 6");

        $flash = Helper::getFlash();
        include 'app/views/home.php';
    }
}
