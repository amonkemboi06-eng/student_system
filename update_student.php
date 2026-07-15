<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
include 'db.php';
if ($_SERVER["REQUEST_METHOD"] !="POST"){
    die("invalid request.");
}

$id = $_POST['id'];
$registration_number = $_POST['reg_no'];
$full_name = $_POST['full_name'];
$course = $_POST['course'];
$gender = $_POST['gender'];
$email = $_POST['email'];

$sql = "UPDATE students SET

reg_no='$registration_number',
full_name='$full_name',
course='$course',
gender='$gender',
email='$email'

WHERE id=$id";

if (mysqli_query($conn, $sql)) {
    echo "Student updated successfully.";
} else {
    echo "Error: " . mysqli_error($conn);
}

?> 
<!DOCTYPE html>
<html lang="en">
<head>
 <link rel="stylesheet" href="style.css">
</head>
<body>
    
</body>
</html>