<?php session_start(); ?>

<!DOCTYPE html>
<html>
<head>
    <title>Login & Signup</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <!-- LOGIN -->
    <div class="box">
        <h2>Login</h2>

        <form action="auth.php" method="POST">
            <input type="hidden" name="action" value="login">

            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>

            <button type="submit">Login</button>
        </form>
    </div>

    <!-- SIGNUP -->
    <div class="box">
        <h2>Create Account</h2>

        <form action="auth.php" method="POST">
            <input type="hidden" name="action" value="signup">

            <input type="text" name="fullname" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>

            <button type="submit">Sign Up</button>
        </form>
    </div>

</div>

</body>



</html>