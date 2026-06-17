<?php
session_start();

// Include database configuration (Two levels up from visitor/)
// This remains here as the PHP logic depends on it before the header is included.
include_once('../includes/db_config.php'); 

// Check authentication
if (!isset($_SESSION['visitor_id'])) {
    header("Location: auth/login.php");
    exit;
}

$visitor_id = $_SESSION['visitor_id'];
$message = '';
$message_type = '';
$active_page = 'feedback';

// --- A. Fetch Visitor Details to Pre-populate Form ---
try {
    $sql_fetch = "SELECT v_firstname, v_lastname, v_email FROM visitors WHERE visitor_id = ?";
    $stmt_fetch = $pdo->prepare($sql_fetch);
    $stmt_fetch->execute([$visitor_id]);
    $visitor_info = $stmt_fetch->fetch(PDO::FETCH_ASSOC);

    if (!$visitor_info) {
        // Log user out if their ID is somehow invalid
        header("Location: dashboard.php?action=logout");
        exit;
    }
} catch (PDOException $e) {
    error_log("Feedback Page Fetch Error: " . $e->getMessage());
    $message = "Error loading visitor details. Please try again later.";
    $message_type = 'danger';
    $visitor_info = ['v_firstname' => '', 'v_lastname' => '', 'v_email' => ''];
}

// --- B. Handle Feedback Submission ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && $visitor_info) {
    $subject = trim($_POST['subject'] ?? '');
    $message_content = trim($_POST['message_content'] ?? '');
    
    // Use pre-fetched info for insertion
    $f_firstname = $visitor_info['v_firstname'];
    $f_lastname = $visitor_info['v_lastname'];
    $f_email = $visitor_info['v_email'];

    if (empty($subject) || empty($message_content)) {
        $message = "Please fill in both the subject and your feedback message.";
        $message_type = 'danger';
    } else {
        try {
            // Insert data into the feedback table
            $sql_insert = "INSERT INTO feedback (f_firstname, f_lastname, f_email, f_subject, f_message, visitor_id, f_reviewed, f_archived) 
                            VALUES (?, ?, ?, ?, ?, ?, FALSE, FALSE)";
            
            $stmt_insert = $pdo->prepare($sql_insert);
            
            if ($stmt_insert->execute([$f_firstname, $f_lastname, $f_email, $subject, $message_content, $visitor_id])) {
                $message = "Thank you! Your feedback has been successfully submitted and is pending review.";
                $message_type = 'success';
                // Clear post data to reset form after success
                $_POST = []; 
            } else {
                $message = "Submission failed due to a database error.";
                $message_type = 'danger';
            }
        } catch (PDOException $e) {
            error_log("Feedback Submission Error: " . $e->getMessage());
            $message = "A server error occurred during submission. Please try again later.";
            $message_type = 'danger';
        }
    }
}

// Re-assign form values for sticky form if submission failed
$subject_value = $_POST['subject'] ?? '';
$message_content_value = $_POST['message_content'] ?? '';

?>

<?php 
// START OF THEME INTEGRATION
// Includes the required configuration, session start, and HTML <head> setup.
include 'includes/header.php';
// REMOVED: include 'includes/sidebar.php'; <-- This was the duplicate call.
?>

<!-- Content Wrapper -->
<div id="content-wrapper" class="d-flex flex-column">

    <!-- Main Content -->
    <div id="content">

        <!-- Topbar is included in header.php -->

        <!-- Begin Page Content -->
        <div class="container-fluid">

            <!-- Page Heading (Adjusted to theme classes) -->
            <h1 class="h3 mb-2 text-gray-800"><i class="fas fa-comments me-2"></i> Give Feedback</h1>
            <p class="text-muted mb-4">We value your thoughts! Please share your experience or suggestions below.</p>

            <div class="row justify-content-center">
                <div class="col-lg-8 col-md-10">
                    <div class="card shadow mb-4 border-0 rounded-3 p-4">
                        <div class="card-body">
                            <?php if ($message): ?>
                                <div class="alert alert-<?php echo $message_type; ?>" role="alert">
                                    <?php echo $message; ?>
                                </div>
                            <?php endif; ?>

                            <form method="POST" action="feedback.php">
                                <!-- User Details (Read-only, pre-filled) -->
                                <div class="row mb-3">
                                    <div class="col-md-6 mb-3 mb-md-0">
                                        <label for="name" class="form-label">Name</label>
                                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($visitor_info['v_firstname'] . ' ' . $visitor_info['v_lastname']); ?>" disabled>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" class="form-control" value="<?php echo htmlspecialchars($visitor_info['v_email']); ?>" disabled>
                                        <input type="hidden" name="visitor_id" value="<?php echo $visitor_id; ?>">
                                    </div>
                                </div>
                                
                                <!-- Feedback Fields -->
                                <div class="mb-3">
                                    <label for="subject" class="form-label">Subject / Title</label>
                                    <input type="text" class="form-control form-control-lg" id="subject" name="subject" required maxlength="100" placeholder="e.g., Great experience with the lions" 
                                            value="<?php echo htmlspecialchars($subject_value); ?>">
                                </div>

                                <div class="mb-4">
                                    <label for="message_content" class="form-label">Your Message</label>
                                    <textarea class="form-control" id="message_content" name="message_content" rows="6" required placeholder="Tell us about your visit, what you loved, or what we can improve."><?php echo htmlspecialchars($message_content_value); ?></textarea>
                                </div>
                                
                                <!-- Changed custom style to theme class (btn-success is often green) -->
                                <button type="submit" class="btn btn-success btn-lg w-100 shadow-lg">
                                    <i class="fas fa-paper-plane me-2"></i> Submit Feedback
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
        <!-- /.container-fluid -->

    </div>
    <!-- End of Main Content -->

    <?php 
    // Includes the footer, JS assets, and Logout Modal
    include 'includes/footer.php';
    ?>

</div>
<!-- End of Content Wrapper -->