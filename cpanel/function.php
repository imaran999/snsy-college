<?php
// function.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once('db.php');

// ... (all your existing functions like isLoggedIn, getMenuItems, etc. remain here)
function isLoggedIn() {
    return isset($_SESSION['email']) || isset($_SESSION['student_id']);
}

function getMenuItems() {
    if (isset($_SESSION['email'])) { // Admin check
        return [
            'index.php' => ['icon' => 'fas fa-home', 'text' => 'Home'],
            'inquery.php' => ['icon' => 'fas fa-phone', 'text' => 'Inquery-list'],
            'notice-add.php' => ['icon' => 'fas fa-pen', 'text' => 'Notice-Add'],
            'gallery-add.php' => ['icon' => 'fas fa-image', 'text' => 'Gallery-Add'],
            'logout.php' => ['icon' => 'fas fa-right-from-bracket', 'text' => 'Log Out']
        ];
    }
    return [];
} 

function getMobileNavItems() {
    if (isset($_SESSION['email'])) { // Admin check
        return [
            'index.php' => ['icon' => 'fas fa-home', 'text' => 'Home'],
            'inquery.php' => ['icon' => 'fas fa-phone', 'text' => 'Inquery-list'],
            'mobileMenu' => ['icon' => 'fas fa-bars', 'text' => 'Menu']
        ];
    }
     return [];
}

?>