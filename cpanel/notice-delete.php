<?php
// config.php should be a separate file
require_once 'config.php';
require_once 'db.php';


session_start();

if (!isset($_SESSION['email'])) {
    header('Location: login.php?msg=Please login first');
    exit();
}



// Get notice ID from URL
$id = $_GET['id'] ?? 0;

// Fetch notice to get PDF path
$stmt = $conn->prepare("SELECT pdf_path FROM notices WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$notice = $result->fetch_assoc();
$stmt->close();

if ($notice) {
    // Delete PDF file
    if (file_exists($notice['pdf_path'])) {
        unlink($notice['pdf_path']);
    }
    
    // Delete from database
    $stmt = $conn->prepare("DELETE FROM notices WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

$conn->close();

header("Location: notice-add.php?deleted=1");
exit();
?>