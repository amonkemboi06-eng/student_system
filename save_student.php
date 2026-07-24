<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// Only administrators can add students
if ($_SESSION['role'] != "admin") {
    die("<h2>Access Denied</h2><p>Only administrators can add students.</p>");
}

include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Receive form data
    $reg_no    = trim($_POST['reg_number']);
    $full_name = trim($_POST['full_name']);
    $course    = trim($_POST['course']);
    $gender    = $_POST['gender'];
    $email     = trim($_POST['email']);
    $phone     = trim($_POST['phone']);

    // Validation
    if (empty($full_name)) {
        die("Student name cannot be empty.");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email address.");
    }

    if (!preg_match("/^[0-9]{10,15}$/", $phone)) {
        die("Invalid phone number.");
    }

    if (empty($course)) {
        die("Please select a course.");
    }

    // Check duplicate registration number (Prepared Statement)
    $check = $conn->prepare("SELECT id FROM students WHERE reg_no = ?");
    $check->bind_param("s", $reg_no);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        die("Registration number already exists.");
    }

    $check->close();

    // Upload photo
    $photo = $_FILES['photo']['name'];
    $tmp   = $_FILES['photo']['tmp_name'];
    $size  = $_FILES['photo']['size'];

    $type = strtolower(pathinfo($photo, PATHINFO_EXTENSION));

    if ($type != "jpg" && $type != "jpeg" && $type != "png") {
        die("Invalid file. Only JPG, JPEG and PNG are allowed.");
    }

    if ($size > 2 * 1024 * 1024) {
        die("File too large. Maximum size is 2 MB.");
    }

    move_uploaded_file($tmp, "uploads/" . $photo);

    // Insert student (Prepared Statement)
    $stmt = $conn->prepare("
        INSERT INTO students
        (reg_no, full_name, course, gender, email, phone, photo)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "sssssss",
        $reg_no,
        $full_name,
        $course,
        $gender,
        $email,
        $phone,
        $photo
    );

    if ($stmt->execute()) {
        $userName = $_SESSION['user'];

$activity = "Added Student";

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

        echo "<h2>Student registered successfully!</h2>";

        echo "<script>
                setTimeout(function(){
                    window.location.href='view_student.php';
                }, 3000);
              </script>";

    } else {

        echo "Error: " . $stmt->error;

    }

    $stmt->close();
    $conn->close();

} else {

    echo "Invalid request.";

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Save Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

</body>
</html>