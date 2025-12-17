-- Base de données SQLite pour Réserv Online
-- Schema complet avec données de test

-- Utilisateurs
CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    first_name VARCHAR(50),
    last_name VARCHAR(50),
    phone VARCHAR(20),
    address VARCHAR(255),
    city VARCHAR(50),
    postal_code VARCHAR(10),
    country VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Vols
CREATE TABLE IF NOT EXISTS flights (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    flight_number VARCHAR(10) UNIQUE NOT NULL,
    airline VARCHAR(50) NOT NULL,
    departure_city VARCHAR(50) NOT NULL,
    arrival_city VARCHAR(50) NOT NULL,
    departure_date DATETIME NOT NULL,
    arrival_date DATETIME NOT NULL,
    departure_time VARCHAR(5),
    arrival_time VARCHAR(5),
    duration VARCHAR(10),
    price DECIMAL(10, 2) NOT NULL,
    seats_available INTEGER NOT NULL,
    total_seats INTEGER NOT NULL,
    aircraft_type VARCHAR(50),
    stops INTEGER DEFAULT 0,
    baggage_allowance VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Hôtels
CREATE TABLE IF NOT EXISTS hotels (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(100) NOT NULL,
    city VARCHAR(50) NOT NULL,
    country VARCHAR(50) NOT NULL,
    address VARCHAR(255),
    postal_code VARCHAR(10),
    stars_rating INTEGER DEFAULT 3,
    check_in_time VARCHAR(5) DEFAULT '14:00',
    check_out_time VARCHAR(5) DEFAULT '11:00',
    phone VARCHAR(20),
    email VARCHAR(100),
    website VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Chambres d'hôtel
CREATE TABLE IF NOT EXISTS hotel_rooms (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    hotel_id INTEGER NOT NULL,
    room_type VARCHAR(50) NOT NULL,
    capacity INTEGER NOT NULL,
    price_per_night DECIMAL(10, 2) NOT NULL,
    quantity_available INTEGER NOT NULL,
    total_quantity INTEGER NOT NULL,
    amenities TEXT,
    FOREIGN KEY (hotel_id) REFERENCES hotels(id) ON DELETE CASCADE
);

-- Activités
CREATE TABLE IF NOT EXISTS activities (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(100) NOT NULL,
    city VARCHAR(50) NOT NULL,
    country VARCHAR(50) NOT NULL,
    description TEXT,
    category VARCHAR(50),
    price DECIMAL(10, 2) NOT NULL,
    duration VARCHAR(20),
    max_participants INTEGER,
    start_time VARCHAR(5),
    difficulty_level VARCHAR(20),
    language VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Panier
CREATE TABLE IF NOT EXISTS cart_items (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    item_type VARCHAR(20) NOT NULL,
    reference_id INTEGER NOT NULL,
    quantity INTEGER DEFAULT 1,
    price DECIMAL(10, 2) NOT NULL,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Réservations
CREATE TABLE IF NOT EXISTS bookings (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    booking_type VARCHAR(50),
    reference_number VARCHAR(20) UNIQUE NOT NULL,
    status VARCHAR(20) DEFAULT 'pending',
    total_price DECIMAL(10, 2) NOT NULL,
    payment_status VARCHAR(20) DEFAULT 'pending',
    booking_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Paiements
CREATE TABLE IF NOT EXISTS payments (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    booking_id INTEGER NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    payment_method VARCHAR(50),
    transaction_id VARCHAR(100),
    status VARCHAR(20) DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
);

-- Avis
CREATE TABLE IF NOT EXISTS reviews (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    review_type VARCHAR(20) NOT NULL,
    reference_id INTEGER NOT NULL,
    rating INTEGER NOT NULL,
    title VARCHAR(100),
    comment TEXT,
    verified_purchase BOOLEAN DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Données de test
INSERT INTO users (username, email, password, first_name, last_name) VALUES
('test', 'test@example.com', '$2y$10$YW3wMhqZlmCO2D8Y.f8k.eF0E1eWc5qX5X6Y7Z8N9A0b1C2D3e4F5', 'Test', 'User'),
('admin', 'admin@example.com', '$2y$10$YW3wMhqZlmCO2D8Y.f8k.eF0E1eWc5qX5X6Y7Z8N9A0b1C2D3e4F5', 'Admin', 'User');

INSERT INTO flights (flight_number, airline, departure_city, arrival_city, departure_date, arrival_date, departure_time, arrival_time, duration, price, seats_available, total_seats) VALUES
('AF123', 'Air France', 'Paris', 'Londres', '2025-12-25 10:00:00', '2025-12-25 12:00:00', '10:00', '12:00', '2h00', 150.00, 50, 100),
('BA456', 'British Airways', 'Londres', 'New York', '2025-12-26 14:00:00', '2025-12-26 20:00:00', '14:00', '20:00', '8h00', 650.00, 30, 150),
('LH789', 'Lufthansa', 'Berlin', 'Paris', '2025-12-24 09:30:00', '2025-12-24 11:30:00', '09:30', '11:30', '2h00', 120.00, 80, 120);

INSERT INTO hotels (name, city, country, address, postal_code, stars_rating) VALUES
('Le Marais Hotel', 'Paris', 'France', '75 Rue de Rivoli', '75001', 4),
('Thames Palace', 'Londres', 'UK', '123 Thames Street', 'EC1A 1BB', 5),
('Manhattan Grand', 'New York', 'USA', '456 5th Avenue', '10022', 5);

INSERT INTO hotel_rooms (hotel_id, room_type, capacity, price_per_night, quantity_available, total_quantity) VALUES
(1, 'Chambre Simple', 1, 89.00, 10, 20),
(1, 'Chambre Double', 2, 129.00, 15, 25),
(2, 'Chambre Deluxe', 2, 189.00, 8, 15),
(3, 'Suite Présidentielle', 4, 599.00, 2, 5);

INSERT INTO activities (name, city, country, description, category, price, duration, max_participants) VALUES
('Tour Eiffel', 'Paris', 'France', 'Visite guidée de la Tour Eiffel', 'Visite', 25.00, '2h', 50),
('Big Ben & Westminster', 'Londres', 'UK', 'Visite historique du centre de Londres', 'Visite', 35.00, '3h', 40),
('Times Square Experience', 'New York', 'USA', 'Découvrez Times Square et ses environs', 'Excursion', 40.00, '2h30', 60);
