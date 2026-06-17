<?php
// Start session and define common variables
session_start();
$page_title = 'Accepted Sponsorships'; 
include 'includes/header.php';


// --- 1. CORRECT DATABASE CONNECTION PATH AND CHECK ---
// The correct path from /sponsors/ to /includes/db_config.php is:
include_once '../includes/db_config.php'; 

// Ensure the PDO object is available
if (!isset($pdo)) {
    die("Error: PDO connection object (\$pdo) not found. Check db_config.php.");
}

$message = '';
$message_type = '';
$sponsorships = [];

// --- 2. SQL Query with CORRECT Table Name (sponsored_animals) and Status Filter ---
$query = "
    SELECT 
        sa.sa_id, 
        a.an_given_name, 
        a.an_species_name, 
        sa.sponsor_band, 
        sa.total_price, 
        sa.start_date, 
        sa.end_date, 
        sa.s_url
        -- Note: We are not joining the 'sponsors' table here to keep the data public/anonymous, 
        -- but if you need the sponsor name, you must join the 'sponsors' table.
    FROM 
        sponsored_animals sa
    JOIN 
        animals a ON sa.animal_id = a.animal_id
    WHERE 
        sa.s_status = 'accepted' -- Only show approved sponsorships
    ORDER BY 
        sa.end_date DESC
";

try {
    // Use secure PDO prepared statements
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $sponsorships = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($sponsorships)) {
        $message = "There are no currently active and approved animal sponsorships listed.";
        $message_type = "info";
    }

} catch (PDOException $e) {
    // Log the error but show a user-friendly message
    $message = "A database error occurred while loading sponsorships. Please try again later.";
    $message_type = "error";
    // Optional: Log actual error to file/console for debugging: error_log("Sponsorships load error: " . $e->getMessage());
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Accepted Animal Sponsorships</title>
    <!-- Simple CSS for professional, readable display -->
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f4f7f6;
            color: #333;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        h1 {
            color: #1a5276;
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 3px solid #5cb85c;
            padding-bottom: 10px;
            font-size: 2.5rem;
        }
        .intro-text {
            text-align: center;
            color: #607d8b;
            margin-bottom: 30px;
            font-size: 1.1rem;
        }
        .sponsorship-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 30px;
        }
        .sponsorship-card {
            background-color: #ffffff;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .sponsorship-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        }
        .card-header {
            border-bottom: 1px solid #eee;
            padding-bottom: 15px;
            margin-bottom: 15px;
        }
        .animal-name {
            font-size: 1.8rem;
            color: #2c3e50;
            margin-bottom: 5px;
            font-weight: 700;
        }
        .animal-species {
            font-style: italic;
            color: #95a5a6;
            font-size: 1rem;
        }
        .band-tag {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 0.85rem;
            margin-top: 10px;
            text-transform: uppercase;
        }
        /* Specific Band Styling */
        .band-G { background-color: #f1c40f; color: #333; } /* Gold */
        .band-S { background-color: #bdc3c7; color: #333; } /* Silver */
        .band-B { background-color: #d35400; color: #fff; } /* Bronze */
        .band-P { background-color: #2980b9; color: #fff; } /* Platinum/Premium */

        .card-info p {
            margin: 8px 0;
            font-size: 1rem;
            line-height: 1.4;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 4px;
            border-bottom: 1px dotted #ecf0f1;
        }
        .card-info strong {
            color: #1a5276;
            font-weight: 600;
        }
        .sponsor-link a {
            display: block;
            margin-top: 20px;
            padding: 10px;
            text-align: center;
            background-color: #5cb85c;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: background-color 0.2s;
        }
        .sponsor-link a:hover {
            background-color: #4cae4c;
        }
        .message-box {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            text-align: center;
            font-weight: bold;
        }
        .message-info { background-color: #d9edf7; border: 1px solid #bce8f1; color: #31708f; }
        .message-error { background-color: #f2dede; border: 1px solid #ebccd1; color: #a94442; }
    </style>
</head>
<body>

<div class="container">
    <h1>Our Generous Animal Sponsors</h1>
    <p class="intro-text">
        These accepted sponsorships ensure our animals receive the best possible care, habitat maintenance, and conservation support. We thank all our partners for their commitment.
    </p>

    <?php if ($message): ?>
        <div class="message-box message-<?php echo htmlspecialchars($message_type); ?>" role="alert">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($sponsorships)): ?>
        <div class="sponsorship-grid">
            <?php foreach ($sponsorships as $s): ?>
            
            <div class="sponsorship-card">
                <div class="card-header">
                    <span class="band-tag <?php echo 'band-' . htmlspecialchars($s['sponsor_band']); ?>">
                        <?php echo htmlspecialchars($s['sponsor_band']); ?> Band
                    </span>
                    
                    <h2 class="animal-name">
                        <?php echo htmlspecialchars($s['an_given_name']); ?>
                    </h2>
                    <p class="animal-species">
                        (<?php echo htmlspecialchars($s['an_species_name']); ?>)
                    </p>
                </div>

                <div class="card-info">
                    <p><strong>Value:</strong> KES <?php echo number_format($s['total_price']); ?></p>
                    <p><strong>Start Date:</strong> <?php echo date('F j, Y', strtotime($s['start_date'])); ?></p>
                    <p><strong>End Date:</strong> 
                        <span style="color: <?php echo (strtotime($s['end_date']) < time()) ? '#c0392b' : '#27ae60'; ?>;">
                            <?php echo date('F j, Y', strtotime($s['end_date'])); ?>
                        </span>
                    </p>
                </div>

                <?php if (!empty($s['s_url'])) : ?>
                    <div class="sponsor-link">
                        <a href="<?php echo htmlspecialchars($s['s_url']); ?>" target="_blank" title="Visit Sponsor Website">
                            Visit Sponsor Website &rarr;
                        </a>
                    </div>
                <?php endif; ?>
            </div>

            <?php endforeach; ?>
        </div>
    <?php 
include 'includes/footer.php'; 

endif; ?>

</div>

</body>
</html>