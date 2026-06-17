<?php
session_start();

// Include database configuration (Two levels up from visitor/)
// Using the user's provided relative path.
include_once('../includes/db_config.php'); 

// Check authentication
if (!isset($_SESSION['visitor_id'])) {
    header("Location: auth/login.php");
    exit;
}

$visitor_id = $_SESSION['visitor_id'];
$message = '';
$message_type = '';

// --- 1. FETCH CURRENT VISITOR DATA ---
try {
    $sql_fetch = "SELECT v_firstname, v_lastname, v_email, v_address FROM visitors WHERE visitor_id = ?";
    $stmt_fetch = $pdo->prepare($sql_fetch);
    $stmt_fetch->execute([$visitor_id]);
    $visitor_data = $stmt_fetch->fetch(PDO::FETCH_ASSOC);

    if (!$visitor_data) {
        // This should not happen if auth check passed, but good for safety
        header("Location: dashboard.php?action=logout");
        exit;
    }
} catch (PDOException $e) {
    error_log("Profile Fetch Error: " . $e->getMessage());
    $message = "Error loading profile data. Please try again later.";
    $message_type = 'danger';
    $visitor_data = ['v_firstname' => '', 'v_lastname' => '', 'v_email' => '', 'v_address' => ''];
}


// --- 2. HANDLE PROFILE UPDATE (POST REQUEST) ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && empty($message)) {
    $firstname = trim($_POST['firstname']);
    $lastname = trim($_POST['lastname']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);

    // Basic validation
    if (empty($firstname) || empty($lastname) || empty($email) || empty($address)) {
        $message = "All fields are required for the update.";
        $message_type = 'danger';
    } else {
        try {
            // Check if the new email already exists for a different user
            $sql_check_email = "SELECT visitor_id FROM visitors WHERE v_email = ? AND visitor_id != ?";
            $stmt_check_email = $pdo->prepare($sql_check_email);
            $stmt_check_email->execute([$email, $visitor_id]);

            if ($stmt_check_email->rowCount() > 0) {
                $message = "The email address is already in use by another account.";
                $message_type = 'warning';
            } else {
                // Perform the update
                $sql_update = "UPDATE visitors SET v_firstname = ?, v_lastname = ?, v_email = ?, v_address = ? WHERE visitor_id = ?";
                $stmt_update = $pdo->prepare($sql_update);
                
                if ($stmt_update->execute([$firstname, $lastname, $email, $address, $visitor_id])) {
                    $message = "Your profile details have been updated successfully!";
                    $message_type = 'success';
                    
                    // Update the session variables to reflect new name/email immediately
                    $_SESSION['visitor_name'] = $firstname;
                    
                    // Re-fetch updated data to populate the form (since we are not redirecting)
                    $visitor_data['v_firstname'] = $firstname;
                    $visitor_data['v_lastname'] = $lastname;
                    $visitor_data['v_email'] = $email;
                    $visitor_data['v_address'] = $address;

                } else {
                    $message = "Update failed due to a database error.";
                    $message_type = 'danger';
                }
            }
        } catch (PDOException $e) {
            error_log("Profile Update Error: " . $e->getMessage());
            $message = "A server error occurred during update. Please try again later.";
            $message_type = 'danger';
        }
    }
}

// Set active page for sidebar
$active_page = 'profile';

// Reassign data for HTML display (prioritizing POST data on failure, or fetched/updated data otherwise)
$display_data = $_POST ?? $visitor_data;

// --- START OF LAYOUT INCLUDES ---

// Includes HTML opening, <head>, Bootstrap/FontAwesome, <body>, <div class="wrapper">, and the top navigation/header.
// NOTE: It requires $visitor_data to be defined for the welcome message.
include 'includes/header.php';

// Removed explicit include of sidebar.php, as it is assumed to be included or handled within header.php
// include 'includes/sidebar.php';
?>

<!-- Page Content: This content is placed inside the main content area opened by header.php -->
<h1 class="mb-2"><i class="fas fa-user-circle me-2"></i> My Profile</h1>
<p class="text-muted mb-4">Update your personal information below.</p>

<div class="row justify-content-center">
    <div class="col-lg-8 col-md-10">
        <div class="card shadow-sm border-0 rounded-3 p-4">
            <div class="card-body">
                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
                        <?php echo htmlspecialchars($message); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form method="POST" action="profile.php">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="firstname" class="form-label">First Name</label>
                            <input type="text" class="form-control form-control-lg" id="firstname" name="firstname" required 
                                    value="<?php echo htmlspecialchars($display_data['v_firstname'] ?? ''); ?>">
                        </div>
                        <div class="col-md-6">
                            <label for="lastname" class="form-label">Last Name</label>
                            <input type="text" class="form-control form-control-lg" id="lastname" name="lastname" required 
                                    value="<?php echo htmlspecialchars($display_data['v_lastname'] ?? ''); ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control form-control-lg" id="email" name="email" required 
                                value="<?php echo htmlspecialchars($display_data['v_email'] ?? ''); ?>">
                    </div>

                    <div class="mb-4">
                        <label for="address" class="form-label">Address / Location</label>
                        <input type="text" class="form-control form-control-lg" id="address" name="address" required 
                                value="<?php echo htmlspecialchars($display_data['v_address'] ?? ''); ?>">
                    </div>
                    
                    <hr>
                    <p class="text-muted small">
                        <i class="fas fa-lock me-1"></i> Note: You cannot change your password on this page. Please contact administration for password reset options.
                    </p>

                    <button type="submit" class="btn btn-success btn-lg w-100 mt-3 shadow">
                        <i class="fas fa-save me-2"></i> Save Changes
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
// Includes closing tags for the main content area, the wrapper, the logout modal, and the scripts/body/html.
include 'includes/footer.php';
?>