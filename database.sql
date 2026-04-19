-- Barangay Information Management System Database Schema
-- Database: barangay_db
-- Barangay: Sikatuna, Guipos, Zamboanga Del Sur
-- Data Source: GIS.docx

CREATE DATABASE IF NOT EXISTS barangay_db;
USE barangay_db;

-- Users table (for login/authentication)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('admin', 'secretary', 'captain') DEFAULT 'secretary',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Officials table
CREATE TABLE IF NOT EXISTS officials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    position VARCHAR(100) NOT NULL,
    term_start YEAR,
    term_end YEAR,
    status ENUM('Active', 'Inactive') DEFAULT 'Active',
    contact_number VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Purok table
CREATE TABLE IF NOT EXISTS puroks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    purok_name VARCHAR(50) NOT NULL,
    households INT DEFAULT 0,
    households_with_water INT DEFAULT 0,
    households_doubtful_water INT DEFAULT 0,
    households_sanitation INT DEFAULT 0,
    households_unsanitary INT DEFAULT 0,
    households_flush_toilet INT DEFAULT 0,
    households_pit_latrine INT DEFAULT 0,
    households_solid_waste INT DEFAULT 0,
    households_complete_sanitation INT DEFAULT 0,
    government_employees INT DEFAULT 0,
    pca_hectares DECIMAL(10,2) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Purok Officials table
CREATE TABLE IF NOT EXISTS purok_officials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    purok_id INT NOT NULL,
    full_name VARCHAR(150) NOT NULL,
    position VARCHAR(50) NOT NULL,
    contact_number VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (purok_id) REFERENCES puroks(id) ON DELETE CASCADE
);

-- Demographics table
CREATE TABLE IF NOT EXISTS demographics (
    id INT AUTO_INCREMENT PRIMARY KEY,
    barangay_name VARCHAR(100) DEFAULT 'Sikatuna',
    municipality VARCHAR(100) DEFAULT 'Guipos',
    province VARCHAR(100) DEFAULT 'Zamboanga Del Sur',
    total_land_area_sqkm DECIMAL(10,2),
    distance_from_poblacion_km DECIMAL(10,2),
    total_population INT,
    male_population INT,
    female_population INT,
    total_households INT,
    households_owned INT,
    households_rented INT,
    households_shared INT,
    households_with_electricity INT,
    households_without_electricity INT,
    concrete_houses INT,
    semi_concrete_houses INT,
    wooden_houses INT,
    four_ps_beneficiaries INT DEFAULT 0,
    indigenous_peoples INT DEFAULT 0,
    persons_with_disabilities INT DEFAULT 0,
    senior_citizens INT DEFAULT 0,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Age distribution table
CREATE TABLE IF NOT EXISTS age_distribution (
    id INT AUTO_INCREMENT PRIMARY KEY,
    age_range VARCHAR(20) NOT NULL,
    female_count INT DEFAULT 0,
    male_count INT DEFAULT 0,
    total_count INT DEFAULT 0
);

-- Organizations table
CREATE TABLE IF NOT EXISTS organizations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    org_name VARCHAR(100) NOT NULL,
    member_count INT DEFAULT 0,
    description TEXT
);

-- Barangay Tanod table
CREATE TABLE IF NOT EXISTS barangay_tanod (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    badge_number INT,
    status ENUM('Active', 'Inactive') DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Lupong Tagapamayapa table
CREATE TABLE IF NOT EXISTS lupong_tagapamayapa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    position VARCHAR(50) DEFAULT 'Member',
    status ENUM('Active', 'Inactive') DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Barangay Health Workers table
CREATE TABLE IF NOT EXISTS health_workers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    position VARCHAR(100) NOT NULL,
    purok_assigned VARCHAR(50),
    contact_number VARCHAR(20),
    status ENUM('Active', 'Inactive') DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- School Staff - Elementary
CREATE TABLE IF NOT EXISTS school_staff_elementary (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    position VARCHAR(100) NOT NULL,
    school_name VARCHAR(100) DEFAULT 'Sikatuna Elementary School',
    status ENUM('Active', 'Inactive') DEFAULT 'Active'
);

-- School Staff - High School
CREATE TABLE IF NOT EXISTS school_staff_highschool (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    position VARCHAR(100) NOT NULL,
    school_name VARCHAR(100) DEFAULT 'Sikatuna National High School',
    status ENUM('Active', 'Inactive') DEFAULT 'Active'
);

-- Infrastructure table
CREATE TABLE IF NOT EXISTS infrastructure (
    id INT AUTO_INCREMENT PRIMARY KEY,
    facility_type VARCHAR(100) NOT NULL,
    quantity INT DEFAULT 0,
    description TEXT
);

-- Services table
CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    service_type VARCHAR(100) NOT NULL,
    quantity INT DEFAULT 0,
    description TEXT
);

-- Waste Management by Purok
CREATE TABLE IF NOT EXISTS waste_management (
    id INT AUTO_INCREMENT PRIMARY KEY,
    purok_id INT,
    burned INT DEFAULT 0,
    recycled INT DEFAULT 0,
    dumpsite INT DEFAULT 0,
    FOREIGN KEY (purok_id) REFERENCES puroks(id) ON DELETE CASCADE
);

-- ========================================
-- INSERT DATA FROM GIS.DOCX
-- ========================================

-- Default admin user (password: admin123)
INSERT INTO users (username, password, full_name, role) VALUES 
('admin', 'admin123', 'System Administrator', 'admin');

-- Demographics
INSERT INTO demographics (
    total_land_area_sqkm, distance_from_poblacion_km,
    total_population, male_population, female_population,
    total_households, households_owned, households_rented, households_shared,
    households_with_electricity, households_without_electricity,
    concrete_houses, semi_concrete_houses, wooden_houses,
    four_ps_beneficiaries, indigenous_peoples, persons_with_disabilities,
    senior_citizens
) VALUES (
    1.98, 2.55,
    432, 223, 209,
    104, 80, 10, 14,
    90, 14,
    35, 39, 30,
    24, 90, 23,
    31
);

-- Puroks with sanitation data
INSERT INTO puroks (purok_name, households, households_with_water, households_doubtful_water, 
    households_sanitation, households_unsanitary, households_flush_toilet, households_pit_latrine,
    households_solid_waste, households_complete_sanitation, government_employees, pca_hectares) VALUES
('Purok 1 (Lubi)', 45, 0, 3, 38, 5, 43, 0, 3, 1, 31, 15),
('Purok 2 (Cassava)', 38, 8, 15, 1, 10, 23, 2, 4, 1, 0, 15),
('Purok 3 (Mangga)', 30, 2, 1, 2, 22, 14, 3, 3, 6, 0, 10);

-- Age Distribution
INSERT INTO age_distribution (age_range, female_count, male_count, total_count) VALUES
('0 to 11 months', 4, 3, 7),
('1 to 2', 5, 6, 11),
('3 to 5', 11, 8, 17),
('6 to 12', 33, 52, 85),
('13 to 17', 15, 30, 45),
('18 to 59', 125, 135, 260),
('60 and above', 17, 16, 33);

-- Officials 2019-2023
INSERT INTO officials (full_name, position, term_start, term_end, status) VALUES
('Hon. Enecito A. Coterial', 'Punong Barangay', 2019, 2023, 'Inactive'),
('Hon. Dario L. Zita', 'Barangay Kagawad', 2019, 2023, 'Inactive'),
('Hon. Joanna Rose A. Etang', 'Barangay Kagawad', 2019, 2023, 'Inactive'),
('Hon. Norma S. Coterial', 'Barangay Kagawad', 2019, 2023, 'Inactive'),
('Hon. Victoriana R. Ordeniza', 'Barangay Kagawad', 2019, 2023, 'Inactive'),
('Hon. Constancio L. Almirante', 'Barangay Kagawad', 2019, 2023, 'Inactive'),
('Hon. Romeo L. Almirante', 'Barangay Kagawad', 2019, 2023, 'Inactive'),
('Hon. Romel E. Caballero', 'Barangay Kagawad', 2019, 2023, 'Inactive'),
('Hon. Rone Jay D. Zita', 'SK Chairman', 2019, 2023, 'Inactive'),
('Hon. Venecia L. Ramis', 'IPMR', 2019, 2023, 'Inactive'),
('Mrs. Justina Z. Sanchez', 'Barangay Secretary', 2019, 2023, 'Inactive'),
('Mrs. Geraldine E. Villaluz', 'Barangay Treasurer', 2019, 2023, 'Inactive');

-- Officials 2023-2026 (Current/Active)
INSERT INTO officials (full_name, position, term_start, term_end, status) VALUES
('Hon. Sofronia R. Avila', 'Punong Barangay', 2023, 2026, 'Active'),
('Hon. Joanna Rose A. Etang', 'Barangay Kagawad', 2023, 2026, 'Active'),
('Hon. Pedro A. Zita', 'Barangay Kagawad', 2023, 2026, 'Active'),
('Hon. Victoriana R. Ordeniza', 'Barangay Kagawad', 2023, 2026, 'Active'),
('Hon. Jovelyn C. Ordaneza', 'Barangay Kagawad', 2023, 2026, 'Active'),
('Hon. Romeo L. Almirante', 'Barangay Kagawad', 2023, 2026, 'Active'),
('Hon. Norma S. Coterial', 'Barangay Kagawad', 2023, 2026, 'Active'),
('Hon. Alan Z. Ortiz', 'Barangay Kagawad', 2023, 2026, 'Active'),
('Hon. Junjie E. Acalain', 'SK Chairman', 2023, 2026, 'Active'),
('Hon. Venecia L. Ramis', 'IPMR', 2023, 2026, 'Active'),
('Mrs. Marcela O. Lago', 'Barangay Secretary', 2023, 2026, 'Active'),
('Mrs. Maricel P. Ramos', 'Barangay Treasurer', 2023, 2026, 'Active');

-- Purok 1 Officials
INSERT INTO purok_officials (purok_id, full_name, position) VALUES
(1, 'Teresita Z. Malindang', 'President'),
(1, 'Romoe Z. Sanchez', 'Vice President'),
(1, 'Maria Aurea C. Santos', 'Secretary'),
(1, 'Jissa C. Zita', 'Treasurer'),
(1, 'Marcela O. Lago', 'Auditor'),
(1, 'Rico O. Caballero', 'P.I.O'),
(1, 'Janeth R. Zita', 'P.I.O');

-- Purok 2 Officials
INSERT INTO purok_officials (purok_id, full_name, position) VALUES
(2, 'Mario Oyangorin', 'President'),
(2, 'Felmor Villaluz', 'Vice President'),
(2, 'Josephine L. Pangaral', 'Secretary'),
(2, 'Marissa Neri', 'Treasurer'),
(2, 'Novape Panibio', 'Auditor'),
(2, 'Anel Neri', 'Sgt. At Arms'),
(2, 'Noel Albor', 'P.I.O');

-- Purok 3 Officials
INSERT INTO purok_officials (purok_id, full_name, position) VALUES
(3, 'Estrella C. Rubia', 'President'),
(3, 'Ronilo Calago', 'Vice President'),
(3, 'Roselyn Sarmiento', 'Secretary'),
(3, 'Rovilin Rubia', 'Treasurer'),
(3, 'Jenalyn Carpentero', 'Auditor'),
(3, 'Socorro Bustamante', 'P.I.O'),
(3, 'Helen Tinay', 'P.I.O');

-- Organizations
INSERT INTO organizations (org_name, member_count) VALUES
('Senior Citizens', 31),
('Kalipi', 34),
('4Ps', 33),
('Farmers', 39),
('PCA', 33);

-- Barangay Tanod
INSERT INTO barangay_tanod (full_name) VALUES
('Jimmy F. Rubia'),
('Jemar Rubia'),
('Pablo Anero'),
('Marlon Baculio'),
('Eladio Y. Neri'),
('Marjun Relatado'),
('Romeo Z. Sanchez'),
('Felix Anero'),
('Noel P. Lago'),
('Arsenio Zita');

-- Lupong Tagapamayapa
INSERT INTO lupong_tagapamayapa (full_name) VALUES
('Ronald Ramos'),
('Janice Ortiz'),
('Rina Busadre'),
('Aninias Rubia'),
('Teresita Malindang'),
('Feliciano Ordeniza'),
('Tezanica Casas'),
('Mario Oyangorin'),
('Junissa Suarez'),
('Felix Ortiz');

-- Barangay Health Workers
INSERT INTO health_workers (full_name, position, purok_assigned) VALUES
('Jenelyn C. Aniro', 'BHW', 'Purok 1 (Lubi)'),
('Junissa S. Suarez', 'BHW', 'Purok 2 (Cassava)'),
('Roselyn S. Jutag', 'BHW', 'Purok 3 (Mangga)'),
('Anna Rose T. Anero', 'BNS', NULL),
('Mary Ann D. Caballero', 'BS1', NULL);

-- Elementary School Staff
INSERT INTO school_staff_elementary (full_name, position) VALUES
('Mr. Roel Yuson', 'School Head'),
('Mrs. Emilyn S. Orbita', 'Kinder Adviser'),
('Cheriphen T. Bondiongan', 'Grade 1-2 Adviser'),
('Mrs. Joan G. Yagao', 'Grade 3-4 Adviser'),
('Mrs. Jogereen G. Legare', 'Grade 5-6 Adviser'),
('Honey Lyn G. Fiel', 'Subject Teacher');

-- High School Staff
INSERT INTO school_staff_highschool (full_name, position) VALUES
('Elvie P. Magarao', 'Principal'),
('Rizel Acopen', 'Grade 7 Adviser'),
('Shara Ormelon', 'Grade 8 Adviser'),
('Radeya Taudel', 'Grade 9 Adviser'),
('Ermie Grace Camposo', 'Grade 10 Adviser'),
('Airen Campomanis', 'Subject Teacher'),
('Bernadeth Abarquez', 'Subject Teacher'),
('Elizabeth Cullamar', 'Subject Teacher'),
('Elvie Dela Torre', 'Subject Teacher');

-- Infrastructure
INSERT INTO infrastructure (facility_type, quantity) VALUES
('Covered Court', 1),
('Barangay Hall', 1),
('Multipurpose Building', 1),
('Evacuation Center', 1),
('Public Schools', 2),
('Churches', 3),
('Barangay Health Center', 1),
('Outpost', 0);

-- Services
INSERT INTO services (service_type, quantity) VALUES
('Covered Court', 1),
('Barangay Hall', 1),
('GAD Office', 1);

-- Land and Water Forms
INSERT INTO infrastructure (facility_type, quantity, description) VALUES
('Valley', 0, 'Land formation'),
('Spring', 0, 'Water formation'),
('Cliff', 0, 'Land formation'),
('Falls', 0, 'Water formation'),
('Plain', 0, 'Land formation'),
('Creek', 0, 'Water formation');
