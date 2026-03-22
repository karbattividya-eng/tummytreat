<?php
// Database configuration
$servername = "localhost";
$username = "root"; // Change to your DB username
$password = ""; // Change to your DB password
$dbname = "tummytreat2"; // Changed to tummytreat2

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    error_log("Connection failed: " . $conn->connect_error);
    die("Connection failed: " . $conn->connect_error);
}

// SQL query to fetch data
$sql = "SELECT id, full_name, mob_no, email_id, city, created_at FROM registration";
$result = $conn->query($sql);

?>
<!DOCTYPE html>
<html>
<head>
    <title>Registered Users</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h2>Registered Users</h2>
    <?php
    if ($result->row > 0) {
        echo "<table>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Mobile Number</th>
                    <th>Email ID</th>
                    <th>City</th>
                    <th>Registered At</th>
                </tr>";
        // Output data for each row
        while($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>" . $row["id"] . "</td>
                    <td>" . $row["full_name"] . "</td>
                    <td>" . $row["mob_no"] . "</td>
                    <td>" . $row["email_id"] . "</td>
                    <td>" . $row["city"] . "</td>
                    <td>" . $row["created_at"] . "</td>
                </tr>";
        }
        echo "</table>";
    } else {
        echo "No records found.";
    }

    // Close connection
    $conn->close();
    ?>
</body>
</html>
