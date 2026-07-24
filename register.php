<?php
// Include database connection
include 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = $_POST['role'];
    // Validate fields
    if (empty($full_name) || empty($email) || empty($password) || empty($confirm_password)) {
        $message = "All fields are required.";
    }

    // Validate email
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Enter a valid email address.";
    }

    // Check password match
    elseif ($password !== $confirm_password) {
        $message = "Passwords do not match.";
    }

    else {

        // Check if email already exists
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $message = "Email already exists.";
        } else {

            // Hash password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Insert user
            $stmt = $conn->prepare("INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $full_name, $email, $hashedPassword, $role);

            if ($stmt->execute()) {
                $message = "Registration successful!";
            } else {
                $message = "Registration failed.";
            }

            $stmt->close();
        }

        $check->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>

<link rel="stylesheet" href="style.css">
       
</head>

<body>

<div class="container">

    <h2>User Registration</h2>

    <?php
    if($message != ""){
        if($message == "Registration successful!"){
            echo "<p class='message success'>$message</p>";
        }else{
            echo "<p class='message'>$message</p>";
        }
    }
    ?>

    <form action="save_user.php" method="POST">
       
        <input type="text"
               name="full_name"
               placeholder="Full Name"
               required>

        <input type="email"
               name="email"
               placeholder="Email"
               required>

        <input type="password"
               name="password"
               placeholder="Password"
               required>

        <input type="password"
               name="confirm_password"
               placeholder="Confirm Password"
               required>
        <select name="role" required>
          <option value="student">Student</option>
          <option value="admin">Administrator</option>
        </select>
        <button type="submit">Register</button>

    </form>

</div>

</body>
</html>