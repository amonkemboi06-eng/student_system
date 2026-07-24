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

// Check if ID is provided
if (isset($_GET['id'])) {

    $id = $_GET['id'];

    // Prepared statement
    $stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
    } else {
        die("Student not found.");
    }

    $stmt->close();

} else {
    die("No student ID provided.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h3>Welcome, <?php echo htmlspecialchars($_SESSION['user']); ?></h3>
<p><strong>Role:</strong> <?php echo htmlspecialchars(ucfirst($_SESSION['role'])); ?></p>

<h2>Edit Student</h2>

<form action="update_student.php" method="POST">

    <input type="hidden" name="id" value="<?php echo htmlspecialchars($row['id']); ?>">

    <label>Registration Number:</label><br>
    <input
        type="text"
        name="reg_no"
        value="<?php echo htmlspecialchars($row['reg_no']); ?>"
        required>
    <br><br>

    <label>Full Name:</label><br>
    <input
        type="text"
        name="full_name"
        value="<?php echo htmlspecialchars($row['full_name']); ?>"
        required>
    <br><br>

    <label>Course:</label><br>
    <input
        type="text"
        name="course"
        value="<?php echo htmlspecialchars($row['course']); ?>"
        required>
    <br><br>

    <label>Gender:</label><br>

    <input
        type="radio"
        name="gender"
        value="Male"
        <?php if ($row['gender'] == "Male") echo "checked"; ?>>
    Male

    <input
        type="radio"
        name="gender"
        value="Female"
        <?php if ($row['gender'] == "Female") echo "checked"; ?>>
    Female

    <br><br>

    <label>Email:</label><br>
    <input
        type="email"
        name="email"
        value="<?php echo htmlspecialchars($row['email']); ?>"
        required>

    <br><br>

    <input type="submit" value="Update Student">

</form>

</body>
</html>