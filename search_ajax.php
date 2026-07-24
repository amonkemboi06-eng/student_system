<?php
include "db.php";

$search = "";

if (isset($_GET['search'])) {
    $search = "%" . $_GET['search'] . "%";
}

$stmt = $conn->prepare("
SELECT *
FROM students
WHERE full_name LIKE ?
OR course LIKE ?
ORDER BY full_name
");

$stmt->bind_param("ss", $search, $search);

$stmt->execute();

$result = $stmt->get_result();

echo "<table border='1'>";

echo "<tr>
<th>Registration No</th>
<th>Name</th>
<th>Course</th>
<th>Gender</th>
<th>Email</th>
</tr>";

while ($row = $result->fetch_assoc()) {

    echo "<tr>";

    echo "<td>".htmlspecialchars($row['reg_no'])."</td>";

    echo "<td>".htmlspecialchars($row['full_name'])."</td>";

    echo "<td>".htmlspecialchars($row['course'])."</td>";

    echo "<td>".htmlspecialchars($row['gender'])."</td>";

    echo "<td>".htmlspecialchars($row['email'])."</td>";

    echo "</tr>";

}

echo "</table>";

$stmt->close();
$conn->close();
?>