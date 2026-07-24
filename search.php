<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include "menu.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Live Student Search</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Live Student Search</h2>

<input
    type="text"
    id="search"
    placeholder="Search by Name or Course">

<br><br>

<div id="results">
    Start typing to search...
</div>

<script src="script.js"></script>

</body>
</html>