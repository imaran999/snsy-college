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

// Handle file upload and database insertion
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_image'])) {
        $title = $_POST['title'] ?? '';
        $description = $_POST['description'] ?? '';
        $category = $_POST['category'] ?? '';
        
        if (empty($title)) {
            $error = 'Title is required';
        } elseif (empty($_FILES['image']['name'])) {
            $error = 'Please select an image file';
        } else {
            $targetDir = "assets/gallery/";
            $fileName = basename($_FILES['image']['name']);
            $targetFilePath = $targetDir . $fileName;
            $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);
            
            // Allow certain file formats
            $allowTypes = array('jpg', 'png', 'jpeg', 'gif');
            if (in_array($fileType, $allowTypes)) {
                // Upload file to server
                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFilePath)) {
                    // Insert into database
                    $stmt = $pdo->prepare("INSERT INTO gallery (image_path, title, description, category) VALUES (?, ?, ?, ?)");
                    if ($stmt->execute([$fileName, $title, $description, $category])) {
                        $success = 'Image uploaded successfully';
                    } else {
                        $error = 'Database error: ' . implode(" ", $stmt->errorInfo());
                    }
                } else {
                    $error = 'Sorry, there was an error uploading your file.';
                }
            } else {
                $error = 'Sorry, only JPG, JPEG, PNG & GIF files are allowed.';
            }
        }
    } elseif (isset($_POST['delete_image'])) {
        $id = $_POST['id'] ?? 0;
        
        // First get the image path
        $stmt = $pdo->prepare("SELECT image_path FROM gallery WHERE id = ?");
        $stmt->execute([$id]);
        $image = $stmt->fetch();
        
        if ($image) {
            // Delete from database
            $stmt = $pdo->prepare("DELETE FROM gallery WHERE id = ?");
            if ($stmt->execute([$id])) {
                // Delete file
                $filePath = "assets/gallery/" . $image['image_path'];
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
                $success = 'Image deleted successfully';
            } else {
                $error = 'Error deleting image from database';
            }
        } else {
            $error = 'Image not found';
        }
    }
}

// Get all gallery items
$stmt = $pdo->query("SELECT * FROM gallery ORDER BY uploaded_at DESC");
$galleryItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SNSY COLLEGE - Gallery Management</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="css/normalize.css">
    <style>
        .admin-container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        
        .section-title {
            font-size: 1.5rem;
            margin-bottom: 20px;
            color: #2c3e50;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }
        
        .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-family: 'Poppins', sans-serif;
        }
        
        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background-color: #3498db;
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #2980b9;
        }
        
        .btn-danger {
            background-color: #e74c3c;
            color: white;
        }
        
        .btn-danger:hover {
            background-color: #c0392b;
        }
        
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
        }
        
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        
        .gallery-card {
            border: 1px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
            transition: transform 0.3s;
        }
        
        .gallery-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .gallery-img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        
        .gallery-body {
            padding: 15px;
        }
        
        .gallery-title {
            font-weight: 600;
            margin-bottom: 10px;
            color: #2c3e50;
        }
        
        .gallery-category {
            display: inline-block;
            padding: 3px 8px;
            background-color: #f1f1f1;
            border-radius: 4px;
            font-size: 0.8rem;
            margin-bottom: 10px;
        }
        
        .gallery-desc {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 15px;
        }
        
        .action-buttons {
            display: flex;
            justify-content: space-between;
        }
        
        @media (max-width: 768px) {
            .gallery-grid {
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            }
        }
        
        @media (max-width: 576px) {
            .gallery-grid {
                grid-template-columns: 1fr;
            }
            
            .admin-container {
                padding: 15px;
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
            <h2 class="section-title">Gallery Management</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <div class="add-image-form">
                <h3 class="section-title">Add New Image</h3>
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="title">Image Title</label>
                        <input type="text" id="title" name="title" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" class="form-control"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="category">Category</label>
                        <select id="category" name="category" class="form-control" required>
                            <option value="events">Events</option>
                            <option value="campus">Campus</option>
                            <option value="sports">Sports</option>
                            <option value="cultural">Cultural</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="image">Image File</label>
                        <input type="file" id="image" name="image" class="form-control" accept="image/*" required>
                    </div>
                    
                    <button type="submit" name="add_image" class="btn btn-primary">Upload Image</button>
                </form>
            </div>
            
            <div class="gallery-list">
                <h3 class="section-title">Gallery Images</h3>
                
                <?php if (empty($galleryItems)): ?>
                    <p>No images found in the gallery.</p>
                <?php else: ?>
                    <div class="gallery-grid">
                        <?php foreach ($galleryItems as $item): ?>
                            <div class="gallery-card">
                                <img src="assets/gallery/<?php echo $item['image_path']; ?>" alt="<?php echo $item['title']; ?>" class="gallery-img">
                                <div class="gallery-body">
                                    <h4 class="gallery-title"><?php echo $item['title']; ?></h4>
                                    <span class="gallery-category"><?php echo ucfirst($item['category']); ?></span>
                                    <p class="gallery-desc"><?php echo substr($item['description'], 0, 100); ?>...</p>
                                    <div class="action-buttons">
                                        <form method="POST" onsubmit="return confirm('Are you sure you want to delete this image?');">
                                            <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                                            <button type="submit" name="delete_image" class="btn btn-danger">Delete</button>
                                        </form>
                                        <span class="upload-date"><?php echo date('M d, Y', strtotime($item['uploaded_at'])); ?></span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
    
    <!-- mobie nav side bar header -->
    <?php include('./mobile-nav.php') ?>
    
    <script src="js/script.js"></script>
</body>
</html>