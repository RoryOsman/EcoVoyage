-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 06, 2026 at 07:04 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ecovoyage`
--

-- --------------------------------------------------------

--
-- Table structure for table `addons`
--

CREATE TABLE `addons` (
  `addon_id` int(11) NOT NULL,
  `tour_version_id` int(11) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `price` decimal(8,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `addons`
--

INSERT INTO `addons` (`addon_id`, `tour_version_id`, `name`, `price`) VALUES
(1, 1, 'Night jungle walk', 49.99),
(2, 1, 'Photography package', 89.00),
(3, 4, 'Cable car ticket', 25.00),
(4, 5, 'Cooking class', 60.00),
(5, 6, 'Camel ride add-on', 60.00),
(6, 8, 'Private jeep upgrade', 150.00),
(7, 10, 'Helicopter scenic flight', 350.00),
(8, 13, 'Coffee tasting tour', 30.00),
(9, 15, 'Glacier kayak add-on', 200.00),
(10, 16, 'Underwater photography session', 120.00);

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `log_id` int(11) NOT NULL,
  `entity_type` varchar(50) DEFAULT NULL,
  `entity_id` int(11) DEFAULT NULL,
  `action` varchar(50) DEFAULT NULL,
  `field_changed` varchar(100) DEFAULT NULL,
  `old_value` text DEFAULT NULL,
  `new_value` text DEFAULT NULL,
  `changed_by` int(11) DEFAULT NULL,
  `changed_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`log_id`, `entity_type`, `entity_id`, `action`, `field_changed`, `old_value`, `new_value`, `changed_by`, `changed_at`) VALUES
(1, 'tour', 1, 'update', 'status', 'draft', 'active', 21, '2026-04-10 08:00:00'),
(2, 'guide', 16, 'update', 'sustainability_score', '90.00', '92.50', 21, '2026-05-15 11:00:00'),
(3, 'booking', 1, 'create', NULL, NULL, NULL, 1, '2026-06-20 14:00:00'),
(4, 'booking', 7, 'update', 'status', 'confirmed', 'completed', 16, '2026-05-30 12:00:00'),
(5, 'document', 1, 'update', 'status', 'pending', 'approved', 22, '2026-06-02 10:00:00'),
(6, 'tour', 5, 'create', NULL, NULL, NULL, 18, '2026-04-15 09:00:00'),
(7, 'booking', 8, 'update', 'status', 'confirmed', 'cancelled', 8, '2026-08-01 09:00:00'),
(8, 'field_report', 1, 'create', NULL, NULL, NULL, 16, '2026-05-01 12:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `booking_id` int(11) NOT NULL,
  `traveler_id` int(11) DEFAULT NULL,
  `guide_id` int(11) DEFAULT NULL,
  `tour_version_id` int(11) DEFAULT NULL,
  `carbon_offset` decimal(10,2) DEFAULT 0.00,
  `start_time` datetime DEFAULT NULL,
  `end_time` datetime DEFAULT NULL,
  `total_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('pending','payment_pending','confirmed','declined','cancelled','completed') NOT NULL DEFAULT 'pending',
  `cancelled_at` datetime DEFAULT NULL,
  `selected_addons` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`selected_addons`)),
  `voucher_code` varchar(50) DEFAULT NULL,
  `force_majeure` tinyint(1) DEFAULT 0,
  `num_travelers` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`booking_id`, `traveler_id`, `guide_id`, `tour_version_id`, `carbon_offset`, `start_time`, `end_time`, `total_price`, `status`, `cancelled_at`, `selected_addons`, `voucher_code`, `force_majeure`, `num_travelers`) VALUES
(1, 1, 16, 1, 7.23, '2026-06-10 08:00:00', '2026-06-13 17:00:00', 1356.22, 'confirmed', NULL, '[\"Night jungle walk\"]', 'ECO2026-001', 0, 1),
(2, 2, 17, 4, 4.50, '2026-07-05 06:30:00', '2026-07-08 18:00:00', 924.00, 'confirmed', NULL, '[\"Cable car ticket\"]', 'ECO2026-002', 0, 2),
(3, 3, 18, 6, 20.00, '2026-09-01 10:00:00', '2026-09-06 14:00:00', 839.00, 'pending', NULL, '[]', 'ECO2026-003', 0, 1),
(4, 4, 19, 8, 15.00, '2026-06-20 07:00:00', '2026-06-25 12:00:00', 1260.00, 'confirmed', NULL, '[\"Private jeep upgrade\"]', 'ECO2026-004', 0, 2),
(5, 5, 20, 10, 18.00, '2026-08-15 09:00:00', '2026-08-22 16:00:00', 2200.00, 'payment_pending', NULL, '[\"Helicopter scenic flight\"]', 'ECO2026-005', 0, 1),
(6, 6, 18, 6, 20.00, '2026-07-10 10:00:00', '2026-07-15 14:00:00', 839.00, 'confirmed', NULL, '[]', 'ECO2026-006', 0, 1),
(7, 7, 19, 8, 15.00, '2026-05-25 07:00:00', '2026-05-30 12:00:00', 1260.00, 'completed', NULL, '[\"Private jeep upgrade\"]', 'ECO2026-007', 0, 2),
(8, 8, 17, 13, 8.50, '2026-08-10 08:00:00', '2026-08-15 17:00:00', 795.00, 'cancelled', '2026-08-01 09:00:00', '[\"Coffee tasting tour\"]', 'ECO2026-008', 0, 1),
(9, 9, 20, 15, 30.00, '2026-07-20 11:00:00', '2026-07-25 20:00:00', 3380.00, 'confirmed', NULL, '[\"Glacier kayak add-on\"]', 'ECO2026-009', 0, 1),
(10, 10, 16, 1, 7.23, '2026-06-15 08:00:00', '2026-06-18 17:00:00', 1356.22, 'payment_pending', NULL, '[]', 'ECO2026-010', 0, 1),
(11, 11, 19, 16, 10.00, '2026-06-01 07:30:00', '2026-06-05 15:00:00', 875.00, 'confirmed', NULL, '[]', 'ECO2026-011', 0, 3),
(12, 12, 17, 3, 0.00, '2026-05-10 09:00:00', '2026-05-13 12:00:00', 499.00, 'completed', NULL, '[]', 'ECO2026-012', 0, 1),
(13, 13, 16, 11, 15.00, '2026-07-01 08:00:00', '2026-07-05 18:00:00', 1565.00, 'confirmed', NULL, '[]', 'ECO2026-013', 0, 2),
(14, 14, 20, 14, 17.50, '2026-08-05 10:00:00', '2026-08-10 16:00:00', 692.50, 'pending', NULL, '[]', 'ECO2026-014', 0, 1),
(15, 15, 18, 7, 3.25, '2026-09-10 08:00:00', '2026-09-15 14:00:00', 453.25, 'confirmed', NULL, '[]', 'ECO2026-015', 0, 2),
(16, 1, 16, 12, 6.00, '2026-08-20 06:00:00', '2026-08-25 10:00:00', 1520.00, 'confirmed', NULL, '[]', 'ECO2026-016', 0, 1),
(17, 2, 17, 14, 6.50, '2026-07-15 08:30:00', '2026-07-20 17:00:00', 682.50, 'confirmed', NULL, '[]', 'ECO2026-017', 0, 1),
(18, 3, 18, 5, 12.00, '2026-06-25 09:00:00', '2026-06-28 18:00:00', 611.00, 'pending', NULL, '[\"Cooking class\"]', 'ECO2026-018', 0, 1),
(19, 4, 19, 9, 7.00, '2026-09-05 08:00:00', '2026-09-09 12:00:00', 357.00, 'payment_pending', NULL, '[]', 'ECO2026-019', 0, 1),
(20, 5, 20, 10, 18.00, '2026-06-05 09:00:00', '2026-06-10 16:00:00', 2200.00, 'cancelled', '2026-05-20 10:00:00', '[]', 'ECO2026-020', 0, 1),
(21, 6, 18, 6, 20.00, '2026-08-01 10:00:00', '2026-08-06 14:00:00', 839.00, 'confirmed', NULL, '[]', 'ECO2026-021', 0, 1),
(22, 7, 19, 8, 15.00, '2026-07-10 07:00:00', '2026-07-15 12:00:00', 1260.00, 'completed', NULL, '[]', 'ECO2026-022', 0, 3),
(23, 8, 17, 3, 0.00, '2026-06-15 09:00:00', '2026-06-18 12:00:00', 499.00, 'confirmed', NULL, '[]', 'ECO2026-023', 0, 1),
(24, 9, 20, 15, 30.00, '2026-08-25 11:00:00', '2026-08-30 20:00:00', 3380.00, 'payment_pending', NULL, '[]', 'ECO2026-024', 0, 1),
(25, 10, 16, 11, 15.00, '2026-07-05 08:00:00', '2026-07-10 18:00:00', 1565.00, 'confirmed', NULL, '[]', 'ECO2026-025', 0, 2);

-- --------------------------------------------------------

--
-- Table structure for table `briefings`
--

CREATE TABLE `briefings` (
  `id` int(11) NOT NULL,
  `tour_type` varchar(30) NOT NULL,
  `safety_text` text NOT NULL,
  `environmental_text` text NOT NULL,
  `equipment_text` text NOT NULL,
  `emergency_contact` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `briefings`
--

INSERT INTO `briefings` (`id`, `tour_type`, `safety_text`, `environmental_text`, `equipment_text`, `emergency_contact`) VALUES
(1, 'eco_adventure', 'Stay with your guide at all times. Life jackets must be worn during water activities. Stay hydrated – drink only purified water provided by the tour.', 'Carry out all trash. Use biodegradable soap. Do not disturb wildlife. Stay on marked trails.', 'Comfortable walking shoes, reusable water bottle, insect repellent, rain jacket.', 'Local emergency: 911. Guide contact: provided on your voucher.'),
(2, 'wildlife_safari', 'Keep a safe distance from animals. Never feed wildlife. Follow the guide’s instructions during game drives.', 'No single-use plastics. Stay in the vehicle during safaris. Do not pick plants or collect souvenirs.', 'Binoculars, camera with zoom lens, neutral-coloured clothing, sun hat, sunscreen.', 'Park ranger: 123-456-789. Guide contact: on your voucher.'),
(3, 'hiking_trekking', 'Check weather conditions before departure. Carry a first-aid kit. Inform someone of your route.', 'Stick to marked trails. Pack out all rubbish. Use existing campsites where available.', 'Sturdy hiking boots, layered clothing, map/GPS, headlamp, extra food and water.', 'Mountain rescue: 112. Guide contact: see voucher.'),
(4, 'marine_coastal', 'Always wear a life jacket during boat trips. Be aware of tides and currents. Do not touch coral or marine life.', 'Use reef-safe sunscreen. Avoid single-use plastics. Participate in beach clean-ups.', 'Swimsuit, towel, snorkeling gear (provided), water shoes.', 'Coast guard: 112. Guide contact: on your voucher.'),
(5, 'cultural_immersion', 'Respect local customs and traditions. Dress modestly when required. Ask permission before photographing people.', 'Support local artisans by buying handicrafts. Minimise waste. Use public transport where possible.', 'Light clothing, comfortable walking shoes, camera, open mind.', 'Local police: 112. Guide contact: provided on your voucher.'),
(6, 'volunteer_conservation', 'Follow safety instructions for tools and equipment. Stay with the group. Wear appropriate protective gear.', 'Leave no trace. Recycle all possible materials. Protect the habitats you are helping to restore.', 'Work gloves, sturdy boots, long pants, reusable water bottle.', 'Emergency: 112. Project coordinator: on your voucher.'),
(7, 'photography_expedition', 'Pack extra batteries and memory cards. Protect equipment from weather. Be mindful of your surroundings while setting up shots.', 'Do not disturb wildlife for photos. Stay on established paths. Use silent/quiet settings where possible.', 'Camera body, various lenses, tripod, weatherproof bag, cleaning kit.', 'Guide contact: on your voucher.'),
(8, 'custom', 'Safety guidelines vary by custom tour. Consult your personalised itinerary.', 'Follow the specific environmental guidelines provided in your custom itinerary.', 'Equipment needs will be detailed in your custom itinerary.', 'Emergency contacts will be provided in your custom itinerary.');

-- --------------------------------------------------------

--
-- Table structure for table `documents`
--

CREATE TABLE `documents` (
  `doc_id` int(11) NOT NULL,
  `entity_type` varchar(20) NOT NULL,
  `entity_id` int(11) NOT NULL,
  `doc_type` varchar(30) NOT NULL,
  `file_path` varchar(500) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'pending',
  `issued_date` date DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `reviewed_by` int(11) DEFAULT NULL,
  `reviewed_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `documents`
--

INSERT INTO `documents` (`doc_id`, `entity_type`, `entity_id`, `doc_type`, `file_path`, `status`, `issued_date`, `expiry_date`, `reviewed_by`, `reviewed_at`) VALUES
(1, 'guide_language', 1, 'language_cert', '/uploads/certificates/portuguese_cert_16.pdf', 'pending', '2025-06-01', NULL, 21, '2025-06-02 10:00:00'),
(2, 'guide_language', 2, 'language_cert', '/uploads/certificates/english_cert_16.pdf', 'pending', '2025-06-01', NULL, 21, '2025-06-02 10:00:00'),
(3, 'guide_language', 3, 'language_cert', '/uploads/certificates/french_cert_17.pdf', 'pending', '2025-07-10', NULL, 22, '2025-07-11 11:00:00'),
(4, 'guide_language', 4, 'language_cert', '/uploads/certificates/english_cert_17.pdf', 'pending', '2025-07-10', NULL, 22, '2025-07-11 11:00:00'),
(5, 'guide_language', 5, 'language_cert', '/uploads/certificates/arabic_cert_18.pdf', 'approved', '2025-08-20', NULL, 21, '2025-08-21 09:00:00'),
(6, 'guide_language', 6, 'language_cert', '/uploads/certificates/english_cert_18.pdf', 'approved', '2025-08-20', NULL, 21, '2025-08-21 09:00:00'),
(7, 'guide_language', 7, 'language_cert', '/uploads/certificates/hindi_cert_19.pdf', 'approved', '2025-09-15', NULL, 23, '2025-09-16 10:00:00'),
(8, 'guide_language', 8, 'language_cert', '/uploads/certificates/english_cert_19.pdf', 'approved', '2025-09-15', NULL, 23, '2025-09-16 10:00:00'),
(9, 'guide_language', 9, 'language_cert', '/uploads/certificates/russian_cert_20.pdf', 'approved', '2025-10-01', NULL, 22, '2025-10-02 08:00:00'),
(10, 'guide_language', 10, 'language_cert', '/uploads/certificates/english_cert_20.pdf', 'approved', '2025-10-01', NULL, 22, '2025-10-02 08:00:00'),
(11, 'guide_cert', 16, 'Rainforest Alliance', '/uploads/certifications/rainforest_16.pdf', 'approved', '2025-05-20', '2027-05-20', NULL, NULL),
(12, 'guide_cert', 17, 'Leave No Trace Master', '/uploads/certifications/lnat_master_17.pdf', 'approved', '2025-06-15', '2027-06-15', NULL, NULL),
(13, 'guide_cert', 18, 'Wilderness First Aid', '/uploads/certifications/wfa_18.pdf', 'pending', '2025-07-10', '2027-07-10', NULL, NULL),
(14, 'guide_cert', 19, 'BirdLife Conservation', '/uploads/certifications/birdlife_19.pdf', 'approved', '2025-08-10', '2027-08-10', NULL, NULL),
(15, 'guide_cert', 20, 'Arctic Nature Guide', '/uploads/certifications/arctic_guide_20.pdf', 'pending', '2025-09-01', '2027-09-01', NULL, NULL),
(16, 'tour', 2, 'indigenous_consent', '/uploads/consent/tour2_consent.pdf', 'pending', '2025-12-01', NULL, NULL, NULL),
(17, 'tour', 5, 'indigenous_consent', '/uploads/consent/tour5_consent.pdf', 'pending', '2025-12-15', NULL, NULL, NULL),
(18, 'tour', 8, 'indigenous_consent', '/uploads/consent/tour8_consent.pdf', 'pending', '2026-01-10', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `field_reports`
--

CREATE TABLE `field_reports` (
  `report_id` int(11) NOT NULL,
  `guide_id` int(11) DEFAULT NULL,
  `tour_id` int(11) DEFAULT NULL,
  `content_text` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `photo_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `field_reports`
--

INSERT INTO `field_reports` (`report_id`, `guide_id`, `tour_id`, `content_text`, `created_at`, `photo_path`) VALUES
(1, 16, 1, 'Amazon trip today saw pink river dolphins. Guests thrilled! Jungle trail is clear.', '2026-05-01 12:00:00', '/uploads/field_reports/report_16_1.jpg'),
(2, 17, 3, 'Alpine trek: Edelweiss blooming near Zugspitze. Trail condition excellent.', '2026-05-02 10:30:00', NULL),
(3, 18, 5, 'Tree planting progress in Sahara: 200 trees today. Solar panels operating well.', '2026-05-03 14:15:00', '/uploads/field_reports/report_18_5.jpg'),
(4, 19, 7, 'Tiger sighting at Ranthambore this morning! Great conservation talk with guests.', '2026-05-04 06:45:00', NULL),
(5, 20, 9, 'Kamchatka: Avacha volcano active but safe. Geyser Valley steaming. Amazing.', '2026-05-05 16:00:00', '/uploads/field_reports/report_20_9.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `guides`
--

CREATE TABLE `guides` (
  `guide_id` int(11) NOT NULL,
  `identity_verification_path` varchar(255) DEFAULT NULL,
  `verified_at` datetime DEFAULT NULL,
  `country_of_residence` varchar(100) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `years_of_experience` int(11) DEFAULT NULL,
  `join_date` date DEFAULT NULL,
  `status` varchar(20) DEFAULT 'pending',
  `sustainability_score` decimal(5,2) DEFAULT NULL,
  `cancellation_rate` decimal(5,2) DEFAULT NULL,
  `visibility_score` decimal(5,2) DEFAULT NULL,
  `badges` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`badges`)),
  `residency` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`residency`)),
  `pending_balance` decimal(10,2) DEFAULT 0.00,
  `available_balance` decimal(10,2) DEFAULT 0.00,
  `withdrawn_balance` decimal(10,2) DEFAULT 0.00,
  `strikes` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`strikes`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `guides`
--

INSERT INTO `guides` (`guide_id`, `identity_verification_path`, `verified_at`, `country_of_residence`, `bio`, `years_of_experience`, `join_date`, `status`, `sustainability_score`, `cancellation_rate`, `visibility_score`, `badges`, `residency`, `pending_balance`, `available_balance`, `withdrawn_balance`, `strikes`) VALUES
(16, '/uploads/ids/guide_16_id.pdf', '2025-06-01 10:00:00', 'Brazil', 'Passionate eco-guide with deep knowledge of the Amazon. Fluent in Portuguese and English.', 8, '2025-05-15', 'active', 92.50, 3.20, 88.00, '[\"Top Rated\", \"Eco Champion\"]', '{\"city\":\"Manaus\",\"region\":\"Amazonas\"}', 0.00, 1200.00, 300.00, NULL),
(17, '/uploads/ids/guide_17_id.pdf', '2025-07-10 14:30:00', 'France', 'Specialist in European alpine and coastal eco-tours. Love sharing sustainable practices.', 5, '2025-06-20', 'active', 88.75, 5.10, 76.50, '[\"Bird Expert\"]', '{\"city\":\"Chamonix\",\"region\":\"Haute-Savoie\"}', 0.00, 900.00, 200.00, NULL),
(18, '/uploads/ids/guide_18_id.pdf', '2025-08-20 09:00:00', 'Morocco', 'Desert and mountain guide with a focus on cultural immersion and low-impact travel.', 10, '2025-07-01', 'active', 95.00, 2.00, 92.00, '[\"Top Rated\", \"Eco Champion\", \"Cultural Ambassador\"]', '{\"city\":\"Marrakech\",\"region\":\"Marrakech-Safi\"}', 0.00, 1500.00, 500.00, NULL),
(19, '/uploads/ids/guide_19_id.pdf', '2025-09-15 11:45:00', 'India', 'Wildlife and nature guide in Ranthambore and Himalayan regions. Expert in bird watching.', 6, '2025-08-10', 'active', 90.00, 4.50, 85.00, '[\"Bird Expert\", \"Eco Certified\"]', '{\"city\":\"Sawai Madhopur\",\"region\":\"Rajasthan\"}', 0.00, 800.00, 100.00, NULL),
(20, '/uploads/ids/guide_20_id.pdf', '2025-10-01 08:15:00', 'Russia', 'Adventure guide in Kamchatka and Baikal regions. Promotes responsible fishing and hiking.', 7, '2025-09-05', 'active', 87.00, 6.00, 80.00, '[\"Adventure Pro\"]', '{\"city\":\"Petropavlovsk-Kamchatsky\",\"region\":\"Kamchatka Krai\"}', 0.00, 1100.00, 250.00, NULL),
(27, '/uploads/ids/guide_27_1778084077.pdf', NULL, 'Brazil', 'Travel isn’t just about places—it’s about stories. As your guide, I bring destinations to life with energy, knowledge, and a deep love for exploration.', 5, NULL, 'pending', NULL, NULL, NULL, '[]', '{\"city\":\"Brazil\",\"country\":\"Brazil\"}', 0.00, 0.00, 0.00, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `guide_languages`
--

CREATE TABLE `guide_languages` (
  `id` int(11) NOT NULL,
  `guide_id` int(11) DEFAULT NULL,
  `language` varchar(50) DEFAULT NULL,
  `proficiency_level` varchar(20) DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
  `certificates` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`certificates`)),
  `verified_by` int(11) DEFAULT NULL,
  `verified_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `guide_languages`
--

INSERT INTO `guide_languages` (`id`, `guide_id`, `language`, `proficiency_level`, `status`, `certificates`, `verified_by`, `verified_at`) VALUES
(1, 16, 'Portuguese', 'native', 'verified', NULL, NULL, NULL),
(2, 16, 'English', 'fluent', 'verified', NULL, NULL, NULL),
(3, 17, 'French', 'native', 'verified', NULL, NULL, NULL),
(4, 17, 'English', 'fluent', 'verified', NULL, NULL, NULL),
(5, 18, 'Arabic', 'native', 'verified', NULL, NULL, NULL),
(6, 18, 'English', 'fluent', 'verified', NULL, NULL, NULL),
(7, 19, 'Hindi', 'native', 'verified', NULL, NULL, NULL),
(8, 19, 'English', 'fluent', 'verified', NULL, NULL, NULL),
(9, 20, 'Russian', 'native', 'verified', NULL, NULL, NULL),
(10, 20, 'English', 'intermediate', 'verified', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `locations`
--

CREATE TABLE `locations` (
  `location_id` int(11) NOT NULL,
  `location_name` varchar(100) NOT NULL,
  `country` varchar(100) DEFAULT NULL,
  `region` varchar(100) DEFAULT NULL,
  `seasonal_rules` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`seasonal_rules`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `locations`
--

INSERT INTO `locations` (`location_id`, `location_name`, `country`, `region`, `seasonal_rules`) VALUES
(1, 'Manaus Jungle Base', 'Brazil', 'South America', '{\"best_season\":\"Jun-Nov\",\"rainy_season\":\"Dec-May\"}'),
(2, 'Monteverde Cloud Forest', 'Costa Rica', 'Central America', '{\"best_season\":\"Dec-Apr\",\"green_season\":\"May-Nov\"}'),
(3, 'Sahara Desert Edge', 'Morocco', 'Africa', '{\"best_season\":\"Oct-Mar\",\"hot_season\":\"Jun-Sep\"}'),
(4, 'Ranthambore National Park', 'India', 'Asia', '{\"best_season\":\"Oct-Mar\",\"monsoon\":\"Jul-Sep\"}'),
(5, 'Queenstown Adventure Hub', 'New Zealand', 'Oceania', '{\"best_season\":\"Nov-Apr\",\"winter\":\"Jun-Aug\"}'),
(6, 'Patagonia Wilderness', 'Argentina', 'South America', '{\"best_season\":\"Nov-Feb\",\"winter\":\"Jun-Aug\"}'),
(7, 'Borneo Rainforest', 'Malaysia', 'Asia', '{\"best_season\":\"Mar-Oct\",\"rainy_season\":\"Nov-Feb\"}'),
(8, 'Serengeti Plains', 'Tanzania', 'Africa', '{\"best_season\":\"Jun-Oct\",\"rainy_season\":\"Mar-May\"}'),
(9, 'Great Barrier Reef', 'Australia', 'Oceania', '{\"best_season\":\"Jun-Oct\",\"stinger_season\":\"Nov-May\"}'),
(10, 'Yellowstone National Park', 'USA', 'North America', '{\"best_season\":\"Jun-Sep\",\"winter\":\"Nov-Apr\"}'),
(11, 'Banff National Park', 'Canada', 'North America', '{\"best_season\":\"Jul-Sep\",\"winter\":\"Oct-May\"}'),
(12, 'Galapagos Islands', 'Ecuador', 'South America', '{\"best_season\":\"Dec-May\",\"dry_season\":\"Jun-Nov\"}'),
(13, 'Himalayan Base Camp', 'Nepal', 'Asia', '{\"best_season\":\"Mar-May\",\"monsoon\":\"Jun-Aug\"}'),
(14, 'Santorini Island', 'Greece', 'Europe', '{\"best_season\":\"Apr-Oct\",\"winter\":\"Nov-Mar\"}'),
(15, 'Kamchatka Peninsula', 'Russia', 'Europe/Asia', '{\"best_season\":\"Jul-Aug\",\"winter\":\"Sep-Jun\"}'),
(16, 'Bavarian Alps', 'Germany', 'Europe', '{\"best_season\":\"May-Oct\",\"winter\":\"Nov-Apr\"}'),
(17, 'Cape Town Coast', 'South Africa', 'Africa', '{\"best_season\":\"Oct-Apr\",\"winter\":\"May-Sep\"}'),
(18, 'Osaka Temples', 'Japan', 'Asia', '{\"best_season\":\"Mar-May\",\"summer\":\"Jun-Aug\"}'),
(19, 'Torres del Paine', 'Chile', 'South America', '{\"best_season\":\"Oct-Apr\",\"winter\":\"May-Sep\"}'),
(20, 'Grand Canyon', 'USA', 'North America', '{\"best_season\":\"Mar-May\",\"summer\":\"Jun-Aug\"}'),
(21, 'Selva Misionera', 'Argentina', 'South America', '{\"best_season\":\"Apr-Sep\",\"rainy_season\":\"Oct-Mar\"}'),
(22, 'Kerala Backwaters', 'India', 'Asia', '{\"best_season\":\"Sep-Mar\",\"monsoon\":\"Jun-Aug\"}'),
(23, 'Svalbard Archipelago', 'Norway', 'Europe', '{\"best_season\":\"Jun-Aug\",\"winter\":\"Oct-May\"}'),
(24, 'Danube Delta', 'Romania', 'Europe', '{\"best_season\":\"May-Sep\",\"winter\":\"Oct-Apr\"}'),
(25, 'Mount Kenya', 'Kenya', 'Africa', '{\"best_season\":\"Jan-Mar\",\"rainy_season\":\"Apr-May\"}');

-- --------------------------------------------------------

--
-- Table structure for table `offset_projects`
--

CREATE TABLE `offset_projects` (
  `project_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `cost_per_kg` decimal(5,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `offset_projects`
--

INSERT INTO `offset_projects` (`project_id`, `name`, `description`, `cost_per_kg`) VALUES
(1, 'Amazon Reforestation', 'Plant trees in the Brazilian Amazon.', 0.06),
(2, 'Solar for Schools', 'Install solar panels in rural Costa Rica.', 0.05),
(3, 'Mangrove Restoration', 'Restore mangroves in Southeast Asia.', 0.07);

-- --------------------------------------------------------

--
-- Table structure for table `platform_settings`
--

CREATE TABLE `platform_settings` (
  `id` int(11) NOT NULL,
  `platform_fee_percent` decimal(5,2) DEFAULT NULL,
  `local_tax_percent` decimal(5,2) DEFAULT NULL,
  `currency` varchar(3) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `platform_settings`
--

INSERT INTO `platform_settings` (`id`, `platform_fee_percent`, `local_tax_percent`, `currency`, `updated_at`) VALUES
(1, 10.00, 5.00, 'USD', '2026-04-01 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `regional_auditors`
--

CREATE TABLE `regional_auditors` (
  `auditor_id` int(11) NOT NULL,
  `assigned_region` varchar(100) DEFAULT NULL,
  `cv_path` varchar(255) DEFAULT NULL,
  `status` enum('under_review','active','suspended') NOT NULL DEFAULT 'under_review'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `regional_auditors`
--

INSERT INTO `regional_auditors` (`auditor_id`, `assigned_region`, `cv_path`, `status`) VALUES
(21, 'South America', '/uploads/cvs/auditor_21_cv.pdf', 'active'),
(22, 'Europe', '/uploads/cvs/auditor_22_cv.pdf', 'active'),
(23, 'Asia', '/uploads/cvs/auditor_23_cv.pdf', 'active'),
(32, 'Brazil', '/uploads/cvs/auditor_32_1778085705.pdf', 'under_review');

-- --------------------------------------------------------

--
-- Table structure for table `super_admins`
--

CREATE TABLE `super_admins` (
  `admin_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `super_admins`
--

INSERT INTO `super_admins` (`admin_id`) VALUES
(33);

-- --------------------------------------------------------

--
-- Table structure for table `tours`
--

CREATE TABLE `tours` (
  `tour_id` int(11) NOT NULL,
  `tour_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `guide_id` int(11) DEFAULT NULL,
  `location_id` int(11) DEFAULT NULL,
  `tour_type` enum('eco_adventure','wildlife_safari','hiking_trekking','marine_coastal','cultural_immersion','volunteer_conservation','photography_expedition','custom') DEFAULT NULL,
  `status` enum('active','draft','pending','inactive','rejected') NOT NULL DEFAULT 'draft',
  `tour_img_path` varchar(500) DEFAULT NULL,
  `carbon_footprint` decimal(8,2) DEFAULT NULL,
  `waste_management` tinyint(1) DEFAULT 0,
  `local_hiring` tinyint(1) DEFAULT NULL,
  `impact_tags` set('carbon_neutral','plastic_free','local_community','wildlife_protection','renewable_energy','zero_waste','sustainable_food','ocean_conservation','reforestation','fair_wage') CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL,
  `routes` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`routes`)),
  `consent_verified` tinyint(1) DEFAULT 0,
  `consent_doc_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tours`
--

INSERT INTO `tours` (`tour_id`, `tour_name`, `description`, `guide_id`, `location_id`, `tour_type`, `status`, `tour_img_path`, `carbon_footprint`, `waste_management`, `local_hiring`, `impact_tags`, `routes`, `consent_verified`, `consent_doc_id`) VALUES
(1, 'Amazon Jungle Expedition', 'An immersive eco-adventure deep in the Amazon basin. Kayak, hike, and learn about rainforest conservation.', 16, 1, 'eco_adventure', 'active', '/uploads/tour_images/amazon_jungle.jpg', 120.50, 1, 1, 'carbon_neutral,local_community,zero_waste', '[\"Start at Manaus port\",\"Paddle through igarapés\",\"Jungle camp overnight\",\"Hike to waterfall\",\"Return\"]', 0, NULL),
(2, 'Capoeira & Candomblé Immersion', 'Experience Afro-Brazilian culture in Salvador. Participate in workshops and visit sacred sites.', 16, 1, 'cultural_immersion', 'active', '/uploads/tour_images/capoeira_salvador.jpg', 85.00, 1, 1, 'local_community', '[\"Arrival in Salvador\",\"Capoeira class\",\"Candomblé ceremony visit\",\"Historic Pelourinho tour\",\"Farewell dinner\"]', 1, 16),
(3, 'Alpine Eco-Trekking', 'Trek through the Bavarian Alps with a focus on low-impact hiking and alpine ecology.', 17, 16, 'hiking_trekking', 'active', '/uploads/tour_images/alpine_trek.jpg', 95.00, 1, 1, 'plastic_free,zero_waste', '[\"Start in Garmisch-Partenkirchen\",\"Day 1: Eibsee\",\"Day 2: Zugspitze area\",\"Day 3: Partnachklamm\",\"Return\"]', 0, NULL),
(4, 'Provence Lavender Tour', 'Bike through lavender fields and visit organic farms in Provence. Learn about sustainable agriculture.', 17, NULL, 'eco_adventure', 'pending', '/uploads/tour_images/provence_lavender.jpg', 40.00, 1, 1, 'carbon_neutral,sustainable_food', '[\"Avignon start\",\"Sénanque Abbey\",\"Lavender museum\",\"Organic wine tasting\",\"Return to Avignon\"]', 0, NULL),
(5, 'Sahara Desert Conservation', 'Join a volunteer conservation project in the Moroccan Sahara. Help plant drought-resistant trees.', 18, 3, 'volunteer_conservation', 'active', '/uploads/tour_images/sahara_conservation.jpg', 200.30, 1, 1, 'local_community,renewable_energy,zero_waste', '[\"Ouarzazate camp\",\"Tree planting area\",\"Solar field visit\",\"Nomad community lunch\",\"Return\"]', 1, 17),
(6, 'Moroccan Medinas & Spices', 'Explore the ancient medinas of Fez and Marrakech, learning about traditional crafts and sustainable tourism.', 18, 3, 'cultural_immersion', 'active', '/uploads/tour_images/moroccan_medinas.jpg', 65.00, 1, 1, 'plastic_free,local_community', '[\"Fez medina tour\",\"Pottery workshop\",\"Spice market visit\",\"Marrakech Jardin Majorelle\",\"Return\"]', 0, NULL),
(7, 'Tiger Trail of Ranthambore', 'Wildlife safari in Ranthambore National Park with expert naturalists. Learn about tiger conservation.', 19, 4, 'wildlife_safari', 'active', '/uploads/tour_images/ranthambore_tiger.jpg', 150.00, 1, 1, 'local_community,wildlife_protection', '[\"Arrival at camp\",\"Morning safari\",\"Nature walk\",\"Afternoon safari\",\"Departure\"]', 0, NULL),
(8, 'Himalayan Village Homestay', 'Live with a local family in a Himalayan village. Help with daily tasks and learn about mountain ecology.', 19, 13, 'cultural_immersion', 'active', '/uploads/tour_images/himalayan_homestay.jpg', 110.00, 1, 1, 'local_community,zero_waste', '[\"Kathmandu to village\",\"Village orientation\",\"Farm work\",\"Hike to viewpoint\",\"Cultural evening\",\"Return\"]', 1, 18),
(9, 'Kamchatka Volcano Trek', 'Trek across the Kamchatka Peninsula, visiting active volcanoes and pristine wilderness.', 20, 15, 'hiking_trekking', 'active', '/uploads/tour_images/kamchatka_volcano.jpg', 180.00, 0, 1, 'plastic_free,renewable_energy', '[\"Petropavlovsk start\",\"Avacha volcano base\",\"Summit day\",\"Geyser Valley\",\"Return\"]', 0, NULL),
(10, 'Baikal Ice Fishing & Eco-Lodge', 'Winter adventure on frozen Lake Baikal. Ice fishing, dog sledding, and stay at an eco-lodge.', 20, 15, 'eco_adventure', 'active', '/uploads/tour_images/baikal_ice.jpg', 130.00, 1, 1, 'local_community,sustainable_food', '[\"Irkutsk transfer\",\"Eco-lodge check-in\",\"Ice fishing\",\"Dog sledding\",\"Farewell\"]', 0, NULL),
(11, 'Patagonia Glacier Trek', 'Trek on the Perito Moreno glacier and explore the pristine Patagonian wilderness.', 16, 6, 'hiking_trekking', 'active', '/uploads/tour_images/patagonia_glacier.jpg', 175.00, 1, 1, 'carbon_neutral,zero_waste', '[\"El Calafate start\",\"Glacier trek\",\"Camp in Los Glaciares\",\"Boat trip\",\"Return\"]', 0, NULL),
(12, 'Costa Rica Birding Bonanza', 'Bird watching tour in Monteverde Cloud Forest with expert ornithologist guide.', 16, 2, 'wildlife_safari', 'active', '/uploads/tour_images/costa_rica_birds.jpg', 85.00, 1, 1, 'plastic_free,wildlife_protection', '[\"San José arrival\",\"Transfer to Monteverde\",\"Hanging bridges\",\"Hummingbird garden\",\"Coffee plantation tour\",\"Return\"]', 0, NULL),
(13, 'Danube Delta Kayaking', 'Paddle through the tranquil channels of the Danube Delta, a UNESCO Biosphere Reserve.', 17, 24, 'marine_coastal', 'active', '/uploads/tour_images/danube_delta.jpg', 90.00, 1, 1, 'zero_waste,ocean_conservation', '[\"Tulcea start\",\"Paddle to Sulina\",\"Bird watching\",\"Camp on the beach\",\"Return\"]', 0, NULL),
(14, 'Svalbard Polar Expedition', 'Expedition cruise around Svalbard, spotting polar bears and learning about Arctic ecology.', 20, 23, 'photography_expedition', 'active', '/uploads/tour_images/svalbard_polar.jpg', 250.00, 1, 1, 'carbon_neutral,wildlife_protection', '[\"Longyearbyen embarkation\",\"Isfjord\",\"Magdalenefjord\",\"Polar bear spotting\",\"Return\"]', 0, NULL),
(15, 'Great Barrier Reef Snorkel', 'Explore the reef with marine biologists, helping with coral restoration.', 19, 9, 'marine_coastal', 'active', '/uploads/tour_images/great_barrier_reef.jpg', 100.00, 1, 1, 'plastic_free,ocean_conservation', '[\"Cairns start\",\"Boat to outer reef\",\"Snorkel with scientists\",\"Coral planting\",\"Return\"]', 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tour_versions`
--

CREATE TABLE `tour_versions` (
  `tour_version_id` int(11) NOT NULL,
  `tour_id` int(11) DEFAULT NULL,
  `version_name` varchar(50) DEFAULT NULL,
  `price_per_person` decimal(10,2) DEFAULT NULL,
  `max_capacity` int(11) DEFAULT NULL,
  `itinerary_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`itinerary_json`)),
  `translation_status` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`translation_status`)),
  `booking_type` enum('instant','request') NOT NULL DEFAULT 'instant',
  `group_discounts` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`group_discounts`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tour_versions`
--

INSERT INTO `tour_versions` (`tour_version_id`, `tour_id`, `version_name`, `price_per_person`, `max_capacity`, `itinerary_json`, `translation_status`, `booking_type`, `group_discounts`) VALUES
(1, 1, 'Standard', 1299.00, 12, '{\"day1\":\"Arrival and briefing\",\"day2\":\"Kayak and jungle trek\",\"day3\":\"Camp overnight\",\"day4\":\"Return\"}', NULL, 'request', '[{\"min_persons\":4,\"discount_percent\":5},{\"min_persons\":8,\"discount_percent\":10}]'),
(2, 1, 'Private Eco-Luxury', 2499.00, 6, '{\"day1\":\"VIP welcome\",\"day2\":\"Private jungle tour\",\"day3\":\"Luxury camp\",\"day4\":\"Helicopter scenic flight\"}', NULL, 'instant', '[{\"min_persons\":2,\"discount_percent\":5}]'),
(3, 2, 'Standard', 499.00, 10, '{\"day1\":\"Arrival\",\"day2\":\"Capoeira class\",\"day3\":\"Candomblé ceremony\",\"day4\":\"Departure\"}', NULL, 'instant', NULL),
(4, 3, 'Standard', 899.00, 15, '{\"day1\":\"Start in Garmisch\",\"day2\":\"Eibsee hike\",\"day3\":\"Zugspitze\",\"day4\":\"Return\"}', NULL, 'instant', '[{\"min_persons\":2,\"discount_percent\":5},{\"min_persons\":5,\"discount_percent\":10}]'),
(5, 4, 'Standard', 599.00, 8, '{\"day1\":\"Avignon\",\"day2\":\"Sénanque Abbey\",\"day3\":\"Lavender museum\",\"day4\":\"Wine tasting\"}', NULL, 'request', NULL),
(6, 5, '5-Day Volunteer', 799.00, 10, '{\"day1-2\":\"Training and solar panel setup\",\"day3-4\":\"Tree planting\",\"day5\":\"Cultural evening\"}', NULL, 'instant', '[{\"min_persons\":3,\"discount_percent\":5},{\"min_persons\":6,\"discount_percent\":10}]'),
(7, 6, 'Standard', 450.00, 12, '{\"day1\":\"Fez medina tour\",\"day2\":\"Pottery workshop\",\"day3\":\"Marrakech\",\"day4\":\"Return\"}', NULL, 'request', NULL),
(8, 7, 'Standard', 1200.00, 10, '{\"day1\":\"Arrival camp\",\"day2\":\"Morning safari\",\"day3\":\"Nature walk\",\"day4\":\"Afternoon safari\",\"day5\":\"Departure\"}', NULL, 'instant', '[{\"min_persons\":2,\"discount_percent\":5},{\"min_persons\":4,\"discount_percent\":10}]'),
(9, 8, 'Standard', 350.00, 8, '{\"day1\":\"Village arrival\",\"day2\":\"Farm work\",\"day3\":\"Hike\",\"day4\":\"Cultural evening\",\"day5\":\"Departure\"}', NULL, 'request', NULL),
(10, 9, '7-Day Adventure', 2100.00, 8, '{\"day1\":\"Petropavlovsk\",\"day2-3\":\"Avacha base camp\",\"day4\":\"Summit\",\"day5-6\":\"Geyser Valley\",\"day7\":\"Return\"}', NULL, 'instant', '[{\"min_persons\":2,\"discount_percent\":5}]'),
(11, 10, 'Winter Fun', 950.00, 10, '{\"day1\":\"Irkutsk transfer\",\"day2\":\"Ice fishing\",\"day3\":\"Dog sledding\",\"day4\":\"Eco-lodge\",\"day5\":\"Return\"}', NULL, 'instant', NULL),
(12, 11, 'Standard', 1500.00, 10, '{\"day1\":\"El Calafate\",\"day2\":\"Glacier trek\",\"day3\":\"Camp\",\"day4\":\"Boat\",\"day5\":\"Return\"}', NULL, 'instant', '[{\"min_persons\":4,\"discount_percent\":5}]'),
(13, 12, 'Standard', 750.00, 12, '{\"day1\":\"San José\",\"day2\":\"Monteverde\",\"day3\":\"Hanging bridges\",\"day4\":\"Hummingbird garden\",\"day5\":\"Coffee tour\",\"day6\":\"Return\"}', NULL, 'instant', '[{\"min_persons\":2,\"discount_percent\":5}]'),
(14, 13, 'Standard', 650.00, 10, '{\"day1\":\"Tulcea\",\"day2\":\"Paddle to Sulina\",\"day3\":\"Bird watching\",\"day4\":\"Camp\",\"day5\":\"Return\"}', NULL, 'request', NULL),
(15, 14, 'Expedition', 3200.00, 6, '{\"day1\":\"Longyearbyen\",\"day2\":\"Isfjord\",\"day3\":\"Magdalenefjord\",\"day4\":\"Polar bear spotting\",\"day5\":\"Return\"}', NULL, 'instant', NULL),
(16, 15, 'Standard', 850.00, 15, '{\"day1\":\"Cairns\",\"day2\":\"Boat to reef\",\"day3\":\"Snorkel\",\"day4\":\"Coral planting\",\"day5\":\"Return\"}', NULL, 'instant', '[{\"min_persons\":5,\"discount_percent\":5},{\"min_persons\":10,\"discount_percent\":10}]');

-- --------------------------------------------------------

--
-- Table structure for table `travelers`
--

CREATE TABLE `travelers` (
  `traveler_id` int(11) NOT NULL,
  `nationality` varchar(50) DEFAULT NULL,
  `total_carbon_offset` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `travelers`
--

INSERT INTO `travelers` (`traveler_id`, `nationality`, `total_carbon_offset`) VALUES
(1, 'USA', 45.50),
(2, 'UK', 32.75),
(3, 'USA', 12.00),
(4, 'Spain', 28.90),
(5, 'Australia', 10.00),
(6, 'Morocco', 5.50),
(7, 'South Korea', 18.75),
(8, 'Mexico', 22.10),
(9, 'Germany', 30.00),
(10, 'Ireland', 8.25),
(11, 'Japan', 15.00),
(12, 'Norway', 40.50),
(13, 'Brazil', 55.20),
(14, 'Russia', 0.00),
(15, 'USA', 9.99),
(26, 'USA', 0.00),
(33, 'USA', 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `date_of_birth` date DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('traveler','guide','regional_auditor','super_admin') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `date_of_birth`, `phone`, `password_hash`, `role`) VALUES
(1, 'Alice Johnson', 'alice.j@example.com', '1990-05-15', '+1-555-0101', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'traveler'),
(2, 'Bob Williams', 'bob.w@example.com', '1985-09-20', '+44-7700-900123', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'traveler'),
(3, 'Charlie Brown', 'charlie.b@example.com', '1992-12-01', '+1-555-0102', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'traveler'),
(4, 'Diana Cruz', 'diana.c@example.com', '1988-04-10', '+34-612-345-678', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'traveler'),
(5, 'Evan Lee', 'evan.l@example.com', '1995-07-30', '+61-400-123-456', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'traveler'),
(6, 'Fatima Zahra', 'fatima.z@example.com', '1993-11-25', '+212-600-112233', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'traveler'),
(7, 'Grace Kim', 'grace.k@example.com', '1987-02-14', '+82-10-1234-5678', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'traveler'),
(8, 'Hugo Torres', 'hugo.t@example.com', '1991-08-08', '+52-55-1234-5678', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'traveler'),
(9, 'Iris Mueller', 'iris.m@example.com', '1986-06-18', '+49-30-12345678', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'traveler'),
(10, 'Jack O\'Brien', 'jack.o@example.com', '1994-03-12', '+353-87-123-4567', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'traveler'),
(11, 'Kai Nakamura', 'kai.n@example.com', '1990-10-05', '+81-80-1234-5678', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'traveler'),
(12, 'Lena Olsen', 'lena.o@example.com', '1998-01-20', '+47-900-11-222', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'traveler'),
(13, 'Marco Santos', 'marco.s@example.com', '1989-09-09', '+55-21-98765-4321', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'traveler'),
(14, 'Nina Petrova', 'nina.p@example.com', '1996-12-25', '+7-912-345-67-89', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'traveler'),
(15, 'Olivia Smith', 'olivia.s@example.com', '1997-04-17', '+1-555-0103', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'traveler'),
(16, 'Rafael Costa', 'rafael.c@ecovoyage.com', '1985-11-08', '+55-92-99999-0000', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'guide'),
(17, 'Sienna Moreau', 'sienna.m@ecovoyage.com', '1990-03-22', '+33-6-12-34-56-78', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'guide'),
(18, 'Tariq Khalid', 'tariq.k@ecovoyage.com', '1988-07-14', '+212-6-78-90-12-34', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'guide'),
(19, 'Uma Devi', 'uma.d@ecovoyage.com', '1992-01-30', '+91-98765-43210', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'guide'),
(20, 'Victor Petrov', 'victor.p@ecovoyage.com', '1983-06-05', '+7-912-000-11-22', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'guide'),
(21, 'Anna Audit', 'anna.a@ecovoyage.com', '1980-02-10', '+1-555-AUDIT1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'regional_auditor'),
(22, 'Benjamin Audit', 'ben.a@ecovoyage.com', '1985-11-20', '+39-333-111-222', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'regional_auditor'),
(23, 'Clara Audit', 'clara.a@ecovoyage.com', '1990-09-30', '+91-22-1234-5678', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'regional_auditor'),
(26, 'Traveler', 'Traveler@gmail.com', '2006-02-10', '+201099911188', '$2y$10$q7BDirNgWcPZLA/l2cbpXuKhiqzfI03KHsdgTu57YATYLQOoGiiES', 'traveler'),
(27, 'Guide', 'Guide@gmail.com', NULL, '+201095911188', '$2y$10$MfndzibASULMpBIVoULmqeeXlfwvDteYNN7SHgE3waOHr9/u4zR8C', 'guide'),
(32, 'RegionalAuditor', 'RegionalAuditor@gmail.com', NULL, '+201099919188', '$2y$10$.WT0YlQzReRigU/uSIe9h.IkQ9Q22SJt4wto5JmavEQ9Pza0TS3Q6', 'regional_auditor'),
(33, 'Admin', 'Admin@gmail.com', '2006-02-10', '+201098811188', '$2y$10$hxf0owZ.pzOZGE2TH0SpVuMdDascfGrDs3B5TO5AwyxBS3WGA6qPu', 'super_admin');

-- --------------------------------------------------------

--
-- Table structure for table `vault`
--

CREATE TABLE `vault` (
  `vault_id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `guide_earnings` decimal(10,2) NOT NULL,
  `platform_fee` decimal(10,2) NOT NULL,
  `tax_amount` decimal(10,2) NOT NULL,
  `refund_amount` decimal(10,2) DEFAULT 0.00,
  `status` enum('held','released','refunded','cancelled') NOT NULL DEFAULT 'held',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vault`
--

INSERT INTO `vault` (`vault_id`, `booking_id`, `total_amount`, `guide_earnings`, `platform_fee`, `tax_amount`, `refund_amount`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1356.22, 1162.47, 129.16, 64.58, 0.00, 'held', '2026-05-06 14:22:57', '2026-05-06 14:22:57'),
(2, 2, 924.00, 792.00, 88.00, 44.00, 0.00, 'held', '2026-05-06 14:22:57', '2026-05-06 14:22:57'),
(3, 4, 1260.00, 1080.00, 120.00, 60.00, 0.00, 'held', '2026-05-06 14:22:57', '2026-05-06 14:22:57'),
(4, 6, 839.00, 719.14, 79.90, 39.95, 0.00, 'held', '2026-05-06 14:22:57', '2026-05-06 14:22:57'),
(5, 7, 1260.00, 1080.00, 120.00, 60.00, 0.00, 'released', '2026-05-06 14:22:57', '2026-05-06 14:22:57'),
(6, 9, 3380.00, 2897.14, 321.90, 160.95, 0.00, 'held', '2026-05-06 14:22:57', '2026-05-06 14:22:57'),
(7, 11, 875.00, 750.00, 83.33, 41.67, 0.00, 'held', '2026-05-06 14:22:57', '2026-05-06 14:22:57'),
(8, 12, 499.00, 427.71, 47.52, 23.76, 0.00, 'released', '2026-05-06 14:22:57', '2026-05-06 14:22:57'),
(9, 13, 1565.00, 1341.43, 149.05, 74.52, 0.00, 'held', '2026-05-06 14:22:57', '2026-05-06 14:22:57'),
(10, 15, 453.25, 388.50, 43.17, 21.58, 0.00, 'held', '2026-05-06 14:22:57', '2026-05-06 14:22:57'),
(11, 16, 1520.00, 1302.86, 144.76, 72.38, 0.00, 'held', '2026-05-06 14:22:57', '2026-05-06 14:22:57'),
(12, 17, 682.50, 585.00, 65.00, 32.50, 0.00, 'held', '2026-05-06 14:22:57', '2026-05-06 14:22:57'),
(13, 21, 839.00, 719.14, 79.90, 39.95, 0.00, 'held', '2026-05-06 14:22:57', '2026-05-06 14:22:57'),
(14, 22, 1260.00, 1080.00, 120.00, 60.00, 0.00, 'released', '2026-05-06 14:22:57', '2026-05-06 14:22:57'),
(15, 23, 499.00, 427.71, 47.52, 23.76, 0.00, 'held', '2026-05-06 14:22:57', '2026-05-06 14:22:57'),
(16, 25, 1565.00, 1341.43, 149.05, 74.52, 0.00, 'held', '2026-05-06 14:22:57', '2026-05-06 14:22:57');

-- --------------------------------------------------------

--
-- Table structure for table `withdrawal_requests`
--

CREATE TABLE `withdrawal_requests` (
  `request_id` int(11) NOT NULL,
  `guide_id` int(11) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `card_number` varchar(16) DEFAULT NULL,
  `card_expiry` varchar(5) DEFAULT NULL,
  `card_cvv` varchar(4) DEFAULT NULL,
  `cardholder_name` varchar(100) DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
  `requested_at` datetime DEFAULT NULL,
  `processed_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `addons`
--
ALTER TABLE `addons`
  ADD PRIMARY KEY (`addon_id`),
  ADD KEY `tour_version_id` (`tour_version_id`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`log_id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`booking_id`),
  ADD UNIQUE KEY `voucher_code` (`voucher_code`),
  ADD KEY `traveler_id` (`traveler_id`),
  ADD KEY `guide_id` (`guide_id`),
  ADD KEY `tour_version_id` (`tour_version_id`);

--
-- Indexes for table `briefings`
--
ALTER TABLE `briefings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tour_type` (`tour_type`);

--
-- Indexes for table `documents`
--
ALTER TABLE `documents`
  ADD PRIMARY KEY (`doc_id`);

--
-- Indexes for table `field_reports`
--
ALTER TABLE `field_reports`
  ADD PRIMARY KEY (`report_id`),
  ADD KEY `guide_id` (`guide_id`),
  ADD KEY `tour_id` (`tour_id`);

--
-- Indexes for table `guides`
--
ALTER TABLE `guides`
  ADD PRIMARY KEY (`guide_id`);

--
-- Indexes for table `guide_languages`
--
ALTER TABLE `guide_languages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `guide_id` (`guide_id`);

--
-- Indexes for table `locations`
--
ALTER TABLE `locations`
  ADD PRIMARY KEY (`location_id`);

--
-- Indexes for table `offset_projects`
--
ALTER TABLE `offset_projects`
  ADD PRIMARY KEY (`project_id`);

--
-- Indexes for table `platform_settings`
--
ALTER TABLE `platform_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `regional_auditors`
--
ALTER TABLE `regional_auditors`
  ADD PRIMARY KEY (`auditor_id`);

--
-- Indexes for table `super_admins`
--
ALTER TABLE `super_admins`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `tours`
--
ALTER TABLE `tours`
  ADD PRIMARY KEY (`tour_id`),
  ADD KEY `guide_id` (`guide_id`),
  ADD KEY `location_id` (`location_id`),
  ADD KEY `consent_doc_id` (`consent_doc_id`);

--
-- Indexes for table `tour_versions`
--
ALTER TABLE `tour_versions`
  ADD PRIMARY KEY (`tour_version_id`),
  ADD KEY `tour_id` (`tour_id`);

--
-- Indexes for table `travelers`
--
ALTER TABLE `travelers`
  ADD PRIMARY KEY (`traveler_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `vault`
--
ALTER TABLE `vault`
  ADD PRIMARY KEY (`vault_id`),
  ADD KEY `booking_id` (`booking_id`);

--
-- Indexes for table `withdrawal_requests`
--
ALTER TABLE `withdrawal_requests`
  ADD PRIMARY KEY (`request_id`),
  ADD KEY `guide_id` (`guide_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `addons`
--
ALTER TABLE `addons`
  MODIFY `addon_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `briefings`
--
ALTER TABLE `briefings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `documents`
--
ALTER TABLE `documents`
  MODIFY `doc_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `field_reports`
--
ALTER TABLE `field_reports`
  MODIFY `report_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `guide_languages`
--
ALTER TABLE `guide_languages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `locations`
--
ALTER TABLE `locations`
  MODIFY `location_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `offset_projects`
--
ALTER TABLE `offset_projects`
  MODIFY `project_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `platform_settings`
--
ALTER TABLE `platform_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tours`
--
ALTER TABLE `tours`
  MODIFY `tour_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `tour_versions`
--
ALTER TABLE `tour_versions`
  MODIFY `tour_version_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `vault`
--
ALTER TABLE `vault`
  MODIFY `vault_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `withdrawal_requests`
--
ALTER TABLE `withdrawal_requests`
  MODIFY `request_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `addons`
--
ALTER TABLE `addons`
  ADD CONSTRAINT `addons_ibfk_1` FOREIGN KEY (`tour_version_id`) REFERENCES `tour_versions` (`tour_version_id`) ON DELETE CASCADE;

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`traveler_id`) REFERENCES `travelers` (`traveler_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`guide_id`) REFERENCES `guides` (`guide_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_ibfk_3` FOREIGN KEY (`tour_version_id`) REFERENCES `tour_versions` (`tour_version_id`) ON DELETE CASCADE;

--
-- Constraints for table `field_reports`
--
ALTER TABLE `field_reports`
  ADD CONSTRAINT `field_reports_ibfk_1` FOREIGN KEY (`guide_id`) REFERENCES `guides` (`guide_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `field_reports_ibfk_2` FOREIGN KEY (`tour_id`) REFERENCES `tours` (`tour_id`) ON DELETE CASCADE;

--
-- Constraints for table `guides`
--
ALTER TABLE `guides`
  ADD CONSTRAINT `guides_ibfk_1` FOREIGN KEY (`guide_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `guide_languages`
--
ALTER TABLE `guide_languages`
  ADD CONSTRAINT `guide_languages_ibfk_1` FOREIGN KEY (`guide_id`) REFERENCES `guides` (`guide_id`) ON DELETE CASCADE;

--
-- Constraints for table `regional_auditors`
--
ALTER TABLE `regional_auditors`
  ADD CONSTRAINT `regional_auditors_ibfk_1` FOREIGN KEY (`auditor_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `super_admins`
--
ALTER TABLE `super_admins`
  ADD CONSTRAINT `super_admins_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `tours`
--
ALTER TABLE `tours`
  ADD CONSTRAINT `tours_ibfk_1` FOREIGN KEY (`guide_id`) REFERENCES `guides` (`guide_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tours_ibfk_2` FOREIGN KEY (`location_id`) REFERENCES `locations` (`location_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tours_ibfk_3` FOREIGN KEY (`consent_doc_id`) REFERENCES `documents` (`doc_id`) ON DELETE CASCADE;

--
-- Constraints for table `tour_versions`
--
ALTER TABLE `tour_versions`
  ADD CONSTRAINT `tour_versions_ibfk_1` FOREIGN KEY (`tour_id`) REFERENCES `tours` (`tour_id`) ON DELETE CASCADE;

--
-- Constraints for table `travelers`
--
ALTER TABLE `travelers`
  ADD CONSTRAINT `travelers_ibfk_1` FOREIGN KEY (`traveler_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `vault`
--
ALTER TABLE `vault`
  ADD CONSTRAINT `vault_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`booking_id`) ON DELETE CASCADE;

--
-- Constraints for table `withdrawal_requests`
--
ALTER TABLE `withdrawal_requests`
  ADD CONSTRAINT `withdrawal_requests_ibfk_1` FOREIGN KEY (`guide_id`) REFERENCES `guides` (`guide_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
