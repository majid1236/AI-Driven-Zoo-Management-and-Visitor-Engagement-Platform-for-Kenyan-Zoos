<?php
/**
 * Visitor Contact Us Page
 * Provides a form for the logged-in visitor to send a message/enquiry.
 * Stores the message in the 'contact_list' table.
 */

session_start();

// Include database configuration (Assumed to define $pdo - using PDO standard)
include_once('../includes/db_config.php'); 

// Check authentication
if (!isset($_SESSION['visitor_id'])) {
    // Redirect unauthenticated users
    header("Location: auth/login.php");
    exit;
}

$visitor_id = $_SESSION['visitor_id'];
$message = '';
$message_type = '';
$active_page = 'contact'; // For highlighting the current page in the sidebar
$visitor_name = 'Visitor';
$visitor_email = '';
$form_data = ['subject' => '', 'message' => ''];

// Define the subjects from your database structure
$subjects = [
    'New Booking',
    'Enquiry',
    'Sponsorship and Partnership',
    'General Question',
    'Website Issue',
    'Other'
];


// --- A. Fetch Visitor Details (for pre-filling the form and greeting) ---
if (isset($pdo)) {
    try {
        $sql_visitor = "SELECT v_firstname, v_email FROM visitors WHERE visitor_id = ?";
        $stmt_visitor = $pdo->prepare($sql_visitor);
        $stmt_visitor->execute([$visitor_id]);
        $visitor_info = $stmt_visitor->fetch(PDO::FETCH_ASSOC);
        
        if ($visitor_info) {
            $visitor_name = htmlspecialchars($visitor_info['v_firstname']);
            $visitor_email = htmlspecialchars($visitor_info['v_email']);
            // Pre-fill the form with the full name (assuming v_firstname is sufficient, or you have v_lastname)
            // For a 'full_name' field, we'll use the fetched first name for simplicity, but in a real app, you'd fetch the full name.
            $form_data['full_name'] = $visitor_name; 
            $form_data['email'] = $visitor_email;
        }
    } catch (PDOException $e) {
        error_log("Error fetching visitor info: " . $e->getMessage());
    }
}


// --- B. Handle Form Submission ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate inputs
    $full_name = filter_input(INPUT_POST, 'full_name', FILTER_SANITIZE_SPECIAL_CHARS);
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $subject = filter_input(INPUT_POST, 'subject', FILTER_SANITIZE_SPECIAL_CHARS);
    $user_message = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_SPECIAL_CHARS);

    // Save form data to re-populate the form if there is an error
    $form_data['full_name'] = $full_name;
    $form_data['email'] = $email;
    $form_data['subject'] = $subject;
    $form_data['message'] = $user_message;


    // Validation
    if (!$full_name || !$email || !in_array($subject, $subjects) || !trim($user_message)) {
        $message = "Please fill in all required fields with valid information.";
        $message_type = 'warning';
    } elseif (isset($pdo)) {
        try {
            // Prepare SQL statement for insertion
            $sql_insert = "INSERT INTO contact_list (full_name, email, subject, message) 
                           VALUES (?, ?, ?, ?)";
            
            $stmt_insert = $pdo->prepare($sql_insert);
            
            if ($stmt_insert->execute([$full_name, $email, $subject, $user_message])) {
                // Success
                $message = "Thank you! Your message has been sent successfully. We will get back to you soon.";
                $message_type = 'success';
                // Clear the form data on successful submission
                $form_data = ['full_name' => $visitor_name, 'email' => $visitor_email, 'subject' => '', 'message' => ''];
            } else {
                // Insertion failed
                $message = "We could not send your message due to a database issue. Please try again.";
                $message_type = 'danger';
            }
        } catch (PDOException $e) {
            error_log("Contact Form Submission Error: " . $e->getMessage());
            $message = "A system error occurred while submitting your message.";
            $message_type = 'danger';
        }
    } else {
        $message = "FATAL ERROR: Database connection (\$pdo) is missing, cannot submit message.";
        $message_type = 'danger';
    }
}
?>

<?php 
// 1. Include the Header
include 'includes/header.php'; 

// 2. Include the Sidebar (uses $active_page and $visitor_name)

?>

<!-- Main Content Area: Content starts here -->
<div class="content"> 

    <!-- Page Content Header -->
    <h1 class="mb-2"><i class="fas fa-envelope me-2"></i> Contact Us</h1>
    <p class="text-muted mb-4">We are here to help! Send us a message regarding bookings, questions, or site issues.</p>

    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-6">
            <div class="card shadow-lg border-0 rounded-3">
                <div class="card-body p-4 p-md-5">

                    <?php if ($message): ?>
                        <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
                            <?php echo htmlspecialchars($message); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="contact_us.php">
                        
                        <!-- Full Name (Pre-filled from visitor data) -->
                        <div class="mb-3">
                            <label for="full_name" class="form-label fw-bold">Your Full Name <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control" 
                                   id="full_name" 
                                   name="full_name" 
                                   value="<?php echo htmlspecialchars($form_data['full_name'] ?? ''); ?>" 
                                   required 
                                   readonly 
                                   placeholder="Your Name">
                            <div class="form-text">This field is pre-filled from your profile and cannot be edited here.</div>
                        </div>

                        <!-- Email Address (Pre-filled from visitor data) -->
                        <div class="mb-3">
                            <label for="email" class="form-label fw-bold">Email Address <span class="text-danger">*</span></label>
                            <input type="email" 
                                   class="form-control" 
                                   id="email" 
                                   name="email" 
                                   value="<?php echo htmlspecialchars($form_data['email'] ?? ''); ?>" 
                                   required 
                                   readonly 
                                   placeholder="Your Email">
                        </div>

                        <!-- Subject (Dropdown based on ENUM) -->
                        <div class="mb-3">
                            <label for="subject" class="form-label fw-bold">Subject <span class="text-danger">*</span></label>
                            <select class="form-select" id="subject" name="subject" required>
                                <option value="" disabled selected>-- Select a Subject --</option>
                                <?php foreach ($subjects as $s): ?>
                                    <option value="<?php echo htmlspecialchars($s); ?>"
                                        <?php echo (isset($form_data['subject']) && $form_data['subject'] === $s) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($s); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Message (Textarea) -->
                        <div class="mb-4">
                            <label for="message" class="form-label fw-bold">Message <span class="text-danger">*</span></label>
                            <textarea class="form-control" 
                                      id="message" 
                                      name="message" 
                                      rows="5" 
                                      required 
                                      placeholder="Type your detailed message here..."><?php echo htmlspecialchars($form_data['message'] ?? ''); ?></textarea>
                        </div>

                        <!-- Submit Button -->
                        <div class="d-grid">
                            <button type="submit" class="btn btn-success btn-lg shadow-sm">
                                <i class="fas fa-paper-plane me-2"></i> Send Message
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
</div> <!-- End of .content -->


<!-- LOGOUT CONFIRMATION MODAL (Required for sidebar/header interaction) -->
<div class="modal fade" id="logoutConfirmModal" tabindex="-1" aria-labelledby="logoutConfirmModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="logoutConfirmModalLabel"><i class="fas fa-exclamation-triangle me-2"></i> Confirm Logout</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p>Are you sure you want to end your current session?</p>
        <p class="text-muted small mb-0">You will need to log in again to access your dashboard and bookings.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <a href="dashboard.php?action=logout" class="btn btn-danger">Yes, Log Me Out</a>
      </div>
    </div>
  </div>
</div>
<!-- END MODAL -->

<?php 
// 3. Include the Footer
include 'includes/footer.php'; 
?>