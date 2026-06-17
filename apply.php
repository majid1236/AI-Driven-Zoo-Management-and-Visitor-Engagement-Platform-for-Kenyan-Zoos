<?php
/**
 * Job Application Page
 * Displays a form for a specific vacancy and handles the submission, 
 * including file (CV) upload and database insertion into the 'applications' table.
 */

// Include the database configuration file. 
include_once('../../includes/db_config.php');

$vacancy_id = $_GET['vacancy_id'] ?? null;
$vacancy_data = null;
$position_name = 'Unknown Vacancy';
$success_message = '';
$error_message = '';

// Function to safely output HTML content, handling null values
function e($text) {
    return htmlspecialchars($text ?? '');
}

// --- 1. Validate Vacancy ID and Fetch Details ---
if (!$vacancy_id || !is_numeric($vacancy_id)) {
    $error_message = "Invalid or missing vacancy ID. Please select a job from the vacancies page.";
} else {
    try {
        // --- FIX: Updated Query for Robustness ---
        // Ensure v_archived is checked against the string 'false' (based on previous fixes)
        // Ensure v_end_date is checked to see if the job has expired
        $stmt = $pdo->prepare("SELECT v_position FROM vacancies 
                               WHERE vacancy_id = :id 
                                 AND v_archived = 'false' 
                                 AND (v_status = 'active' OR v_status = 'available')
                                 AND v_end_date >= CURDATE()"); // Ensures the job hasn't expired
        $stmt->execute(['id' => $vacancy_id]);
        $vacancy_data = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($vacancy_data) {
            $position_name = $vacancy_data['v_position'];
        } else {
            // This is the error the user is seeing. It means the job exists but fails the WHERE clause checks.
            $error_message = "The selected job vacancy does not exist or is no longer available.";
        }
    } catch (PDOException $e) {
        $error_message = "A database error occurred while fetching vacancy details.";
        error_log("DB Error in apply.php (fetch): " . $e->getMessage());
    }
}

// --- 2. Handle Form Submission (POST) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $vacancy_data) {
    // Collect and sanitize input
    $applicant_name = trim($_POST['applicant_name'] ?? '');
    $applicant_email = trim($_POST['applicant_email'] ?? '');
    $applicant_phone = trim($_POST['applicant_phone'] ?? '');

    // Basic Validation
    if (empty($applicant_name) || empty($applicant_email) || empty($_FILES['cv_file']['name'])) {
        $error_message = "Please fill in your Name, Email, and upload your CV.";
    } elseif (!filter_var($applicant_email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Invalid email format.";
    } else {
        
        // --- File Upload Logic Setup ---
        $upload_dir = 'uploads/cv/';
        
        // Check and create the upload directory if it does not exist
        if (!is_dir($upload_dir)) {
            // Attempt to create the directory recursively with permissions 0755
            if (!mkdir($upload_dir, 0755, true)) {
                $error_message = "Upload directory 'uploads/cv/' could not be created. Please check server permissions.";
            }
        }

        // Proceed with file handling only if no error has occurred yet
        if (empty($error_message)) {
            
            $file = $_FILES['cv_file'];
            $file_name = $file['name'];
            $file_tmp = $file['tmp_name'];
            $file_size = $file['size'];
            $file_error = $file['error'];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            
            $allowed_extensions = array('pdf', 'doc', 'docx');
            $max_file_size = 5 * 1024 * 1024; // 5MB

            if ($file_error !== UPLOAD_ERR_OK) {
                if ($file_error === UPLOAD_ERR_NO_FILE) {
                    $error_message = "Please select a file to upload.";
                } else {
                    $error_message = "File upload failed with error code: " . $file_error;
                }
            } elseif (!in_array($file_ext, $allowed_extensions)) {
                $error_message = "Only PDF, DOC, and DOCX files are allowed for the CV.";
            } elseif ($file_size > $max_file_size) {
                $error_message = "The CV file size must be under 5MB.";
            } else {
                $new_file_name = uniqid('cv_', true) . '.' . $file_ext;
                $file_destination = $upload_dir . $new_file_name;

                if (move_uploaded_file($file_tmp, $file_destination)) {
                    
                    // --- Database Insertion ---
                    try {
                        $stmt = $pdo->prepare(
                            "INSERT INTO applications (vacancy_id, a_fullname, a_email, a_phone, a_cv, a_status) 
                             VALUES (:vacancy_id, :name, :email, :phone, :path, 'New')"
                        );
                        $stmt->execute([
                            'vacancy_id' => $vacancy_id,
                            'name' => $applicant_name,
                            'email' => $applicant_email,
                            'phone' => $applicant_phone,
                            'path' => $file_destination 
                        ]);

                        $success_message = "Thank you, **" . e($applicant_name) . "**! Your application for **" . e($position_name) . "** has been successfully submitted.";
                        
                        $applicant_name = $applicant_email = $applicant_phone = '';

                    } catch (PDOException $e) {
                        $error_message = "Application submission failed. Please try again. (Database Error)";
                        error_log("DB Error in apply.php (insert): " . $e->getMessage());
                        
                        if (file_exists($file_destination)) {
                            unlink($file_destination);
                        }
                    }

                } else {
                    $error_message = "Failed to move uploaded file. Check directory permissions on 'uploads/cv/'.";
                }
            }
        } 
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply for <?= e($position_name) ?> - Zoo Management System</title>
    <link rel="icon" type="image/png" href="img/logo.png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/styles.css"> 
    <style>
        main {
            min-height: 80vh;
        }
        .card {
            border-radius: 1rem;
            border: none;
        }
        .form-control:focus {
            border-color: #198754; 
            box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.25);
        }
    </style>
</head>
<body>

    <header class="header-section fixed-top">
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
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
                        <li class="nav-item"><a class="nav-link btn btn-success text-white ms-lg-2" href="login.html">Login</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="py-5 mt-5 pt-5">
        <div class="container">
            <h1 class="text-center mb-2">Job Application</h1>
            <h3 class="text-center text-success mb-5">Applying for: **<?= e($position_name) ?>**</h3>

            <?php if (!empty($error_message)): ?>
                <div class="alert alert-danger" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <?= $error_message ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($success_message)): ?>
                <div class="alert alert-success" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    <?= $success_message ?>
                    <a href="vacancies.php" class="alert-link ms-3">Return to Vacancies</a>
                </div>
            <?php elseif ($vacancy_data): ?> 
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="card p-4 shadow-lg">
                            <form method="POST" enctype="multipart/form-data" action="apply.php?vacancy_id=<?= e($vacancy_id) ?>" novalidate>
                                
                                <input type="hidden" name="vacancy_id" value="<?= e($vacancy_id) ?>">

                                <div class="mb-3">
                                    <label for="applicant_name" class="form-label">Full Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="applicant_name" name="applicant_name" required value="<?= e($_POST['applicant_name'] ?? '') ?>">
                                </div>

                                <div class="mb-3">
                                    <label for="applicant_email" class="form-label">Email Address <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" id="applicant_email" name="applicant_email" required value="<?= e($_POST['applicant_email'] ?? '') ?>">
                                </div>

                                <div class="mb-3">
                                    <label for="applicant_phone" class="form-label">Phone Number (Optional)</label>
                                    <input type="tel" class="form-control" id="applicant_phone" name="applicant_phone" value="<?= e($_POST['applicant_phone'] ?? '') ?>">
                                </div>

                                <div class="mb-4">
                                    <label for="cv_file" class="form-label">Upload CV (PDF, DOC, DOCX - Max 5MB) <span class="text-danger">*</span></label>
                                    <input type="file" class="form-control" id="cv_file" name="cv_file" required accept=".pdf,.doc,.docx">
                                </div>

                                <button type="submit" class="btn btn-success w-100 py-2">
                                    <i class="fas fa-paper-plane me-2"></i> Submit Application
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="text-center mt-5">
                    <div class="alert alert-warning">
                        <i class="fas fa-info-circle me-2"></i>
                        Could not display the application form because the vacancy ID is invalid or the job is closed.
                    </div>
                    <a href="vacancies.php" class="btn btn-primary btn-lg">Browse Available Vacancies</a>
                </div>
            <?php endif; ?>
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
