<?php
// Session check and database connection setup
session_start();

// --- Configuration Assumptions ---
// 1. DB Config path: Corrected to '../includes/db_config.php'
// 2. Local Includes path: Header, Footer, Sidebar are in the './includes/' subdirectory.
// 3. Login Path: Located at './auth/login.php'.

// Set page title for sidebar active state
$page_title = 'My Profile'; 
$sponsor_id = $_SESSION['sponsor_id'] ?? null;
$message = '';
$message_type = '';

// --- 1. Basic Authentication Check ---
if (!$sponsor_id) {
    header("Location: ./auth/login.php"); 
    exit;
}

// Include database connection. This file MUST define $pdo (as per your db_config.php content).
include_once '../includes/db_config.php'; 

// Check for the PDO connection variable $pdo
if (!isset($pdo)) {
    // This die message is now specific to the PDO object being missing after include.
    die("PDO connection object (\$pdo) not found. Ensure db_config.php successfully establishes the connection.");
}


// --- 2. Handle Profile Update Submission (Using PDO Prepared Statements) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Define parameters for the update query
    $params = [
        's_client_name' => $_POST['s_client_name'] ?? '',
        'name' => $_POST['name'] ?? '',
        's_phone_number' => $_POST['s_phone_number'] ?? '',
        's_client_address' => $_POST['s_client_address'] ?? '',
        // Ensure s_yearly_revenue is treated as a number
        's_yearly_revenue' => (int)($_POST['s_yearly_revenue'] ?? 0), 
        's_email' => $_POST['s_email'] ?? '',
        's_business_type' => $_POST['s_business_type'] ?? '',
        's_existing_customer' => isset($_POST['s_existing_customer']) ? 'yes' : 'no',
        'id' => $sponsor_id // The ID for the WHERE clause
    ];

    // Build the SQL UPDATE query with named placeholders
    $update_query = "UPDATE sponsors SET 
        s_client_name = :s_client_name,
        name = :name,
        s_existing_customer = :s_existing_customer,
        s_phone_number = :s_phone_number,
        s_client_address = :s_client_address,
        s_yearly_revenue = :s_yearly_revenue,
        s_email = :s_email,
        s_business_type = :s_business_type
        WHERE sponsor_id = :id";

    try {
        $stmt = $pdo->prepare($update_query);
        
        // Execute the statement, passing the parameters array
        if ($stmt->execute($params)) {
            $message = "Profile updated successfully!";
            $message_type = "success";
        } else {
            // Get error info from PDOStatement
            $error_info = $stmt->errorInfo();
            $message = "Error updating profile: " . ($error_info[2] ?? 'Unknown error');
            $message_type = "error";
        }
    } catch (PDOException $e) {
        $message = "Database error during update: " . $e->getMessage();
        $message_type = "error";
    }
}

// --- 3. Fetch Current Profile Data (Using PDO Prepared Statements) ---
$select_query = "SELECT * FROM sponsors WHERE sponsor_id = :id";
$sponsor_data = null; // Initialize variable

try {
    $stmt = $pdo->prepare($select_query);
    $stmt->bindParam(':id', $sponsor_id, PDO::PARAM_INT);
    $stmt->execute();
    $sponsor_data = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$sponsor_data) {
        $message = "Error: Sponsor profile not found.";
        $message_type = "error";
    }
} catch (PDOException $e) {
    $message = "Database error during fetch: " . $e->getMessage();
    $message_type = "error";
}

// Use $sponsor_data to populate form fields safely
$s_client_name_val = $sponsor_data['s_client_name'] ?? '';
$name_val = $sponsor_data['name'] ?? '';
$s_existing_customer_val = $sponsor_data['s_existing_customer'] ?? 'no';
$s_phone_number_val = $sponsor_data['s_phone_number'] ?? '';
$s_client_address_val = $sponsor_data['s_client_address'] ?? '';
$s_yearly_revenue_val = $sponsor_data['s_yearly_revenue'] ?? 0;
$s_email_val = $sponsor_data['s_email'] ?? '';
$s_business_type_val = $sponsor_data['s_business_type'] ?? '';
$logo_path_val = $sponsor_data['logo_path'] ?? 'https://placehold.co/100x100/312e81/ffffff?text=LOGO';

// --- HTML Structure (Including Corrected Includes) ---

// Correct path: './includes/header.php' (from /sponsors/ to /sponsors/includes/)
include_once './includes/header.php'; 
// Correct path: './includes/sidebar.php'
include_once './includes/sidebar.php';
?>

<div class="md:ml-64 p-8">
    <div class="max-w-4xl mx-auto">
        
        <h1 class="text-3xl font-extrabold text-gray-900 mb-6 border-b pb-2">My Profile Settings</h1>
        <p class="text-gray-600 mb-8">Update your sponsor and contact information below. Your password is managed separately.</p>

        <?php if ($message): 
            $bg_color = ($message_type === 'success') ? 'bg-green-100 border-green-400 text-green-700' : 'bg-red-100 border-red-400 text-red-700';
            ?>
            <div class="<?php echo $bg_color; ?> border px-4 py-3 rounded-xl mb-6 shadow-sm" role="alert">
                <p class="font-bold"><?php echo ucfirst($message_type); ?></p>
                <p class="text-sm"><?php echo htmlspecialchars($message); ?></p>
            </div>
        <?php endif; ?>

        <div class="bg-white p-6 md:p-10 rounded-2xl shadow-2xl">
            <form method="POST" action="my-profile.php">
                
                <!-- Logo and Basic Info Display -->
               

                    <!-- Section 1: Contact Information -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 border-t pt-8">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Contact Person Name (name)</label>
                            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name_val); ?>" 
                                   class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                        <div>
                            <label for="s_email" class="block text-sm font-medium text-gray-700">Email Address (s_email)</label>
                            <input type="email" id="s_email" name="s_email" value="<?php echo htmlspecialchars($s_email_val); ?>" required
                                   class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                        <div>
                            <label for="s_phone_number" class="block text-sm font-medium text-gray-700">Phone Number (s_phone_number)</label>
                            <input type="tel" id="s_phone_number" name="s_phone_number" value="<?php echo htmlspecialchars($s_phone_number_val); ?>"
                                   class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                        <div>
                            <label for="s_client_address" class="block text-sm font-medium text-gray-700">Client Address (s_client_address)</label>
                            <input type="text" id="s_client_address" name="s_client_address" value="<?php echo htmlspecialchars($s_client_address_val); ?>"
                                   class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                    </div>

                    <!-- Section 2: Sponsorship Details -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 border-t pt-8">
                        <div>
                            <label for="s_client_name" class="block text-sm font-medium text-gray-700">Company Name (s_client_name)</label>
                            <input type="text" id="s_client_name" name="s_client_name" value="<?php echo htmlspecialchars($s_client_name_val); ?>" required
                                   class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                        <div>
                            <label for="s_business_type" class="block text-sm font-medium text-gray-700">Business Type (s_business_type)</label>
                            <input type="text" id="s_business_type" name="s_business_type" value="<?php echo htmlspecialchars($s_business_type_val); ?>"
                                   class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                        <div class="md:col-span-2">
                            <label for="s_yearly_revenue" class="block text-sm font-medium text-gray-700">Yearly Revenue (s_yearly_revenue)</label>
                            <input type="number" id="s_yearly_revenue" name="s_yearly_revenue" value="<?php echo htmlspecialchars($s_yearly_revenue_val); ?>" step="any"
                                   class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                        
                        <div class="md:col-span-2 flex items-center pt-4">
                            <input id="s_existing_customer" name="s_existing_customer" type="checkbox" 
                                   value="yes" <?php echo ($s_existing_customer_val == 'yes') ? 'checked' : ''; ?>
                                   class="h-5 w-5 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                            <label for="s_existing_customer" class="ml-3 block text-sm font-medium text-gray-700">
                                This is an Existing Customer (s_existing_customer)
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="mt-10 pt-6 border-t flex justify-end">
                    <button type="submit" class="inline-flex justify-center py-3 px-8 border border-transparent shadow-md text-sm font-medium rounded-xl text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
        
        <!-- Password Note -->
        <div class="mt-8 text-center p-4 bg-gray-50 rounded-lg border border-gray-200">
            <p class="text-sm text-gray-600">Note: Password changes are handled on a separate page for security.</p>
        </div>

    </div>
</div>

<?php 
// Correct path: './includes/footer.php'
include_once './includes/footer.php'; 
?>