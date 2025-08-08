-- Sample data for PatmoGPS database
USE patmogps_db;

-- Insert sample users
INSERT INTO users (username, email, password, subscription_plan, access_level) VALUES
('admin', 'admin@patmogps.co.tz', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'premium', 'admin'),
('john_doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'basic', 'user'),
('jane_smith', 'jane@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'premium', 'user'),
('patmo_demo', 'demo@patmogps.co.tz', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'premium', 'user');

-- Insert sample vehicles
INSERT INTO vehicles (user_id, vehicle_name, gps_device_id) VALUES
(2, 'Toyota Hiace - Bus 001', 'GPS_001'),
(2, 'Isuzu Truck - Delivery Van', 'GPS_002'),
(3, 'Land Cruiser - Office Vehicle', 'GPS_003'),
(3, 'Suzuki Swift - Personal Car', 'GPS_004'),
(4, 'Coaster Bus - Route 1', 'GPS_005'),
(4, 'Bajaj Tricycle - City Route', 'GPS_006');

-- Insert sample GPS data (recent tracking data)
INSERT INTO gps_data (vehicle_id, latitude, longitude, speed, timestamp) VALUES
-- Vehicle 1 (Toyota Hiace)
(1, -6.792354, 39.208328, 45.50, DATE_SUB(NOW(), INTERVAL 5 MINUTE)),
(1, -6.793421, 39.209876, 40.00, DATE_SUB(NOW(), INTERVAL 3 MINUTE)),
(1, -6.794123, 39.211234, 35.25, DATE_SUB(NOW(), INTERVAL 1 MINUTE)),

-- Vehicle 2 (Isuzu Truck)
(2, -6.816000, 39.288000, 60.00, DATE_SUB(NOW(), INTERVAL 10 MINUTE)),
(2, -6.817500, 39.290000, 55.00, DATE_SUB(NOW(), INTERVAL 8 MINUTE)),
(2, -6.819000, 39.292000, 50.00, DATE_SUB(NOW(), INTERVAL 6 MINUTE)),

-- Vehicle 3 (Land Cruiser)
(3, -6.774000, 39.244000, 80.00, DATE_SUB(NOW(), INTERVAL 15 MINUTE)),
(3, -6.775000, 39.245000, 75.00, DATE_SUB(NOW(), INTERVAL 12 MINUTE)),
(3, -6.776000, 39.246000, 70.00, DATE_SUB(NOW(), INTERVAL 9 MINUTE)),

-- Vehicle 4 (Suzuki Swift)
(4, -6.800000, 39.270000, 25.00, DATE_SUB(NOW(), INTERVAL 20 MINUTE)),
(4, -6.801000, 39.271000, 30.00, DATE_SUB(NOW(), INTERVAL 18 MINUTE)),
(4, -6.802000, 39.272000, 35.00, DATE_SUB(NOW(), INTERVAL 16 MINUTE)),

-- Vehicle 5 (Coaster Bus)
(5, -6.820000, 39.280000, 40.00, DATE_SUB(NOW(), INTERVAL 7 MINUTE)),
(5, -6.821000, 39.281000, 42.00, DATE_SUB(NOW(), INTERVAL 5 MINUTE)),
(5, -6.822000, 39.282000, 38.00, DATE_SUB(NOW(), INTERVAL 2 MINUTE)),

-- Vehicle 6 (Bajaj Tricycle)
(6, -6.790000, 39.250000, 15.00, DATE_SUB(NOW(), INTERVAL 25 MINUTE)),
(6, -6.791000, 39.251000, 18.00, DATE_SUB(NOW(), INTERVAL 22 MINUTE)),
(6, -6.792000, 39.252000, 20.00, DATE_SUB(NOW(), INTERVAL 19 MINUTE));

-- Insert sample alerts
INSERT INTO alerts (vehicle_id, alert_type, message) VALUES
(1, 'speed', 'Vehicle exceeded speed limit of 80 km/h on Bagamoyo Road'),
(2, 'maintenance', 'Vehicle due for scheduled maintenance - 15,000 km reached'),
(3, 'geofence', 'Vehicle has left designated operating area'),
(4, 'speed', 'Vehicle speeding detected - 90 km/h in 60 km/h zone'),
(5, 'maintenance', 'Engine temperature warning - immediate attention required'),
(6, 'geofence', 'Vehicle entered restricted zone - City Center');

-- Insert sample contact messages
INSERT INTO contacts (name, email, message) VALUES
('Michael Johnson', 'michael@transportltd.com', 'Interested in fleet management solutions for 25 vehicles. Please send pricing information.'),
('Sarah Wilson', 'sarah@logistics.co.tz', 'Need GPS tracking for delivery trucks operating in Dar es Salaam area.'),
('David Mwalimu', 'david@schoolbus.tz', 'Looking for student bus tracking system with parent notifications.'),
('Grace Mtandao', 'grace@hospitalcare.tz', 'Require ambulance tracking system with emergency features.'),
('Robert Shayo', 'robert@construction.co.tz', 'Heavy machinery tracking for construction sites needed.');

-- Update timestamps for more realistic data
UPDATE gps_data SET timestamp = DATE_SUB(NOW(), INTERVAL FLOOR(RAND()*60) MINUTE) WHERE id <= 6;
UPDATE alerts SET created_at = DATE_SUB(NOW(), INTERVAL FLOOR(RAND()*720) MINUTE) WHERE id <= 6;
