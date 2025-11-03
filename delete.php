<?php
include 'db.php'; // Database connection include

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Ensure it's an integer for safety

    // Delete the user based on ID
    $sql = "DELETE FROM users WHERE id = '$id'";

    if ($conn->query($sql) === TRUE) {
        // After delete, redirect back to user list
        header("Location: view.php");
        exit;
    } else {
        echo "Error deleting record: " . $conn->error;
    }
} else {
    // If no ID provided
    header("Location: view.php");
    exit;
}
?>
