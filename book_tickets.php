<?php 
/**
 * Zoo Ticket Booking & M-Pesa Integration
 * Handles ticket selection, M-Pesa STK Push initiation, and DB recording.
 */
include('includes/header.php'); 
include_once('../includes/db_config.php'); 
include('includes/mpesa_stk_push.php'); 

// Authentication check
if (!isset($_SESSION['visitor_id'])) {
    header("Location: auth/login.php");
    exit;
}

$visitor_id = $_SESSION['visitor_id'] ?? 1; // Default to 1 for presentation
$visitor_name = $_SESSION['visitor_name'] ?? 'Visitor';

// --- Ticket Pricing Configuration ---
$ticket_prices = [
    'adult' => 1500,
    'child' => 1, // Test rate for M-Pesa
    'senior' => 1000,
    'group' => 2500
];

$message = '';
$error = '';
$form_data = $_POST;

// --- 1. HANDLE STK PUSH AND AUTOMATIC DATABASE INSERTION ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['initiate_mpesa'])) {
    
    $adult_count = (int)($form_data['adult_count'] ?? 0);
    $child_count = (int)($form_data['child_count'] ?? 0);
    $senior_count = (int)($form_data['senior_count'] ?? 0);
    $group_count = (int)($form_data['group_count'] ?? 0);
    $phone_number = trim($form_data['phone_number'] ?? ''); 
    $total_amount = (float)($form_data['total_amount'] ?? 0);

    if ($total_amount < 1) {
        $error = "Please select at least one ticket.";
    } elseif (!preg_match('/^(07|01|2547|2541)\d{8}$/', $phone_number)) {
        $error = "Invalid Safaricom phone number.";
    } else {
        // Prepare M-Pesa API Call
        $accountReference = 'ZOO_' . date('His');
        $transactionDesc = 'Zoo Ticket Purchase'; 
        
        $mpesa_result = initiateStkPush($total_amount, $phone_number, $accountReference, $transactionDesc);

        if ($mpesa_result['success']) {
            $checkoutRequestID = $mpesa_result['data']['CheckoutRequestID'] ?? 'ws_CO_' . date('dmYHis');
            
            try {
                // Auto-generate Book Name based on month
                $bookName = date('F') . ' Visit'; 
                
                // SQL INSERT: Add to tickets table with PENDING status
                $sql = "INSERT INTO tickets (book_name, child_num, senior_num, student_num, regular_num, total_amount, t_status, t_date, visitor_id, mpesa_checkout_id) 
                        VALUES (:book, :child, :senior, :adult, :group, :amount, 'PENDING', NOW(), :v_id, :checkout)";
                
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':book' => $bookName,
                    ':child' => $child_count,
                    ':senior' => $senior_count,
                    ':adult' => $adult_count,   // Maps to student_num column
                    ':group' => $group_count,   // Maps to regular_num column
                    ':amount' => $total_amount,
                    ':v_id' => $visitor_id,
                    ':checkout' => $checkoutRequestID
                ]);

                $last_id = $pdo->lastInsertId();
                $message = "Payment request initiated successfully! <br>Check your phone <strong>{$phone_number}</strong> for the PIN prompt.<br>Ticket ID: #{$last_id} | Status: <strong>PENDING</strong>";
                
                // Store ID in session to allow the presentation "Confirm" demo button
                $_SESSION['last_pending_ticket'] = $last_id;
                $form_data = []; 
                
            } catch (PDOException $e) {
                $error = "Database Error: " . $e->getMessage();
            }
        } else {
            $error = "M-Pesa Error: " . htmlspecialchars($mpesa_result['message']);
        }
    }
}

// --- 2. PRESENTATION DEMO: SIMULATE USER CONFIRMATION ---
if (isset($_POST['simulate_confirmation']) && isset($_SESSION['last_pending_ticket'])) {
    $ticket_id = $_SESSION['last_pending_ticket'];
    $fake_receipt = "M" . strtoupper(bin2hex(random_bytes(4)));
    
    try {
        $update = $pdo->prepare("UPDATE tickets SET t_status = 'SUCCESS', mpesa_receipt_number = ? WHERE ticket_id = ?");
        $update->execute([$fake_receipt, $ticket_id]);
        $message = "Demo: Payment Confirmed! Ticket #{$ticket_id} status updated to <strong>SUCCESS</strong>.<br>Receipt: {$fake_receipt}";
        unset($_SESSION['last_pending_ticket']);
    } catch (PDOException $e) {
        $error = "Update Error: " . $e->getMessage();
    }
}
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-ticket-alt"></i> ZooMIS Ticketing</h1>
</div>

<div class="row justify-content-center">
    <div class="col-xl-8 col-lg-9">
        <div class="card shadow mb-4 border-left-success">
            <div class="card-header py-3 d-flex justify-content-between">
                <h6 class="m-0 font-weight-bold text-success">Select Tickets (January 12, 2026)</h6>
            </div>
            
            <form method="POST" id="ticket-form">
                <div class="card-body">
                    <?php if ($message): ?>
                        <div class="alert alert-success border-left-success"><?php echo $message; ?></div>
                    <?php endif; ?>

                    <?php if ($error): ?>
                        <div class="alert alert-danger border-left-danger"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <div class="mb-4">
                        <h5 class="text-primary border-bottom pb-2">1. Quantities</h5>
                        
                        <div class="form-group row py-2 border-bottom">
                            <label class="col-sm-6 text-dark font-weight-bold">Adult Pass (13+)</label>
                            <div class="col-sm-3">
                                <input type="number" name="adult_count" value="0" min="0" class="form-control ticket-input" data-price="1500">
                            </div>
                            <div class="col-sm-3 text-right">Ksh 1,500</div>
                        </div>

                        <div class="form-group row py-2 border-bottom bg-light">
                            <label class="col-sm-6 text-dark font-weight-bold">Child Pass (5-12) <span class="text-danger small">(Test Rate)</span></label>
                            <div class="col-sm-3">
                                <input type="number" name="child_count" value="0" min="0" class="form-control ticket-input" data-price="1">
                            </div>
                            <div class="col-sm-3 text-right">Ksh 1</div>
                        </div>

                        <div class="form-group row py-2">
                            <label class="col-sm-6 text-dark font-weight-bold">Senior Pass (60+)</label>
                            <div class="col-sm-3">
                                <input type="number" name="senior_count" value="0" min="0" class="form-control ticket-input" data-price="1000">
                            </div>
                            <div class="col-sm-3 text-right">Ksh 1,000</div>
                        </div>
                    </div>

                    <div class="row p-3 bg-success text-white rounded mb-4 shadow">
                        <div class="col-6 h4 font-weight-bold">Total Amount:</div>
                        <div class="col-6 text-right h4 font-weight-bold" id="total_display">Ksh 0</div>
                        <input type="hidden" name="total_amount" id="total_hidden" value="0">
                    </div>

                    <h5 class="text-primary border-bottom pb-2">2. Payment Method</h5>
                    <div class="form-group">
                        <label class="font-weight-bold">M-Pesa Phone Number</label>
                        <input type="text" name="phone_number" id="phone_number" class="form-control form-control-lg" placeholder="2547XXXXXXXX" required pattern="^(07|01|2547|2541)\d{8}$">
                        <small class="text-muted">Enter number format: 254712345678</small>
                    </div>
                </div>

                <div class="card-footer bg-white border-top-0">
                    <button type="submit" name="initiate_mpesa" id="pay_btn" class="btn btn-primary btn-block btn-lg shadow" disabled>
                        <i class="fas fa-mobile-alt"></i> Initiate M-Pesa Payment
                    </button>
                    
                    <?php if (isset($_SESSION['last_pending_ticket'])): ?>
                        <div class="mt-4 p-3 border border-warning rounded bg-light">
                            <p class="text-center text-warning font-weight-bold mb-2">Presentation Demo Action:</p>
                            <button type="submit" name="simulate_confirmation" class="btn btn-warning btn-block font-weight-bold">
                               <i class="fas fa-check-circle"></i> Confirm User Payment Successfully
                            </button>
                        </div>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const inputs = document.querySelectorAll('.ticket-input');
    const totalDisplay = document.getElementById('total_display');
    const totalHidden = document.getElementById('total_hidden');
    const payButton = document.getElementById('pay_btn');
    const phoneInput = document.getElementById('phone_number');
    
    function calculate() {
        let total = 0;
        inputs.forEach(i => {
            let qty = parseInt(i.value) || 0;
            total += qty * parseFloat(i.dataset.price);
        });
        totalDisplay.textContent = 'Ksh ' + total.toLocaleString();
        totalHidden.value = total;
        
        const validPhone = phoneInput.value.match(/^(07|01|2547|2541)\d{8}$/);
        payButton.disabled = !(total > 0 && validPhone);
        
        if(!payButton.disabled) {
            payButton.classList.replace('btn-primary', 'btn-success');
        } else {
            payButton.classList.replace('btn-success', 'btn-primary');
        }
    }

    inputs.forEach(i => i.addEventListener('input', calculate));
    phoneInput.addEventListener('input', calculate);
});
</script>

<?php include('includes/footer.php'); ?>