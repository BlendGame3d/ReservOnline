<?php
/**
 * DATABASE.PHP - Classe de gestion de la base de données SQLite
 */

class Database {
    private static $instance = null;
    private $pdo = null;
    private $db_path;

    private function __construct() {
        $this->db_path = __DIR__ . '/../../database/reserv_online.db';
        $this->connect();
        $this->initializeDatabase();
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function connect() {
        try {
            $this->pdo = new PDO('sqlite:' . $this->db_path);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die('Erreur de connexion à la base de données: ' . $e->getMessage());
        }
    }

    private function initializeDatabase() {
        if (!file_exists($this->db_path)) {
            $this->createTables();
            $this->seedData();
        }
    }

    private function createTables() {
        $sql = file_get_contents(__DIR__ . '/../database/schema.sql');
        $this->pdo->exec($sql);
    }

    private function seedData() {
        // Données de test
        $statements = [
            // Utilisateurs test
            "INSERT INTO users (username, email, password, first_name, last_name) VALUES
            ('test', 'test@example.com', '" . password_hash('test', PASSWORD_BCRYPT) . "', 'Test', 'User'),
            ('admin', 'admin@example.com', '" . password_hash('admin', PASSWORD_BCRYPT) . "', 'Admin', 'User')",

            // Vols test
            "INSERT INTO flights (flight_number, airline, departure_city, arrival_city, departure_date, arrival_date, departure_time, arrival_time, duration, price, seats_available, total_seats, aircraft_type, stops, baggage_allowance) VALUES
            ('AF123', 'Air France', 'Paris', 'London', '2025-12-25 10:00:00', '2025-12-25 12:00:00', '10:00', '12:00', '2h00', 150, 50, 100, 'Airbus A320', 0, '23kg'),
            ('BA456', 'British Airways', 'London', 'New York', '2025-12-26 14:00:00', '2025-12-26 20:00:00', '14:00', '20:00', '8h00', 650, 30, 150, 'Boeing 777', 0, '23kg'),
            ('LH789', 'Lufthansa', 'Berlin', 'Paris', '2025-12-24 09:30:00', '2025-12-24 11:30:00', '09:30', '11:30', '2h00', 120, 80, 120, 'Airbus A319', 0, '23kg')",

            // Hôtels test
            "INSERT INTO hotels (name, city, country, address, postal_code, stars_rating, check_in_time, check_out_time) VALUES
            ('Le Marais Hotel', 'Paris', 'France', '75 Rue de Rivoli', '75001', 4, '14:00', '11:00'),
            ('Thames Palace', 'London', 'UK', '123 Thames Street', 'EC1A 1BB', 5, '15:00', '12:00'),
            ('Manhattan Grand', 'New York', 'USA', '456 5th Avenue', '10022', 5, '14:00', '11:00')",

            // Chambres d'hôtel test
            "INSERT INTO hotel_rooms (hotel_id, room_type, capacity, price_per_night, quantity_available, total_quantity) VALUES
            (1, 'Chambre Simple', 1, 89, 10, 20),
            (1, 'Chambre Double', 2, 129, 15, 25),
            (2, 'Chambre Deluxe', 2, 189, 8, 15),
            (3, 'Suite Présidentielle', 4, 599, 2, 5)",

            // Activités test
            "INSERT INTO activities (name, city, country, description, category, price, duration, max_participants, start_time, difficulty_level, language) VALUES
            ('Tour Eiffel', 'Paris', 'France', 'Visite guidée de la Tour Eiffel', 'Visite', 25, '2h', 50, '09:00', 'Facile', 'Français'),
            ('Big Ben & Westminster', 'London', 'UK', 'Visite historique du centre de Londres', 'Visite', 35, '3h', 40, '10:00', 'Facile', 'Anglais'),
            ('Times Square Experience', 'New York', 'USA', 'Découvrez Times Square et ses environs', 'Excursion', 40, '2h30', 60, '14:00', 'Facile', 'Anglais')"
        ];

        foreach ($statements as $sql) {
            try {
                $this->pdo->exec($sql);
            } catch (Exception $e) {
                // Ignorer les erreurs de doublons
            }
        }
    }

    public function query($sql, $params = []) {
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            throw new Exception('Erreur SQL: ' . $e->getMessage());
        }
    }

    public function fetch($sql, $params = []) {
        return $this->query($sql, $params)->fetch();
    }

    public function fetchAll($sql, $params = []) {
        return $this->query($sql, $params)->fetchAll();
    }

    public function insert($table, $data) {
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        
        $sql = "INSERT INTO $table ($columns) VALUES ($placeholders)";
        $this->query($sql, array_values($data));
        
        return $this->pdo->lastInsertId();
    }

    public function update($table, $data, $where, $params = []) {
        $set = implode(', ', array_map(fn($k) => "$k = ?", array_keys($data)));
        $sql = "UPDATE $table SET $set WHERE $where";
        
        return $this->query($sql, array_merge(array_values($data), $params));
    }

    public function delete($table, $where, $params = []) {
        $sql = "DELETE FROM $table WHERE $where";
        return $this->query($sql, $params);
    }

    public function beginTransaction() {
        $this->pdo->beginTransaction();
    }

    public function commit() {
        $this->pdo->commit();
    }

    public function rollBack() {
        $this->pdo->rollBack();
    }
}