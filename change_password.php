<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include "menu.php";
include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $old_password = $_POST['old_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Get the logged-in user's password
    $stmt = $conn->prepare("SELECT password FROM users WHERE full_name = ?");
    $stmt->bind_param("s", $_SESSION['user']);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $user = $result->fetch_assoc();

        // Verify old password
        if (!password_verify($old_password, $user['password'])) {

            $message = "Old password is incorrect.";

        } elseif ($new_password != $confirm_password) {

            $message = "New passwords do not match.";

        } else {

            // Hash new password
            $hashedPassword = password_hash($new_password, PASSWORD_DEFAULT);

            $update = $conn->prepare("UPDATE users SET password=? WHERE full_name=?");
            $update->bind_param("ss", $hashedPassword, $_SESSION['user']);

            if ($update->execute()) {
                $message = "Password changed successfully.";
            } else {
                $message = "Failed to change password.";
            }

            $update->close();
        }

    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Change Password</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Change Password</h2>

<?php
if ($message != "") {
    echo "<p>$message</p>";
}
?>

<form method="POST">

    <label>Current Password</label><br>
    <input type="password" name="old_password" required><br><br>

    <label>New Password</label><br>
    <input type="password" name="new_password" required><br><br>

    <label>Confirm New Password</label><br>
    <input type="password" name="confirm_password" required><br><br>

    <input type="submit" value="Change Password">

</form>

</body>
</html>