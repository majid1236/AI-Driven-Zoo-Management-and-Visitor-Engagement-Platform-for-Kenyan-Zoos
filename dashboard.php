<?php
session_start();

// Include database configuration (Two levels up from visitor/)
include_once('../includes/db_config.php'); 

// Redirect unauthenticated users to the login page
if (!isset($_SESSION['visitor_id'])) {
    header("Location: auth/login.php");
    exit;
}

$visitor_id = $_SESSION['visitor_id'];
$visitor_name = htmlspecialchars($_SESSION['visitor_name']);

// --- FUNCTION TO GET DASHBOARD SUMMARY DATA ---
function get_dashboard_summary($pdo, $visitor_id) {
    $summary = [
        'total_registrations' => 0, // Used to count all registered events (past & future)
        'upcoming_events' => 0,     // Used to count only future, non-archived events
        'feedback_pending' => 0,    // Placeholder for future implementation
        'tickets_booked' => 2,      // Placeholder for general tickets booked (e.g., daily entrance tickets)
    ];

    try {
        // 1. Total Event Registrations 
        $stmt_total = $pdo->prepare("SELECT COUNT(registration_id) AS count FROM event_registrations WHERE visitor_id = ?");
        $stmt_total->execute([$visitor_id]);
        $result_total = $stmt_total->fetch(PDO::FETCH_ASSOC);
        $summary['total_registrations'] = $result_total['count'] ?? 0;

        // 2. Upcoming Events Registered
        // Joins event_registrations with events, filtering for future, non-archived events.
        $sql_upcoming = "
            SELECT COUNT(DISTINCT er.event_id) AS count
            FROM event_registrations er
            JOIN events e ON er.event_id = e.event_id
            WHERE er.visitor_id = ? 
            AND e.event_start_date > NOW() 
            AND (e.event_archived = FALSE OR e.event_archived IS NULL)
        ";
        $stmt_upcoming = $pdo->prepare($sql_upcoming);
        $stmt_upcoming->execute([$visitor_id]);
        $result_upcoming = $stmt_upcoming->fetch(PDO::FETCH_ASSOC);
        $summary['upcoming_events'] = $result_upcoming['count'] ?? 0;

        // 3. Placeholder for Feedback Pending
        $summary['feedback_pending'] = 1; 

        // 4. Placeholder for Tickets Booked (Re-added)
        $summary['tickets_booked'] = 2; // Placeholder

    } catch (PDOException $e) {
        error_log("Dashboard Summary DB Error (Visitor ID {$visitor_id}): " . $e->getMessage());
        return [
            'total_registrations' => 0,
            'upcoming_events' => 0,
            'feedback_pending' => 0,
            'tickets_booked' => 0,
            'error' => "Could not load dashboard summary due to a database issue. Please check logs."
        ];
    }

    return $summary;
}

// --- FUNCTION TO GET LIST OF REGISTERED EVENTS ---
function get_registered_events($pdo, $visitor_id) {
    $events = [];
    try {
        $sql = "
            SELECT 
                e.event_id, 
                e.event_name, 
                e.event_description, 
                e.event_start_date,
                e.event_duration,
                e.event_image
            FROM event_registrations er
            JOIN events e ON er.event_id = e.event_id
            WHERE er.visitor_id = ?
            AND e.event_start_date > NOW()
            AND (e.event_archived = FALSE OR e.event_archived IS NULL)
            ORDER BY e.event_start_date ASC
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$visitor_id]);
        $events = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Registered Events DB Error (Visitor ID {$visitor_id}): " . $e->getMessage());
        // Return empty array on error
    }
    return $events;
}

$summary_data = get_dashboard_summary($pdo, $visitor_id);
$upcoming_events = get_registered_events($pdo, $visitor_id);
$error_message = $summary_data['error'] ?? null;


// Simple logout link action
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    // Clear all session variables
    $_SESSION = array();
    // Destroy the session
    session_destroy();
    // Redirect to login page
    header("Location: auth/login.php");
    exit;
}
?>

<?php 
// 1. Include the header.php file (contains <head>, body tag, and opens .wrapper div)
include_once('includes/header.php'); 
?>

<?php 
// 2. Include the sidebar.php file (contains the main sidebar navigation)
include_once('includes/sidebar.php'); 
?>

<!-- Main Content Area: The header is assumed to open the necessary content div -->
<div class="content">

    <?php 
    // This is the top navbar which was previously hardcoded. 
    // It is now assumed to be part of the header.php, or 
    // a separate top-nav file included inside the main content wrapper by header.php.
    // If you need the navbar in this specific location, you must ensure 
    // the structure provided by header/sidebar supports it.
    // Assuming header.php provides the necessary layout structure and mobile toggle.
    ?>

    <!-- Page Heading -->
    <h1 class="mb-2">Welcome back, <?php echo $visitor_name; ?>!</h1>
    <p class="text-muted mb-4">Quick overview of your Harambee Zoo activities.</p>
    
    <?php if ($error_message): ?>
        <div class="alert alert-warning" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <?php echo $error_message; ?>
        </div>
    <?php endif; ?>

    <!-- Dashboard Cards/Widgets -->
    <div class="row">
        
        <!-- 1. General Tickets Booked Card -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card shadow border-start border-5 border-primary rounded-3 h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h5 class="card-title text-primary text-uppercase small fw-bold">General Tickets Booked</h5>
                        <h2 class="display-5 fw-bold text-dark"><?php echo $summary_data['tickets_booked']; ?></h2>
                    </div>
                    <i class="card-icon fas fa-ticket-alt text-primary opacity-75"></i>
                </div>
                <div class="card-footer bg-light border-0">
                    <a href="book_tickets.php" class="text-primary text-decoration-none small">Manage my tickets <i class="fas fa-arrow-circle-right ms-1"></i></a>
                </div>
            </div>
        </div>

        <!-- 2. Total Events Registered Card -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card shadow border-start border-5 border-success rounded-3 h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h5 class="card-title text-success text-uppercase small fw-bold">Total Events Registered</h5>
                        <h2 class="display-5 fw-bold text-dark"><?php echo $summary_data['total_registrations']; ?></h2>
                    </div>
                    <i class="card-icon fas fa-calendar-check text-success opacity-75"></i>
                </div>
                <div class="card-footer bg-light border-0">
                    <!-- Note: my_registered_events.php is assumed to exist -->
                    <a href="my_registered_events.php" class="text-success text-decoration-none small">View all past & future events <i class="fas fa-arrow-circle-right ms-1"></i></a>
                </div>
            </div>
        </div>

        <!-- 3. Upcoming Events Card -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card shadow border-start border-5 border-warning rounded-3 h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h5 class="card-title text-warning text-uppercase small fw-bold">Upcoming Events</h5>
                        <h2 class="display-5 fw-bold text-dark"><?php echo $summary_data['upcoming_events']; ?></h2>
                    </div>
                    <i class="card-icon fas fa-calendar-alt text-warning opacity-75"></i>
                </div>
                <div class="card-footer bg-light border-0">
                    <a href="register_events.php" class="text-warning text-decoration-none small">Register for new events here <i class="fas fa-arrow-circle-right ms-1"></i></a>
                </div>
            </div>
        </div>
        
        <!-- 4. Feedback Pending Reply Card -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card shadow border-start border-5 border-info rounded-3 h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h5 class="card-title text-info text-uppercase small fw-bold">Give us a Feedback</h5>
                        <h2 class="display-5 fw-bold text-dark"><?php echo $summary_data['feedback_pending']; ?></h2>
                    </div>
                    <i class="card-icon fas fa-comments text-info opacity-75"></i>
                </div>
                <div class="card-footer bg-light border-0">
                    <a href="feedback.php" class="text-info text-decoration-none small">Check my feedback status <i class="fas fa-search ms-1"></i></a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- UPCOMING REGISTERED EVENTS LIST -->
    <h3 class="mt-4 mb-3" id="upcoming-events-list">Your Upcoming Event Registrations (<?php echo count($upcoming_events); ?>)</h3>

    <?php if (count($upcoming_events) > 0): ?>
        <div class="row">
            <?php foreach ($upcoming_events as $event): ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card event-card shadow-sm rounded-3 h-100">
                        <!-- Basic Image Placeholder/Link -->
                        <img src="<?php echo htmlspecialchars($event['event_image']); ?>" 
                                class="event-image" 
                                alt="<?php echo htmlspecialchars($event['event_name']); ?>"
                                onerror="this.onerror=null; this.src='https://placehold.co/600x150/28a745/ffffff?text=Zoo+Event';"
                        >
                        <div class="card-body">
                            <span class="badge badge-date rounded-pill mb-2">
                                <i class="fas fa-clock me-1"></i> 
                                <?php echo (new DateTime($event['event_start_date']))->format('F jS \a\t g:i A'); ?>
                            </span>
                            <h5 class="card-title text-success fw-bold"><?php echo htmlspecialchars($event['event_name']); ?></h5>
                            <p class="card-text text-muted small">
                                <?php 
                                // Truncate description for display
                                $desc = htmlspecialchars($event['event_description']);
                                echo (strlen($desc) > 80) ? substr($desc, 0, 80) . '...' : $desc; 
                                ?>
                            </p>
                        </div>
                        <div class="card-footer bg-light border-0">
                            <span class="small text-dark">Duration: <?php echo htmlspecialchars($event['event_duration']); ?> hr(s)</span>
                            <a href="#" class="btn btn-sm btn-outline-secondary float-end disabled">Registered</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info text-center" role="alert">
            <i class="fas fa-info-circle me-2"></i>
            You are currently not registered for any upcoming events. <a href="register_events.php" class="alert-link">Register for new events here!</a>
        </div>
    <?php endif; ?>
    
    <!-- Placeholder Section for New Booking Link -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="card shadow-sm border-0 rounded-3 bg-light">
                <div class="card-body p-4 text-center">
                    <h4 class="text-success mb-3">Ready for your next visit?</h4>
                    <a href="../visitor/book_tickets.php" class="btn btn-success btn-lg shadow-lg">
                        <i class="fas fa-shopping-cart me-2"></i> Book New Tickets Now
                    </a>
                    <p class="text-muted small mt-3">This link goes to your ticket booking page.</p>
                </div>
            </div>
        </div>
    </div>
    
</div> <!-- End of .content -->

<?php 
// 3. Include the footer.php file (contains closing layout divs, modal, and scripts)
include_once('includes/footer.php'); 
?>