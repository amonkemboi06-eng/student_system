<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// Only administrators can edit students
if ($_SESSION['role'] != "admin") {
    die("<h2>Access Denied</h2><p>Only administrators can edit student records.</p>");
}

include "db.php";

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    die("Invalid request.");
}

// Receive form data
$id = $_POST['id'];
$reg_no = trim($_POST['reg_no']);
$full_name = trim($_POST['full_name']);
$course = trim($_POST['course']);
$gender = $_POST['gender'];
$email = trim($_POST['email']);

// Update student
$stmt = $conn->prepare(
"UPDATE students
SET reg_no=?, full_name=?, course=?, gender=?, email=?
WHERE id=?"
);

$stmt->bind_param(
"sssssi",
$reg_no,
$full_name,
$course,
$gender,
$email,
$id
);

if ($stmt->execute()) {

    // Record activity
    $userName = $_SESSION['user'];
    $activity = "Edited Student";
    $date = date("Y-m-d");
    $time = date("H:i:s");

    $log = $conn->prepare(
    "INSERT INTO logs(user, activity, date, time)
     VALUES(?,?,?,?)"
    );

    $log->bind_param(
    "ssss",
    $userName,
    $activity,
    $date,
    $time
    );

    $log->execute();
    $log->close();

    // Redirect back to student list
    header("Location: view_student.php");
    exit();

} else {

    echo "Error updating student: " . $stmt->error;

}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="style.css">
</head>
<body>

</body>
</html>