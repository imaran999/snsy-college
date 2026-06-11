<?php
// config.php should be a separate file
require_once 'config.php';
require_once 'db.php';


session_start();

if (!isset($_SESSION['email'])) {
    header('Location: login.php?msg=Please login first');
    exit();
}

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("ERROR: Could not connect. " . $e->getMessage());
}


// Handle form submission
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $notice_date = $_POST['notice_date'] ?? '';
    
    // Validate inputs
    if (empty($title) || empty($description) || empty($notice_date)) {
        $error = "All fields are required!";
    } else {
        // Handle file upload
        $target_dir = "assets/notice/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $pdf_path = '';
        if (isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] == UPLOAD_ERR_OK) {
            $file_name = basename($_FILES['pdf_file']['name']);
            $target_file = $target_dir . $file_name;
            $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
            
            // Check if file is a PDF
            if ($file_type != "pdf") {
                $error = "Only PDF files are allowed.";
            } elseif (move_uploaded_file($_FILES['pdf_file']['tmp_name'], $target_file)) {
                $pdf_path = $target_file;
            } else {
                $error = "Sorry, there was an error uploading your file.";
            }
        } else {
            $error = "PDF file is required.";
        }
        
        if (empty($error)) {
            // Insert into database
            $stmt = $pdo->prepare("INSERT INTO notices (title, description, notice_date, pdf_path) VALUES (?, ?, ?, ?)");
            
            if ($stmt->execute([$title, $description, $notice_date, $pdf_path])) {
                $success = "Notice added successfully!";
                // Clear form
                $_POST = array();
            } else {
                $error = "Error: " . $stmt->errorInfo()[2];
            }
        }
    }
}

// Fetch all notices for the list
$notices = [];
$stmt = $pdo->query("SELECT * FROM notices ORDER BY notice_date DESC");
if ($stmt) {
    $notices = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
            --primary-color: #4361ee;
            --secondary-color: #a7cbf3ff;
            --accent-color: #4895ef;
            --danger-color: #f72585;
            --success-color: #4cc9f0;
            --light-color: #f8f9fa;
            --dark-color: #212529;
            --border-radius: 12px;
            --box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s ease;
        }
        body {
           
            font-family: 'Poppins', sans-serif;
        }
      
         .page-title {
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 2rem;
            position: relative;
            display: inline-block;
        }
        
        .page-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 60px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--accent-color));
            border-radius: 2px;
        }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: var(--transition);
            overflow: hidden;
        }
        
        .glass-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
        }
        
        .card-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 1.25rem 1.5rem;
            border-bottom: none;
            border-radius: var(--border-radius) var(--border-radius) 0 0 !important;
        }
        
        .card-header h5 {
            font-weight: 600;
            margin: 0;
        }
        
        .card-body {
            padding: 1.5rem;
        }
        
        .form-label {
            font-weight: 500;
            color: var(--dark-color);
            margin-bottom: 0.5rem;
        }
        
        .form-control, .form-select {
            border-radius: 8px;
            padding: 0.75rem 1rem;
            border: 1px solid #e0e0e0;
            transition: var(--transition);
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 0 0.25rem rgba(67, 97, 238, 0.15);
        }
        
        .btn {
            border-radius: 8px;
            padding: 0.75rem 1.5rem;
            font-weight: 500;
            transition: var(--transition);
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .btn-primary:hover {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
            transform: translateY(-2px);
        }
        
        .btn-warning {
            background-color: #ffaa00;
            border-color: #ffaa00;
            color: white;
        }
        
        .btn-danger {
            background-color: var(--danger-color);
            border-color: var(--danger-color);
        }
        
        .btn-danger:hover {
            background-color: #d31665;
            border-color: #d31665;
        }
        
        .notice-item {
            transition: var(--transition);
            border-left: 4px solid var(--accent-color);
        }
        
        .notice-item:hover {
            background-color: rgba(72, 149, 239, 0.05);
            transform: translateX(5px);
        }
        
        .notice-title {
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 0.25rem;
        }
        
        .notice-description {
            color: #6c757d;
            font-size: 0.875rem;
        }
        
        .notice-date {
            color: #6c757d;
            font-size: 0.875rem;
            white-space: nowrap;
        }
        
        .file-upload-wrapper {
            position: relative;
            margin-bottom: 1rem;
        }
        
        .file-upload-label {
            display: block;
            padding: 1.5rem;
            border: 2px dashed #e0e0e0;
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            transition: var(--transition);
        }
        
        .file-upload-label:hover {
            border-color: var(--accent-color);
            background-color: rgba(72, 149, 239, 0.05);
        }
        
        .file-upload-input {
            position: absolute;
            left: 0;
            top: 0;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }
        
        .file-upload-icon {
            font-size: 2rem;
            color: var(--accent-color);
            margin-bottom: 0.5rem;
        }
        
        .file-upload-text {
            font-size: 0.875rem;
            color: #6c757d;
        }
        
        .file-name {
            display: block;
            margin-top: 0.5rem;
            font-size: 0.875rem;
            color: var(--primary-color);
            font-weight: 500;
        }
        
        .alert {
            border-radius: 8px;
            padding: 1rem 1.5rem;
        }
        
        .action-btn {
            width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            margin: 0 3px;
        }
        
        @media (max-width: 992px) {
            .admin-container {
                padding: 1.5rem;
            }
        }
        
        @media (max-width: 768px) {
            .admin-container {
                padding: 1rem;
            }
            
            .page-title {
                font-size: 1.75rem;
            }
            
            .card-body {
                padding: 1.25rem;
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
     
        <div class="admin-container">
            <h1 class="page-title">Notice Management</h1>
            
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <?php echo $error; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($success)): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?php echo $success; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <div class="row g-4">
                <!-- Add Notice Section -->
                <div class="col-lg-6">
                    <div class="glass-card">
                        <div class="card-header">
                            <h5><i class="fas fa-plus-circle me-2"></i> Add New Notice</h5>
                        </div>
                        <div class="card-body">
                            <form action="notice-add.php" method="POST" enctype="multipart/form-data">
                                <div class="mb-4" style=" margin-bottom:5px;">
                                    <label for="title" class="form-label">Notice Title</label>
                                    <input type="text" class="form-control" id="title" name="title" value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>" required>
                                </div>
                                
                                <div class="mb-4">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea class="form-control" id="description" name="description" rows="4" required><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                                </div>
                                
                                <div class="mb-4">
                                    <label for="notice_date" class="form-label">Notice Date</label>
                                    <input type="date" class="form-control" id="notice_date" name="notice_date" value="<?php echo htmlspecialchars($_POST['notice_date'] ?? ''); ?>" required>
                                </div>
                                
                                <div class="mb-4">
                                    <label class="form-label">PDF File</label>
                                    <div class="file-upload-wrapper">
                                        <label for="pdf_file" class="file-upload-label">
                                            <div class="file-upload-icon">
                                                <i class="fas fa-cloud-upload-alt"></i>
                                            </div>
                                            <div class="file-upload-text">Click to upload or drag and drop</div>
                                            <div class="file-upload-text small">PDF only (max. 5MB)</div>
                                            <div id="file-name" class="file-name"></div>
                                        </label>
                                        <input type="file" class="file-upload-input" id="pdf_file" name="pdf_file" accept=".pdf" required>
                                    </div>
                                </div>
                                
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i> Add Notice
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                
                <!-- Notice List Section -->
                <div class="col-lg-6 m-5">
                    <div class="glass-card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5><i class="fas fa-list-alt me-2"></i> Manage Notices</h5>
                            <span class="badge bg-light text-dark"><?php echo count($notices); ?> notices</span>
                        </div>
                        <div class="card-body">
                            <?php if (empty($notices)): ?>
                                <div class="text-center py-4">
                                    <i class="fas fa-inbox fs-1 text-muted mb-3"></i>
                                    <p class="text-muted">No notices found. Add your first notice!</p>
                                </div>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle">
                                        <thead>
                                            <tr>
                                                <th>Notice</th>
                                                <th>Date</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($notices as $notice): ?>
                                                <tr class="notice-item">
                                                    <td>
                                                        <div class="notice-title"><?php echo htmlspecialchars($notice['title']); ?></div>
                                                        <div class="notice-description"><?php echo substr(htmlspecialchars($notice['description']), 0, 60) . (strlen($notice['description']) > 60 ? '...' : ''); ?></div>
                                                    </td>
                                                    <td class="notice-date"><?php echo date("d M Y", strtotime($notice['notice_date'])); ?></td>
                                                    <td>
                                                        <div class="d-flex">
                                                            <a style="color:white; margin-bottom:5px;" href="notice-edit.php?id=<?php echo $notice['id']; ?>" class="btn btn-sm btn-primary action-btn" target="_blank" title="View">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                            <a style="color:white; margin-bottom:5px;" href="notice-edit.php?id=<?php echo $notice['id']; ?>" class="btn btn-sm btn-warning action-btn" title="Edit">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                            <a style="color:white;" href="notice-delete.php?id=<?php echo $notice['id']; ?>" class="btn btn-sm btn-danger action-btn" title="Delete" onclick="return confirm('Are you sure you want to delete this notice?')">
                                                                <i class="fas fa-trash"></i>
                                                            </a>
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
                </div>
            </div>
        </div>
    
    </main>
    
    <!-- mobie nav side bar header -->
        <?php include('./mobile-nav.php') ?>
    
    <script src="js/script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Set today's date as default for the date field
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('notice_date').value = today;
            
            // Show selected file name
            const fileInput = document.getElementById('pdf_file');
            const fileNameDisplay = document.getElementById('file-name');
            
            fileInput.addEventListener('change', function() {
                if (this.files && this.files.length > 0) {
                    fileNameDisplay.textContent = this.files[0].name;
                } else {
                    fileNameDisplay.textContent = '';
                }
            });
        });
    </script>
       
</body>
</html>

