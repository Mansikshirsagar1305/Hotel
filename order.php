<?php
$conn = new mysqli("localhost", "root", "", "hotel");

// When form submitted
if(isset($_POST['place_order'])) {

    $name = $_POST['name'];
    $price = $_POST['price'];
    $qty = $_POST['qty'];

    $total = $price * $qty;

    $query = "INSERT INTO orders(product_name, price, quantity, total_price)
              VALUES('$name','$price','$qty','$total')";

    $conn->query($query);

    $success = true;
}

// Get values from URL (first time)
$name = $_GET['name'] ?? '';
$price = $_GET['price'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Order Item</title>

<style>
body {
    font-family: 'Segoe UI';
    background: linear-gradient(135deg, #4855fe, #6a7bff);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
.card {
    background: #fff;
    width: 340px;
    padding: 25px;
    border-radius: 15px;
    text-align: center;
}
input, button {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
}
.total {
    font-weight: bold;
    color: green;
}
button {
    background: #27ae60;
    color: white;
    border: none;
}
.back-btn {
    background: red;
}
</style>
</head>

<body>

<div class="card">

<?php if(isset($success)) { ?>

    <h2>✅ Order Placed Successfully!</h2>
    <p><?php echo $name; ?> - ₹<?php echo $price; ?></p>
    <a href="menu.php">Back to Menu</a>

<?php } else { ?>

    <h2><?php echo $name; ?></h2>

    <p>Price: ₹<span id="price"><?php echo $price; ?></span></p>

    <form method="POST">

        <input type="hidden" name="name" value="<?php echo $name; ?>">
        <input type="hidden" name="price" value="<?php echo $price; ?>">

        <label>Quantity</label>
        <input type="number" name="qty" id="qty" value="1" min="1" oninput="calculateTotal()">

        <p class="total">Total: ₹<span id="total"></span></p>

        <button name="place_order">Place Order</button>
    </form>

    <button class="back-btn" onclick="goToPayment()">Payment</button>

    <button class="back-btn" onclick="goBack()">Back</button>

<?php } ?>

</div>

<script>
let price = <?php echo $price; ?>;

function calculateTotal() {
    let qty = document.getElementById("qty").value;
    document.getElementById("total").innerText = price * qty;
}


function goToPayment() {
    let qty = document.getElementById("qty").value;
    let total = price * qty;

    window.location.href = `payment.html?name=<?php echo $name; ?>&price=<?php echo $price; ?>&qty=${qty}&total=${total}`;
}
calculateTotal();

function goBack() {
    window.history.back();
}


</script>

</body>
</html>