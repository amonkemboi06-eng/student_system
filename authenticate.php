<?php
session_start();
include "db.php";

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Find user by email
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $user = $result->fetch_assoc();

        // Verify password
        if (password_verify($password, $user['password'])) {

           // Create session
            $_SESSION['user'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];
            $userName = $_SESSION['user'];
            $userName = $_SESSION['user'];
            $activity = "Logged In";
            $date = date("Y-m-d");
            $time = date("H:i:s");

            $stmtLog = $conn->prepare(
             "INSERT INTO logs (user, activity, date, time)
                  VALUES (?,?,?,?)");

               $stmtLog->bind_param(
              "ssss",
             $userName,
             $activity,
             $date,
             $time
              );

             $stmtLog->execute();
             $stmtLog->close();

            // Redirect to students page
            header("Location: view_student.php");
            exit();

        } else {

            echo "<h3>Incorrect Password</h3>";
            echo "<a href='login.php'>← Back to Login</a>";

        }

    } else {

        echo "<h3>User Not Found</h3>";
        echo "<a href='login.php'>← Back to Login</a>";

    }

    $stmt->close();
    $conn->close();

} else {

    header("Location: login.php");
    exit();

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