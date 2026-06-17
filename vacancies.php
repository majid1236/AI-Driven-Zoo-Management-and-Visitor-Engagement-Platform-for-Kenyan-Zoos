<?php
/**
 * Vacancies Page
 * Fetches and displays a list of currently available job vacancies from the database.
 */

// IMPORTANT: Using the user-specified path for the DB configuration file.
include_once('../../includes/db_config.php');

$vacancies = [];
$error_message = '';

try {
    // 1. Prepare the SQL query to fetch active and available (not archived) vacancies
    // FIX: The database stores 'false' as a string/text, so we must query for the string 'false'.
    // ADDED: Check v_end_date to ensure the vacancy has not already expired.
    $stmt = $pdo->prepare("SELECT * FROM vacancies 
                           WHERE v_archived = 'false' 
                             AND (v_status = 'active' OR v_status = 'available') 
                             AND v_end_date >= CURDATE()
                           ORDER BY vacancy_id DESC");
    $stmt->execute();
    $vacancies = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    // If the query fails (e.g., wrong table name, or connection issue despite path fix)
    $error_message = "Could not load vacancies. Database error: " . $e->getMessage();
    error_log("Vacancy DB Fetch Error: " . $e->getMessage());
}

// Function to safely output HTML content
function e($text) {
    return htmlspecialchars($text ?? '');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Current Vacancies - Zoo Management System</title>
    <link rel="icon" type="image/png" href="img/logo.png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/styles.css">
    <style>
        .job-card {
            transition: transform 0.3s, box-shadow 0.3s;
            border-left: 5px solid #28a745;
        }
        .job-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        .job-info span {
            font-size: 0.9rem;
            color: #6c757d;
        }
        
        /* NEW STYLES FOR VISIBILITY */
        .badge-status {
            background-color: #343a40 !important; /* Dark Gray/Black for Status */
            color: white;
            font-weight: bold;
        }
        .badge-type {
            background-color: #f0f0f0 !important; /* Light Gray background */
            color: #007bff; /* Primary Blue color for text */
            font-weight: 500;
            border: 1px solid #007bff;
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
                        <li class="nav-item"><a class="nav-link active" href="vacancies.php">Vacancies</a></li>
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

    <main class="py-5 mt-5 pt-5">
        <div class="container">
            <h1 class="text-center mb-4">Current Vacancies</h1>
            <p class="text-center text-muted mb-5">Join our dedicated team and help us provide the best care for our animals and visitors!</p>

            <?php if (!empty($error_message)): ?>
                <div class="alert alert-danger text-center" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i><?= $error_message ?>
                </div>
            <?php endif; ?>

            <?php if (empty($vacancies)): ?>
                <div class="alert alert-info text-center py-4">
                    <i class="fas fa-search-minus me-2"></i>
                    **No Current Job Openings**
                    <br>
                    We currently have no active vacancies. Please check back soon!
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($vacancies as $job): 
                        // Assuming your database has v_position, v_description, v_department, v_location, v_closing_date
                        // We use v_end_date for the closing date display
                        $closing_date = !empty($job['v_end_date']) ? date('M d, Y', strtotime($job['v_end_date'])) : 'N/A';
                    ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="card job-card h-100 shadow-sm p-3">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title text-success fw-bold"><?= e($job['v_position']) ?></h5>
                                    <div class="job-info mb-3">
                                        <!-- Changed badge class for Job Type -->
                                        <span class="badge badge-type me-2"><i class="fas fa-briefcase me-1"></i> <?= e($job['v_type'] ?? 'Permanent') ?></span>
                                        <!-- Changed badge class for Status -->
                                        <span class="badge badge-status me-2"><i class="fas fa-tag me-1"></i> <?= e(ucfirst($job['v_status'] ?? 'Active')) ?></span>
                                    </div>
                                    <p class="card-text mb-3">
                                        <?= e(substr($job['v_description'], 0, 150) . (strlen($job['v_description']) > 150 ? '...' : '')) ?>
                                    </p>
                                    <p class="job-info mt-auto mb-3">
                                        <i class="far fa-calendar-alt me-1"></i> **Closing Date:** <?= $closing_date ?>
                                    </p>
                                    <!-- Link to apply.php, passing the job's ID -->
                                    <a href="apply.php?vacancy_id=<?= e($job['vacancy_id']) ?>" class="btn btn-success mt-2">
                                        Apply Now <i class="fas fa-arrow-right ms-2"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <footer class="bg-dark text-white py-5 mt-5">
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
