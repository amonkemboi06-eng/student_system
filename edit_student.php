<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
include 'db.php';

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $sql = "SELECT * FROM students WHERE id='$id'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
    } else {
        die("Student not found.");
    }

} else {
    die("No student ID provided.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Edit Student</title>
</head>
<body>

<h2>Edit Student</h2>

<form action="update_student.php" method="POST">

    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

    Registration Number:<br>
    <input type="text" name="reg_no"
    value="<?php echo $row['reg_no']; ?>"><br><br> 
    
    Full Name:<br>
    <input type="text" name="full_name"
    value="<?php echo $row['full_name']; ?>"><br><br>

    Course:<br>
    <input type="text" name="course"
    value="<?php echo $row['course']; ?>"><br><br>

    Gender:<br>

    <input type="radio" name="gender" value="Male"
    <?php if($row['gender']=="Male") echo "checked"; ?>> Male

    <input type="radio" name="gender" value="Female"
    <?php if($row['gender']=="Female") echo "checked"; ?>> Female

    <br><br>

    Email:<br>
    <input type="email" name="email"
    value="<?php echo $row['email']; ?>"><br><br>

    <input type="submit" value="Update Student">

</form>

</body>
</html>