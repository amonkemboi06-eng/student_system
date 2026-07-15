<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validate all fields
   if (empty($full_name) || empty($email) || empty($password) || empty($confirm_password)) {
    echo "<h3>All fields are required.</h3>";
    echo "<a href='register.php'>⬅ Back to Edit</a>";
    exit();
    }
   // Validate email
   if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      echo "<h3>Invalid email address.</h3>";
      echo "<a href='register.php'>⬅️ Back to Edit</a>";
     exit();
     }

    // Ensure passwords match
    if ($password !== $confirm_password) {
    echo "<h3>Passwords do not match.</h3>";
    echo "<a href='register.php'>⬅ Back to Edit</a>";
    exit();
     }

    // Check if email already exists
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();

   if ($result->num_rows > 0) {
    echo "<h3>Email already exists.</h3>";
    echo "<a href='register.php'>⬅ Back to Edit</a>";
    exit();
    }

    // Hash the password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Save user
    $stmt = $conn->prepare("INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $full_name, $email, $hashedPassword);

if ($stmt->execute()) {
    echo "<h3>Registration successful!</h3>";
    echo "<script>
            setTimeout(function() {
                window.location.href = 'view_student.php';
            }, 5000);
          </script>";
} else {
    echo "<h3>Error: " . $conn->error . "</h3>";
    echo "<br><a href='register.php'>⬅ Back to Edit</a>";
}

    $stmt->close();
    $check->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <link rel="stylesheet" href="style.css">
</head>
<body>
    
</body>
</html>