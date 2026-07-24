<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<hr>

<a href="view_student.php">Home</a> |

<?php if ($_SESSION['role'] == "admin") { ?>
    <a href="add_student.php">Add Student</a> |
<?php } ?>

<a href="view_student.php">View Students</a> |

<a href="search.php">Search Students</a> |

<a href="change_password.php">Change Password</a> |

<a href="logout.php">Logout</a>

<hr>