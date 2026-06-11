<?php
require_once 'config.php';

session_start();

if (!isset($_SESSION['email'])) {
    header('Location: login.php?msg=Please login first');
    exit();
}

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=snsy_college", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("ERROR: Could not connect. " . $e->getMessage());
}

// Get counts for dashboard
$inquiriesCount = $pdo->query("SELECT COUNT(*) FROM contacts")->fetchColumn();
$noticesCount = $pdo->query("SELECT COUNT(*) FROM notices")->fetchColumn();
$galleryCount = $pdo->query("SELECT COUNT(*) FROM gallery")->fetchColumn();
$usersCount = $pdo->query("SELECT COUNT(*) FROM auser")->fetchColumn();

// Get recent inquiries
$recentInquiries = $pdo->query("SELECT * FROM contacts ORDER BY submission_date DESC LIMIT 5")->fetchAll();

// Helper function to generate random colors for category cards
function getRandomColor() {
    $colors = ['#4361ee', '#3f37c9', '#4895ef', '#4cc9f0', '#7209b7', '#560bad', '#480ca8'];
    return $colors[array_rand($colors)];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SNSY COLLEGE - Admin Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="css/normalize.css">
    <!-- Chart.js for earnings graph -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary: #4361ee;
            --primary-dark: #3f37c9;
            --secondary: #7209b7;
            --light: #f8f9fa;
            --dark: #212529;
            --success: #4cc9f0;
            --warning: #f8961e;
            --danger: #f72585;
            --info: #4895ef;
        }

        .main-content {
            padding: 20px;
            background-color: #f5f7fa;
            min-height: calc(100vh - 80px);
        }

        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .dashboard-title h1 {
            font-size: 28px;
            color: var(--dark);
            margin-bottom: 5px;
        }

        .dashboard-title p {
            color: #6c757d;
            font-size: 14px;
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s, box-shadow 0.3s;
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
            background: linear-gradient(to bottom, var(--primary), var(--primary-dark));
        }

        .stat-card.inquiries::before {
            background: linear-gradient(to bottom, var(--primary), var(--primary-dark));
        }

        .stat-card.notices::before {
            background: linear-gradient(to bottom, var(--secondary), #560bad);
        }

        .stat-card.gallery::before {
            background: linear-gradient(to bottom, var(--success), #4cc9f0);
        }

        .stat-card.users::before {
            background: linear-gradient(to bottom, var(--warning), #f8961e);
        }

        .stat-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
        }

        .stat-icon.inquiries {
            background: var(--primary);
        }

        .stat-icon.notices {
            background: var(--secondary);
        }

        .stat-icon.gallery {
            background: var(--success);
        }

        .stat-icon.users {
            background: var(--warning);
        }

        .stat-text h3 {
            font-size: 14px;
            color: #6c757d;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .stat-text h2 {
            font-size: 28px;
            color: var(--dark);
            margin: 0;
        }

        .stat-text p {
            font-size: 12px;
            color: #6c757d;
            margin: 5px 0 0;
        }

        .dashboard-content {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
        }

        @media (max-width: 992px) {
            .dashboard-content {
                grid-template-columns: 1fr;
            }
        }

        .recent-inquiries {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }

        .section-header h2 {
            font-size: 18px;
            color: var(--dark);
            margin: 0;
        }

        .section-header a {
            color: var(--primary);
            font-size: 14px;
            text-decoration: none;
            display: flex;
            align-items: center;
        }

        .section-header a i {
            margin-left: 5px;
            font-size: 12px;
        }

        .inquiry-table {
            width: 100%;
            border-collapse: collapse;
        }

        .inquiry-table th {
            text-align: left;
            padding: 10px;
            font-size: 12px;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 1px solid #eee;
        }

        .inquiry-table td {
            padding: 12px 10px;
            font-size: 14px;
            color: var(--dark);
            border-bottom: 1px solid #eee;
        }

        .inquiry-table tr:last-child td {
            border-bottom: none;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }

        .status-read {
            background-color: #d1ecf1;
            color: #0c5460;
        }

        .status-replied {
            background-color: #d4edda;
            color: #155724;
        }

        .action-btn {
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 4px;
            padding: 5px 10px;
            font-size: 12px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .action-btn:hover {
            background: var(--primary-dark);
        }

        .quick-links {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .quick-links-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .quick-link-card {
            background: white;
            border-radius: 8px;
            padding: 15px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s, box-shadow 0.3s;
            border: 1px solid #eee;
            text-align: center;
        }

        .quick-link-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            border-color: var(--primary);
        }

        .quick-link-icon {
            width: 50px;
            height: 50px;
            margin: 0 auto 10px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: white;
            background: var(--primary);
        }

        .quick-link-card:nth-child(1) .quick-link-icon {
            background: var(--primary);
        }

        .quick-link-card:nth-child(2) .quick-link-icon {
            background: var(--secondary);
        }

        .quick-link-card:nth-child(3) .quick-link-icon {
            background: var(--success);
        }

        .quick-link-card:nth-child(4) .quick-link-icon {
            background: var(--warning);
        }

        .quick-link-title {
            font-size: 14px;
            color: var(--dark);
            margin: 0;
            font-weight: 500;
        }

        .activity-log {
            margin-top: 20px;
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .activity-item {
            display: flex;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }

        .activity-item:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            background: #f8f9fa;
            color: var(--primary);
            font-size: 16px;
        }

        .activity-content h4 {
            font-size: 14px;
            color: var(--dark);
            margin: 0 0 5px;
        }

        .activity-content p {
            font-size: 12px;
            color: #6c757d;
            margin: 0;
        }

        .activity-time {
            font-size: 11px;
            color: #adb5bd;
            margin-top: 3px;
        }

        @media (max-width: 768px) {
            .quick-links-grid {
                grid-template-columns: 1fr;
            }
            
            .inquiry-table {
                display: block;
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>
    <!-- desktop header -->
    <?php include('./desktop-header.php') ?>
    <!-- mobile header -->
    <?php include('./mobile-sidebar.php') ?>
    
    <!-- Main Content Area -->
    <main class="main-content">
        <div class="dashboard-header">
            <div class="dashboard-title">
                <h1>Welcome Back, <?php echo $_SESSION['name'] ?? 'Admin'; ?></h1>
                <p>SNSY Degree College Admin Dashboard</p>
            </div>
        </div>

        <div class="stats-container">
            <div class="stat-card inquiries">
                <div class="stat-content">
                    <div class="stat-text">
                        <h3>Inquiries</h3>
                        <h2><?php echo $inquiriesCount; ?></h2>
                        <p>Total inquiries received</p>
                    </div>
                    <div class="stat-icon inquiries">
                        <i class="fas fa-envelope"></i>
                    </div>
                </div>
            </div>

            <div class="stat-card notices">
                <div class="stat-content">
                    <div class="stat-text">
                        <h3>Notices</h3>
                        <h2><?php echo $noticesCount; ?></h2>
                        <p>Total notices published</p>
                    </div>
                    <div class="stat-icon notices">
                        <i class="fas fa-bullhorn"></i>
                    </div>
                </div>
            </div>

            <div class="stat-card gallery">
                <div class="stat-content">
                    <div class="stat-text">
                        <h3>Gallery</h3>
                        <h2><?php echo $galleryCount; ?></h2>
                        <p>Total gallery images</p>
                    </div>
                    <div class="stat-icon gallery">
                        <i class="fas fa-images"></i>
                    </div>
                </div>
            </div>

            <div class="stat-card users">
                <div class="stat-content">
                    <div class="stat-text">
                        <h3>Users</h3>
                        <h2><?php echo $usersCount; ?></h2>
                        <p>Total admin users</p>
                    </div>
                    <div class="stat-icon users">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="dashboard-content">
            <div class="recent-inquiries">
                <div class="section-header">
                    <h2>Recent Inquiries</h2>
                    <a href="inquery-list.php">View All <i class="fas fa-arrow-right"></i></a>
                </div>
                <table class="inquiry-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Subject</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentInquiries as $inquiry): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($inquiry['name']); ?></td>
                            <td><?php echo htmlspecialchars($inquiry['email']); ?></td>
                            <td><?php echo htmlspecialchars($inquiry['subject']); ?></td>
                            <td><?php echo date('M d, Y h:i A', strtotime($inquiry['submission_date'])); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo strtolower($inquiry['status']); ?>">
                                    <?php echo ucfirst($inquiry['status']); ?>
                                </span>
                            </td>
                            <td>
                                <a href="inquery-list.php?action=view&id=<?php echo $inquiry['id']; ?>" class="action-btn">View</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="quick-links">
                <div class="section-header">
                    <h2>Quick Actions</h2>
                </div>
                <div class="quick-links-grid">
                    <a href="inquery-list.php" class="quick-link-card">
                        <div class="quick-link-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <h3 class="quick-link-title">Manage Inquiries</h3>
                    </a>
                    <a href="notice-add.php" class="quick-link-card">
                        <div class="quick-link-icon">
                            <i class="fas fa-bullhorn"></i>
                        </div>
                        <h3 class="quick-link-title">Add Notice</h3>
                    </a>
                    <a href="gallery-add.php" class="quick-link-card">
                        <div class="quick-link-icon">
                            <i class="fas fa-images"></i>
                        </div>
                        <h3 class="quick-link-title">Manage Gallery</h3>
                    </a>
                    <a href="logout.php" class="quick-link-card">
                        <div class="quick-link-icon">
                            <i class="fas fa-sign-out-alt"></i>
                        </div>
                        <h3 class="quick-link-title">Log Out</h3>
                    </a>
                </div>

                <div class="activity-log">
                    <div class="section-header">
                        <h2>Recent Activity</h2>
                    </div>
                    <div class="activity-item">
                        <div class="activity-icon">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="activity-content">
                            <h4>New Admin Login</h4>
                            <p>You logged in to the admin panel</p>
                            <div class="activity-time">Just now</div>
                        </div>
                    </div>
                    <div class="activity-item">
                        <div class="activity-icon">
                            <i class="fas fa-image"></i>
                        </div>
                        <div class="activity-content">
                            <h4>Gallery Updated</h4>
                            <p>New image added to the gallery</p>
                            <div class="activity-time">2 hours ago</div>
                        </div>
                    </div>
                    <div class="activity-item">
                        <div class="activity-icon">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <div class="activity-content">
                            <h4>Notice Published</h4>
                            <p>New notice added to the system</p>
                            <div class="activity-time">Yesterday</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <!-- mobile nav side bar header -->
    <?php include('./mobile-nav.php') ?>
    
    <script src="js/script.js"></script>
    <script>
        // Chart.js implementation can be added here if needed
        document.addEventListener('DOMContentLoaded', function() {
            // Any JavaScript functionality can be added here
            console.log('Dashboard loaded');
        });
    </script>
</body>
</html>