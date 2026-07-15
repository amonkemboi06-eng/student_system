<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
// Connect to the database
include "menu.php";
include "db.php";
$sql = "SELECT * FROM students ORDER BY CAST(SUBSTRING(reg_no,6,5) AS UNSIGNED) ASC";
$result = mysqli_query ($conn,$sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View students</title>
</head>
   <body>

<div class="header">
    <h2>Welcome, <?php echo $_SESSION['user']; ?></h2>
</div>

<hr>

<h2>Students Records</h2>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Registration Number</th>
        <th>Full Name</th>
        <th>Course</th>
        <th>Gender</th>
        <th>Email</th>
        <th>Actions</th>
    </tr>

    <?php
    $count=1;
while($row = mysqli_fetch_assoc($result)) {
?>
<tr>
    <td><?php echo $count++; ?></td>
    <td><?php echo $row['reg_no']; ?></td>
    <td><?php echo $row['full_name']; ?></td>
    <td><?php echo $row['course']; ?></td>
    <td><?php echo $row['gender']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td>
       <a class="edit-btn" href="edit_student.php?id=<?php echo $row['id']; ?>">Edit</a>
       <a class="delete-btn" href="delete_student.php?id=<?php echo $row['id']; ?>"
       onclick="return confirm('Are you sure you want to delete this student?')">
       Delete
      </a>
    </td>
</tr>
<?php
}
?>
</body>
</html>