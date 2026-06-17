<?php
// PHP Integration Start
// -----------------------------------------------------------
// 1. Include the database configuration file.
//    (Assuming db_config.php is one directory up from frontend/public/)
include_once('../../includes/db_config.php');

$events = [];
$error_message = '';

try {
    // 2. Fetch all ACTIVE (event_archived = 'false') events, ordered by start date.
    $sql = "SELECT event_name, event_description, event_start_date, event_image FROM events WHERE event_archived = 'false' ORDER BY event_start_date ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $events = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $error_message = "Error loading events: Could not connect to database or execute query.";
    // In a production environment, you would log the specific error: $e->getMessage()
}
// -----------------------------------------------------------
// PHP Integration End
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Events - Zoo Management System</title>
    <link rel="icon" type="image/png" href="img/logo.png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/styles.css">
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
                        <li class="nav-item"><a class="nav-link" href="gallery.php">Gallery</a></li>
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
                        <!-- IMPORTANT: Updated href to events.php -->
                        <li class="nav-item"><a class="nav-link active" href="events.php">Events</a></li>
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

    <main class="py-5">
        <div class="container">
            <h1 class="text-center mb-4">Upcoming Events</h1>
            <p class="text-center lead">Discover what's happening at the zoo! Join us for these special events.</p>

            <div class="row mt-5">
                
                <?php if ($error_message): ?>
                    <!-- Display database error message if any -->
                    <div class="col-12">
                        <div class="alert alert-danger text-center" role="alert">
                            <?php echo $error_message; ?>
                        </div>
                    </div>
                <?php elseif (empty($events)): ?>
                    <!-- Display message if no active events are found -->
                    <div class="col-12">
                        <div class="alert alert-info text-center" role="alert">
                            No upcoming public events are scheduled at this time. Please check back later!
                        </div>
                    </div>
                <?php else: ?>
                    <!-- START DYNAMIC EVENT LOOP -->
                    <?php foreach ($events as $event): ?>
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card shadow-sm h-100">
                                <!-- Ensure the image path is correct relative to the event's public path -->
                                <img src="<?php echo htmlspecialchars($event['event_image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($event['event_name']); ?>">
                                <div class="card-body">
                                    <h5 class="card-title text-success"><?php echo htmlspecialchars($event['event_name']); ?></h5>
                                    
                                    <!-- Format the date nicely -->
                                    <p class="card-text text-muted">
                                        Date: <?php echo htmlspecialchars(date('F j, Y, h:i A', strtotime($event['event_start_date']))); ?>
                                    </p>
                                    
                                    <p class="card-text"><?php echo htmlspecialchars($event['event_description']); ?></p>
                                    <!-- Optional: Add a link to a detail page or booking -->
                                    <a href="tickets.html" class="btn btn-sm btn-outline-success mt-2">Book Tickets</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <!-- END DYNAMIC EVENT LOOP -->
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
                        <li><a class="text-white text-decoration-none" href="birds.html">Birds</a></li>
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
