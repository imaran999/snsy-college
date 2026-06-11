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



// Get notice ID from URL
$id = $_GET['id'] ?? 0;
$notice = null;

// Fetch notice data
$stmt = $conn->prepare("SELECT * FROM notices WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$notice = $result->fetch_assoc();
$stmt->close();

if (!$notice) {
    header("Location: notice-add.php");
    exit();
}


// Get notice ID from URL
$id = $_GET['id'] ?? 0;
$notice = null;

// Fetch notice data
$stmt = $pdo->prepare("SELECT * FROM notices WHERE id = ?");
$stmt->execute([$id]);
$notice = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$notice) {
    header("Location: notice-add.php");
    exit();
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
        // Handle file upload if new file is provided
        $pdf_path = $notice['pdf_path'];
        
        if (isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] == UPLOAD_ERR_OK) {
            $target_dir = "assets/notice/";
            $file_name = basename($_FILES['pdf_file']['name']);
            $target_file = $target_dir . $file_name;
            $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
            
            // Check if file is a PDF
            if ($file_type != "pdf") {
                $error = "Only PDF files are allowed.";
            } elseif (move_uploaded_file($_FILES['pdf_file']['tmp_name'], $target_file)) {
                // Delete old file
                if (file_exists($notice['pdf_path'])) {
                    unlink($notice['pdf_path']);
                }
                $pdf_path = $target_file;
            } else {
                $error = "Sorry, there was an error uploading your file.";
            }
        }
        
        if (empty($error)) {
            // Update database
            $stmt = $pdo->prepare("UPDATE notices SET title = ?, description = ?, notice_date = ?, pdf_path = ? WHERE id = ?");
            
            if ($stmt->execute([$title, $description, $notice_date, $pdf_path, $id])) {
                $success = "Notice updated successfully!";
                // Refresh notice data
                $notice['title'] = $title;
                $notice['description'] = $description;
                $notice['notice_date'] = $notice_date;
                $notice['pdf_path'] = $pdf_path;
            } else {
                $error = "Error: " . $stmt->errorInfo()[2];
            }
        }
    }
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
        
        .btn-secondary {
            background-color: #6c757d;
            border-color: #6c757d;
        }
        
        .current-file {
            background-color: rgba(72, 149, 239, 0.1);
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            border: 1px dashed var(--accent-color);
        }
        
        .current-file a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
        }
        
        .current-file a:hover {
            text-decoration: underline;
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
        
        @media (max-width: 768px) {
            .admin-container {
                padding: 1.5rem;
            }
            
            .page-title {
                font-size: 1.75rem;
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
            <h1 class="page-title">Edit Notice</h1>
            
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
            
            <div class="glass-card">
                <div class="card-header">
                    <h5><i class="fas fa-edit me-2"></i> Edit Notice Details</h5>
                </div>
                <div class="card-body">
                    <form action="notice-edit.php?id=<?php echo $id; ?>" method="POST" enctype="multipart/form-data">
                        <div class="mb-5">
                            <label for="title"  class="form-label">Notice Title</label>
                            <input type="text" class="form-control" id="title" name="title" value="<?php echo htmlspecialchars($notice['title']); ?>" required>
                        </div>
                        
                        <div class="mb-4">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="4" required><?php echo htmlspecialchars($notice['description']); ?></textarea>
                        </div>
                        
                        <div class="m-5">
                            <label for="notice_date" class="form-label">Notice Date</label>
                            <input type="date" class="form-control" id="notice_date" name="notice_date" value="<?php echo htmlspecialchars($notice['notice_date']); ?>" required>
                        </div>
                        
                        <div class="mb-4">
                            <div class="current-file">
                                <strong>Current PDF:</strong> 
                                <a href="<?php echo htmlspecialchars($notice['pdf_path']); ?>" target="_blank">
                                    <i class="fas fa-file-pdf me-1"></i><?php echo basename($notice['pdf_path']); ?>
                                </a>
                            </div>
                            
                            <label class="form-label">Upload New PDF (Optional)</label>
                            <div class="file-upload-wrapper">
                                <label for="pdf_file" class="file-upload-label">
                                    <div class="file-upload-icon">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                    </div>
                                    <div class="file-upload-text">Click to upload or drag and drop</div>
                                    <div class="file-upload-text small">PDF only (max. 5MB)</div>
                                    <div id="file-name" class="file-name"></div>
                                </label>
                                <input type="file" class="file-upload-input" id="pdf_file" name="pdf_file" accept=".pdf">
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="notice-add.php" style="text-decoration:none; margin-right:4px; color:white;" class="btn btn-secondary me-md-2">
                                <i class="fas fa-times me-1"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> Update Notice
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
    
    <!-- mobie nav side bar header -->
        <?php include('./mobile-nav.php') ?>
    
    <script src="js/script.js"></script>
    
       <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
       <script>
        // Show selected file name
        document.addEventListener('DOMContentLoaded', function() {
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
