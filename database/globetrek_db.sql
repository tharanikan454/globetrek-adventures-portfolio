CREATE DATABASE IF NOT EXISTS globetrek_db;
USE globetrek_db;

DROP TABLE IF EXISTS login_history;
DROP TABLE IF EXISTS customer_queries;
DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS services;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  phone VARCHAR(30),
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','staff','user') NOT NULL DEFAULT 'user',
  status ENUM('active','blocked') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE services (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category ENUM('package','hotel','transport','guide') NOT NULL,
  title VARCHAR(150) NOT NULL,
  place VARCHAR(100) NOT NULL,
  description TEXT,
  price DECIMAL(10,2) DEFAULT 0,
  image VARCHAR(500),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  service_type ENUM('package','hotel','transport','guide') NOT NULL,
  customer_name VARCHAR(100) NOT NULL,
  phone VARCHAR(30),
  email VARCHAR(120),
  address TEXT,
  item_name VARCHAR(150) NOT NULL,
  travel_date DATE NULL,
  quantity INT DEFAULT 1,
  unit_price DECIMAL(10,2) DEFAULT 0,
  total_price DECIMAL(10,2) DEFAULT 0,
  status ENUM('pending','confirmed','completed','cancelled') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE customer_queries (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL,
  message TEXT NOT NULL,
  reply TEXT,
  status ENUM('new','answered') NOT NULL DEFAULT 'new',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE login_history (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  email VARCHAR(120),
  role VARCHAR(30),
  status VARCHAR(30),
  ip_address VARCHAR(60),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Default accounts excluded. Create a local account through registration.

INSERT INTO services (category, title, place, description, price, image) VALUES
('package', 'Anuradhapura Heritage Tour', 'Anuradhapura', '3 days ancient city trip.', 68000, 'https://upload.wikimedia.org/wikipedia/commons/thumb/a/ad/Ruwanwelisaya_Stupa_Anuradhapura.jpg/960px-Ruwanwelisaya_Stupa_Anuradhapura.jpg'),
('package', 'Colombo City Tour', 'Colombo', '2 days city experience.', 42000, 'https://upload.wikimedia.org/wikipedia/commons/9/9f/Skyline_of_colombo_beira_lake.jpg'),
('package', 'Kandy Culture Tour', 'Kandy', 'Temple, lake, and cultural show.', 54000, 'https://upload.wikimedia.org/wikipedia/commons/f/fb/Kandy_Lake_-_Temple_of_the_Tooth.jpg'),
('package', 'Nuwara Eliya Tea Tour', 'Nuwara Eliya', 'Tea estates and cool climate.', 66000, 'https://upload.wikimedia.org/wikipedia/commons/a/a5/Sri_Lanka%2C_Tea_plantations%2C_Nuwara_Eliya.jpg'),
('package', 'Badulla Nature Tour', 'Badulla', 'Waterfalls and mountain views.', 63000, 'https://upload.wikimedia.org/wikipedia/commons/0/00/Dunhinda_Falls.jpg'),
('package', 'Galle Coastal Tour', 'Galle', 'Fort, lighthouse, and beaches.', 60000, 'https://upload.wikimedia.org/wikipedia/commons/b/b0/Galle_Fort_Lighthouse.jpg'),
('hotel', 'Anuradhapura Heritage Stay', 'Anuradhapura', 'Simple heritage stay near the ancient city.', 48000, 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=900&q=80'),
('hotel', 'Colombo City Hotel', 'Colombo', 'Modern city hotel.', 63000, 'https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?auto=format&fit=crop&w=900&q=80'),
('hotel', 'Kandy Lake Resort', 'Kandy', 'Stay near Kandy Lake.', 57000, 'https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=900&q=80'),
('hotel', 'Nuwara Eliya Tea Resort', 'Nuwara Eliya', 'Cool hill country stay.', 69000, 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?auto=format&fit=crop&w=900&q=80'),
('hotel', 'Badulla Mountain Stay', 'Badulla', 'Mountain and nature stay.', 54000, 'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=900&q=80'),
('hotel', 'Galle Beach Resort', 'Galle', 'Coastal resort stay.', 72000, 'https://images.unsplash.com/photo-1582719508461-905c673771fd?auto=format&fit=crop&w=900&q=80'),
('transport', 'Anuradhapura Family Van', 'Anuradhapura', 'Van for ancient city trip.', 42000, 'https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?auto=format&fit=crop&w=900&q=80'),
('transport', 'Colombo City Car', 'Colombo', 'Car for city travel.', 24000, 'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=900&q=80'),
('transport', 'Kandy Private Car', 'Kandy', 'Car for cultural trip.', 30000, 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=900&q=80'),
('transport', 'Hill Country Van', 'Nuwara Eliya', 'Van for mountain routes.', 45000, 'https://images.unsplash.com/photo-1504215680853-026ed2a45def?auto=format&fit=crop&w=900&q=80'),
('transport', 'Badulla Mountain Van', 'Badulla', 'Van for waterfall trip.', 39000, 'https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?auto=format&fit=crop&w=900&q=80'),
('transport', 'Galle Coastal Car', 'Galle', 'Car for coastal trip.', 27000, 'https://images.unsplash.com/photo-1503736334956-4c8f8e92946d?auto=format&fit=crop&w=900&q=80'),
('guide', 'Anuradhapura Guide', 'Anuradhapura', 'Visit Ruwanwelisaya, Sri Maha Bodhi, ancient ruins, and museums.', 12000, 'https://upload.wikimedia.org/wikipedia/commons/thumb/a/ad/Ruwanwelisaya_Stupa_Anuradhapura.jpg/960px-Ruwanwelisaya_Stupa_Anuradhapura.jpg'),
('guide', 'Colombo Guide', 'Colombo', 'Visit Galle Face, Pettah Market, Gangaramaya Temple, and city shops.', 10000, 'https://upload.wikimedia.org/wikipedia/commons/9/9f/Skyline_of_colombo_beira_lake.jpg'),
('guide', 'Kandy Guide', 'Kandy', 'Visit Temple of the Tooth, Kandy Lake, and cultural shows.', 11000, 'https://upload.wikimedia.org/wikipedia/commons/f/fb/Kandy_Lake_-_Temple_of_the_Tooth.jpg'),
('guide', 'Nuwara Eliya Guide', 'Nuwara Eliya', 'Visit tea estates, Gregory Lake, Victoria Park, and waterfalls.', 13000, 'https://upload.wikimedia.org/wikipedia/commons/a/a5/Sri_Lanka%2C_Tea_plantations%2C_Nuwara_Eliya.jpg'),
('guide', 'Badulla Guide', 'Badulla', 'Visit Dunhinda Falls, mountain viewpoints, and quiet nature places.', 12500, 'https://upload.wikimedia.org/wikipedia/commons/0/00/Dunhinda_Falls.jpg'),
('guide', 'Galle Guide', 'Galle', 'Visit Galle Fort, lighthouse, beaches, cafes, and old streets.', 11500, 'https://upload.wikimedia.org/wikipedia/commons/b/b0/Galle_Fort_Lighthouse.jpg');
