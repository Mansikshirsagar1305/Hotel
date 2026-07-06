<?php
session_start();

// OPTIONAL: Protect page (only admin can view)
if(!isset($_SESSION['admin'])) {
    echo "Access Denied!";
    exit();
}

$conn = new mysqli("localhost", "root", "", "hotel");

// Fetch users
$result = $conn->query("SELECT * FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Report</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body {
    background: #f4f6f9;
    padding: 20px;
}

/* Header */
.header {
    text-align: center;
    margin-bottom: 20px;
}

.header h2 {
    color: #333;
}

/* Table */
table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

th, td {
    padding: 12px;
    text-align: center;
}

th {
    background: #2f3542;
    color: white;
}

tr:nth-child(even) {
    background: #f2f2f2;
}

/* Button */
.back-btn {
    display: inline-block;
    margin-top: 15px;
    padding: 10px 15px;
    background: #4e73df;
    color: white;
    text-decoration: none;
    border-radius: 5px;
}
</style>

</head>

<body>

<div class="header">
    <h2>👤 User Report</h2>
</div>

<table>
<tr>
    <th>ID</th>
    <th>Full Name</th>
    <th>Email</th>
    
</tr>

<?php
if($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['fullname']; ?></td>
    <td><?php echo $row['email']; ?></td>
    
</tr>

<?php
    }
} else {
    echo "<tr><td colspan='4'>No Users Found</td></tr>";
}
?>

</table>

<a href="dashboard.php" class="back-btn">⬅ Back to Dashboard</a>

</body>
</html>