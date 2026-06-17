<?php
// CRITICAL FIX: Use the relative path to jump out of zoo/admin/ and access zoo/includes/
// db_config.php starts the session and establishes $pdo connection
require_once __DIR__ . '/../includes/db_config.php';
require_once __DIR__ . '/../includes/functions.php';


// If the user is already logged in, redirect them to the dashboard
if (isset($_SESSION['admin_id'])) {
    // Correct absolute path for redirection
    header("Location: /zoo/admin/dashboard.php");
    exit();
}

// Define the base path for assets (relative to document root)
$root_path = '/zoo/admin'; 
$error_message = '';
$email = ''; // Initialize email variable

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Use null coalescing to safely retrieve POST data
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error_message = "Please enter both email and password.";
    } else {
        try {
            // 1. Prepare and execute the query to fetch the admin by email
            // Note: DB structure uses admin_pass and role.
            $stmt = $pdo->prepare("SELECT admin_id, admin_name, admin_pass, role FROM admin WHERE admin_email = :email AND ad_archived = 'false'");
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            $admin = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($admin) {
                // 2. IMPORTANT: Verify the password hash
                $is_password_correct = password_verify($password, $admin['admin_pass']);

                if ($is_password_correct) {
                    // 3. Successful login: Set session variables
                    $_SESSION['admin_id'] = $admin['admin_id'];
                    $_SESSION['admin_name'] = $admin['admin_name'];
                    $_SESSION['admin_role'] = $admin['role'];

                    // 4. Redirect to the dashboard
                    header("Location: " . $root_path . "/dashboard.php");
                    exit();
                } else {
                    $error_message = "Invalid email or password.";
                }
            } else {
                $error_message = "Invalid email or password.";
            }
        } catch (PDOException $e) {
            $error_message = "A database error occurred. Please try again later.";
            error_log("Login PDO Error: " . $e->getMessage()); 
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZooMIS | Administrator Login</title>
    <!-- Load Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Modern Admin Theme: Dark primary color */
        .bg-admin-dark { background-color: #1e3a8a; /* Deep Blue */ }
        .text-admin-highlight { color: #facc15; /* Yellow/Gold Accent */ }
        .border-admin-accent { border-color: #facc15; }
        body { font-family: 'Inter', sans-serif; background-color: #f1f5f9; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">

    <!-- SPLIT-SCREEN CONTAINER (Wide and prominent) -->
    <div class="w-full max-w-6xl mx-auto rounded-2xl shadow-2xl overflow-hidden bg-white">
        <div class="grid grid-cols-1 lg:grid-cols-2">

            <!-- LEFT COLUMN: System Security & Access Briefing -->
            <div class="bg-admin-dark text-white p-10 md:p-12 flex flex-col justify-between">
                <div>
                    <h2 class="text-4xl font-extrabold mb-4 border-b pb-2 border-admin-accent">
                        ZooMIS Control Panel
                    </h2>
                    <p class="text-gray-300 mb-8 text-lg">
                        This administrative area is restricted to authorized staff only (Admins, Managers, and Zookeepers).
                    </p>

                    <h3 class="text-2xl font-bold mb-4 text-admin-highlight">
                        Your Access Grants Control Over:
                    </h3>
                    
                    <ul class="space-y-3">
                        <li class="flex items-start text-gray-200">
                            <i class="fas fa-gavel w-5 h-5 mt-1 mr-3 text-admin-highlight"></i>
                            <span class="font-medium">User Authentication & Role Management</span>
                        </li>
                        <li class="flex items-start text-gray-200">
                            <i class="fas fa-paw w-5 h-5 mt-1 mr-3 text-admin-highlight"></i>
                            <span class="font-medium">Animal Health & Location Records</span>
                        </li>
                        <li class="flex items-start text-gray-200">
                            <i class="fas fa-handshake w-5 h-5 mt-1 mr-3 text-admin-highlight"></i>
                            <span class="font-medium">Sponsor Approval & Contract Review</span>
                        </li>
                        <li class="flex items-start text-gray-200">
                            <i class="fas fa-chart-line w-5 h-5 mt-1 mr-3 text-admin-highlight"></i>
                            <span class="font-medium">Ticket Sales & Event Management</span>
                        </li>
                    </ul>
                </div>
                
                <div class="mt-10 text-sm text-gray-400">
                    <p>Security Notice: All login attempts and data modifications are logged and monitored.</p>
                </div>
            </div>


            <!-- RIGHT COLUMN: Login Form Pane -->
            <div class="p-8 sm:p-12 md:p-16 flex items-center justify-center">
                <div class="w-full max-w-sm">
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Admin Login</h1>
                    <p class="text-gray-500 mb-8">
                        Enter your credentials to access the control panel.
                    </p>

                    <?php if (!empty($error_message)): ?>
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6" role="alert">
                            <strong class="font-bold">Error!</strong>
                            <span class="block sm:inline"><?php echo htmlspecialchars($error_message); ?></span>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" class="space-y-6">
                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                            <input id="email" name="email" type="email" autocomplete="email" required
                                   value="<?php echo htmlspecialchars($email); ?>"
                                   class="mt-1 block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                        </div>

                        <!-- Password -->
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                            <input id="password" name="password" type="password" autocomplete="current-password" required
                                   class="mt-1 block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                        </div>

                        <div class="pt-2">
                            <button type="submit"
                                    class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-lg text-lg font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150 ease-in-out">
                                Secure Login
                            </button>
                        </div>
                    </form>
                    
                    <div class="mt-8 text-center text-sm text-gray-500">
                        <a href="" class="text-indigo-600 hover:text-indigo-800">
                            Forgot Password? (Contact Administrator)
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</body>
</html>