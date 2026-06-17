-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 12, 2026 at 06:09 AM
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
-- Database: `zoomis`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_id` int(11) NOT NULL,
  `admin_name` varchar(255) NOT NULL,
  `admin_email` varchar(255) NOT NULL,
  `admin_pass` varchar(255) NOT NULL,
  `role` enum('admin','manager','zookeeper') NOT NULL,
  `ad_archived` enum('false','true') NOT NULL DEFAULT 'false'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `admin_name`, `admin_email`, `admin_pass`, `role`, `ad_archived`) VALUES
(1, 'Osman', 'admin@zoo.com', '$2y$10$yTseV8y1mCQz8xlxOTPSEeEifPmVovP.0ZLo3cpBl6xjkObAEnEDy', 'admin', 'false'),
(3, 'James', 'james@zoo.com', '5721c634b6c516e6b87417f1ca775be5', 'admin', 'false'),
(4, 'Sarah', 'sarah@zoo.com', '4eb641b60073572fcd1afe9017ac52db', 'admin', 'true'),
(5, 'Michael', 'michael@zoo.com', '6b14f8250b391463ed27635dc528bb21', 'admin', 'true'),
(6, 'Amina', 'amina@zoo.com', '0f245f0a549e72cd6016668840e33a41', 'admin', 'true'),
(7, 'Daniel', 'daniel@zoo.com', '9eda0ac267e7cbc8506b9c4ee6a80f06', 'admin', 'true');

-- --------------------------------------------------------

--
-- Table structure for table `amphibians`
--

CREATE TABLE `amphibians` (
  `animal_id` int(11) NOT NULL,
  `am_rep_type` varchar(255) NOT NULL,
  `am_clutch_size` float NOT NULL,
  `am_num_offspring` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `amphibians`
--

INSERT INTO `amphibians` (`animal_id`, `am_rep_type`, `am_clutch_size`, `am_num_offspring`, `name`, `description`, `image_path`) VALUES
(16, '0', 500, 450, NULL, NULL, NULL),
(17, '0', 30, 25, NULL, NULL, NULL),
(18, '0', 30000, 25000, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `animals`
--

CREATE TABLE `animals` (
  `animal_id` int(11) NOT NULL,
  `an_given_name` varchar(255) NOT NULL,
  `an_species_name` varchar(255) NOT NULL,
  `an_dob` date NOT NULL,
  `an_gender` enum('m','f') NOT NULL,
  `an_avg_lifespan` varchar(255) NOT NULL,
  `location_id` int(11) NOT NULL,
  `an_dietary_req` varchar(255) NOT NULL,
  `an_natural_habitat` varchar(255) NOT NULL,
  `an_pop_dist` varchar(255) NOT NULL,
  `an_joindate` date NOT NULL,
  `an_height` float NOT NULL,
  `an_weight` float NOT NULL,
  `an_description` longtext NOT NULL,
  `class_id` int(11) NOT NULL,
  `an_med_record` longtext NOT NULL,
  `an_transfer` varchar(255) NOT NULL,
  `an_transfer_reason` longtext NOT NULL,
  `an_death_date` date NOT NULL,
  `an_death_cause` longtext NOT NULL,
  `an_incineration` varchar(255) NOT NULL,
  `an_archived` enum('true','false') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `animals`
--

INSERT INTO `animals` (`animal_id`, `an_given_name`, `an_species_name`, `an_dob`, `an_gender`, `an_avg_lifespan`, `location_id`, `an_dietary_req`, `an_natural_habitat`, `an_pop_dist`, `an_joindate`, `an_height`, `an_weight`, `an_description`, `class_id`, `an_med_record`, `an_transfer`, `an_transfer_reason`, `an_death_date`, `an_death_cause`, `an_incineration`, `an_archived`) VALUES
(1, 'Lion', 'Panthera leo', '0000-00-00', 'm', '20', 1, 'Carnivore', '0', 'Widespread', '0000-00-00', 1.2, 190, 'The majestic king of the jungle.', 1, 'Healthy', 'No', 'N/A', '0000-00-00', 'N/A', 'No', 'false'),
(2, 'Monkey', 'Cercopithecidae', '0000-00-00', 'm', '15', 1, 'Omnivore', '0', 'Widespread', '0000-00-00', 0.5, 10, 'A playful and intelligent primate.', 1, 'Healthy', 'No', 'N/A', '0000-00-00', 'N/A', 'No', 'false'),
(3, 'Tiger', 'Panthera tigris', '0000-00-00', 'f', '25', 1, 'Carnivore', '0', 'Endangered', '0000-00-00', 1, 250, 'A powerful and solitary predator.', 1, 'Healthy', 'No', 'N/A', '0000-00-00', 'N/A', 'No', 'false'),
(4, 'Elephant', 'Loxodonta africana', '0000-00-00', 'f', '60', 1, 'Herbivore', '0', 'Vulnerable', '0000-00-00', 3, 5000, 'An elephant cooling off with water.', 1, 'Healthy', 'No', 'N/A', '0000-00-00', 'N/A', 'No', 'false'),
(5, 'Giraffe', 'Giraffa camelopardalis', '0000-00-00', 'm', '25', 1, 'Herbivore', '0', 'Vulnerable', '0000-00-00', 5, 1200, 'A tall giraffe eating leaves from a high branch.', 1, 'Healthy', 'No', 'N/A', '0000-00-00', 'N/A', 'No', 'false'),
(6, 'Zebra', 'Equus quagga', '0000-00-00', 'm', '25', 1, 'Herbivore', '0', 'Stable', '0000-00-00', 1.4, 350, 'A zebra standing peacefully in the savanna.', 1, 'Healthy', 'No', 'N/A', '0000-00-00', 'N/A', 'No', 'false'),
(7, 'Macaw Parrot', 'Ara macao', '0000-00-00', 'm', '50', 2, 'Omnivore', '0', 'Stable', '0000-00-00', 0.8, 1, 'These parrots are known for their intelligence and ability to mimic sounds.', 2, 'Healthy', 'No', 'N/A', '0000-00-00', 'N/A', 'No', 'false'),
(8, 'Great Horned Owl', 'Bubo virginianus', '0000-00-00', 'f', '20', 2, 'Carnivore', '0', 'Widespread', '0000-00-00', 0.6, 2, 'A powerful nocturnal predator with keen eyesight and silent flight.', 2, 'Healthy', 'No', 'N/A', '0000-00-00', 'N/A', 'No', 'false'),
(9, 'Emperor Penguin', 'Aptenodytes forsteri', '0000-00-00', 'm', '20', 2, 'Carnivore', '0', 'Vulnerable', '0000-00-00', 1.2, 30, 'Although flightless, this bird is a masterful swimmer and diver.', 2, 'Healthy', 'No', 'N/A', '0000-00-00', 'N/A', 'No', 'false'),
(10, 'Clownfish', 'Amphiprioninae', '0000-00-00', 'm', '10', 3, 'Omnivore', '0', 'Stable', '0000-00-00', 0.1, 0.2, 'Known for their bright orange color and symbiotic relationship with sea anemones.', 3, 'Healthy', 'No', 'N/A', '0000-00-00', 'N/A', 'No', 'false'),
(11, 'Piranha', 'Pygocentrus', '0000-00-00', 'f', '15', 3, 'Carnivore', '0', 'Widespread', '0000-00-00', 0.2, 0.5, 'A carnivorous freshwater fish famous for its sharp teeth and aggressive feeding habits.', 3, 'Healthy', 'No', 'N/A', '0000-00-00', 'N/A', 'No', 'false'),
(12, 'Great White Shark', 'Carcharodon carcharias', '0000-00-00', 'f', '70', 3, 'Carnivore', '0', 'Vulnerable', '0000-00-00', 4.5, 1000, 'One of the ocean\'s most feared predators, known for its size and power.', 3, 'Healthy', 'No', 'N/A', '0000-00-00', 'N/A', 'No', 'false'),
(13, 'Nile Crocodile', 'Crocodylus niloticus', '0000-00-00', 'm', '70', 4, 'Carnivore', '0', 'Widespread', '0000-00-00', 3.5, 400, 'A powerful predator known for its strong jaws and ancient lineage.', 4, 'Healthy', 'No', 'N/A', '0000-00-00', 'N/A', 'No', 'false'),
(14, 'Leopard Gecko', 'Eublepharis macularius', '0000-00-00', 'f', '20', 4, 'Carnivore', '0', 'Stable', '0000-00-00', 0.15, 0.1, 'A small, spotted lizard with a docile nature and a friendly appearance.', 4, 'Healthy', 'No', 'N/A', '0000-00-00', 'N/A', 'No', 'false'),
(15, 'Ball Python', 'Python regius', '0000-00-00', 'm', '30', 4, 'Carnivore', '0', 'Vulnerable', '0000-00-00', 1.5, 1.5, 'This non-venomous snake is known for curling into a ball when threatened.', 4, 'Healthy', 'No', 'N/A', '0000-00-00', 'N/A', 'No', 'false'),
(16, 'Tree Frog', 'Hylidae', '0000-00-00', 'm', '10', 5, 'Insectivore', '0', 'Stable', '0000-00-00', 0.05, 0.02, 'These tiny frogs are known for their vibrant colors and acrobatic climbing skills.', 5, 'Healthy', 'No', 'N/A', '0000-00-00', 'N/A', 'No', 'false'),
(17, 'Fire Salamander', 'Salamandra salamandra', '0000-00-00', 'f', '20', 5, 'Carnivore', '0', 'Stable', '0000-00-00', 0.2, 0.1, 'A beautiful amphibian with a distinctive black and yellow pattern.', 5, 'Healthy', 'No', 'N/A', '0000-00-00', 'N/A', 'No', 'false'),
(18, 'Cane Toad', 'Rhinella marina', '0000-00-00', 'm', '15', 5, 'Omnivore', '0', 'Invasive', '0000-00-00', 0.25, 1.5, 'A large, warty toad known for its defensive poison glands.', 5, 'Healthy', 'No', 'N/A', '0000-00-00', 'N/A', 'No', 'false');

-- --------------------------------------------------------

--
-- Table structure for table `animal_images`
--

CREATE TABLE `animal_images` (
  `animal_id` int(11) NOT NULL,
  `image_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `animal_of_the_week`
--

CREATE TABLE `animal_of_the_week` (
  `an_week_id` int(11) NOT NULL,
  `animal_id` int(11) NOT NULL,
  `an_week_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `animal_of_the_week`
--

INSERT INTO `animal_of_the_week` (`an_week_id`, `animal_id`, `an_week_date`, `name`, `description`, `image_path`) VALUES
(1, 1, '2025-12-16 11:01:27', NULL, NULL, NULL),
(2, 2, '2025-12-16 11:01:27', NULL, NULL, NULL),
(3, 3, '2025-12-16 11:01:27', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `applications`
--

CREATE TABLE `applications` (
  `application_id` int(11) NOT NULL,
  `a_fullname` varchar(255) NOT NULL,
  `a_email` varchar(255) NOT NULL,
  `a_phone` bigint(12) NOT NULL,
  `a_cv` varchar(255) NOT NULL,
  `vacancy_id` int(11) NOT NULL,
  `a_status` enum('unreviewed','accepted','rejected','hired','interview scheduled') NOT NULL DEFAULT 'unreviewed',
  `application_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `applications`
--

INSERT INTO `applications` (`application_id`, `a_fullname`, `a_email`, `a_phone`, `a_cv`, `vacancy_id`, `a_status`, `application_date`) VALUES
(1, 'hassn', 'aaa@gm', 2345678, 'uploads/cv/cv_68ea673acca2e4.46449208.pdf', 1, 'hired', '2025-10-08 18:09:25'),
(2, 'OSMAN HASSAN', 'osmansuleiman466@gmail.com', 2547953090, 'uploads/cv/cv_68de9b0326484e1.02808170.pdf', 12, 'accepted', '2025-10-11 04:17:38'),
(3, 'OSMAN HASSAN', 'osmansuleiman466@gmail.com', 2547953090, 'uploads/cv/cv_68e9b6a940fbd4.71783932.docx', 11, 'rejected', '2025-10-11 04:45:13'),
(4, 'OSMAN HASSAN', 'osmansuleiman466@gmail.com', 2547953090, 'uploads/cv/cv_68ea673acca2e4.46449208.pdf', 18, 'interview scheduled', '2025-10-11 17:18:34'),
(5, 'OSMAN HASSAN', 'osmansuleiman466@gmail.com', 2547953090, 'uploads/cv/cv_69647472224b58.87559963.pdf', 18, '', '2026-01-12 07:11:30');

-- --------------------------------------------------------

--
-- Table structure for table `birds`
--

CREATE TABLE `birds` (
  `animal_id` int(11) NOT NULL,
  `b_nest_const` varchar(255) NOT NULL,
  `b_clutch_size` float NOT NULL,
  `b_wingspan` float NOT NULL,
  `b_ability_fly` enum('yes','no') NOT NULL,
  `b_color_variant` varchar(255) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `birds`
--

INSERT INTO `birds` (`animal_id`, `b_nest_const`, `b_clutch_size`, `b_wingspan`, `b_ability_fly`, `b_color_variant`, `name`, `description`, `image_path`) VALUES
(7, '0', 3, 1.2, 'yes', 'Red', NULL, NULL, NULL),
(8, '0', 2, 1.5, 'yes', 'Gray', NULL, NULL, NULL),
(9, '0', 1, 0.6, 'no', 'Black', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `chatbot_rules`
--

CREATE TABLE `chatbot_rules` (
  `id` int(11) NOT NULL,
  `keyword_trigger` varchar(255) NOT NULL,
  `response_text` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chatbot_rules`
--

INSERT INTO `chatbot_rules` (`id`, `keyword_trigger`, `response_text`) VALUES
(1, 'TICKETS', 'Our current ticket prices are:\n- Adult Pass: KES 1500\n- Child Pass: KES 1000\n- Senior Pass: KES 1000\n- Group Rate: KES 2500 (for a minimum of 4 adults).'),
(2, 'VACANCY, JOB', 'We have several exciting vacancies! Please visit our **Vacancies Tab** on the website for the latest postings and application details.'),
(3, 'EVENT, EVENTS', 'We run seasonal events. Check the **Events Tab** on our website to see what is happening this week.'),
(4, 'CONTACT, FIND', 'You can contact us via the form in our **Contact Tab** or find our exact location using the online map provided on that page.'),
(5, 'LOCATION, WHERE', 'We are currently located in **Westlands, Nairobi, Kenya**.'),
(6, 'HI, HELLO', 'Hello! Welcome to the Zoo. How may I assist you today?'),
(7, 'THANKS, THANK YOU', 'You are welcome! Let me know if you have any other questions.');

-- --------------------------------------------------------

--
-- Table structure for table `classifications`
--

CREATE TABLE `classifications` (
  `class_id` int(11) NOT NULL,
  `class_display_name` varchar(255) NOT NULL,
  `class_table_name` varchar(255) NOT NULL,
  `class_archived` enum('true','false') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `classifications`
--

INSERT INTO `classifications` (`class_id`, `class_display_name`, `class_table_name`, `class_archived`) VALUES
(1, 'Mammal', 'mammals', 'false'),
(2, 'Bird', 'birds', 'false'),
(3, 'Fish', 'fish', 'false'),
(4, 'Reptile', 'reptiles', 'false'),
(5, 'Amphibian', 'amphibians', 'false');

-- --------------------------------------------------------

--
-- Table structure for table `contact_list`
--

CREATE TABLE `contact_list` (
  `id` int(11) NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `subject` enum('New Booking','Enquiry','Sponsorship and Partnership','General Question','Website Issue','Other') NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_list`
--

INSERT INTO `contact_list` (`id`, `full_name`, `email`, `subject`, `message`, `created_at`) VALUES
(1, 'OSMAN', 'visitor@gmail.com', 'Website Issue', 'Ok, also this file is also missing, we need to create it, and here is a DP extractor that I have used to create the database. So, give me, so that it can select it from this database table, give me, I will like that one, it should have, it should have like your name, your email address, the subject should be all drop down as per you can see, and then the message, and then the sending of the message, that&#39;s all.', '2025-12-01 03:23:55'),
(2, 'OSMAN', 'visitor@gmail.com', 'New Booking', 'a', '2025-12-01 10:39:14'),
(3, 'OSMAN', 'visitor@gmail.com', 'Other', 'a', '2025-12-01 10:39:30'),
(4, 'OSMAN', 'visitor@gmail.com', 'Enquiry', 'd', '2025-12-02 09:01:14'),
(5, 'aa dd dd', 'osmansuleiman466@gmail.com', 'New Booking', 'aainclude \'includes/footer.php\'; \r\ninclude \'includes/footer.php\'; \r\ninclude \'includes/footer.php\';', '2025-12-02 13:07:17'),
(6, 'OSMAN', 'visitor@gmail.com', 'Website Issue', 'like the web is down pls help', '2026-01-12 04:15:40');

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `e_id` int(11) NOT NULL,
  `e_first_name` varchar(100) NOT NULL,
  `e_last_name` varchar(100) NOT NULL,
  `e_email` varchar(150) NOT NULL,
  `e_start_date` date NOT NULL,
  `application_id` int(11) DEFAULT NULL,
  `vacancy_id` int(11) NOT NULL,
  `e_archived` enum('true','false') NOT NULL DEFAULT 'false'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`e_id`, `e_first_name`, `e_last_name`, `e_email`, `e_start_date`, `application_id`, `vacancy_id`, `e_archived`) VALUES
(2, 'lolo', 'kolo', 'gg@gm', '2025-10-09', 1, 1, 'false'),
(6, 'OSMAN', 'HASSAN', 'osmansuleiman466@gmail.coms', '2025-10-16', NULL, 9, 'false'),
(8, 'OSMAN', 'HASSAN', 'osmansuleiman466@gmail.com', '2025-11-27', NULL, 15, 'true');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `event_id` int(11) NOT NULL,
  `event_name` varchar(255) NOT NULL,
  `event_description` varchar(255) NOT NULL,
  `event_start_date` date NOT NULL,
  `event_image` varchar(255) NOT NULL,
  `event_duration` varchar(255) NOT NULL,
  `event_archived` enum('false','true') NOT NULL DEFAULT 'false'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`event_id`, `event_name`, `event_description`, `event_start_date`, `event_image`, `event_duration`, `event_archived`) VALUES
(3, 'Digital Marketing', 'test', '2025-11-19', 'img/events/event--igital-arketing-1760088085.jpg', '1', 'false'),
(4, 'Digital Marketing', 'Okay, great you have done, but there is one problem that I have seen with it that is a lot of and events When you click delete, it automatically deletes it and that\'s not okay So what you can do is to improve that one only So that it should Say like So th', '2025-10-11', 'img/events/event--igital-arketing-1760141007.jpg', '1055', 'false'),
(5, 'Daily Animal Feeding Tour\r\n', 'Join our zookeepers as they feed our animals. Learn about their diets and watch them interact with their keepers.', '2025-10-02', 'img/events/event--igital-arketing-1760088085.jpg', '1', 'true'),
(6, 'Conservation Talk with Dr. Jane\r\n', 'A special talk by renowned wildlife expert, Dr. Jane, on the importance of habitat preservation and animal protection.', '2025-10-10', 'img/events/event--igital-arketing-1760088085.jpg', '3', 'false'),
(7, 'Night Safari Adventure\r\n', 'Experience the zoo after dark! See nocturnal animals in their element and discover a new side of the wild.', '2025-10-07', 'img/events/event--igital-arketing-1760088085.jpg', '5', 'false'),
(8, 'Penguin Feeding Time', 'Join our keeper for the daily feeding and learn about penguin conservation efforts.', '2025-10-20', 'images/penguin.jpg', '1', 'true'),
(9, 'Twilight Lion Safari', 'An exclusive after-hours experience to see the lions at their most active time.', '2025-10-25', 'images/lion.jpg', '2', ''),
(10, 'Kids Nature Workshop', 'A hands-on workshop for children aged 5-10 focusing on local bird species and habitats.', '2025-11-01', 'images/birds.jpg', '1', ''),
(11, 'Wildlife Photography Contest', 'A photo contest showcasing Kenya’s diverse wildlife.', '2025-10-13', 'images/wildlife.jpg', '3', ''),
(12, 'Reptile Awareness Day', 'Learn about snakes, lizards, and conservation practices.', '2025-10-15', 'images/reptiles.jpg', '2', ''),
(13, 'Bird Watching Festival', 'A guided tour for bird lovers with our expert ornithologists.', '2025-10-18', 'images/birds_festival.jpg', '1', ''),
(14, 'World Elephant Day', 'Celebrate elephants with talks, art, and special exhibits.', '2025-11-10', 'images/elephant_day.jpg', '2', ''),
(15, 'Zoo Volunteer Orientation', 'Orientation for new volunteers joining our zoo programs.', '2025-11-20', 'images/volunteer.jpg', '1', ''),
(16, 'Holiday Safari Gala', 'A festive evening event supporting animal welfare initiatives.', '2025-12-15', 'images/holiday_gala.jpg', '4', ''),
(17, 'Penguin Feeding Time', 'Thank you. Let\'s be very clear. Things are not working and always clarifying things is the best. So let\'s do this. Let\'s create another two new files. The edit function and the delete function do not touch anything about the view. I mean the archived. So ', '2026-01-30', 'img/events/event--enguin-eeding-ime-1764259111.webp', '1', 'false'),
(18, 'Holiday Safari Adventure', 'Join our zookeepers for a special holiday safari tour.', '2025-12-05', 'img/events/event--igital-arketing-1760088085.jpg', '2', ''),
(19, 'Zoo Winter Workshop', 'Hands-on activities teaching children about animals.', '2025-12-12', 'img/events/event--enguin-eeding-ime-1764259111.webp', '1', ''),
(20, 'Reptile Night Tour', 'Explore the zoo after dark with our reptile experts.', '2025-12-20', 'img/events/event--igital-arketing-1760088085.jpg', '1', ''),
(21, 'New Year Wildlife Photography', 'Capture stunning photos of our wildlife.', '2026-01-05', 'img/events/event--enguin-eeding-ime-1764259111.webp', '2', ''),
(22, 'Penguin Feeding Special', 'Watch and learn as our penguins get their meal.', '2026-01-15', 'img/events/event--igital-arketing-1760088085.jpg', '1', ''),
(23, 'Lion Conservation Talk', 'Interactive talk with our big cat conservationists.', '2026-01-25', 'img/events/event--enguin-eeding-ime-1764259111.webp', '1', ''),
(24, 'Bird Watching Workshop', 'Guided tour focusing on exotic bird species.', '2026-02-10', 'img/events/event--igital-arketing-1760088085.jpg', '1', ''),
(25, 'Valentine Zoo Gala', 'Celebrate Valentine’s Day with a romantic zoo tour.', '2026-02-14', 'img/events/event--enguin-eeding-ime-1764259111.webp', '1', ''),
(26, 'Wildlife Awareness Week', 'Daily events focusing on endangered species.', '2026-03-05', 'img/events/event--igital-arketing-1760088085.jpg', '5', ''),
(27, 'Spring Kids Safari', 'Educational safari for kids to learn about wildlife.', '2026-03-20', 'img/events/event--enguin-eeding-ime-1764259111.webp', '2', '');

-- --------------------------------------------------------

--
-- Table structure for table `event_registrations`
--

CREATE TABLE `event_registrations` (
  `registration_id` int(11) NOT NULL,
  `visitor_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `registration_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `event_registrations`
--

INSERT INTO `event_registrations` (`registration_id`, `visitor_id`, `event_id`, `registration_date`) VALUES
(1, 1, 6, '2025-10-22 13:48:19'),
(2, 1, 8, '2025-10-12 13:54:33'),
(3, 1, 9, '2025-10-12 13:55:40'),
(4, 1, 10, '2025-10-12 13:55:42'),
(5, 1, 15, '2025-11-26 12:49:55'),
(6, 1, 11, '2025-11-30 14:17:43'),
(7, 1, 16, '2025-11-30 14:23:42'),
(8, 1, 12, '2025-11-30 14:27:33'),
(9, 1, 26, '2025-11-30 14:27:41'),
(10, 1, 27, '2025-11-30 14:27:45'),
(11, 1, 13, '2025-11-30 14:27:47'),
(12, 1, 25, '2025-12-01 03:02:24'),
(14, 1, 19, '2026-01-12 04:13:40');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `feedback_id` int(11) NOT NULL,
  `f_firstname` varchar(255) NOT NULL,
  `f_lastname` varchar(255) NOT NULL,
  `f_email` varchar(255) NOT NULL,
  `f_subject` varchar(255) NOT NULL,
  `f_message` longtext NOT NULL,
  `f_created_at` datetime DEFAULT current_timestamp(),
  `visitor_id` int(11) NOT NULL,
  `f_reviewed` tinyint(1) NOT NULL DEFAULT 0,
  `f_archived` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`feedback_id`, `f_firstname`, `f_lastname`, `f_email`, `f_subject`, `f_message`, `f_created_at`, `visitor_id`, `f_reviewed`, `f_archived`) VALUES
(4, 'Ali', 'Mohamed', 'ali.mohamed@example.com', 'Great Zoo Experience', 'I enjoyed visiting the zoo. The animals were well taken care of and staff were friendly.', '2025-11-30 13:48:38', 1, 2, 0),
(5, 'Gus', 'Tester', 'g.tester@mail.com', 'Great Experience', 'The new giraffe enclosure is amazing! However, the ice cream stand ran out of chocolate.', '2025-11-30 13:48:38', 1, 1, 0),
(6, 'OSMAN', 'HASSAN', 'osmansuleiman466@gmail.com', 'Data security', 'Since now we have completed many files, let\'s move to the best one we can move, which is Feedback. Feedback the user gives should enter to that database under the table Feedback. So let me also share with you, this is what I have as per the Feedback database I will also share with you. And that\'s the file name, let\'s move to that file. The user can give Feedback, it enters the database. The admin can also see the Feedback view and repeat Feedback from here. This is where the admin can also see, view the un-reviewed Feedback or view reviewed Feedback, the admin will also see it. So let\'s move on to that page, let\'s move on to that page. Thank you, thank you very much, everything is working. And here is my database also.', '2025-11-30 13:48:38', 8, 1, 0),
(7, 'OSMAN', 'HASSAN', 'osmansuleiman466@gmail.com', 'Data security', 'zz', '2025-11-30 13:48:38', 8, 0, 0),
(8, 'OSMAN', 'HASSAN', 'osmansuleiman466@gmail.com', 'as', 'as', '2025-11-30 13:48:38', 8, 0, 0),
(9, 'OSMAN', 'HASSAN', 'osmansuleiman466@gmail.comh', 'Data security', 'For the reason why my visitor\'s book tickets does not load the CSS, I don\'t know, but it is something that could that I have discovered. You are seeing sometimes, the base path is admin-vendor-jquery-jquery.main.js I can also see another one, admin-vendor-jquery-easy-admin-vendor-chat.css-chat.main.script I don\'t have all those. This is my project folder for the admin. I don\'t know where you have gotten all those. So, what might be the problem? There is nothing like vendor in my admin folder. So, kindly help. Still, I am struggling. The styles are not being loaded.', '2025-11-30 13:48:38', 1, 0, 0),
(10, 'OSMANs', 'HASSAN', 'visitor@gmail.com', 'Data security', 'fg', '2025-11-30 13:48:38', 1, 0, 0),
(11, 'OSMANs', 'HASSAN', 'visitor@gmail.com', 'd', 'd', '2025-11-30 13:48:53', 1, 0, 0),
(12, 'OSMANs', 'HASSAN', 'visitor@gmail.com', 'd', 'd', '2025-11-30 16:30:13', 1, 0, 0),
(13, 'OSMANs', 'HASSAN', 'visitor@gmail.com', 'Data security', 'a', '2025-11-30 18:54:30', 1, 0, 0),
(14, 'OSMAN', 'HASSAN', 'osmansuleiman466@gmail.com', 'asdf ss ss ss ss', 'include \'includes/footer.php\';', '2025-12-02 16:09:52', 1, 0, 0),
(15, 'OSMAN', 'HASSAN', 'visitor@gmail.com', 'Data security', 'ok', '2026-01-12 07:15:21', 1, 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `fish`
--

CREATE TABLE `fish` (
  `animal_id` int(11) NOT NULL,
  `f_body_temp` float NOT NULL,
  `f_water_type` varchar(255) NOT NULL,
  `f_color_variant` varchar(255) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `fish`
--

INSERT INTO `fish` (`animal_id`, `f_body_temp`, `f_water_type`, `f_color_variant`, `name`, `description`, `image_path`) VALUES
(10, 28, 'Saltwater', 'Orange', NULL, NULL, NULL),
(11, 25, 'Freshwater', 'Silver', NULL, NULL, NULL),
(12, 20, 'Saltwater', 'Gray', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `g_id` int(11) NOT NULL,
  `g_file_name` varchar(255) NOT NULL,
  `g_file_type` enum('image','video') NOT NULL,
  `g_archived` enum('true','false') NOT NULL DEFAULT 'false',
  `name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `gallery`
--

INSERT INTO `gallery` (`g_id`, `g_file_name`, `g_file_type`, `g_archived`, `name`, `description`, `image_path`) VALUES
(1, '', 'image', 'false', 'Lion', 'A majestic lion resting in the grass.', 'img/gallery/lion.jpg'),
(2, '', 'image', 'false', 'Monkey', 'A playful monkey swinging from a tree.', 'img/gallery/monkey.jpg'),
(3, '', 'image', 'false', 'Tiger', 'A striped tiger looking intently ahead.', 'img/gallery/tiger.jpg'),
(4, '', 'image', 'false', 'Elephant', 'An elephant cooling off with water.', 'img/gallery/elephant.jpg'),
(5, '', 'image', 'false', 'Giraffe', 'A tall giraffe eating leaves from a high branch.', 'img/gallery/giraffe.jpg'),
(6, '', 'image', 'false', 'Zebra', 'A zebra standing peacefully in the savanna.', 'img/gallery/zebra.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `locations`
--

CREATE TABLE `locations` (
  `location_id` int(11) NOT NULL,
  `location_name` varchar(255) NOT NULL,
  `location_archived` enum('true','false') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `locations`
--

INSERT INTO `locations` (`location_id`, `location_name`, `location_archived`) VALUES
(1, 'Main Enclosure', 'false'),
(2, 'Aviary', 'false'),
(3, 'Aquarium', 'false'),
(4, 'Reptile House', 'false'),
(5, 'Amphibian Habitat', 'false');

-- --------------------------------------------------------

--
-- Table structure for table `mammals`
--

CREATE TABLE `mammals` (
  `animal_id` int(11) NOT NULL,
  `m_gest_period` varchar(255) NOT NULL,
  `m_category` varchar(255) NOT NULL,
  `m_avg_body_temp` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `mammals`
--

INSERT INTO `mammals` (`animal_id`, `m_gest_period`, `m_category`, `m_avg_body_temp`) VALUES
(1, '110', 'Carnivore', 38.5),
(2, '150', 'Primate', 37.5),
(3, '105', 'Carnivore', 38),
(4, '660', 'Herbivore', 36.5),
(5, '450', 'Herbivore', 38.5),
(6, '360', 'Herbivore', 38);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `token_id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `token_code` varchar(6) NOT NULL,
  `created_at` datetime NOT NULL,
  `expires_at` datetime NOT NULL,
  `used` enum('true','false') NOT NULL DEFAULT 'false'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`token_id`, `email`, `token_code`, `created_at`, `expires_at`, `used`) VALUES
(7, 'osmansuleiman466@gmail.com', '718168', '2025-12-16 14:45:23', '2025-12-16 15:00:23', 'true'),
(8, 'cikramainasaleban@gmail.com', '101171', '2025-12-16 14:58:06', '2025-12-16 15:13:06', 'true'),
(9, 'osmansuleiman465@gmail.com', '622389', '2025-12-16 15:18:27', '2025-12-16 15:33:27', 'true'),
(10, 'cikramainasaleban@gmail.com', '660908', '2025-12-17 12:42:58', '2025-12-17 12:57:58', 'true'),
(11, 'cikramainasaleban@gmail.com', '977371', '2025-12-17 12:51:08', '2025-12-17 13:06:08', 'true'),
(12, 'osmansuleiman465@gmail.com', '927648', '2025-12-17 13:18:01', '2025-12-17 13:33:01', 'true');

-- --------------------------------------------------------

--
-- Table structure for table `reptiles`
--

CREATE TABLE `reptiles` (
  `animal_id` int(11) NOT NULL,
  `r_rep_type` varchar(255) NOT NULL,
  `r_clutch_size` float NOT NULL,
  `r_num_offspring` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `reptiles`
--

INSERT INTO `reptiles` (`animal_id`, `r_rep_type`, `r_clutch_size`, `r_num_offspring`, `name`, `description`, `image_path`) VALUES
(13, '0', 50, 45, NULL, NULL, NULL),
(14, '0', 2, 2, NULL, NULL, NULL),
(15, '0', 8, 8, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `sponsored_animals`
--

CREATE TABLE `sponsored_animals` (
  `sa_id` int(11) NOT NULL,
  `animal_id` int(11) NOT NULL,
  `sponsor_id` int(11) NOT NULL,
  `sponsor_band` varchar(1) NOT NULL,
  `total_price` int(11) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `signage_photo` varchar(255) NOT NULL,
  `s_url` varchar(255) NOT NULL,
  `s_status` enum('unreviewed','accepted','rejected') NOT NULL DEFAULT 'unreviewed'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `sponsored_animals`
--

INSERT INTO `sponsored_animals` (`sa_id`, `animal_id`, `sponsor_id`, `sponsor_band`, `total_price`, `start_date`, `end_date`, `signage_photo`, `s_url`, `s_status`) VALUES
(1, 3, 6, 'P', 100000, '2026-01-15', '2026-12-31', 'tiger_platinum.jpg', 'https://url-shortener.me/7D03', 'accepted'),
(2, 4, 3, 'S', 60000, '2026-02-01', '2026-12-31', 'elephant_sign.jpg', 'https://equitybank.com\r\n', 'rejected');

-- --------------------------------------------------------

--
-- Table structure for table `sponsors`
--

CREATE TABLE `sponsors` (
  `sponsor_id` int(11) NOT NULL,
  `s_client_name` varchar(255) NOT NULL,
  `s_existing_customer` enum('yes','no') NOT NULL,
  `s_phone_number` bigint(15) NOT NULL,
  `s_client_address` varchar(255) NOT NULL,
  `s_yearly_revenue` int(11) NOT NULL,
  `s_email` varchar(255) NOT NULL,
  `s_password` varchar(255) NOT NULL,
  `s_business_type` varchar(255) NOT NULL,
  `s_approved` enum('true','false','rejected') NOT NULL DEFAULT 'false',
  `s_archived` enum('true','false') NOT NULL DEFAULT 'false',
  `name` varchar(255) DEFAULT NULL,
  `logo_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `sponsors`
--

INSERT INTO `sponsors` (`sponsor_id`, `s_client_name`, `s_existing_customer`, `s_phone_number`, `s_client_address`, `s_yearly_revenue`, `s_email`, `s_password`, `s_business_type`, `s_approved`, `s_archived`, `name`, `logo_path`) VALUES
(1, 'Safari.com', 'yes', 0, '', 10000, 'safari@example.com', '', '', 'false', 'false', NULL, 'img/sponsors/safari.jpg'),
(2, 'Investor', 'yes', 0, '', 0, 'investor@example.com', '', '', 'false', 'false', NULL, 'img/sponsors/investor.jpg'),
(3, 'Equity Bank', 'yes', 0, '', 0, 'equity@example.com', '', '', 'false', 'false', NULL, 'img/sponsors/equity.jpg'),
(4, 'Safaricom Sponsor ', 'yes', 0, 'n/a', 150000, 'safaricom@sponsor.com', '$2y$10$b8PIosUNv.yx17IMMEJMs.ZxEzr6QCIP4Vi5Cn.wPF82ve4gJJlX6', 'n/a', 'true', 'false', 'Safaricom ', 'img/sponsors/safari.jpg'),
(6, 'Osman Suleiman', 'yes', 123456789, 'Nairobi, Kenya', 345678, 'osmansuleiman465@gmail.com', '$2y$10$ZXpKl1yKITOIwJtF4eLtPOF9mXk3yytL.bwDRj1siS3OmLoyTfvpO', 'Individual', 'true', 'false', 'Osman Suleiman', NULL),
(7, 'dd', 'yes', 233434343343433, 'Nairobi,KE', 0, 'safaricom@sponsor.comqsssssssss', '$2y$10$7/W3vfJLpYp.wXatM.0Zzu9ATVAZJtbLXhPphzN1IpgsJi/2.jice', 'Retail', 'false', 'false', 'OSMAN HASSAN', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `sponsorship_rebuttals`
--

CREATE TABLE `sponsorship_rebuttals` (
  `rebuttal_id` int(11) NOT NULL,
  `sa_id` int(11) NOT NULL,
  `rebuttal_message` text NOT NULL,
  `submission_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sponsorship_rebuttals`
--

INSERT INTO `sponsorship_rebuttals` (`rebuttal_id`, `sa_id`, `rebuttal_message`, `submission_date`) VALUES
(1, 1, 'test', '2025-12-02 13:29:10'),
(2, 1, 'Let\'s do this You give me a currently with a reports folder on a database Sponsorship, report all I never understood anything about That what does it mean Like if you have been declined for a request Does it mean you are Does it mean you want to now apologize and say I want to this this and this So what does that file mean I never understand those words It\'s unheard English', '2025-12-02 18:17:46'),
(5, 10, 'Let\'s do this You give me a currently with a reports folder on a database Sponsorship, report all I never understood anything about That what does it mean Like if you have been declined for a request Does it mean you are Does it mean you want to now apologize and say I want to this this and this So what does that file mean I never understand those words It\'s unheard English', '2025-12-02 18:18:45'),
(6, 1, 'If you use a book ticket, it enters automatically to the database and then the status of that tick to be pending.', '2026-01-12 04:33:38');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `testimonial_id` int(11) NOT NULL,
  `sponsor_id` int(11) NOT NULL,
  `test_message` varchar(255) NOT NULL,
  `posted_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tickets`
--

CREATE TABLE `tickets` (
  `ticket_id` int(11) NOT NULL,
  `book_name` varchar(255) NOT NULL,
  `child_num` int(11) NOT NULL,
  `senior_num` int(11) NOT NULL DEFAULT 0,
  `student_num` int(11) NOT NULL,
  `regular_num` int(11) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `t_status` enum('PENDING','SUCCESS','FAILED') NOT NULL DEFAULT 'PENDING',
  `t_date` date NOT NULL,
  `visitor_id` int(11) NOT NULL,
  `mpesa_checkout_id` varchar(255) DEFAULT NULL,
  `mpesa_receipt_number` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tickets`
--

INSERT INTO `tickets` (`ticket_id`, `book_name`, `child_num`, `senior_num`, `student_num`, `regular_num`, `total_amount`, `t_status`, `t_date`, `visitor_id`, `mpesa_checkout_id`, `mpesa_receipt_number`) VALUES
(3, 'Wildlife Family Package', 2, 1, 2, 3, 500.00, 'PENDING', '2025-10-14', 1, 'ws_CO_14102025174511187795309050', '9ecf-497b-a4bc-759aa106965e7976'),
(4, 'Wildlife Family Package', 2, 1, 2, 3, 500.00, 'SUCCESS', '2025-10-14', 1, 'ws_CO_14102025174511187795309050', '9ecf-497b-a4bc-759aa106965e7976'),
(5, 'Adventure Safari Package', 1, 0, 1, 2, 500.00, 'SUCCESS', '2025-10-14', 1, 'ws_CO_14102025175022345678901234', 'a7b9-412c-b3de-759aa106968f2345'),
(6, 'Nature Tour Ticket', 0, 2, 1, 1, 5000.00, 'SUCCESS', '2025-10-14', 1, 'ws_CO_14102025175533987654321098', 'b8cd-423d-a5ef-759aa106969a6574'),
(7, 'Zoo Educational Trip', 3, 0, 3, 2, 680.00, 'SUCCESS', '2025-10-14', 1, 'ws_CO_14102025180044321234987654', 'c9de-434e-c6fa-759aa106970b9087'),
(8, 'Group Explorer Package', 4, 1, 2, 4, 4580.00, 'FAILED', '2025-10-14', 1, 'ws_CO_14102025180555987632123456', 'd1ef-445f-d7cb-759aa106971c1234'),
(9, 'Weekend Family Tour', 2, 1, 0, 2, 7800.00, 'FAILED', '2025-10-14', 1, 'ws_CO_14102025181066234567890123', 'e2fg-456g-e8dc-759aa106972d4567'),
(10, 'January Visit', 1, 0, 1, 2, 80000.00, 'SUCCESS', '2025-01-14', 1, 'ws_CO_14012025170011111111111111', 'aa11-1111-aa11-1111aa111111'),
(11, 'February Visit', 2, 1, 0, 1, 50000.00, 'SUCCESS', '2025-02-14', 1, 'ws_CO_14022025170122222222222222', 'bb22-2222-bb22-2222bb222222'),
(12, 'March Visit', 0, 1, 1, 2, 34000.00, 'SUCCESS', '2025-03-14', 1, 'ws_CO_14032025170233333333333333', 'cc33-3333-cc33-3333cc333333'),
(13, 'April Visit', 1, 1, 1, 1, 18000.00, 'SUCCESS', '2025-04-14', 1, 'ws_CO_14042025170344444444444444', 'dd44-4444-dd44-4444dd444444'),
(14, 'May Visit', 3, 0, 2, 1, 30000.00, 'SUCCESS', '2025-05-14', 1, 'ws_CO_14052025170455555555555555', 'ee55-5555-ee55-5555ee555555'),
(15, 'June Visit', 1, 2, 1, 1, 35000.00, 'SUCCESS', '2025-06-14', 1, 'ws_CO_14062025170566666666666666', 'ff66-6666-ff66-6666ff666666'),
(16, 'July Visit', 2, 0, 2, 2, 100000.00, 'SUCCESS', '2025-07-14', 1, 'ws_CO_14072025170677777777777777', 'gg77-7777-gg77-7777gg777777'),
(17, 'August Visit', 1, 1, 0, 3, 40000.00, 'SUCCESS', '2025-08-14', 1, 'ws_CO_14082025170788888888888888', 'hh88-8888-hh88-8888hh888888'),
(18, 'September Visit', 0, 0, 2, 2, 45000.00, 'SUCCESS', '2025-09-14', 1, 'ws_CO_14092025170899999999999999', 'ii99-9999-ii99-9999ii999999'),
(19, 'November Visit', 2, 1, 1, 0, 60000.00, 'SUCCESS', '2025-11-14', 1, 'ws_CO_14112025170912121212121212', 'jj12-1212-jj12-1212jj121212'),
(21, 'Test Ticket', 1, 0, 1, 2, 5000.00, 'SUCCESS', '2025-01-15', 1, 'ws_test_12345', 'rcpt_test_12345'),
(22, ' Ney year Visit', 2, 1, 2, 3, 85000.00, 'SUCCESS', '2026-01-01', 1, 'ws_2026_01', 'rcpt_2026_01'),
(23, 'January Visit', 0, 0, 4, 0, 6000.00, 'PENDING', '2026-01-12', 1, 'ws_CO_12012026070254634795309050', NULL),
(24, 'January Visit', 1, 0, 0, 0, 1.00, 'SUCCESS', '2026-01-12', 1, 'ws_CO_12012026070921248795309050', 'ME3C84523'),
(25, 'January Visit', 0, 18, 0, 0, 18000.00, 'SUCCESS', '2026-01-12', 1, 'ws_CO_12012026071519942795309050', 'M95B83622');

-- --------------------------------------------------------

--
-- Table structure for table `vacancies`
--

CREATE TABLE `vacancies` (
  `vacancy_id` int(11) NOT NULL,
  `v_position` varchar(255) NOT NULL,
  `v_description` longtext NOT NULL,
  `v_type` enum('temporary','permanent','full-time','part-time','contract','internship') NOT NULL,
  `v_start_date` date NOT NULL,
  `v_end_date` date NOT NULL,
  `v_archived` enum('true','false') NOT NULL DEFAULT 'false',
  `v_status` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `vacancies`
--

INSERT INTO `vacancies` (`vacancy_id`, `v_position`, `v_description`, `v_type`, `v_start_date`, `v_end_date`, `v_archived`, `v_status`) VALUES
(1, 'zoo', 'test', 'permanent', '2026-01-15', '2026-06-30', 'false', 'active'),
(2, 'lolo', 'jjj', 'temporary', '2026-01-08', '2026-07-08', 'false', 'active'),
(4, 'lolo', 'lolo', 'temporary', '2026-01-08', '2026-07-08', 'false', 'active'),
(5, 'lolod', 'cc', 'temporary', '2026-01-08', '2026-07-08', 'false', 'active'),
(6, 'lolodk', 'l;lml;l', 'temporary', '2026-01-08', '2026-07-08', 'false', 'available'),
(7, 'st', 'x', 'full-time', '2026-01-08', '2026-07-08', 'false', 'available'),
(8, 'k', 'v', '', '2026-01-08', '2026-07-08', 'false', 'active'),
(9, 'zoo keeper', 'xc', '', '2026-01-08', '2026-07-08', 'false', 'active'),
(10, 'Daily Animal Feeding Tour', 'I think you have misunderstood me, so I don\'t know where you have gotten all that information. Then let\'s start with the vacancies. I\'m going to share with you with my database. Kindly let\'s move one by one. I\'m going to share with you with my database that vacancy table. Then I\'m going to share with you with the application file. Then I\'m going to share with you the application table. After that, I\'m going to share with you with my database configuration file in my project, which is dpconfig.php. So let\'s share with the vacancies, application table, then that config file so that you can give me the full file for everything to avoid errors. Thank you.', 'internship', '2026-01-11', '2026-03-11', 'true', 'closed'),
(11, 'lolos', 'f', '', '2026-01-11', '2026-04-11', 'false', 'active'),
(12, 'apply', 'On my database also I have the vacancies, which are these, so kindly help me, what\'s the problem, it does not fit from the database, I think it does not fit also from the database, so I don\'t know, kindly help me about that, kindly help me about that, so where is the problem, I think we should go back to the vacancies.php now.', 'temporary', '2026-01-14', '2026-05-14', 'false', 'active'),
(13, 'Zoo Guide', 'Assist visitors and explain animal facts', 'permanent', '2026-01-12', '2026-12-31', 'false', 'active'),
(14, 'Animal Caretaker', 'Feed and monitor animal health daily', 'temporary', '2026-01-10', '2026-08-10', 'false', 'active'),
(15, 'Ticketing Officer', 'Handle visitor ticket sales and inquiries', 'full-time', '2026-01-09', '2026-09-09', 'false', 'active'),
(16, 'Park Cleaner', 'Maintain cleanliness across zoo areas', 'part-time', '2026-01-27', '2026-02-19', 'false', 'available'),
(17, 'Event Coordinator', 'Plan and organize zoo events and tours', 'internship', '2026-01-12', '2026-12-31', 'false', 'available'),
(18, 'Security Guard', 'Ensure safety of visitors and animals', 'permanent', '2026-01-12', '2026-12-31', 'false', 'available');

-- --------------------------------------------------------

--
-- Table structure for table `visitors`
--

CREATE TABLE `visitors` (
  `visitor_id` int(11) NOT NULL,
  `v_firstname` varchar(255) NOT NULL,
  `v_lastname` varchar(255) NOT NULL,
  `v_email` varchar(255) NOT NULL,
  `v_address` varchar(255) NOT NULL,
  `v_password` varchar(255) NOT NULL,
  `v_phonenumber` varchar(50) DEFAULT NULL,
  `v_archived` enum('true','false') NOT NULL DEFAULT 'false',
  `v_is_verified` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `visitors`
--

INSERT INTO `visitors` (`visitor_id`, `v_firstname`, `v_lastname`, `v_email`, `v_address`, `v_password`, `v_phonenumber`, `v_archived`, `v_is_verified`) VALUES
(1, 'OSMAN', 'HASSAN', 'visitor@gmail.com', 'Nairobi,KE', '$2y$10$vIuo0ooXGnPSzaNgD3ed/O0qCBsmXVKQVtwLYnivGZjxF5l9Z5eU6', NULL, 'false', 1),
(8, 'OSMANs', 'HASSAN', 'rr@gm', 'Nairobi,KE', '$2y$10$9B7.KtGaALhYgOpyzyD8SuQ17aIbTyg3rfiH5kdRHZD5swdrUEF8K', NULL, 'false', 1),
(9, 'OSMAN', 'HASSAN', 'cikramainasaleban@gmail.com', 'Nairobi,KE', '$2y$10$ouerUssulxiBwH9eSmewJuF/DlA4Z/.FSOCAKE9l4Rp.QOC5ZFaQO', NULL, 'false', 1),
(10, 'John', 'Omondi', 'john1@example.com', 'Nairobi, KE', 'a5391e96f8d48a62e8c85381df108e98', NULL, 'false', 0),
(11, 'Mary', 'Njeri', 'mary2@example.com', 'Nairobi, KE', '61f619f70f21acf46f4848e0768715fe', NULL, 'false', 0),
(12, 'Peter', 'Mutua', 'peter3@example.com', 'Nakuru, KE', '56f323e456d774d93e68442000570af3', NULL, '', 0),
(13, 'Alice', 'Wambui', 'alice4@example.com', 'Mombasa, KE', '8714bd74bdd83c760184dd89c829f3a2', NULL, 'true', 0),
(14, 'David', 'Kiptoo', 'david5@example.com', 'Eldoret, KE', '38ad33e2fc083c2843f12f8c6bb6b092', NULL, 'true', 0),
(15, 'Sarah', 'Abdi', 'sarah6@example.com', 'Nairobi, KE', '4eb641b60073572fcd1afe9017ac52db', NULL, '', 0),
(16, 'Brian', 'Otieno', 'brian7@example.com', 'Kisumu, KE', 'fbc3ce5989954bfaa29eb83b487e5ef6', NULL, 'true', 0),
(17, 'Linda', 'Mwangi', 'linda8@example.com', 'Thika, KE', 'a50a64a5037e32beccce8648766dc547', NULL, '', 0),
(18, 'Kelvin', 'Koech', 'kelvin9@example.com', 'Nakuru, KE', '9e7d384657314c5ae2933423559f5648', NULL, '', 1),
(19, 'Ruth', 'Achieng', 'ruth10@example.com', 'Kisii, KE', '87424072a2bc4cd4ca9cb79e970e2ca8', NULL, 'true', 1),
(20, 'OSMAN', 'HASSAN', 'admin@zoo.com', '', '$2y$10$MiAHGbYvewN85lYvBYIm6eeE0EG/jw7tYkZVGVgIZ3tj84RrQz/22', '2547953090', 'false', 0),
(21, 'OSMAN', 'HASSAN', 'visitor@gmail.comssss', 'visitor@gmail.comqwer', '$2y$10$E4ExNLS5i/.UZkefczBEiuHnXF5.z7HM/xUvOuwypZmtabU/QAanC', NULL, '', 1);

-- --------------------------------------------------------

--
-- Table structure for table `watchlist`
--

CREATE TABLE `watchlist` (
  `watch_id` int(11) NOT NULL,
  `animal_id` int(11) NOT NULL,
  `watch_description` longtext NOT NULL,
  `watch_severity` enum('high','medium','low') NOT NULL,
  `watch_attended` enum('true','false') NOT NULL,
  `watch_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `watchlist`
--

INSERT INTO `watchlist` (`watch_id`, `animal_id`, `watch_description`, `watch_severity`, `watch_attended`, `watch_date`) VALUES
(1, 1, 'd', 'medium', 'true', '2025-10-06'),
(2, 1, 'd', 'medium', 'false', '2025-10-06'),
(3, 15, 'm', 'low', 'true', '2025-11-26'),
(4, 15, 'CODEAI', 'high', 'false', '2025-11-26');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `admin_email` (`admin_email`);

--
-- Indexes for table `amphibians`
--
ALTER TABLE `amphibians`
  ADD PRIMARY KEY (`animal_id`);

--
-- Indexes for table `animals`
--
ALTER TABLE `animals`
  ADD PRIMARY KEY (`animal_id`),
  ADD KEY `location_id` (`location_id`),
  ADD KEY `class_id` (`class_id`);

--
-- Indexes for table `animal_images`
--
ALTER TABLE `animal_images`
  ADD PRIMARY KEY (`animal_id`,`image_name`);

--
-- Indexes for table `animal_of_the_week`
--
ALTER TABLE `animal_of_the_week`
  ADD PRIMARY KEY (`an_week_id`),
  ADD KEY `animal_id` (`animal_id`);

--
-- Indexes for table `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`application_id`),
  ADD KEY `vacancy_id` (`vacancy_id`);

--
-- Indexes for table `birds`
--
ALTER TABLE `birds`
  ADD PRIMARY KEY (`animal_id`);

--
-- Indexes for table `chatbot_rules`
--
ALTER TABLE `chatbot_rules`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `keyword_trigger` (`keyword_trigger`);

--
-- Indexes for table `classifications`
--
ALTER TABLE `classifications`
  ADD PRIMARY KEY (`class_id`),
  ADD UNIQUE KEY `class_table_name` (`class_table_name`);

--
-- Indexes for table `contact_list`
--
ALTER TABLE `contact_list`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`e_id`),
  ADD UNIQUE KEY `e_email` (`e_email`),
  ADD KEY `application_id` (`application_id`),
  ADD KEY `vacancy_id` (`vacancy_id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`event_id`);

--
-- Indexes for table `event_registrations`
--
ALTER TABLE `event_registrations`
  ADD PRIMARY KEY (`registration_id`),
  ADD UNIQUE KEY `unique_registration` (`visitor_id`,`event_id`),
  ADD KEY `event_id` (`event_id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`feedback_id`),
  ADD KEY `visitor_id` (`visitor_id`);

--
-- Indexes for table `fish`
--
ALTER TABLE `fish`
  ADD PRIMARY KEY (`animal_id`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`g_id`);

--
-- Indexes for table `locations`
--
ALTER TABLE `locations`
  ADD PRIMARY KEY (`location_id`);

--
-- Indexes for table `mammals`
--
ALTER TABLE `mammals`
  ADD PRIMARY KEY (`animal_id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`token_id`),
  ADD KEY `idx_email` (`email`);

--
-- Indexes for table `reptiles`
--
ALTER TABLE `reptiles`
  ADD PRIMARY KEY (`animal_id`);

--
-- Indexes for table `sponsored_animals`
--
ALTER TABLE `sponsored_animals`
  ADD PRIMARY KEY (`sa_id`),
  ADD KEY `animal_id` (`animal_id`),
  ADD KEY `sponsor_id` (`sponsor_id`);

--
-- Indexes for table `sponsors`
--
ALTER TABLE `sponsors`
  ADD PRIMARY KEY (`sponsor_id`),
  ADD UNIQUE KEY `s_email` (`s_email`);

--
-- Indexes for table `sponsorship_rebuttals`
--
ALTER TABLE `sponsorship_rebuttals`
  ADD PRIMARY KEY (`rebuttal_id`),
  ADD KEY `sa_id` (`sa_id`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`testimonial_id`),
  ADD KEY `sponsor_id` (`sponsor_id`);

--
-- Indexes for table `tickets`
--
ALTER TABLE `tickets`
  ADD PRIMARY KEY (`ticket_id`),
  ADD KEY `visitor_id` (`visitor_id`);

--
-- Indexes for table `vacancies`
--
ALTER TABLE `vacancies`
  ADD PRIMARY KEY (`vacancy_id`);

--
-- Indexes for table `visitors`
--
ALTER TABLE `visitors`
  ADD PRIMARY KEY (`visitor_id`),
  ADD UNIQUE KEY `v_email` (`v_email`);

--
-- Indexes for table `watchlist`
--
ALTER TABLE `watchlist`
  ADD PRIMARY KEY (`watch_id`),
  ADD KEY `animal_id` (`animal_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `animals`
--
ALTER TABLE `animals`
  MODIFY `animal_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `animal_of_the_week`
--
ALTER TABLE `animal_of_the_week`
  MODIFY `an_week_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `applications`
--
ALTER TABLE `applications`
  MODIFY `application_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `chatbot_rules`
--
ALTER TABLE `chatbot_rules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `classifications`
--
ALTER TABLE `classifications`
  MODIFY `class_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `contact_list`
--
ALTER TABLE `contact_list`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `e_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `event_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `event_registrations`
--
ALTER TABLE `event_registrations`
  MODIFY `registration_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `feedback_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `g_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `locations`
--
ALTER TABLE `locations`
  MODIFY `location_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `token_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `sponsored_animals`
--
ALTER TABLE `sponsored_animals`
  MODIFY `sa_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `sponsors`
--
ALTER TABLE `sponsors`
  MODIFY `sponsor_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `sponsorship_rebuttals`
--
ALTER TABLE `sponsorship_rebuttals`
  MODIFY `rebuttal_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `testimonial_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tickets`
--
ALTER TABLE `tickets`
  MODIFY `ticket_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `vacancies`
--
ALTER TABLE `vacancies`
  MODIFY `vacancy_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `visitors`
--
ALTER TABLE `visitors`
  MODIFY `visitor_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `watchlist`
--
ALTER TABLE `watchlist`
  MODIFY `watch_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `amphibians`
--
ALTER TABLE `amphibians`
  ADD CONSTRAINT `amphibians_ibfk_1` FOREIGN KEY (`animal_id`) REFERENCES `animals` (`animal_id`);

--
-- Constraints for table `animals`
--
ALTER TABLE `animals`
  ADD CONSTRAINT `animals_ibfk_1` FOREIGN KEY (`location_id`) REFERENCES `locations` (`location_id`),
  ADD CONSTRAINT `animals_ibfk_2` FOREIGN KEY (`class_id`) REFERENCES `classifications` (`class_id`);

--
-- Constraints for table `animal_images`
--
ALTER TABLE `animal_images`
  ADD CONSTRAINT `animal_images_ibfk_1` FOREIGN KEY (`animal_id`) REFERENCES `animals` (`animal_id`);

--
-- Constraints for table `animal_of_the_week`
--
ALTER TABLE `animal_of_the_week`
  ADD CONSTRAINT `animal_of_the_week_ibfk_1` FOREIGN KEY (`animal_id`) REFERENCES `animals` (`animal_id`);

--
-- Constraints for table `applications`
--
ALTER TABLE `applications`
  ADD CONSTRAINT `applications_ibfk_1` FOREIGN KEY (`vacancy_id`) REFERENCES `vacancies` (`vacancy_id`);

--
-- Constraints for table `birds`
--
ALTER TABLE `birds`
  ADD CONSTRAINT `birds_ibfk_1` FOREIGN KEY (`animal_id`) REFERENCES `animals` (`animal_id`);

--
-- Constraints for table `employees`
--
ALTER TABLE `employees`
  ADD CONSTRAINT `employees_ibfk_1` FOREIGN KEY (`application_id`) REFERENCES `applications` (`application_id`),
  ADD CONSTRAINT `employees_ibfk_2` FOREIGN KEY (`vacancy_id`) REFERENCES `vacancies` (`vacancy_id`);

--
-- Constraints for table `event_registrations`
--
ALTER TABLE `event_registrations`
  ADD CONSTRAINT `event_registrations_ibfk_1` FOREIGN KEY (`visitor_id`) REFERENCES `visitors` (`visitor_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `event_registrations_ibfk_2` FOREIGN KEY (`event_id`) REFERENCES `events` (`event_id`) ON DELETE CASCADE;

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`visitor_id`) REFERENCES `visitors` (`visitor_id`);

--
-- Constraints for table `fish`
--
ALTER TABLE `fish`
  ADD CONSTRAINT `fish_ibfk_1` FOREIGN KEY (`animal_id`) REFERENCES `animals` (`animal_id`);

--
-- Constraints for table `mammals`
--
ALTER TABLE `mammals`
  ADD CONSTRAINT `mammals_ibfk_1` FOREIGN KEY (`animal_id`) REFERENCES `animals` (`animal_id`);

--
-- Constraints for table `reptiles`
--
ALTER TABLE `reptiles`
  ADD CONSTRAINT `reptiles_ibfk_1` FOREIGN KEY (`animal_id`) REFERENCES `animals` (`animal_id`);

--
-- Constraints for table `sponsored_animals`
--
ALTER TABLE `sponsored_animals`
  ADD CONSTRAINT `sponsored_animals_ibfk_1` FOREIGN KEY (`animal_id`) REFERENCES `animals` (`animal_id`),
  ADD CONSTRAINT `sponsored_animals_ibfk_2` FOREIGN KEY (`sponsor_id`) REFERENCES `sponsors` (`sponsor_id`);

--
-- Constraints for table `sponsorship_rebuttals`
--
ALTER TABLE `sponsorship_rebuttals`
  ADD CONSTRAINT `sponsorship_rebuttals_ibfk_1` FOREIGN KEY (`sa_id`) REFERENCES `sponsored_animals` (`sa_id`) ON DELETE CASCADE;

--
-- Constraints for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD CONSTRAINT `testimonials_ibfk_1` FOREIGN KEY (`sponsor_id`) REFERENCES `sponsors` (`sponsor_id`);

--
-- Constraints for table `tickets`
--
ALTER TABLE `tickets`
  ADD CONSTRAINT `tickets_ibfk_1` FOREIGN KEY (`visitor_id`) REFERENCES `visitors` (`visitor_id`);

--
-- Constraints for table `watchlist`
--
ALTER TABLE `watchlist`
  ADD CONSTRAINT `watchlist_ibfk_1` FOREIGN KEY (`animal_id`) REFERENCES `animals` (`animal_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
