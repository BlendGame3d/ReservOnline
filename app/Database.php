<?php
/**
 * DATABASE.PHP - Classe de gestion de la base de données SQLite
 */

class Database {
    private static $instance = null;
    private $pdo = null;
    private $db_path;

    private function __construct() {
        $this->db_path = defined('DB_PATH') ? DB_PATH : (__DIR__ . '/../database/reserv_online.db');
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
        $type = defined('DB_TYPE') ? DB_TYPE : 'sqlite';

        if ($type === 'mysql') {
            $this->connectMySQL();
            return;
        }

        // Default: sqlite
        try {
            $this->pdo = new PDO('sqlite:' . $this->db_path);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            throw new Exception('Erreur de connexion SQLite: ' . $e->getMessage());
        }
    }

    private function connectMySQL() {
        $host = defined('DB_HOST') ? DB_HOST : '127.0.0.1';
        $user = defined('DB_USER') ? DB_USER : 'root';
        $pass = defined('DB_PASS') ? DB_PASS : '';
        $name = defined('DB_NAME') ? DB_NAME : 'reserv_online';

        try {
            // Connect without database to create it if necessary
            $dsnNoDb = "mysql:host={$host};charset=utf8mb4";
            $pdo = new PDO($dsnNoDb, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            // Create database if it does not exist
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$name}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");

            // Connect to the database
            $dsn = "mysql:host={$host};dbname={$name};charset=utf8mb4";
            $this->pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            throw new Exception('Erreur de connexion MySQL: ' . $e->getMessage());
        }
    }

    private function initializeDatabase() {
        $type = defined('DB_TYPE') ? DB_TYPE : 'sqlite';

        if ($type === 'mysql') {
            // Check if the tables exist; if not, create and seed from MySQL schema
            try {
                $res = $this->pdo->query("SHOW TABLES LIKE 'users'");
                $hasUsers = $res && $res->fetch();
            } catch (Exception $e) {
                $hasUsers = false;
            }

            if (!$hasUsers) {
                $this->createTablesMySQL();
                $this->seedDataMySQL();
            }

            return;
        }

        // SQLite behavior
        if (!file_exists($this->db_path)) {
            $this->createTables();
            $this->seedData();
        }
    }

    private function createTablesMySQL() {
        $schemaFile = __DIR__ . '/../database/schema_mysql.sql';
        if (!file_exists($schemaFile)) {
            throw new Exception('Fichier de schéma MySQL manquant: ' . $schemaFile);
        }

        $sql = file_get_contents($schemaFile);
        // Split statements by semicolon; naive but sufficient for most cases
        $statements = array_filter(array_map('trim', explode(';', $sql)));

        foreach ($statements as $stmt) {
            if ($stmt) {
                try {
                    $this->pdo->exec($stmt);
                } catch (PDOException $e) {
                    $msg = $e->getMessage();

                    // Handle MySQL/MariaDB syntax differences for CREATE INDEX IF NOT EXISTS
                    if (preg_match('/^CREATE\s+INDEX\s+IF\s+NOT\s+EXISTS\s+/i', $stmt)) {
                        // Try to run without IF NOT EXISTS (MariaDB doesn't support the IF NOT EXISTS clause in CREATE INDEX)
                        $stmt2 = preg_replace('/\bIF\s+NOT\s+EXISTS\b/i', '', $stmt);
                        try {
                            $this->pdo->exec($stmt2);
                            continue; // success, continue with next statement
                        } catch (PDOException $e2) {
                            // fallthrough to analyze original error
                            $msg = $e2->getMessage();
                        }
                    }

                    // Detect index size errors and provide actionable guidance
                    if (stripos($msg, '1709') !== false || stripos($msg, 'index column size') !== false || stripos($msg, 'key was too long') !== false) {
                        throw new Exception("Erreur lors de la création des tables MySQL: {$msg}.\nPossible cause: index length too large for utf8mb4. See INSTALL_DB.md for fallback and fixes (change indexed VARCHAR to VARCHAR(191) or enable innodb_large_prefix). The schema file: {$schemaFile}");
                    }

                    throw new Exception('Erreur lors de la création des tables MySQL: ' . $msg);
                }
            }
        }
    }

    private function seedDataMySQL() {
        // Insert default users and example data with prepared statements
        // Users
        $stmt = $this->pdo->prepare("INSERT INTO users (username, email, password, first_name, last_name, role, created_at) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $now = date('Y-m-d H:i:s');
        $stmt->execute(['test', 'test@example.com', password_hash('test', PASSWORD_BCRYPT), 'Test', 'User', 'user', $now]);
        // Default Admin Account
        $stmt->execute(['Admin', 'admin@reservonline.com', password_hash('Admin', PASSWORD_BCRYPT), 'Admin', 'System', 'admin', $now]);

        // Flights (20)
        $airlines = ['Air France','British Airways','Lufthansa','KLM','Iberia','Delta','American Airlines','Emirates','Qatar Airways','Turkish Airlines'];
        $cities = ['Paris','London','New York','Berlin','Madrid','Rome','Lisbon','Amsterdam','Dubai','Istanbul','Tokyo','Sydney','Barcelona','Milan','Prague','Vienna','Copenhagen','Zurich','Brussels','Munich'];
        $stmtF = $this->pdo->prepare("INSERT INTO flights (flight_number, airline, departure_city, arrival_city, departure_date, arrival_date, departure_time, arrival_time, duration, price, seats_available, total_seats, aircraft_type, stops, baggage_allowance) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
        for ($i = 1; $i <= 20; $i++) {
            $airline = $airlines[$i % count($airlines)];
            $dep = $cities[$i % count($cities)];
            $arr = $cities[($i + 3) % count($cities)];
            $flight_number = strtoupper(substr(preg_replace('/[^A-Z]/','',$airline),0,2)) . sprintf('%03d', ($i * 7) % 1000);
            $depDateTime = date('Y-m-d H:i:s', strtotime("+" . ($i % 30 + 1) . " days +" . ($i % 6) . " hours"));
            $arrDateTime = date('Y-m-d H:i:s', strtotime($depDateTime . " +" . (1 + ($i % 10)) . " hours"));
            $departure_time = date('H:i', strtotime($depDateTime));
            $arrival_time = date('H:i', strtotime($arrDateTime));
            $duration = (1 + ($i % 10)) . 'h' . sprintf('%02d', ($i % 60));
            $price = 50 + ($i * 15) % 600;
            $seats = 30 + ($i * 3) % 120;
            $totalSeats = $seats + 100;
            $aircraft = ['Airbus A320','Boeing 737','Boeing 777','Airbus A330','Embraer 175'][$i % 5];
            $stops = $i % 3;
            $baggage = ($i % 2) ? '20kg' : '23kg';

            $stmtF->execute([$flight_number, $airline, $dep, $arr, $depDateTime, $arrDateTime, $departure_time, $arrival_time, $duration, $price, $seats, $totalSeats, $aircraft, $stops, $baggage]);
        }

        // Hotels (20) + rooms
        $stmtH = $this->pdo->prepare("INSERT INTO hotels (name, city, country, address, postal_code, stars_rating, check_in_time, check_out_time, description) VALUES (?,?,?,?,?,?,?,?,?)");
        $stmtR = $this->pdo->prepare("INSERT INTO hotel_rooms (hotel_id, room_type, capacity, price_per_night, quantity_available, total_quantity) VALUES (?,?,?,?,?,?)");

        for ($i = 1; $i <= 20; $i++) {
            $city = $cities[$i % count($cities)];
            $name = "$city Grand Hotel $i";
            $country = ($city === 'London' || $city === 'Munich') ? 'UK' : 'Country';
            $address = ($i * 10) . " Main Street";
            $postal = '1000' . ($i % 100);
            $stars = 3 + ($i % 3);
            $stmtH->execute([$name, $city, $country, $address, $postal, $stars, '14:00', '11:00', "Comfortable hotel in $city"]);
            $hotelId = $this->pdo->lastInsertId();

            // Add two room types per hotel
            $stmtR->execute([$hotelId, 'Standard', 2, 70 + ($i * 5) % 200, 10 + ($i % 5), 20 + ($i % 10)]);
            $stmtR->execute([$hotelId, 'Deluxe', 2, 120 + ($i * 6) % 350, 5 + ($i % 3), 10 + ($i % 8)]);
        }

        // Activities (20)
        $stmtA = $this->pdo->prepare("INSERT INTO activities (name, city, country, description, category, price, duration, max_participants, start_time, difficulty_level, language) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
        $categories = ['Visite','Excursion','Aventure','Atelier','Dégustation'];
        $languages = ['Français','Anglais','Español','Italiano'];

        for ($i = 1; $i <= 20; $i++) {
            $city = $cities[($i + 2) % count($cities)];
            $name = "Experience $city #$i";
            $category = $categories[$i % count($categories)];
            $price = 10 + ($i * 8) % 200;
            $duration = (1 + ($i % 5)) . 'h';
            $max = 10 + ($i % 50);
            $start = sprintf('%02d:00', 8 + ($i % 10));
            $diff = ['Facile','Moyen','Difficile'][$i % 3];
            $lang = $languages[$i % count($languages)];

            $stmtA->execute([$name, $city, 'Country', "A great activity in $city", $category, $price, $duration, $max, $start, $diff, $lang]);
        }
    }

    private function createTables() {
        $sql = file_get_contents(__DIR__ . '/../database/schema.sql');
        $this->pdo->exec($sql);
    }

    private function seedData() {
        // Données de test (SQLite)
        $now = date('Y-m-d H:i:s');

        // Users
        $stmtU = $this->pdo->prepare("INSERT OR IGNORE INTO users (username, email, password, first_name, last_name, role, created_at) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmtU->execute(['test', 'test@example.com', password_hash('test', PASSWORD_BCRYPT), 'Test', 'User', 'user', $now]);
        // Default Admin Account
        $stmtU->execute(['Admin', 'admin@reservonline.com', password_hash('Admin', PASSWORD_BCRYPT), 'Admin', 'System', 'admin', $now]);

        // Prepare data sets
        $airlines = ['Air France','British Airways','Lufthansa','KLM','Iberia','Delta','American Airlines','Emirates','Qatar Airways','Turkish Airlines'];
        $cities = ['Paris','London','New York','Berlin','Madrid','Rome','Lisbon','Amsterdam','Dubai','Istanbul','Tokyo','Sydney','Barcelona','Milan','Prague','Vienna','Copenhagen','Zurich','Brussels','Munich'];

        // Flights (20)
        $stmtF = $this->pdo->prepare("INSERT OR IGNORE INTO flights (flight_number, airline, departure_city, arrival_city, departure_date, arrival_date, departure_time, arrival_time, duration, price, seats_available, total_seats, aircraft_type, stops, baggage_allowance, created_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
        for ($i = 1; $i <= 20; $i++) {
            $airline = $airlines[$i % count($airlines)];
            $dep = $cities[$i % count($cities)];
            $arr = $cities[($i + 3) % count($cities)];
            $flight_number = strtoupper(substr(preg_replace('/[^A-Z]/','',$airline),0,2)) . sprintf('%03d', ($i * 7) % 1000);
            $depDateTime = date('Y-m-d H:i:s', strtotime("+" . ($i % 30 + 1) . " days +" . ($i % 6) . " hours"));
            $arrDateTime = date('Y-m-d H:i:s', strtotime($depDateTime . " +" . (1 + ($i % 10)) . " hours"));
            $departure_time = date('H:i', strtotime($depDateTime));
            $arrival_time = date('H:i', strtotime($arrDateTime));
            $duration = (1 + ($i % 10)) . 'h' . sprintf('%02d', ($i % 60));
            $price = 50 + ($i * 15) % 600;
            $seats = 30 + ($i * 3) % 120;
            $totalSeats = $seats + 100;
            $aircraft = ['Airbus A320','Boeing 737','Boeing 777','Airbus A330','Embraer 175'][$i % 5];
            $stops = $i % 3;
            $baggage = ($i % 2) ? '20kg' : '23kg';

            try {
                $stmtF->execute([$flight_number, $airline, $dep, $arr, $depDateTime, $arrDateTime, $departure_time, $arrival_time, $duration, $price, $seats, $totalSeats, $aircraft, $stops, $baggage, $now]);
            } catch (Exception $e) {
                // ignore
            }
        }

        // Hotels (20) + rooms
        $stmtH = $this->pdo->prepare("INSERT OR IGNORE INTO hotels (name, city, country, address, postal_code, stars_rating, check_in_time, check_out_time, description, created_at) VALUES (?,?,?,?,?,?,?,?,?,?)");
        $stmtR = $this->pdo->prepare("INSERT OR IGNORE INTO hotel_rooms (hotel_id, room_type, capacity, price_per_night, quantity_available, total_quantity) VALUES (?,?,?,?,?,?)");

        for ($i = 1; $i <= 20; $i++) {
            $city = $cities[$i % count($cities)];
            $name = "$city Grand Hotel $i";
            $country = ($city === 'London' || $city === 'Munich') ? 'UK' : 'Country';
            $address = ($i * 10) . " Main Street";
            $postal = '1000' . ($i % 100);
            $stars = 3 + ($i % 3);
            try {
                $stmtH->execute([$name, $city, $country, $address, $postal, $stars, '14:00', '11:00', "Comfortable hotel in $city", $now]);
                $hotelId = $this->pdo->lastInsertId();

                $stmtR->execute([$hotelId, 'Standard', 2, 70 + ($i * 5) % 200, 10 + ($i % 5), 20 + ($i % 10)]);
                $stmtR->execute([$hotelId, 'Deluxe', 2, 120 + ($i * 6) % 350, 5 + ($i % 3), 10 + ($i % 8)]);
            } catch (Exception $e) {
                // ignore duplicates / errors
            }
        }

        // Activities (20)
        $stmtA = $this->pdo->prepare("INSERT OR IGNORE INTO activities (name, city, country, description, category, price, duration, max_participants, start_time, difficulty_level, language, created_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");
        $categories = ['Visite','Excursion','Aventure','Atelier','Dégustation'];
        $languages = ['Français','Anglais','Español','Italiano'];

        for ($i = 1; $i <= 20; $i++) {
            $city = $cities[($i + 2) % count($cities)];
            $name = "Experience $city #$i";
            $category = $categories[$i % count($categories)];
            $price = 10 + ($i * 8) % 200;
            $duration = (1 + ($i % 5)) . 'h';
            $max = 10 + ($i % 50);
            $start = sprintf('%02d:00', 8 + ($i % 10));
            $diff = ['Facile','Moyen','Difficile'][$i % 3];
            $lang = $languages[$i % count($languages)];

            try {
                $stmtA->execute([$name, $city, 'Country', "A great activity in $city", $category, $price, $duration, $max, $start, $diff, $lang, $now]);
            } catch (Exception $e) {
                // ignore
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