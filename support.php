<?php
// Start session and define common variables
session_start();
$page_title = 'Support & Contact Us'; 

// --- 1. CONFIGURATION AND DEPENDENCIES ---
// Path check: From /sponsors/ to /includes/db_config.php
include_once '../includes/db_config.php'; 

// Ensure the PDO object is available
if (!isset($pdo)) {
    // Fallback if connection failed, though db_config.php should handle the die()
    die("Database connection failed. Please check includes/db_config.php.");
}

$message = '';
$message_type = ''; // 'success' or 'error'

// Defined list of valid subject options (matching your contact_list ENUM)
$subject_options = [
    'New Booking', 
    'Enquiry', 
    'Sponsorship and Partnership', 
    'General Question', 
    'Website Issue', 
    'Other'
];

// --- 2. HANDLE FORM SUBMISSION ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $user_message = trim($_POST['message'] ?? ''); // Renamed to avoid PHP conflicts

    $errors = [];

    // Basic validation
    if (empty($full_name) || strlen($full_name) < 3) {
        $errors[] = "Full Name is required and must be at least 3 characters.";
    }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "A valid Email Address is required.";
    }
    if (empty($subject) || !in_array($subject, $subject_options)) {
        $errors[] = "Please select a valid subject from the list.";
    }
    if (empty($user_message) || strlen($user_message) < 10) {
        $errors[] = "Message is required and must be at least 10 characters long.";
    }

    if (empty($errors)) {
        // Prepare the SQL statement for secure insertion using PDO
        $sql = "INSERT INTO contact_list (full_name, email, subject, message) VALUES (:full_name, :email, :subject, :message)";

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':full_name' => $full_name,
                ':email' => $email,
                ':subject' => $subject,
                ':message' => $user_message
            ]);

            $message = "Thank you for contacting us! Your message has been successfully submitted.";
            $message_type = 'success';
            
            // Clear inputs on success
            $full_name = $email = $subject = $user_message = '';

        } catch (PDOException $e) {
            $message = "An error occurred while submitting your message: " . $e->getMessage();
            $message_type = 'error';
        }
    } else {
        // Display validation errors
        $message = "Please correct the following errors:<br>" . implode("<br>", $errors);
        $message_type = 'error';
    }
}

// --- 3. HTML OUTPUT ---

// Assume header is located at /zoo/includes/header.php
include 'includes/header.php';
?>

<!-- Start Main Content Area -->
<div class="p-6 sm:p-10">
    <h1 class="text-3xl font-extrabold text-gray-900 mb-6 border-b pb-2">Support & Contact Us</h1>
    <p class="mb-8 text-gray-600">
        We're here to help! Please fill out the form below and select the most relevant subject so we can direct your inquiry to the right department quickly.
    </p>

    <!-- Message Display -->
    <?php if ($message): ?>
        <div class="p-4 mb-6 rounded-lg text-center font-semibold 
            <?php echo $message_type === 'success' ? 'bg-green-100 text-green-700 border border-green-300' : 'bg-red-100 text-red-700 border border-red-300'; ?>">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <!-- Contact Form -->
    <div class="bg-white p-8 rounded-xl shadow-2xl max-w-2xl mx-auto">
        <form method="POST" action="support.php" class="space-y-6">
            
            <!-- Full Name -->
            <div>
                <label for="full_name" class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                <input type="text" id="full_name" name="full_name" required
                       value="<?php echo htmlspecialchars($full_name ?? ''); ?>"
                       class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150 ease-in-out"
                       placeholder="e.g., Jane Doe">
            </div>

            <!-- Email Address -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                <input type="email" id="email" name="email" required
                       value="<?php echo htmlspecialchars($email ?? ''); ?>"
                       class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150 ease-in-out"
                       placeholder="e.g., your.email@example.com">
            </div>

            <!-- Subject Dropdown (Matches ENUM options) -->
            <div>
                <label for="subject" class="block text-sm font-medium text-gray-700 mb-1">Subject</label>
                <select id="subject" name="subject" required
                        class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 bg-white appearance-none transition duration-150 ease-in-out">
                    <option value="" disabled selected>Select an Inquiry Type</option>
                    <?php foreach ($subject_options as $option): ?>
                        <option value="<?php echo htmlspecialchars($option); ?>"
                                <?php echo (isset($subject) && $subject === $option) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($option); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Message Textarea -->
            <div>
                <label for="message" class="block text-sm font-medium text-gray-700 mb-1">Your Message</label>
                <textarea id="message" name="message" rows="5" required
                          class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150 ease-in-out"
                          placeholder="Please provide details about your request..."><?php echo htmlspecialchars($user_message ?? ''); ?></textarea>
            </div>

            <!-- Submission Button -->
            <div>
                <button type="submit"
                        class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-lg text-lg font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150 ease-in-out transform hover:scale-[1.01]">
                    Submit Request
                </button>
            </div>
        </form>
    </div>
</div>

<?php 
// Assume footer is located at /zoo/includes/footer.php
include 'includes/footer.php'; 
?>