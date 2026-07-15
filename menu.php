<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<hr>

<a href="add_student.php">Add Student</a> |
<a href="view_student.php">View Students</a> |
<a href="logout.php">Logout</a>

<hr>