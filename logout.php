<?php
session_start();

// Remove all session variables
$_SESSION = [];

// Destroy the session
session_destroy();

// Redirect to the login page
header("Location: login.php");
exit();
session_start();
include "db.php";

$userName = $_SESSION['user'];

$activity = "Logged Out";

$date = date("Y-m-d");

$time = date("H:i:s");

$stmt = $conn->prepare(
"INSERT INTO logs(user,activity,date,time)
VALUES(?,?,?,?)");

$stmt->bind_param(
"ssss",
$userName,
$activity,
$date,
$time
);

$stmt->execute();

$stmt->close();
?>