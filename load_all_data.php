<?php
// Database connection details
$servername = "localhost";
$username = "your_username";
$password = "your_password";
$dbname = "zoomis";

// Create a database connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// -------------------- Step 1: Clear existing data from tables --------------------
echo "<h3>Clearing existing data...</h3>";

// Disable foreign key checks to allow TRUNCATE
$conn->query("SET FOREIGN_KEY_CHECKS = 0;");

// The order of tables to clear is important due to foreign key constraints.
$tables_to_clear = ['sponsored_animals', 'animal_of_the_week', 'gallery', 'birds', 'fish', 'reptiles', 'amphibians', 'mammals', 'animals', 'sponsors', 'locations', 'classifications'];
foreach ($tables_to_clear as $table) {
    if ($conn->query("TRUNCATE TABLE $table")) {
        echo "Table '" . $table . "' cleared successfully.<br>";
    } else {
        echo "Error clearing table '" . $table . "': " . $conn->error . "<br>";
    }
}

// Re-enable foreign key checks
$conn->query("SET FOREIGN_KEY_CHECKS = 1;");
echo "<hr>";

// -------------------- Step 2: Load new data into tables --------------------
echo "<h3>Loading new data...</h3>";

// -------------------- Classifications (Parent Table) --------------------
echo "<h3>Loading Classifications Data...</h3>";
$classifications = [
    [1, 'Mammal', 'mammals', 'false'],
    [2, 'Bird', 'birds', 'false'],
    [3, 'Fish', 'fish', 'false'],
    [4, 'Reptile', 'reptiles', 'false'],
    [5, 'Amphibian', 'amphibians', 'false']
];
$stmt_classifications = $conn->prepare("INSERT INTO classifications (class_id, class_display_name, class_table_name, class_archived) VALUES (?, ?, ?, ?)");
if ($stmt_classifications) {
    $stmt_classifications->bind_param("isss", $class_id, $class_display_name, $class_table_name, $class_archived);
    foreach ($classifications as $classification) {
        list($class_id, $class_display_name, $class_table_name, $class_archived) = $classification;
        if ($stmt_classifications->execute()) {
            echo "Inserted classification: " . $class_display_name . "<br>";
        } else {
            echo "Error inserting classification " . $class_display_name . ": " . $stmt_classifications->error . "<br>";
        }
    }
    $stmt_classifications->close();
}
echo "<hr>";

// -------------------- Locations (Parent Table) --------------------
echo "<h3>Loading Locations Data...</h3>";
$locations = [
    [1, 'Main Enclosure', 'false'],
    [2, 'Aviary', 'false'],
    [3, 'Aquarium', 'false'],
    [4, 'Reptile House', 'false'],
    [5, 'Amphibian Habitat', 'false']
];
$stmt_locations = $conn->prepare("INSERT INTO locations (location_id, location_name, location_archived) VALUES (?, ?, ?)");
if ($stmt_locations) {
    $stmt_locations->bind_param("iss", $location_id, $location_name, $location_archived);
    foreach ($locations as $location) {
        list($location_id, $location_name, $location_archived) = $location;
        if ($stmt_locations->execute()) {
            echo "Inserted location: " . $location_name . "<br>";
        } else {
            echo "Error inserting location " . $location_name . ": " . $stmt_locations->error . "<br>";
        }
    }
    $stmt_locations->close();
}
echo "<hr>";

// -------------------- Animals (Child Table) --------------------
echo "<h3>Loading Animals Data...</h3>";
// Correctly mapping data to animal IDs and classes
$animal_data = [
    ['Lion', 'Panthera leo', '2020-05-15', 'm', '20 years', 1, 'Carnivore', 'Savanna', 'Widespread', '2025-01-01', 1.2, 190, 'The majestic king of the jungle.', 1, 'Healthy', 'No', 'N/A', '0000-00-00', 'N/A', 'No', 'false'],
    ['Monkey', 'Cercopithecidae', '2022-03-10', 'm', '15 years', 1, 'Omnivore', 'Forests', 'Widespread', '2025-01-02', 0.5, 10, 'A playful and intelligent primate.', 1, 'Healthy', 'No', 'N/A', '0000-00-00', 'N/A', 'No', 'false'],
    ['Tiger', 'Panthera tigris', '2021-08-20', 'f', '25 years', 1, 'Carnivore', 'Forests', 'Endangered', '2025-01-03', 1.0, 250, 'A powerful and solitary predator.', 1, 'Healthy', 'No', 'N/A', '0000-00-00', 'N/A', 'No', 'false'],
    ['Elephant', 'Loxodonta africana', '2015-11-25', 'f', '60 years', 1, 'Herbivore', 'Savanna', 'Vulnerable', '2025-01-04', 3.0, 5000, 'An elephant cooling off with water.', 1, 'Healthy', 'No', 'N/A', '0000-00-00', 'N/A', 'No', 'false'],
    ['Giraffe', 'Giraffa camelopardalis', '2018-02-14', 'm', '25 years', 1, 'Herbivore', 'Savanna', 'Vulnerable', '2025-01-05', 5.0, 1200, 'A tall giraffe eating leaves from a high branch.', 1, 'Healthy', 'No', 'N/A', '0000-00-00', 'N/A', 'No', 'false'],
    ['Zebra', 'Equus quagga', '2019-06-30', 'm', '25 years', 1, 'Herbivore', 'Savanna', 'Stable', '2025-01-06', 1.4, 350, 'A zebra standing peacefully in the savanna.', 1, 'Healthy', 'No', 'N/A', '0000-00-00', 'N/A', 'No', 'false'],
    ['Macaw Parrot', 'Ara macao', '2023-01-10', 'm', '50 years', 2, 'Omnivore', 'Rainforests', 'Stable', '2025-01-07', 0.8, 1, 'These parrots are known for their intelligence and ability to mimic sounds.', 2, 'Healthy', 'No', 'N/A', '0000-00-00', 'N/A', 'No', 'false'],
    ['Great Horned Owl', 'Bubo virginianus', '2023-02-05', 'f', '20 years', 2, 'Carnivore', 'Forests', 'Widespread', '2025-01-08', 0.6, 2, 'A powerful nocturnal predator with keen eyesight and silent flight.', 2, 'Healthy', 'No', 'N/A', '0000-00-00', 'N/A', 'No', 'false'],
    ['Emperor Penguin', 'Aptenodytes forsteri', '2022-07-20', 'm', '20 years', 2, 'Carnivore', 'Antarctic', 'Vulnerable', '2025-01-09', 1.2, 30, 'Although flightless, this bird is a masterful swimmer and diver.', 2, 'Healthy', 'No', 'N/A', '0000-00-00', 'N/A', 'No', 'false'],
    ['Clownfish', 'Amphiprioninae', '2024-03-01', 'm', '10 years', 3, 'Omnivore', 'Coral Reefs', 'Stable', '2025-01-10', 0.1, 0.2, 'Known for their bright orange color and symbiotic relationship with sea anemones.', 3, 'Healthy', 'No', 'N/A', '0000-00-00', 'N/A', 'No', 'false'],
    ['Piranha', 'Pygocentrus', '2023-05-15', 'f', '15 years', 3, 'Carnivore', 'Rivers', 'Widespread', '2025-01-11', 0.2, 0.5, 'A carnivorous freshwater fish famous for its sharp teeth and aggressive feeding habits.', 3, 'Healthy', 'No', 'N/A', '0000-00-00', 'N/A', 'No', 'false'],
    ['Great White Shark', 'Carcharodon carcharias', '2020-08-01', 'f', '70 years', 3, 'Carnivore', 'Oceans', 'Vulnerable', '2025-01-12', 4.5, 1000, 'One of the ocean\'s most feared predators, known for its size and power.', 3, 'Healthy', 'No', 'N/A', '0000-00-00', 'N/A', 'No', 'false'],
    ['Nile Crocodile', 'Crocodylus niloticus', '2019-04-10', 'm', '70 years', 4, 'Carnivore', 'Rivers', 'Widespread', '2025-01-13', 3.5, 400, 'A powerful predator known for its strong jaws and ancient lineage.', 4, 'Healthy', 'No', 'N/A', '0000-00-00', 'N/A', 'No', 'false'],
    ['Leopard Gecko', 'Eublepharis macularius', '2024-01-05', 'f', '20 years', 4, 'Carnivore', 'Deserts', 'Stable', '2025-01-14', 0.15, 0.1, 'A small, spotted lizard with a docile nature and a friendly appearance.', 4, 'Healthy', 'No', 'N/A', '0000-00-00', 'N/A', 'No', 'false'],
    ['Ball Python', 'Python regius', '2023-03-20', 'm', '30 years', 4, 'Carnivore', 'Grasslands', 'Vulnerable', '2025-01-15', 1.5, 1.5, 'This non-venomous snake is known for curling into a ball when threatened.', 4, 'Healthy', 'No', 'N/A', '0000-00-00', 'N/A', 'No', 'false'],
    ['Tree Frog', 'Hylidae', '2024-05-01', 'm', '10 years', 5, 'Insectivore', 'Forests', 'Stable', '2025-01-16', 0.05, 0.02, 'These tiny frogs are known for their vibrant colors and acrobatic climbing skills.', 5, 'Healthy', 'No', 'N/A', '0000-00-00', 'N/A', 'No', 'false'],
    ['Fire Salamander', 'Salamandra salamandra', '2023-08-10', 'f', '20 years', 5, 'Carnivore', 'Forests', 'Stable', '2025-01-17', 0.2, 0.1, 'A beautiful amphibian with a distinctive black and yellow pattern.', 5, 'Healthy', 'No', 'N/A', '0000-00-00', 'N/A', 'No', 'false'],
    ['Cane Toad', 'Rhinella marina', '2022-11-25', 'm', '15 years', 5, 'Omnivore', 'Tropical', 'Invasive', '2025-01-18', 0.25, 1.5, 'A large, warty toad known for its defensive poison glands.', 5, 'Healthy', 'No', 'N/A', '0000-00-00', 'N/A', 'No', 'false']
];
$stmt_animals = $conn->prepare("INSERT INTO animals (an_given_name, an_species_name, an_dob, an_gender, an_avg_lifespan, location_id, an_dietary_req, an_natural_habitat, an_pop_dist, an_joindate, an_height, an_weight, an_description, class_id, an_med_record, an_transfer, an_transfer_reason, an_death_date, an_death_cause, an_incineration, an_archived) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
if ($stmt_animals) {
    $stmt_animals->bind_param("ssisissisiddsisssssss", $an_given_name, $an_species_name, $an_dob, $an_gender, $an_avg_lifespan, $location_id, $an_dietary_req, $an_natural_habitat, $an_pop_dist, $an_joindate, $an_height, $an_weight, $an_description, $class_id, $an_med_record, $an_transfer, $an_transfer_reason, $an_death_date, $an_death_cause, $an_incineration, $an_archived);
    foreach ($animal_data as $animal) {
        list($an_given_name, $an_species_name, $an_dob, $an_gender, $an_avg_lifespan, $location_id, $an_dietary_req, $an_natural_habitat, $an_pop_dist, $an_joindate, $an_height, $an_weight, $an_description, $class_id, $an_med_record, $an_transfer, $an_transfer_reason, $an_death_date, $an_death_cause, $an_incineration, $an_archived) = $animal;
        if ($stmt_animals->execute()) {
            echo "Inserted animal: " . $an_given_name . "<br>";
        } else {
            echo "Error inserting animal " . $an_given_name . ": " . $stmt_animals->error . "<br>";
        }
    }
    $stmt_animals->close();
}
echo "<hr>";

// -------------------- Mammals --------------------
echo "<h3>Loading Mammals Data...</h3>";
$mammal_data = [
    ['Lion', 110, 'Carnivore', 38.5],
    ['Monkey', 150, 'Primate', 37.5],
    ['Tiger', 105, 'Carnivore', 38.0],
    ['Elephant', 660, 'Herbivore', 36.5],
    ['Giraffe', 450, 'Herbivore', 38.5],
    ['Zebra', 360, 'Herbivore', 38.0]
];
$stmt_mammals = $conn->prepare("INSERT INTO mammals (animal_id, m_gest_period, m_category, m_avg_body_temp) VALUES ((SELECT animal_id FROM animals WHERE an_given_name = ?), ?, ?, ?)");
if ($stmt_mammals) {
    $stmt_mammals->bind_param("sisd", $an_given_name, $m_gest_period, $m_category, $m_avg_body_temp);
    foreach ($mammal_data as $mammal) {
        list($an_given_name, $m_gest_period, $m_category, $m_avg_body_temp) = $mammal;
        if ($stmt_mammals->execute()) {
            echo "Inserted mammal: " . $an_given_name . "<br>";
        } else {
            echo "Error inserting mammal " . $an_given_name . ": " . $stmt_mammals->error . "<br>";
        }
    }
    $stmt_mammals->close();
}
echo "<hr>";

// -------------------- Birds --------------------
echo "<h3>Loading Birds Data...</h3>";
$bird_data = [
    ['Macaw Parrot', 'Woven nest', 3, 1.2, 'yes', 'Red'],
    ['Great Horned Owl', 'Platform nest', 2, 1.5, 'yes', 'Gray'],
    ['Emperor Penguin', 'No nest', 1, 0.6, 'no', 'Black']
];
$stmt_birds = $conn->prepare("INSERT INTO birds (animal_id, b_nest_const, b_clutch_size, b_wingspan, b_ability_fly, b_color_variant) VALUES ((SELECT animal_id FROM animals WHERE an_given_name = ?), ?, ?, ?, ?, ?)");
if ($stmt_birds) {
    $stmt_birds->bind_param("sisdss", $an_given_name, $b_nest_const, $b_clutch_size, $b_wingspan, $b_ability_fly, $b_color_variant);
    foreach ($bird_data as $bird) {
        list($an_given_name, $b_nest_const, $b_clutch_size, $b_wingspan, $b_ability_fly, $b_color_variant) = $bird;
        if ($stmt_birds->execute()) {
            echo "Inserted bird: " . $an_given_name . "<br>";
        } else {
            echo "Error inserting bird " . $an_given_name . ": " . $stmt_birds->error . "<br>";
        }
    }
    $stmt_birds->close();
}
echo "<hr>";

// -------------------- Fish --------------------
echo "<h3>Loading Fish Data...</h3>";
$fish_data = [
    ['Clownfish', 28.0, 'Saltwater', 'Orange'],
    ['Piranha', 25.0, 'Freshwater', 'Silver'],
    ['Great White Shark', 20.0, 'Saltwater', 'Gray']
];
$stmt_fish = $conn->prepare("INSERT INTO fish (animal_id, f_body_temp, f_water_type, f_color_variant) VALUES ((SELECT animal_id FROM animals WHERE an_given_name = ?), ?, ?, ?)");
if ($stmt_fish) {
    $stmt_fish->bind_param("sdss", $an_given_name, $f_body_temp, $f_water_type, $f_color_variant);
    foreach ($fish_data as $fish) {
        list($an_given_name, $f_body_temp, $f_water_type, $f_color_variant) = $fish;
        if ($stmt_fish->execute()) {
            echo "Inserted fish: " . $an_given_name . "<br>";
        } else {
            echo "Error inserting fish " . $an_given_name . ": " . $stmt_fish->error . "<br>";
        }
    }
    $stmt_fish->close();
}
echo "<hr>";

// -------------------- Reptiles --------------------
echo "<h3>Loading Reptiles Data...</h3>";
$reptile_data = [
    ['Nile Crocodile', 'Oviparous', 50, 45],
    ['Leopard Gecko', 'Oviparous', 2, 2],
    ['Ball Python', 'Oviparous', 8, 8]
];
$stmt_reptiles = $conn->prepare("INSERT INTO reptiles (animal_id, r_rep_type, r_clutch_size, r_num_offspring) VALUES ((SELECT animal_id FROM animals WHERE an_given_name = ?), ?, ?, ?)");
if ($stmt_reptiles) {
    $stmt_reptiles->bind_param("sisi", $an_given_name, $r_rep_type, $r_clutch_size, $r_num_offspring);
    foreach ($reptile_data as $reptile) {
        list($an_given_name, $r_rep_type, $r_clutch_size, $r_num_offspring) = $reptile;
        if ($stmt_reptiles->execute()) {
            echo "Inserted reptile: " . $an_given_name . "<br>";
        } else {
            echo "Error inserting reptile " . $an_given_name . ": " . $stmt_reptiles->error . "<br>";
        }
    }
    $stmt_reptiles->close();
}
echo "<hr>";

// -------------------- Amphibians --------------------
echo "<h3>Loading Amphibians Data...</h3>";
$amphibian_data = [
    ['Tree Frog', 'Oviparous', 500, 450],
    ['Fire Salamander', 'Ovoviviparous', 30, 25],
    ['Cane Toad', 'Oviparous', 30000, 25000]
];
$stmt_amphibians = $conn->prepare("INSERT INTO amphibians (animal_id, am_rep_type, am_clutch_size, am_num_offspring) VALUES ((SELECT animal_id FROM animals WHERE an_given_name = ?), ?, ?, ?)");
if ($stmt_amphibians) {
    $stmt_amphibians->bind_param("sisi", $an_given_name, $am_rep_type, $am_clutch_size, $am_num_offspring);
    foreach ($amphibian_data as $amphibian) {
        list($an_given_name, $am_rep_type, $am_clutch_size, $am_num_offspring) = $amphibian;
        if ($stmt_amphibians->execute()) {
            echo "Inserted amphibian: " . $an_given_name . "<br>";
        } else {
            echo "Error inserting amphibian " . $an_given_name . ": " . $stmt_amphibians->error . "<br>";
        }
    }
    $stmt_amphibians->close();
}
echo "<hr>";

// -------------------- Sponsors --------------------
echo "<h3>Loading Sponsors Data...</h3>";
$sponsors = [
    ['Safari.com', 'img/sponsors/safari.jpg', 'safari@example.com'],
    ['Investor', 'img/sponsors/investor.jpg', 'investor@example.com'],
    ['Equity Bank', 'img/sponsors/equity.jpg', 'equity@example.com']
];
$stmt_sponsors = $conn->prepare("INSERT INTO sponsors (s_client_name, logo_path, s_email) VALUES (?, ?, ?)");
if ($stmt_sponsors) {
    $stmt_sponsors->bind_param("sss", $s_client_name, $logo_path, $s_email);
    foreach ($sponsors as $sponsor) {
        list($s_client_name, $logo_path, $s_email) = $sponsor;
        if ($stmt_sponsors->execute()) {
            echo "Inserted sponsor: " . $s_client_name . "<br>";
        } else {
            echo "Error inserting sponsor " . $s_client_name . ": " . $stmt_sponsors->error . "<br>";
        }
    }
    $stmt_sponsors->close();
}
echo "<hr>";

// -------------------- Animal of the Week --------------------
echo "<h3>Loading Featured Animal of the Week Data...</h3>";
$animal_names_for_week = ['Lion', 'Monkey', 'Tiger'];
foreach ($animal_names_for_week as $name) {
    $stmt_get_id = $conn->prepare("SELECT animal_id FROM animals WHERE an_given_name = ?");
    $stmt_get_id->bind_param("s", $name);
    $stmt_get_id->execute();
    $result = $stmt_get_id->get_result();
    $row = $result->fetch_assoc();
    if ($row) {
        $animal_id = $row['animal_id'];
        $stmt_featured = $conn->prepare("INSERT INTO animal_of_the_week (animal_id, an_week_date) VALUES (?, NOW())");
        $stmt_featured->bind_param("i", $animal_id);
        if ($stmt_featured->execute()) {
            echo "Inserted featured animal for " . $name . "<br>";
        } else {
            echo "Error inserting featured animal for " . $name . ": " . $stmt_featured->error . "<br>";
        }
        $stmt_featured->close();
    }
    $stmt_get_id->close();
}
echo "<hr>";

// -------------------- Gallery --------------------
echo "<h3>Loading Gallery Data...</h3>";
$gallery_images = [
    ['Lion', 'A majestic lion resting in the grass.', 'img/gallery/lion.jpg'],
    ['Monkey', 'A playful monkey swinging from a tree.', 'img/gallery/monkey.jpg'],
    ['Tiger', 'A striped tiger looking intently ahead.', 'img/gallery/tiger.jpg'],
    ['Elephant', 'An elephant cooling off with water.', 'img/gallery/elephant.jpg'],
    ['Giraffe', 'A tall giraffe eating leaves from a high branch.', 'img/gallery/giraffe.jpg'],
    ['Zebra', 'A zebra standing peacefully in the savanna.', 'img/gallery/zebra.jpg']
];
$stmt_gallery = $conn->prepare("INSERT INTO gallery (name, description, image_path) VALUES (?, ?, ?)");
if ($stmt_gallery) {
    $stmt_gallery->bind_param("sss", $name, $description, $image_path);
    foreach ($gallery_images as $image) {
        list($name, $description, $image_path) = $image;
        if ($stmt_gallery->execute()) {
            echo "Inserted gallery image: " . $name . "<br>";
        } else {
            echo "Error inserting gallery image " . $name . ": " . $stmt_gallery->error . "<br>";
        }
    }
    $stmt_gallery->close();
}
echo "<hr>";

// Close the main database connection
$conn->close();

echo "<h3>All initial data has been loaded successfully!</h3>";
?>