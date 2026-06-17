<?php 
// Include database configuration to establish connection
// NOTE: We assume your db_config.php is located two directories up, relative to this file.
include_once('../../includes/db_config.php');

$gallery_items = [];
$error_message = '';

try {
    // Fetch all items that are NOT archived (g_archived = 'false')
    $sql = "SELECT name, description, image_path FROM gallery WHERE g_archived = 'false' ORDER BY g_id ASC";
    $stmt = $pdo->query($sql);
    $gallery_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Handle database connection or query errors
    error_log("Public Gallery DB Error: " . $e->getMessage());
    $error_message = "Sorry, we couldn't load the gallery items right now. Please check back soon!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery - Zoo Management System</title>
    <link rel="icon" type="image/png" href="img/logo.png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Ensure this CSS file is correctly referenced and contains the necessary styling -->
    <link rel="stylesheet" href="css/styles.css"> 
    <style>
        /* Custom styles to ensure all gallery images have a consistent look */
        .gallery-img {
            width: 100%;
            height: 300px; /* Consistent height for a neat grid */
            object-fit: cover; /* Ensures images cover the area without distortion */
            border-radius: 8px 8px 0 0;
        }
        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.15) !important;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
    </style>
</head>
<body>

    <header class="header-section fixed-top">
        <nav class="navbar navbar-expand-lg navbar-dark">
            <div class="container">
                <a class="navbar-brand" href="index.html">
                    <img src="img/logo.png" alt="Zoo Logo" width="40" height="40" class="d-inline-block align-text-top me-2">
                    Zoo
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item"><a class="nav-link" href="index.html">Home</a></li>
                        <li class="nav-item"><a class="nav-link active" href="gallery.php">Gallery</a></li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarAnimals" role="button" data-bs-toggle="dropdown" aria-expanded="false">Animals</a>
                            <ul class="dropdown-menu" aria-labelledby="navbarAnimals">
                                <li><a class="dropdown-item" href="birds.html">Birds</a></li>
                                <li><a class="dropdown-item" href="fish.html">Fish</a></li>
                                <li><a class="dropdown-item" href="reptiles.html">Reptiles</a></li>
                                <li><a class="dropdown-item" href="amphibians.html">Amphibians</a></li>
                            </ul>
                        </li>
                        <li class="nav-item"><a class="nav-link" href="tickets.html">Book Tickets</a></li>
                        <li class="nav-item"><a class="nav-link" href="vacancies.php">Vacancies</a></li>
                        <li class="nav-item"><a class="nav-link" href="events.php">Events</a></li>
                        <li class="nav-item"><a class="nav-link" href="contact.html">Contact Us</a></li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarRegister" role="button" data-bs-toggle="dropdown" aria-expanded="false">Register</a>
                            <ul class="dropdown-menu" aria-labelledby="navbarRegister">
                                <li><a class="dropdown-item" href="visitor-registration.html">Visitor Registration</a></li>
                                <li><a class="dropdown-item" href="sponsor-registration.html">Sponsor Registration</a></li>
                            </ul>
                        </li>
                        <li class="nav-item"><a class="nav-link btn btn-success text-white" href="login.html">Login</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="py-5" style="margin-top: 56px;"> <!-- Added margin-top to clear fixed header -->
        <div class="container">
            <h1 class="text-center mb-4">Gallery</h1>
            <p class="text-center lead">Explore our zoo through stunning photos of our animals and habitats.</p>

            <div class="row mt-5">
                
                <?php if (!empty($error_message)): ?>
                    <!-- Display error message if database failed to load -->
                    <div class="alert alert-danger text-center" role="alert"><?php echo $error_message; ?></div>
                <?php elseif (empty($gallery_items)): ?>
                    <!-- Display message if no items are found (but connection is okay) -->
                    <div class="alert alert-info text-center" role="alert">There are currently no active photos in the gallery. Check back soon!</div>
                <?php else: ?>
                    <!-- Loop through all active gallery items from the database -->
                    <?php foreach ($gallery_items as $item): ?>
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="card shadow-sm h-100 rounded-3">
                                <!-- Image path needs to be relative to the frontend/public/ directory -->
                                <img src="<?php echo htmlspecialchars($item['image_path']); ?>" 
                                     class="card-img-top gallery-img" 
                                     alt="<?php echo htmlspecialchars($item['name']); ?>">
                                <div class="card-body">
                                    <!-- Display the Animal Name/Title from the database -->
                                    <h5 class="card-title fw-bold text-primary"><?php echo htmlspecialchars($item['name']); ?></h5>
                                    <!-- Display the Description from the database -->
                                    <p class="card-text text-muted"><?php echo htmlspecialchars($item['description']); ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

            </div>
        </div>
    </main>

    <footer class="bg-dark text-white py-5">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                    <h5>Our Vision for Wildlife Management</h5>
                    <p>The Harambee Zoo Management System is dedicated to streamlining every aspect of modern zoo operations. From meticulously tracking animal health and feeding schedules to managing visitor data and conservation efforts, our system provides a comprehensive, intuitive platform. 
                        </p>
                </div>
                <div class="col-lg-2 col-md-6 mb-4 mb-lg-0">
                    <h5>Popular Animals</h5>
                    <ul class="list-unstyled">
                        <li><a href="mammals.html" class="text-white text-decoration-none">Mammals</a></li>
                        <li><a href="reptiles.html" class="text-white text-decoration-none">Reptiles & Amphibians</a></li>
                        <li><a href="birds.html" class="text-white text-decoration-none">Birds</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-6 mb-4 mb-lg-0">
                    <h5>Our Location</h5>
                    <p>Zoo Management System<br>Loresho Near Westgate Mall<br>Apartment 126 Fest Avenue<br>Mobile + 254712345678</p>
                </div>
                <div class="col-lg-2 col-md-6 mb-4 mb-lg-0">
                    <h5>Connect with us</h5>
                    <div class="d-flex social-icons">
                        <a href="https://facebook.com" class="text-white me-2"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://twitter.com" class="text-white me-2"><i class="fab fa-twitter"></i></a>
                        <a href="https://instagram.com" class="text-white me-2"><i class="fab fa-instagram"></i></a>
                        <a href="mailto:info@zoomanagement.com" class="text-white"><i class="fas fa-envelope"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4 mb-lg-0">
                    <h5>Contact Us</h5>
                    <p>You can contact us using the form on our Contact Us page.</p>
                </div>
            </div>
            <div class="text-center pt-4 border-top">
                <p>&copy; 2025 - Zoo Management System</p>
            </div>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
