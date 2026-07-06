<?php
session_start();

// ❌ If user not logged in → go to login page
if (!isset($_SESSION['user_id'])) {
    header("Location: Login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Restaurant Menu</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body {
    background: #fff8f1;
}

/* HEADER */
.menu-header {
    text-align: center;
    padding: 30px;
    background: #0f2453;
    color: white;
}

.menu-header h1 {
    font-size: 36px;
    margin-bottom: 5px;
}

/* PROFILE BOX (TOP RIGHT) */
.profile-box {
    position: absolute;
    top: 20px;
    right: 20px;
    background: white;
    padding: 12px 15px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    text-align: right;
}

.profile-box h4 {
    margin: 0;
    font-size: 16px;
}

.profile-box p {
    font-size: 13px;
    color: gray;
}

.profile-box a {
    display: inline-block;
    margin-top: 5px;
    padding: 5px 10px;
    background: #0f2453;
    color: white;
    text-decoration: none;
    border-radius: 5px;
}

.profile-box a:hover {
    background: #ffd600;
    color: black;
}

/* MENU */
.menu-container {
    padding: 40px;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 25px;
}

.menu-card {
    background: #ffffff;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    transition: transform 0.3s ease;
}

.menu-card:hover {
    transform: translateY(-8px);
}

.menu-card img {
    width: 100%;
    height: 180px;
    object-fit: cover;
}

.menu-info {
    padding: 18px;
}

.menu-info h3 {
    color: black;
    margin-bottom: 8px;
}

.menu-info p {
    font-size: 14px;
    color: #555;
    margin-bottom: 15px;
}

.menu-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.price {
    font-size: 18px;
    font-weight: bold;
    color: #000;
}

button {
    padding: 8px 16px;
    background: #ffffff;
    border: 2px solid #141414;
    border-radius: 6px;
    color: #0e0e0d;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

button:hover {
    background: #ffd600;
    color: #000;
    border-color: #ffd600;
}





@media (max-width: 600px) {
    .menu-header h1 {
        font-size: 28px;
    }
}
</style>
</head>

<body>



<!-- 👤 PROFILE (TOP RIGHT) -->
<div class="profile-box">
    <h4>👤 <?php echo $_SESSION['user_name']; ?></h4>
    <p><?php echo $_SESSION['user_email']; ?></p>
    <a href="logout.php">Logout</a>
</div>

<!-- HEADER -->

<header class="menu-header"> <h1>🍽️ Our Menu</h1> <p>Delicious food made with love</p> </header> <section class="menu-container"> <!-- 1. Margherita Pizza --> <div class="menu-card"> <img src="https://images.unsplash.com/photo-1600891964599-f61ba0e24092" alt="Pizza"> <div class="menu-info"> <h3>Margherita Pizza</h3> <p>Fresh tomatoes, mozzarella cheese, basil</p> <div class="menu-footer"> <span class="price">₹299</span> <button onclick="orderNow('Margherita Pizza',299)">Order Now</button> </div> </div> </div>
 <!-- 2. Cheese Burger --> <div class="menu-card"> <img src="images/chees burger.jpg" alt="Burger"> <div class="menu-info"> <h3>Cheese Burger</h3> <p>Juicy patty with cheese, lettuce & sauce</p> <div class="menu-footer"> <span class="price">₹199</span> <button onclick="orderNow('Cheese Burger',199)">Order Now</button> </div> </div> </div> 
  <!-- 3. White Sauce Pasta --> <div class="menu-card"> <img src="https://images.unsplash.com/photo-1551218808-94e220e084d2" alt="Pasta"> <div class="menu-info"> <h3>White Sauce Pasta</h3> <p>Creamy pasta with herbs & vegetables</p> <div class="menu-footer"> <span class="price">₹249</span> <button onclick="orderNow('White Sauce Pasta',249)">Order Now</button> </div> </div> </div> 
   <!-- 4. Chicken Biryani --> <div class="menu-card"> <img src="https://images.unsplash.com/photo-1628294895950-9805252327bc" alt="Biryani"> <div class="menu-info"> <h3>Chicken Biryani</h3> <p>Spicy aromatic rice with tender chicken</p> <div class="menu-footer"> <span class="price">₹349</span> <button onclick="orderNow('Chicken Biryani',349)">Order Now</button> </div> </div> </div> 
    <!-- 5. Fresh Veg Salad --> <div class="menu-card"> <img src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c" alt="Salad"> <div class="menu-info"> <h3>Fresh Veg Salad</h3> <p>Healthy mix of fresh vegetables</p> <div class="menu-footer"> <span class="price">₹149</span> <button onclick="orderNow('Fresh Veg Salad',149)">Order Now</button> </div> </div> </div> 
     <!-- 6. Punjabi Dal Makhani --> <div class="menu-card"> <img src="images/Dalmakhanijpg.jpg" alt="Dal Makhani"> <div class="menu-info"> <h3>Punjabi Dal Makhani</h3> <p>Creamy • Rich • Buttery • Slow-cooked • Flavorful</p> <div class="menu-footer"> <span class="price">₹299</span> <button onclick="orderNow('Punjabi Dal Makhani',299)">Order Now</button> </div> </div> </div> 
      <!-- 7. Palak Paneer --> <div class="menu-card"> <img src="images/palakpanner.jpg" alt="Palak Paneer"> <div class="menu-info"> <h3>Palak Paneer</h3> <p>Fresh • Creamy • Healthy • Aromatic • Flavorful</p> <div class="menu-footer"> <span class="price">₹199</span> <button onclick="orderNow('Palak Paneer',199)">Order Now</button> </div> </div> </div>
        <!-- 8. Puran Poli --> <div class="menu-card"> <img src="images/puranpoli.jpg" alt="Puran Poli"> <div class="menu-info"> <h3>Puran Poli</h3> <p>Traditional • Sweet • Soft • Aromatic • Homemade</p> <div class="menu-footer"> <span class="price">₹249</span> <button onclick="orderNow('Puran Poli',249)">Order Now</button> </div> </div> </div> 
         <!-- 9. Veg Thali --> <div class="menu-card"> <img src="images/maharashtrianveg.jpg" alt="Veg Thali"> <div class="menu-info"> <h3>Veg Thali</h3> <p>Wholesome • Traditional • Flavorful • Balanced • Satisfying</p> <div class="menu-footer"> <span class="price">₹349</span> <button onclick="orderNow('Veg Thali',349)">Order Now</button> </div> </div> </div> 
          <!-- 10. Mutton Thali --> <div class="menu-card"> <img src="images/MottonThali.jpg" alt="Mutton Thali"> <div class="menu-info"> <h3>Mutton Thali</h3> <p>Hearty • Spicy • Traditional • Flavorful • Filling</p> <div class="menu-footer"> <span class="price">₹149</span> <button onclick="orderNow('Mutton Thali',149)">Order Now</button> </div> </div> </div> 
           <!-- 11. Sticky Chinese Chicken --> <div class="menu-card"> <img src="images/stickychiken.jpeg" alt="Sticky Chinese Chicken"> <div class="menu-info"> <h3>Sticky Chinese Chicken</h3> <p>Saucy • Sweet-Spicy • Crispy • Glazed • Flavor-Packed</p> <div class="menu-footer"> <span class="price">₹199</span> <button onclick="orderNow('Sticky Chinese Chicken',199)">Order Now</button> </div> </div> </div> 
            <!-- 12. Crispy Chicken --> <div class="menu-card"> <img src="images/Crispy Chiken.jpg" alt="Crispy Chicken"> <div class="menu-info"> <h3>Crispy Chicken</h3> <p>Crunchy • Golden • Juicy • Savory • Irresistible</p> <div class="menu-footer"> <span class="price">₹169</span> <button onclick="orderNow('Crispy Chicken',169)">Order Now</button> </div> </div> </div> 
             <!-- 13. Chicken Curry --> <div class="menu-card"> <img src="images/Chicken-Curry-recipe.jpg" alt="Chicken Curry"> <div class="menu-info"> <h3>Chicken Curry</h3> <p>Spicy • Aromatic • Rich • Homestyle • Flavorful</p> <div class="menu-footer"> <span class="price">₹249</span> <button onclick="orderNow('Chicken Curry',249)">Order Now</button> </div> </div> </div> 
              <!-- 14. Chicken Fry --> <div class="menu-card"> <img src="images/Chicken-Fry.jpg" alt="Chicken Fry"> <div class="menu-info"> <h3>Chicken Fry</h3> <p>Crispy • Spicy • Golden • Juicy • Savory</p> <div class="menu-footer"> <span class="price">₹369</span> <button onclick="orderNow('Chicken Fry',369)">Order Now</button> </div> </div> </div> 
               <!-- 15. Roasted Miso Chicken --> <div class="menu-card"> <img src="images/Middle-Eastern-Chicken-and-Rice-Al-Kabsa-square.jpg" alt="Roasted Miso Chicken"> <div class="menu-info"> <h3>Roasted Miso Chicken</h3> <p>Umami • Savory • Tender • Glazed • Aromatic</p> <div class="menu-footer"> <span class="price">₹259</span> <button onclick="orderNow('Roasted Miso Chicken',259)">Order Now</button> </div> </div> </div> </section>

<script>
function orderNow(name, price) {
    localStorage.setItem("selectedItem", name);
    localStorage.setItem("selectedPrice", price);
    window.location.href = "order.";
}


function orderNow(name, price) {
window.location.href = `order.php?name=${name}&price=${price}`;
}
</script>


<?php
$conn = new mysqli("localhost", "root", "", "hotel");
$result = $conn->query("SELECT * FROM menu_items");
while($row = $result->fetch_assoc()) {
?>
<div class="menu-card">
    <img src="uploads/<?php echo $row['image']; ?>" alt="">
    
    <div class="menu-info">
        <h3><?php echo $row['name']; ?></h3>
        <p><?php echo $row['description']; ?></p>

        <div class="menu-footer">
            <span class="price">₹<?php echo $row['price']; ?></span>
            <button onclick="orderNow('<?php echo $row['name']; ?>',<?php echo $row['price']; ?>)">
                Order Now
            </button>
        </div>
    </div>
</div>
<?php } ?>
</body>
</html>