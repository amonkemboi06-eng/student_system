<?php
// Connect to the database
include "db.php";

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Receive form data
    $reg_no = $_POST['reg_number'];
$full_name = $_POST['full_name'];
$course = $_POST['course'];
$gender = $_POST['gender'];
$email = $_POST['email'];

echo "Registration Number: " . $_POST['reg_number'] . "<br>";
echo "Full Name: " . $_POST['full_name'] . "<br>";
echo "Course: " . $_POST['course'] . "<br>";
echo "Gender: " . $_POST['gender'] . "<br>";
echo "Email: " . $_POST['email'];

 // SQL query
    $sql = "INSERT INTO students (reg_no, full_name, course, gender, email)
            VALUES ('$reg_no', '$full_name', '$course', '$gender', '$email')";

    // Execute query
    if (mysqli_query($conn, $sql)) {
        echo "<h2>Student registered successfully!</h2>";
    } else {
        echo "Error: " . mysqli_error($conn);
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