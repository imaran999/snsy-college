<?php
// Database connection
$servername = "localhost";
$username = "root"; // Change to your database username
$password = ""; // Change to your database password
$dbname = "snsy_college";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch notices from database
$sql = "SELECT * FROM notices ORDER BY notice_date DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html class="no-js" lang="zxx">
<head>
    <!-- Meta Data -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Snsy Education Platform</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="assets/images/logo/logo.png">
    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/vendor/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/vendor/icomoon.css">
    <link rel="stylesheet" href="assets/css/vendor/remixicon.css">
    <link rel="stylesheet" href="assets/css/vendor/magnifypopup.min.css">
    <link rel="stylesheet" href="assets/css/vendor/odometer.min.css">
    <link rel="stylesheet" href="assets/css/vendor/lightbox.min.css">
    <link rel="stylesheet" href="assets/css/vendor/animation.min.css">
    <link rel="stylesheet" href="assets/css/vendor/jqueru-ui-min.css">
    <link rel="stylesheet" href="assets/css/vendor/swiper-bundle.min.css">
    <link rel="stylesheet" href="assets/css/vendor/tipped.min.css">

    <!-- Site Stylesheet -->
    <link rel="stylesheet" href="assets/css/app.css">
    <style>
    .mainmenu-nav .mainmenu>li>a {
        color: var(--color-heading);
        font-family: 'Poppins', sans-serif;
        font-size: 12px;
        font-weight:500;
        gap:2px;
        display: block;
        height: 80px;
        line-height: 94px;
        -webkit-transition: 0.3s;
        transition: 0.3s;
    }
    
    .notice-header {
        text-align: center;
        margin-bottom: 30px;
    }
    
    .notice-header h1 {
        margin-bottom:10px;
        color: #2c3e50;
        font-size: 2.8rem;
        margin-bottom: 10px;
        position: relative;
        display: inline-block;
        font-family: 'Poppins' , sans-serif;
    }
    
    .notice-header h1::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 4px;
        background: linear-gradient(90deg, #3498db, #9b59b6);
        border-radius: 2px;
        font-family: 'Poppins' , sans-serif;
    }
    
    .notice-list {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 20px;
    }
    
    .notice-card {
        background: white;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        position: relative;
        margin-bottom: 15px;
    }
    
    .notice-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    }
    
    .notice-date {
        background: linear-gradient(135deg, #3498db, #9b59b6);
        color: white;
        padding: 10px 15px;
        font-weight: bold;
        font-size: 0.9rem;
    }
    
    .notice-content {
        padding: 20px;
    }
    
    .notice-title {
        color: #2c3e50;
        font-size: 1.2rem;
        margin-bottom: 10px;
        font-weight: 600;
        font-family: 'Poppins' , sans-serif;
    }
    
    .notice-description {
        color: #7f8c8d;
        font-size: 0.95rem;
        line-height: 1.5;
        margin-bottom: 15px;
    }
    
    .download-btn {
        display: inline-flex;
        align-items: center;
        background-color: #e74c3c;
        color: white;
        padding: 8px 15px;
        border-radius: 5px;
        text-decoration: none;
        font-size: 0.9rem;
        transition: background-color 0.3s ease;
        cursor: pointer;
    }
    
    .download-btn:hover {
        background-color: #c0392b;
    }
    
    .download-icon {
        margin-right: 8px;
        font-size: 1.1rem;
    }
    
    .search-container {
        margin-bottom: 30px;
        display: flex;
        justify-content: center;
    }
    
    .search-box {
        width: 100%;
        max-width: 500px;
        padding: 12px 20px;
        border: 2px solid #ddd;
        border-radius: 30px;
        font-size: 1rem;
        outline: none;
        transition: border-color 0.3s ease;
    }
    
    .search-box:focus {
        border-color: #3498db;
    }
    
    @media (max-width: 768px) {
        .notice-list {
            grid-template-columns: 1fr;
        }
        
        .notice-header h1 {
            font-size: 1.8rem;
        }
    }
    </style>
</head>

<body class="sticky-header">
    <div id="main-wrapper" class="main-wrapper">
        <!-- Header Area -->
        <?php include('./desktop-header.php') ?>
        <?php include('./mobile-header.php') ?>

        <div class="container">
            <div class="notice-header">
                <h1>College Notice Board</h1>
            </div>
            
            <div class="search-container">
                <input type="text" class="search-box" placeholder="Type here to search..." id="searchInput">
            </div>
            
            <div class="notice-list" id="noticeList">
                <?php
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        $formattedDate = date("d/m/Y", strtotime($row['notice_date']));
                        
                        // Ensure the PDF path is correctly formatted
                        $pdf_path = $row['pdf_path'];
                        
                        // If path doesn't already start with cpanel/assets/notice, prepend it
                        if (strpos($pdf_path, 'cpanel/assets/notice/') !== 0) {
                            // Extract just the filename
                            $filename = basename($pdf_path);
                            $pdf_path = 'cpanel/assets/notice/' . $filename;
                        }
                        
                        echo '<div class="notice-card">
                            <div class="notice-date">Date: '.$formattedDate.'</div>
                            <div class="notice-content">
                                <h3 class="notice-title">'.$row['title'].'</h3>
                                <p class="notice-description">'.$row['description'].'</p>
                                <div class="download-btn" onclick="window.location.href=\''.$pdf_path.'\'">
                                    <span class="download-icon">▲</span>
                                    Click to download files
                                </div>
                            </div>
                        </div>';
                    }
                } else {
                    echo '<p>No notices found.</p>';
                }
                $conn->close();
                ?>
            </div>
        </div>

        <!-- Footer Area -->
        <?php include('./footer.php') ?>
    </div>

    <!-- JS -->
    <script src="assets/js/vendor/modernizr.min.js"></script>
    <script src="assets/js/vendor/jquery.min.js"></script>
    <script src="assets/js/vendor/bootstrap.min.js"></script>
    <script src="assets/js/vendor/sal.min.js"></script>
    <script src="assets/js/vendor/backtotop.min.js"></script>
    <script src="assets/js/vendor/magnifypopup.min.js"></script>
    <script src="assets/js/vendor/lightbox.min.js"></script>
    <script src="assets/js/vendor/swiper-bundle.min.js"></script>
    <script src="assets/js/vendor/tipped.min.js"></script>

    <!-- Site Scripts -->
    <script src="assets/js/app.js"></script>
    <script>
    // Search functionality
    document.getElementById('searchInput').addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        const notices = document.querySelectorAll('.notice-card');
        
        notices.forEach(notice => {
            const title = notice.querySelector('.notice-title').textContent.toLowerCase();
            const description = notice.querySelector('.notice-description').textContent.toLowerCase();
            const date = notice.querySelector('.notice-date').textContent.toLowerCase();
            
            if (title.includes(searchTerm) || description.includes(searchTerm) || date.includes(searchTerm)) {
                notice.style.display = 'block';
            } else {
                notice.style.display = 'none';
            }
        });
    });
    </script>
</body>
</html>