<?php
session_start();

$conn = new mysqli("localhost", "root", "", "hotel");

// Insert Data
if(isset($_POST['add'])) {

    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];

    // Image Upload
    $image = $_FILES['image']['name'];
    $temp = $_FILES['image']['tmp_name'];
    move_uploaded_file($temp, "uploads/".$image);

    $query = "INSERT INTO menu_items(name, description, price, image)
              VALUES('$name','$desc','$price','$image')";

    if($conn->query($query)) {
        echo "<script>alert('Menu Item Added Successfully');</script>";
    } else {
        echo "Error!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Menu</title>

<style>
body {
    font-family: Arial;
    background: #f4f6f9;
}

.container {
    width: 400px;
    margin: 80px auto;
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 0 10px gray;
}

h2 {
    text-align: center;
    margin-bottom: 20px;
}

input, textarea {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
}

button {
    width: 100%;
    padding: 10px;
    background: #2f3542;
    color: white;
    border: none;
    cursor: pointer;
}

button:hover {
    background: #57606f;
}
</style>

</head>
<body>

<section class="menu-container">
    <!-- REMOVE ALL STATIC CARDS -->
</section>

<div class="container">
    <h2>➕ Add Menu Item</h2>

    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="name" placeholder="Food Name" required>
        <textarea name="description" placeholder="Description"></textarea>
        <input type="number" name="price" placeholder="Price" required>
        <input type="file" name="image" required>
        <button name="add">Add Menu</button>
    </form>
</div>

</body>
</html>