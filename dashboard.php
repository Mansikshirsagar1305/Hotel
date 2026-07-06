<?php
session_start();

if(!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    display: flex;
    background: #f4f6f9;
}

/* Sidebar */
.sidebar {
    width: 220px;
    height: 100vh;
    background: #2f3542;
    color: white;
    padding: 20px;
    position: fixed;
}

.sidebar h2 {
    text-align: center;
    margin-bottom: 30px;
}

.sidebar a {
    display: block;
    color: white;
    text-decoration: none;
    padding: 12px;
    margin: 10px 0;
    border-radius: 5px;
    transition: 0.3s;
}

.sidebar a:hover {
    background: #57606f;
}

/* Main Content */
.main {
    margin-left: 220px;
    padding: 20px;
    width: 100%;
}

/* Header */
.header {
    background: white;
    padding: 15px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    margin-bottom: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

/* Cards */
.cards {
    display: flex;
    gap: 20px;
}

.card {
    flex: 1;
    background: white;
    padding: 20px;
    border-radius: 10px;
    text-align: center;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

.card h3 {
    margin-bottom: 10px;
}

.logout-btn {
    background: red;
    color: white;
    border: none;
    padding: 8px 15px;
    cursor: pointer;
    border-radius: 5px;
}
</style>

</head>

<body>

<!-- Sidebar -->
<div class="sidebar">
    <h2>Admin Panel</h2>

    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="add_product.php">➕ Add Product</a>
    <a href="view_products.php">📦 View Products</a>
    <a href="view_orders.php">🛒 View Orders</a>
     <a href="add_menu.php">🍽️ Add Menus</a>
     <a href="view_menu.php">View Menus</a>
     <a href="User_Report.php"> User Report</a>
</div>

<!-- Main Content -->
<div class="main">

    <!-- Header -->
    <div class="header">
        <h2>Welcome, <?php echo $_SESSION['admin']; ?> 👋</h2>

        <form action="admin_logout.php" method="POST">
            <button class="logout-btn">Logout</button>
        </form>
    </div>

    <!-- Dashboard Cards -->
    <div class="cards">

        <div class="card">
            <h3>📦 Products</h3>
            <p>Manage all products</p>
        </div>

        <div class="card">
            <h3>🛒 Orders</h3>
            <p>Track all orders</p>
        </div>

        <div class="card">
            <h3>📦ADD Menus </h3>
            <p>Adding Menus</p>
        </div>

        <div class="card">
            <h3>View Menus </h3>
            <p> Menus</p>
        </div>
        <div class="card">
            <h3>User Report </h3>
            <p> User</p>
        </div>
        <div class="card">
            <h3>👤 Admin</h3>
            <p>System control panel</p>
        </div>

    </div>

</div>

</body>
</html>