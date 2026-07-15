<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
  }

// Connect to the database
include "menu.php";
include "db.php";

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Receive form data
    $reg_no = $_POST['reg_number'];
$full_name = $_POST['full_name'];
$course = $_POST['course'];
$gender = $_POST['gender'];
$email = $_POST['email'];


 // SQL query
    $sql = "INSERT INTO students (reg_no, full_name, course, gender, email)
            VALUES ('$reg_no', '$full_name', '$course', '$gender', '$email')";

    // Execute query
if (mysqli_query($conn, $sql)) {
    echo "<h2>Student registered successfully!</h2>";

    echo "<script>
            setTimeout(function(){
                window.location.href='view_student.php';
            }, 3000);
          </script>";
}

    // Close connection
    mysqli_close($conn);

} else {

    echo "Invalid request.";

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