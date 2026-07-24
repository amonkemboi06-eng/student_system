<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// Only administrators can delete students
if ($_SESSION['role'] != "admin") {
    die("<h2>Access Denied</h2><p>Only administrators can delete student records.</p>");
}

include "db.php";

// Check if ID is provided
if (isset($_GET['id'])) {

    $id = $_GET['id'];

    // Prepared statement
    $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $userName = $_SESSION['user'];

$activity = "Deleted Student";

$date = date("Y-m-d");

$time = date("H:i:s");

$log = $conn->prepare(
"INSERT INTO logs(user,activity,date,time)
VALUES(?,?,?,?)");

$log->bind_param(
"ssss",
$userName,
$activity,
$date,
$time
);

$log->execute();

$log->close();

        // Redirect after successful deletion
        header("Location: view_student.php");
        exit();

    } else {

        echo "Error deleting record: " . $stmt->error;

    }

    $stmt->close();

} else {

    echo "Invalid request.";

}

$conn->close();
?>