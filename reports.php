<?php
session_start();
$page_title = 'Submit Rebuttal'; 

// --- 1. CONFIGURATION AND AUTHENTICATION MOCK ---
include_once '../includes/db_config.php'; 

// MOCK AUTHENTICATION: 
// In a real application, replace this with session data after successful login:
// $sponsor_id = $_SESSION['sponsor_id'];
$sponsor_id = 1; // MOCK Sponsor ID for demonstration
$sponsor_name = 'Mock Sponsor Co.'; 

if (!isset($pdo)) {
    die("Database connection failed. Please check includes/db_config.php.");
}

$message = '';
$message_type = ''; // 'success' or 'error'

// --- 2. HANDLE REBUTTAL SUBMISSION ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sa_id = filter_input(INPUT_POST, 'sa_id', FILTER_VALIDATE_INT);
    $rebuttal_message = trim($_POST['rebuttal_message'] ?? '');

    $errors = [];

    if (!$sa_id) {
        $errors[] = "Invalid sponsorship request selected.";
    }
    if (empty($rebuttal_message) || strlen($rebuttal_message) < 50) {
        $errors[] = "The rebuttal message must be at least 50 characters long and cannot be empty.";
    }

    if (empty($errors)) {
        // ASSUMPTION: This code assumes a table named 'sponsorship_rebuttals' exists.
        // You MUST create this table for this logic to work.
        $sql = "INSERT INTO sponsorship_rebuttals (sa_id, rebuttal_message) VALUES (:sa_id, :rebuttal_message)";

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':sa_id' => $sa_id,
                ':rebuttal_message' => $rebuttal_message
            ]);

            $message = "Your rebuttal for sponsorship ID #{$sa_id} has been successfully submitted and marked for re-review.";
            $message_type = 'success';
            
            // Optionally, update the status in sponsored_animals if needed, e.g., to 'rebuttal_submitted'
            // $update_sql = "UPDATE sponsored_animals SET s_status = 'rebuttal_submitted' WHERE sa_id = :sa_id";
            // $pdo->prepare($update_sql)->execute([':sa_id' => $sa_id]);

        } catch (PDOException $e) {
            $message = "Database Error: Could not submit rebuttal. Please ensure the 'sponsorship_rebuttals' table exists. Detail: " . $e->getMessage();
            $message_type = 'error';
        }
    } else {
        $message = "Please correct the following errors:<br>" . implode("<br>", $errors);
        $message_type = 'error';
    }
}

// --- 3. FETCH ELIGIBLE SPONSORSHIPS ---
$eligible_sponsorships = [];
try {
    // Corrected SQL Query: Using a.an_given_name as the animal's name.
    $sql_fetch = "
        SELECT sa.sa_id, sa.s_status, sa.sponsor_band, a.an_given_name AS animal_name 
        FROM sponsored_animals sa
        JOIN animals a ON sa.animal_id = a.animal_id
        WHERE sa.sponsor_id = :sponsor_id 
        AND sa.s_status IN ('rejected', 'unreviewed')
        ORDER BY sa.s_status DESC, sa.sa_id DESC
    ";
    
    $stmt_fetch = $pdo->prepare($sql_fetch);
    $stmt_fetch->execute([':sponsor_id' => $sponsor_id]);
    $eligible_sponsorships = $stmt_fetch->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $message = "Error fetching sponsorships: " . $e->getMessage();
    $message_type = 'error';
}

// --- 4. HTML OUTPUT ---

include 'includes/header.php';
?>

<!-- Start Main Content Area -->
<div class="p-6 sm:p-10">
    <h1 class="text-3xl font-extrabold text-gray-900 mb-2">Sponsorship Rebuttal Center</h1>
    <p class="text-sm text-gray-500 mb-6">Sponsor: <?php echo htmlspecialchars($sponsor_name) . " (ID: {$sponsor_id})"; ?></p>
    
    <!-- Message Display -->
    <?php if ($message): ?>
        <div class="p-4 mb-6 rounded-lg font-semibold 
            <?php echo $message_type === 'success' ? 'bg-green-100 text-green-700 border border-green-300' : 'bg-red-100 text-red-700 border border-red-300'; ?>">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- List of Eligible Sponsorships -->
        <div class="lg:col-span-1">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Eligible Sponsorships for Rebuttal</h2>
            <?php if (empty($eligible_sponsorships)): ?>
                <div class="p-4 bg-yellow-50 rounded-lg text-yellow-700 border border-yellow-200">
                    You have no rejected or unreviewed sponsorships currently eligible for rebuttal.
                </div>
            <?php else: ?>
                <ul class="space-y-3">
                    <?php foreach ($eligible_sponsorships as $sponsorship): ?>
                        <li class="p-4 bg-white shadow-lg rounded-xl border-l-4 
                            <?php echo $sponsorship['s_status'] === 'rejected' ? 'border-red-500' : 'border-yellow-500'; ?>">
                            <p class="font-semibold text-gray-900">
                                <span class="text-indigo-600">#<?php echo htmlspecialchars($sponsorship['sa_id']); ?></span>: <?php echo htmlspecialchars($sponsorship['animal_name'] ?? 'N/A'); ?>
                            </p>
                            <p class="text-sm text-gray-600">
                                Band: <?php echo htmlspecialchars($sponsorship['sponsor_band']); ?> | 
                                Status: <span class="font-medium capitalize"><?php echo htmlspecialchars($sponsorship['s_status']); ?></span>
                            </p>
                            <button onclick="document.getElementById('sa_id_input').value = <?php echo $sponsorship['sa_id']; ?>; 
                                             document.getElementById('rebuttal-form-card').scrollIntoView({ behavior: 'smooth' });"
                                    class="mt-2 text-indigo-600 hover:text-indigo-800 text-sm font-medium transition duration-150 ease-in-out">
                                Submit Rebuttal
                            </button>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>

        <!-- Rebuttal Submission Form -->
        <div class="lg:col-span-2">
            <div id="rebuttal-form-card" class="bg-white p-8 rounded-xl shadow-2xl border border-gray-100">
                <h2 class="text-xl font-bold text-gray-800 mb-4 border-b pb-2">Generate New Rebuttal</h2>
                <form method="POST" action="reports.php" class="space-y-6">
                    
                    <!-- Sponsorship ID -->
                    <div>
                        <label for="sa_id_input" class="block text-sm font-medium text-gray-700 mb-1">Target Sponsorship ID (SA_ID)</label>
                        <input type="number" id="sa_id_input" name="sa_id" required min="1"
                               class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 transition duration-150 ease-in-out"
                               placeholder="Select or manually enter SA ID">
                        <p class="mt-1 text-xs text-gray-500">Select an ID from the list on the left or enter it manually.</p>
                    </div>

                    <!-- Rebuttal Message Textarea -->
                    <div>
                        <label for="rebuttal_message" class="block text-sm font-medium text-gray-700 mb-1">Detailed Rebuttal Message</label>
                        <textarea id="rebuttal_message" name="rebuttal_message" rows="10" required
                                  class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150 ease-in-out"
                                  placeholder="Clearly explain why your request should be accepted, addressing any previous rejection criteria. Minimum 50 characters."></textarea>
                    </div>

                    <!-- Submission Button -->
                    <div>
                        <button type="submit"
                                class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-lg text-lg font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition duration-150 ease-in-out transform hover:scale-[1.01]">
                            Submit Formal Rebuttal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php 
include 'includes/footer.php'; 
?>