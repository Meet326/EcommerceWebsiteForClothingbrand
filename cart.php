<?php include("navbar.php"); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clothing Ecommerce Website</title>
    <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    />
    <link rel="stylesheet" href="style.css">
</head>
<body>
    

    <section id="page-header" class="about-header">
        
            <h2>#Cart</h2>
            <p >Add your coupon code & SAVE upto 70%!</p>
    </section>

    <section id="cart" class="section-p1">
        <table width="100%">
            <thead>
                <tr>
                    <td>Remove</td>
                    <td>Image</td>
                    <td>Product</td>
                    <td>Price</td>
                    <td>Quantity</td>
                    <td>Subtotal</td>
                </tr>
            </thead>
            <tbody>
<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}include 'db.php'; // your DB connection

if (!isset($_SESSION['user_id'])) {
    echo "<tr><td colspan='6'>Please log in to view your cart.</td></tr>";
} else {
    $user_id = $_SESSION['user_id'];
  $sql = "SELECT c.id AS cart_id, p.image_url, p.name, p.price, c.quantity 
        FROM cart c
        JOIN products p ON c.product_id = p.id
        WHERE c.user_id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $total = 0;
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $subtotal = $row['price'] * $row['quantity'];
            $total += $subtotal;
            echo "
            <tr>
    <td><a href='remove_from_cart.php?id={$row['cart_id']}'><i class='far fa-times-circle'></i></a></td>
    <td><img src='{$row['image_url']}' alt='' width='70'></td>
    <td>{$row['name']}</td>
    <td>₹{$row['price']}</td>
    <td>
        <form method='post' action='update_cart.php' style='display:inline;'>
            <input type='hidden' name='cart_id' value='{$row['cart_id']}'>
            <input type='number' name='quantity' min='1' value='{$row['quantity']}' onchange='this.form.submit()'>
        </form>
    </td>
    <td>₹{$subtotal}</td>
</tr>

            ";
        }
    } else {
        echo "<tr><td colspan='6'>Your cart is empty.</td></tr>";
    }
}
?>
</tbody>

            
        </table>
    </section>

    <section id="cart-add" class="section-p1">
        <div class="coupon">
            <h3>Apply Coupon</h3>
            <input type="text" placeholder="Apply Coupon">
            <button class="Cop">Apply</button>
            </div>

            <div id="subtotal">
                <h3>Cart Total</h3>
                <table>
                    <tr>
                        <td>Cart Subtotal</td>
                        <td>₹<?php echo isset($total) ? $total : 0; ?></td>
                    </tr>
                    <tr>
                        <td>Shipping</td>
                        <td>Free</td>
                    </tr>
                    <tr>
                        <td><strong>Total</strong></td>
                        <td><strong>₹<?php echo isset($total) ? $total : 0; ?></strong></td>
                    </tr>

                    </table>
                    <form method="post" action="checkout.php">
                        <button type="submit">Proceed to Checkout</button>
                    </form>


                </div>

    </section>

    <footer class="footer-sec ">
        <div class="column">
            <img src="img/logo.png" alt="">
            <h4 style="color: black">Contact</h4>
            <p><strong>Address:</strong>Shop No.A-546 landmark Business Hub,tokarkhada Road,Silvassa</p>
            <p><strong>Phone:</strong>+91-8941546982</p>
            <p><strong>Hours:</strong>10:00-18:00,Mon-Sat</p>
            <div class="follow">
                <h4 style="color: black">Follow us</h4>
                    <div class="icon">
                        <i class="fab fa-facebook-f"></i>
                        <i class="fab fa-twitter"></i>
                        <i class="fab fa-instagram"></i>
                        <i class="fab fa-pinterest-p"></i>
                        <i class="fab fa-youtube"></i>
                    </div>
                
            </div>
        </div>

        <div class="col">
            <h4>About</h4>
            <a href="#">About Us</a>
            <a href="#">Delivery Information</a>
            <a href="#">Privacy Policy</a>
            <a href="#">Terms & Conditions</a>
            <a href="#">Contact Us</a>
            </div>
        <div class="col">
            <h4>My Account</h4>
            <a href="#">Sign In</a>
            <a href="#">View Cart</a>
            <a href="#">My Whistlist</a>
            <a href="#">Track My Order</a>
            <a href="#">Help</a>
            </div>

        <div class="colinstall">
            <h4>Install App</h4>
            <p>From App Store or Google Play</p>
            <div class="logo">
                <img src="img/pay/app.jpg" alt="">
                <img src="img/pay/play.jpg" alt="">
            </div>
            <p>Secured Payment Gateways</p>
            <img src="img/pay/pay.png" alt="">
        </div>

        <div class="copy">
            <p> ©2025, caracloths - Ecommerce Wesite</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>