<?php
session_start();
include("db.php");

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// Validate and sanitize ID
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Delete student record
    $query = "DELETE FROM students WHERE id=$id";
    
    if (mysqli_query($conn, $query)) {
        // Successfully deleted
        header("Location: index.php?success=deleted");
    } else {
        // Error deleting
        header("Location: index.php?error=delete_failed");
    }
} else {
    // Invalid ID
    header("Location: index.php?error=invalid_id");
}

exit();
?>