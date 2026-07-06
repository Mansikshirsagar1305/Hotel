<?php
$conn = new mysqli("localhost", "root", "", "hotel");

if(isset($_POST['add'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $desc = $_POST['description'];

    $query = "INSERT INTO products(name,price,description) 
              VALUES('$name','$price','$desc')";
    
    if($conn->query($query)) {
        $success = "✅ Product Added Successfully!";
    } else {
        $error = "❌ Error adding product!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Product</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body {
    background: linear-gradient(135deg, #667eea, #764ba2);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

/* Card */
.container {
    background: white;
    width: 380px;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

/* Title */
.container h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #333;
}

/* Input fields */
input, textarea {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 14px;
}

textarea {
    resize: none;
    height: 80px;
}

/* Button */
button {
    width: 100%;
    padding: 12px;
    background: #667eea;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    background: #5a67d8;
}

/* Messages */
.success {
    color: green;
    text-align: center;
    margin-bottom: 10px;
}

.error {
    color: red;
    text-align: center;
    margin-bottom: 10px;
}
</style>

</head>

<body>

<div class="container">

    <h2>➕ Add Product</h2>

    <?php if(isset($success)) { ?>
        <p class="success"><?php echo $success; ?></p>
    <?php } ?>

    <?php if(isset($error)) { ?>
        <p class="error"><?php echo $error; ?></p>
    <?php } ?>

    <form method="POST">
        <input type="text" name="name" placeholder="Product Name" required>

        <input type="number" name="price" placeholder="Price (₹)" required>

        <textarea name="description" placeholder="Product Description"></textarea>

        <button name="add">Add Product</button>
    </form>

</div>

</body>
</html>