<?php
session_start();

// Include database configuration (Assumed to define $pdo)
include_once('../includes/db_config.php'); 

// Check authentication
if (!isset($_SESSION['visitor_id'])) {
    header("Location: auth/login.php");
    exit;
}

$visitor_id = $_SESSION['visitor_id'];
$message = '';
$message_type = '';
$active_page = 'my-events'; // Set active page for sidebar

$registered_events = [];

// --- A. Fetch Visitor Details (for Navbar) ---
$visitor_name = 'Visitor';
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


// --- B. Fetch Registered Events (CRITICAL QUERY) ---
if (isset($pdo)) {
    try {
        // Query to JOIN the 'events' table and 'event_registrations' table, filtered by the current visitor_id.
        $sql_registered = "
            SELECT 
                e.event_id, 
                e.event_name, 
                e.event_description, 
                e.event_start_date, 
                e.event_duration, 
                e.event_image,
                r.registration_date 
            FROM events e
            JOIN event_registrations r ON e.event_id = r.event_id
            WHERE r.visitor_id = ?
            ORDER BY e.event_start_date ASC
        ";
        
        $stmt_registered = $pdo->prepare($sql_registered);
        $stmt_registered->execute([$visitor_id]);
        $registered_events = $stmt_registered->fetchAll(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        error_log("Registered Events Fetch Exception: " . $e->getMessage());
        $message = "Could not load registered events. Database Exception: " . htmlspecialchars($e->getMessage());
        $message_type = 'danger';
    }
} else {
    $message = "FATAL ERROR: Database connection is missing.";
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

<!-- START OF THEME INTEGRATION -->
<?php 
// Includes HTML <head>, Bootstrap/Font Awesome links, opens <body>, opens .wrapper, includes sidebar, and opens .content-wrapper
include 'includes/header.php';
// Note: Includes/header.php is assumed to handle the layout start (including the sidebar and topbar).
?>

<!-- Content Wrapper -->
<div id="content-wrapper" class="d-flex flex-column">

    <!-- Main Content -->
    <div id="content">

        <!-- Topbar is typically included near the start of the content, often via header.php -->
        <!-- Since the navbar logic was in the original file, we place the theme-appropriate topbar here 
             if it's not handled by header.php. If it is handled by header.php, this section can be removed. 
             For now, we remove the original hardcoded navbar to avoid duplication. -->
        
        <!-- Begin Page Content -->
        <div class="container-fluid">
            <!-- Page Content -->
            <h1 class="mb-2"><i class="fas fa-calendar-check me-2 text-info"></i> My Registered Events</h1>
            <p class="text-muted mb-4">These are the events you have successfully registered for.</p>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
                    <?php echo $message; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                <?php if (empty($registered_events)): ?>
                    <div class="col-12">
                        <div class="alert alert-warning text-center" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i> You are not currently registered for any upcoming events.
                            <p class="mt-2 mb-0">Visit the <a href="register_events.php" class="alert-link">Register for Events</a> page to sign up!</p>
                        </div>
                    </div>
                <?php else: ?>
                    <?php foreach ($registered_events as $event): ?>
                        <div class="col d-flex align-items-stretch">
                            <div class="card event-card shadow-sm border-0 rounded-3">
                                <!-- Image handling -->
                                <?php 
                                    $image_src = !empty($event['event_image']) && file_exists('../' . $event['event_image']) 
                                        ? '../' . $event['event_image'] 
                                        : 'https://placehold.co/800x400/17a2b8/ffffff?text=Event'; // Changed placeholder color
                                ?>
                                <img src="<?php echo htmlspecialchars($image_src); ?>" class="card-img-top event-image" alt="<?php echo htmlspecialchars($event['event_name']); ?>" onerror="this.onerror=null;this.src='https://placehold.co/800x400/17a2b8/ffffff?text=Event+Image+Missing';" loading="lazy">
                                
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title"><?php echo htmlspecialchars($event['event_name']); ?></h5>
                                    <p class="card-text text-muted small mb-3"><?php echo htmlspecialchars(substr($event['event_description'], 0, 100)); ?>...</p>

                                    <div class="event-details-section">
                                        <div class="text-start">
                                            <i class="far fa-calendar-alt me-1 text-primary"></i> 
                                            <strong>Date: <?php echo date('M d, Y', strtotime($event['event_start_date'])); ?></strong>
                                        </div>
                                        <div class="text-end">
                                            <i class="far fa-clock me-1 text-secondary"></i> 
                                            <?php echo htmlspecialchars(format_duration($event['event_duration'])); ?>
                                        </div>
                                    </div>
                                    
                                    <div class="event-details-section border-top pt-2 mt-2">
                                        <div class="text-success small">
                                            <i class="fas fa-check me-1"></i> Registered
                                        </div>
                                        <div class="text-muted small">
                                            Signed up on: <?php echo date('M d, Y', strtotime($event['registration_date'])); ?>
                                        </div>
                                    </div>
                                    
                                    <div class="mt-3">
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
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
<!-- Note: The closing </div> for .wrapper (which started in header.php) is now inside footer.php -->