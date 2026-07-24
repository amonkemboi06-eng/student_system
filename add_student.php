<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// Restrict access to administrators only
if ($_SESSION['role'] != "admin") {
    die("<h2>Access Denied</h2><p>Only administrators can add students.</p>");
}

include "menu.php";
include "db.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h2>Welcome, <?php echo htmlspecialchars($_SESSION['user']); ?></h2>
<p><strong>Role:</strong> <?php echo htmlspecialchars(ucfirst($_SESSION['role'])); ?></p>

<h2>Student Registration Form</h2>

<form id="studentForm" action="save_student.php" method="POST" enctype="multipart/form-data">

    <label>Registration Number:</label><br>
    <input
        type="text"
        id="reg_number"
        name="reg_number"
        required>
    <br><br>

    <label>Full Name:</label><br>
    <input
        type="text"
        id="full_name"
        name="full_name"
        required>
    <br><br>

    <label>Course:</label><br>
    <select id="course" name="course" required>
        <option value="">-- Select Course --</option>
        <option value="Information Technology">Information Technology</option>
        <option value="Computer Science">Computer Science</option>
        <option value="Computer Networks">Computer Networks</option>
        <option value="Software Engineering">Software Engineering</option>
    </select>
    <br><br>

    <label>Gender:</label><br>

    <input
        type="radio"
        name="gender"
        value="Male"
        required> Male

    <input
        type="radio"
        name="gender"
        value="Female"> Female

    <br><br>

    <label>Email:</label><br>
    <input
        type="email"
        id="email"
        name="email"
        required>
    <br><br>

    <label>Phone Number:</label><br>
    <input
        type="text"
        id="phone"
        name="phone"
        required>
    <br><br>

    <label>Student Photo:</label><br>
    <input
        type="file"
        id="photo"
        name="photo"
        accept=".jpg,.jpeg,.png"
        required>
    <br><br>

    <input type="submit" value="Register Student">

</form>

<script src="validation.js"></script>

</body>
</html>