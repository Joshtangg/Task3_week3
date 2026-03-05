<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "it223"; 

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM vt1";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>HR View Output</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

<h2>HR Employees View (VT1)</h2>

<table>
    <tr>
        <th>Employee ID</th>
        <th>Name</th>
        <th>Job Title</th>
        <th>Employment</th>
        <th>Manager Name</th>
        <th>Department Name</th>
        <th>Location</th>
    </tr>

<?php
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['Employee ID'] . "</td>";
        echo "<td>" . $row['Name'] . "</td>";
        echo "<td>" . $row['Job Title'] . "</td>";
        echo "<td>" . $row['Employment'] . "</td>";
        echo "<td>" . $row['Manager Name'] . "</td>";
        echo "<td>" . $row['Department Name'] . "</td>";
        echo "<td>" . $row['Location'] . "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='7'>No records found</td></tr>";
}

$conn->close();
?>

</table>

</body>
</html>