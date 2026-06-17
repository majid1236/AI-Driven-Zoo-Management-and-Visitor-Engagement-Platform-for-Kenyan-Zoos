<?php
/**
 * Event Registration Page
 * Displays upcoming events and handles visitor registration submissions.
 * Uses external header, sidebar, and footer includes for consistent layout.
 */

session_start();

// Include database configuration (Assumed to define $pdo - using PDO standard)
include_once('../includes/db_config.php'); 

// Check authentication
if (!isset($_SESSION['visitor_id'])) {
    header("Location: auth/login.php");
    exit;
}

$visitor_id = $_SESSION['visitor_id'];
$message = '';
$message_type = '';
$active_page = 'events'; // Used by sidebar.php to highlight the current page
$events = [];
$registered_event_ids = [];

// --- A. Handle Event Registration Submission ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['register_event_id'])) {
    $event_id = (int)$_POST['register_event_id'];
    
    // CRITICAL: Check if $pdo is available before trying to use it
    if (isset($pdo)) {
        try {
            // Use INSERT IGNORE to skip insertion if the unique key constraint (visitor_id, event_id) is violated
            $sql_insert = "INSERT IGNORE INTO event_registrations (visitor_id, event_id, registration_date) VALUES (?, ?, NOW())";
            $stmt_insert = $pdo->prepare($sql_insert);
            
            if ($stmt_insert->execute([$visitor_id, $event_id])) {
                if ($stmt_insert->rowCount() > 0) {
                    // Setting session variables to maintain the message after redirect (Post/Redirect/Get pattern)
                    $_SESSION['message'] = "You have successfully registered for the event!";
                    $_SESSION['message_type'] = 'success';
                } else {
                    // Duplicate key scenario
                    $_SESSION['message'] = "You are already registered for this event.";
                    $_SESSION['message_type'] = 'info';
                }
                // Redirect immediately after successful POST action to prevent resubmission
                header("Location: register_events.php");
                exit;
            } else {
                $message = "Registration failed: Could not execute insertion statement.";
                $message_type = 'danger';
            }
        } catch (PDOException $e) {
            error_log("Event Registration Error: " . $e->getMessage());
            $message = "Registration failed (DB Error): An unexpected error occurred.";
            $message_type = 'danger';
        }
    } else {
        $message = "FATAL ERROR: Cannot register. Database connection (\$pdo) is missing.";
        $message_type = 'danger';
    }
}


// --- Retrieve Flash Messages (if any) from session after PRG redirect ---
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    $message_type = $_SESSION['message_type'];
    // Clear flash messages so they only display once
    unset($_SESSION['message']);
    unset($_SESSION['message_type']);
}


// --- B. Fetch Visitor Details (for Navbar) ---
$visitor_name = 'Visitor';
// Check if the database connection object ($pdo) is available
if (isset($pdo)) {
    try {
        $sql_visitor = "SELECT v_firstname FROM visitors WHERE visitor_id = ?";
        $stmt_visitor = $pdo->prepare($sql_visitor);
        $stmt_visitor->execute([$visitor_id]);
        $visitor_info = $stmt_visitor->fetch(PDO::FETCH_ASSOC);
        $visitor_name = $visitor_info ? $visitor_info['v_firstname'] : 'Visitor';
    } catch (PDOException $e) {
        error_log("Error fetching visitor info: " . $e->getMessage());
    }
}


// --- C. Fetch Upcoming Events and Visitor Registrations ---

if (isset($pdo)) { // Check 1: Is PDO object available?
    try {
        // 1. Get the IDs of events the visitor has already registered for
        $sql_registrations = "SELECT event_id FROM event_registrations WHERE visitor_id = ?";
        $stmt_reg = $pdo->prepare($sql_registrations);
        $stmt_reg->execute([$visitor_id]);
        $registered_event_ids = $stmt_reg->fetchAll(PDO::FETCH_COLUMN, 0); 

        // 2. Get all non-archived events
        $sql_events = "SELECT * FROM events 
                       WHERE event_archived = FALSE 
                       ORDER BY event_start_date ASC";
        
        $stmt_events = $pdo->query($sql_events);

        if ($stmt_events === false) {
             $error_info = $pdo->errorInfo();
             error_log("SQL Query failed. PDO Error Info: " . print_r($error_info, true));
             $message = "CRITICAL ERROR: SQL Query for events failed.";
             $message_type = 'danger';
        } else {
            $events = $stmt_events->fetchAll(PDO::FETCH_ASSOC);
        }
        
    } catch (PDOException $e) {
        error_log("Event Fetch Exception: " . $e->getMessage());
        $message = "Could not load events. Database Exception: An unexpected error occurred.";
        $message_type = 'danger';
    }
} else {
    $message = "FATAL ERROR: The **\$pdo** object is not defined. Ensure `../includes/db_config.php` exists and connects successfully.";
    $message_type = 'danger';
}

// Helper function to format event duration
function format_duration($duration) {
    if ($duration == 1) {
        return "1 hour";
    } elseif ($duration > 1) {
        return "{$duration} hours";
    }
    return "Variable"; 
}
?>

<?php 
// 1. Include the Header (handles <head>, <body> start, CSS links, and usually the opening of the main wrapper div)
// NOTE: Make sure the header.php includes the necessary Bootstrap and Font Awesome links.
include 'includes/header.php'; 

// 2. Include the Sidebar (should be located within the wrapper div and uses $active_page and $visitor_name)

?>

<!-- Main Content Area: The header and sidebar usually open the necessary layout wrapper and content container. -->
<div class="content"> 

    <!-- Page Content -->
    <h1 class="mb-2"><i class="fas fa-calendar-alt me-2"></i> Upcoming Zoo Events</h1>
    <p class="text-muted mb-4">Discover exciting activities and register to secure your spot!</p>

    <?php if ($message): ?>
        <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
            <?php echo htmlspecialchars($message); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        <?php if (empty($events)): ?>
            <div class="col-12">
                <div class="alert alert-info text-center" role="alert">
                    <i class="fas fa-info-circle me-2"></i> No upcoming events scheduled at the moment. Check back soon!
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($events as $event): 
                $is_registered = in_array($event['event_id'], $registered_event_ids);
            ?>
                <div class="col d-flex align-items-stretch">
                    <div class="card event-card shadow-sm border-0 rounded-3">
                        <!-- Image handling: Use a placeholder or provided path -->
                        <?php 
                            // NOTE: We assume the image path is correct relative to the document root or ../ 
                            $image_src = !empty($event['event_image']) && file_exists('../' . $event['event_image']) 
                                ? '../' . $event['event_image'] 
                                : 'https://placehold.co/800x400/28a745/ffffff?text=Event';
                        ?>
                        <img src="<?php echo htmlspecialchars($image_src); ?>" class="card-img-top event-image" alt="<?php echo htmlspecialchars($event['event_name']); ?>" onerror="this.onerror=null;this.src='https://placehold.co/800x400/28a745/ffffff?text=Event+Image+Missing';" loading="lazy">
                        
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title text-success fw-bold"><?php echo htmlspecialchars($event['event_name']); ?></h5>
                            <p class="card-text text-muted small mb-3"><?php echo htmlspecialchars(substr($event['event_description'], 0, 100)); ?>...</p>

                            <div class="event-details-section d-flex justify-content-between align-items-center">
                                <div class="text-start">
                                    <i class="far fa-calendar-alt me-1 text-primary"></i> 
                                    <strong><?php echo date('M d, Y', strtotime($event['event_start_date'])); ?></strong>
                                </div>
                                <div class="text-end">
                                    <i class="far fa-clock me-1 text-secondary"></i> 
                                    <?php echo htmlspecialchars(format_duration($event['event_duration'])); ?>
                                </div>
                            </div>
                            
                            <div class="mt-auto pt-3">
                                <?php if ($is_registered): ?>
                                    <button type="button" class="btn btn-success w-100" disabled>
                                        <i class="fas fa-check-circle me-1"></i> Registered!
                                    </button>
                                <?php else: ?>
                                    <form method="POST" action="register_events.php" class="d-grid">
                                        <input type="hidden" name="register_event_id" value="<?php echo $event['event_id']; ?>">
                                        <button type="submit" class="btn btn-success w-100 shadow-sm">
                                            <i class="fas fa-user-plus me-1"></i> Register Now
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    
</div> <!-- End of .content -->


<!-- LOGOUT CONFIRMATION MODAL -->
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
// 4. Include the Footer (handles closing scripts, </body>, and </html>, and likely closes the .wrapper div)
include 'includes/footer.php'; 
?>