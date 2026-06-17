<?php
/**
 * Visitor My Tickets Page
 * Fetches and displays all tickets (bookings) made by the logged-in visitor.
 * Integrates with existing includes (header, sidebar, footer) and database connection.
 */

session_start();

// Include database configuration (Assumed to define $pdo - using PDO standard)
// NOTE: Path is relative to the visitor/ directory.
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
// Set the active page for the sidebar menu
$active_page = 'tickets'; 
$tickets = [];

// --- A. Fetch Visitor Details (for Navbar/Sidebar greeting) ---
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


// --- B. Fetch User's Ticket Bookings ---

if (isset($pdo)) { // Check 1: Is PDO object available?
    try {
        // Query to get all tickets associated with the current visitor, ordered by date descending
        $sql_tickets = "SELECT 
                            ticket_id, 
                            book_name, 
                            child_num, 
                            senior_num, 
                            student_num, 
                            regular_num, 
                            total_amount, 
                            t_status, 
                            t_date 
                        FROM tickets 
                        WHERE visitor_id = ? 
                        ORDER BY t_date DESC";
        
        $stmt_tickets = $pdo->prepare($sql_tickets);
        $stmt_tickets->execute([$visitor_id]);
        $tickets = $stmt_tickets->fetchAll(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        error_log("Ticket Fetch Exception: " . $e->getMessage());
        $message = "Could not load your tickets. Database Error: An unexpected error occurred.";
        $message_type = 'danger';
    }
} else {
    $message = "FATAL ERROR: Database connection (\$pdo) is missing.";
    $message_type = 'danger';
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
    <h1 class="mb-2"><i class="fas fa-ticket-alt me-2"></i> My Booked Tickets</h1>
    <p class="text-muted mb-4">View the history and status of all your zoo ticket bookings.</p>

    <?php if ($message): ?>
        <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
            <?php echo htmlspecialchars($message); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body p-0">
            <?php if (empty($tickets)): ?>
                <div class="alert alert-info m-4 text-center" role="alert">
                    <i class="fas fa-info-circle me-2"></i> You have no ticket bookings yet. Head to the booking page to start your adventure!
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover table-borderless align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Booking Name</th>
                                <th scope="col" class="text-center">Date</th>
                                <th scope="col" class="text-center">Guests</th>
                                <th scope="col" class="text-end">Total Amount</th>
                                <th scope="col" class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; foreach ($tickets as $ticket): 
                                $total_guests = $ticket['child_num'] + $ticket['senior_num'] + $ticket['student_num'] + $ticket['regular_num'];
                                // Determine badge color based on status
                                $status_class = match ($ticket['t_status']) {
                                    'SUCCESS' => 'bg-success',
                                    'PENDING' => 'bg-warning text-dark',
                                    'FAILED' => 'bg-danger',
                                    default => 'bg-secondary',
                                };
                            ?>
                                <tr class="ticket-row">
                                    <th scope="row"><?php echo $i++; ?></th>
                                    <td class="fw-bold"><?php echo htmlspecialchars($ticket['book_name']); ?></td>
                                    <td class="text-center small text-muted"><?php echo date('M d, Y', strtotime($ticket['t_date'])); ?></td>
                                    <td class="text-center">
                                        <span class="badge bg-primary rounded-pill"><?php echo $total_guests; ?></span>
                                    </td>
                                    <td class="text-end fw-bold text-success">Ksh <?php echo number_format($ticket['total_amount'], 2); ?></td>
                                    <td class="text-center">
                                        <span class="badge <?php echo $status_class; ?>"><?php echo htmlspecialchars($ticket['t_status']); ?></span>
                                    </td>
                                </tr>
                                <!-- Detailed Breakdown Row (Hidden by default, expandable later if needed) -->
                                <tr class="collapse-row collapse" id="details-<?php echo $ticket['ticket_id']; ?>">
                                    <td colspan="6" class="p-3 bg-light border-top">
                                        <div class="d-flex justify-content-between small text-muted">
                                            <span>Child: <?php echo $ticket['child_num']; ?></span>
                                            <span>Senior: <?php echo $ticket['senior_num']; ?></span>
                                            <span>Student: <?php echo $ticket['student_num']; ?></span>
                                            <span>Regular: <?php echo $ticket['regular_num']; ?></span>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
</div> <!-- End of .content -->


<!-- LOGOUT CONFIRMATION MODAL (Re-used from register_events.php) -->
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