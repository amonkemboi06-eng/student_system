<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
include 'db.php';

// Check if ID is provided
if (isset($_GET['id'])) {

    $id = $_GET['id'];

    // Delete query
    $sql = "DELETE FROM students WHERE id = '$id'";

    if (mysqli_query($conn, $sql)) {

        // Redirect back after successful deletion
        header("Location: view_student.php");
        exit();

    } else {

        echo "Error deleting record: " . mysqli_error($conn);

    }

} else {

    echo "Invalid request.";

}

mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>
    
</body>
</html>