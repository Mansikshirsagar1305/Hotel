<?php
session_start();

$conn = new mysqli("localhost", "root", "", "hotel");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// If already logged in → redirect
if(isset($_SESSION['admin'])) {
    header("Location: dashboard.php");
    exit();
}

if(isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $result = $conn->query($query);

    if($result->num_rows > 0) {

        $_SESSION['admin'] = $username;

        header("Location: dashboard.php");
        exit(); // ✅ VERY IMPORTANT

    } else {
        $error = "Invalid Username or Password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>

<style>
body {
    font-family: Arial;
    background: linear-gradient(135deg, #667eea, #764ba2);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
.box {
    background: white;
    padding: 30px;
    width: 300px;
    border-radius: 10px;
    text-align: center;
}
input, button {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
}
button {
    background: #667eea;
    color: white;
    border: none;
    cursor: pointer;
}
.error {
    color: red;
}
</style>

</head>
<body>

<div class="box">
    <h2>Admin Login</h2>

    <form method="POST">
        <input type="text" name="username" placeholder="Enter Username" required>
        <input type="password" name="password" placeholder="Enter Password" required>
        <button name="login">Login</button>


         <a href="indexx.php">Back</a>
    </form>

    <?php if(isset($error)) { ?>
        <p class="error"><?php echo $error; ?></p>
    <?php } ?>

</div>

</body>
</html>