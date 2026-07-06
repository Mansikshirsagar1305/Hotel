<?php
$conn = new mysqli("localhost", "root", "", "hotel");

// Delete menu item
if(isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM menu_items WHERE id=$id");
}

$result = $conn->query("SELECT * FROM menu_items ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>View Menu</title>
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

/* Image */
img {
    width: 70px;
    height: 60px;
    object-fit: cover;
    border-radius: 5px;
}

/* Buttons */
.delete-btn {
    background: red;
    color: white;
    padding: 6px 10px;
    text-decoration: none;
    border-radius: 5px;
}

.delete-btn:hover {
    background: darkred;
}

.back {
    display: inline-block;
    margin-top: 15px;
    padding: 8px 15px;
    background: #4e73df;
    color: white;
    text-decoration: none;
    border-radius: 5px;
}
</style>

</head>

<body>

<div class="header">
    <h2>📋 Menu Items List</h2>
</div>

<table>
<tr>
    <th>ID</th>
    <th>Image</th>
    <th>Name</th>
    <th>Description</th>
    <th>Price</th>
    <th>Action</th>
</tr>

<?php
if($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
?>

<tr>
    <td><?php echo $row['id']; ?></td>

    <td>
        <img src="uploads/<?php echo $row['image']; ?>" alt="">
    </td>

    <td><?php echo $row['name']; ?></td>

    <td><?php echo $row['description']; ?></td>

    <td>₹<?php echo $row['price']; ?></td>

    <td>
        <a class="delete-btn" href="?delete=<?php echo $row['id']; ?>" 
           onclick="return confirm('Delete this item?')">Delete</a>
    </td>
</tr>

<?php
    }
} else {
    echo "<tr><td colspan='6'>No Menu Items Found</td></tr>";
}
?>

</table>

<a href="dashboard.php" class="back">⬅ Back to Dashboard</a>

</body>
</html>