<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}

include "menu.php";
include "db.php";

// Pagination
$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

if ($page < 1) {
    $page = 1;
}

$start = ($page - 1) * $limit;

// Search
if (isset($_GET['search']) && $_GET['search'] != "") {

    $search = mysqli_real_escape_string($conn, $_GET['search']);

   $searchTerm = "%".$search."%";

$stmt = $conn->prepare(
"SELECT * FROM students
WHERE full_name LIKE ?
OR course LIKE ?
ORDER BY CAST(SUBSTRING(reg_no,6,5) AS UNSIGNED) ASC
LIMIT ?, ?");

$stmt->bind_param(
"ssii",
$searchTerm,
$searchTerm,
$start,
$limit
);

$stmt->execute();

$result = $stmt->get_result();

    $countQuery = "SELECT COUNT(*) AS total
                   FROM students
                   WHERE full_name LIKE '%$search%'
                   OR course LIKE '%$search%'";

} else {

    $search = "";

    $sql = "SELECT * FROM students
            ORDER BY CAST(SUBSTRING(reg_no,6,5) AS UNSIGNED) ASC
            LIMIT $start,$limit";

    $countQuery = "SELECT COUNT(*) AS total FROM students";
}

$result = mysqli_query($conn, $sql);

$countResult = mysqli_query($conn, $countQuery);
$totalRows = mysqli_fetch_assoc($countResult)['total'];
$totalPages = ceil($totalRows / $limit);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Students</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="header">
    <h2>Welcome, <?php echo $_SESSION['user']; ?></h2>
    <p><strong>Role:</strong> <?php echo ucfirst($_SESSION['role']); ?></p>
</div>

<hr>

<form method="GET" action="">
    <input
        type="text"
        name="search"
        placeholder="Search by Name or Course"
        value="<?php echo htmlspecialchars($search); ?>">

    <input type="submit" value="Search">
</form>

<br>

<a href="view_student.php">
    <button type="button">Reset</button>
</a>

<h2>Students Records</h2>

<table border="1">

<tr>
    <th>ID</th>
    <th>Registration Number</th>
    <th>Full Name</th>
    <th>Course</th>
    <th>Gender</th>
    <th>Email</th>
    <th>Photo</th>
    <th>Actions</th>
</tr>

<?php

$count = $start + 1;

while($row = mysqli_fetch_assoc($result)) {

?>

<tr>

<td><?php echo htmlspecialchars($row['reg_no']); ?></td>
<td><?php echo htmlspecialchars($row['full_name']); ?></td>
<td><?php echo htmlspecialchars($row['course']); ?></td>
<td><?php echo htmlspecialchars($row['gender']); ?></td>
<td><?php echo htmlspecialchars($row['email']); ?></td>
<td>

<img src="uploads/<?php echo htmlspecialchars($row['photo']); ?>" width="80" height="70" alt="Student Photo">
</td>

<td>

<?php if($_SESSION['role']=="admin"){ ?>

<a class="edit-btn"
href="edit_student.php?id=<?php echo $row['id']; ?>">
Edit
</a>

|

<a class="delete-btn"
href="delete_student.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Are you sure you want to delete this student?')">
Delete
</a>

<?php } else { ?>

View Only

<?php } ?>

</td>

</tr>

<?php
}
?>

</table>

<br><br>

<?php

// Previous button
if($page>1){

    if($search!=""){
        echo "<a href='?page=".($page-1)."&search=$search'>Previous</a> ";
    }else{
        echo "<a href='?page=".($page-1)."'>Previous</a> ";
    }

}

// Page numbers
for($i=1;$i<=$totalPages;$i++){

    if($i==$page){

        echo "<strong>$i</strong> ";

    }else{

        if($search!=""){
            echo "<a href='?page=$i&search=$search'>$i</a> ";
        }else{
            echo "<a href='?page=$i'>$i</a> ";
        }

    }

}

// Next button
if($page<$totalPages){

    if($search!=""){
        echo "<a href='?page=".($page+1)."&search=$search'>Next</a>";
    }else{
        echo "<a href='?page=".($page+1)."'>Next</a>";
    }

}

?>

</body>
</html>