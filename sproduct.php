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
    
    <section id="prodetails" class="section-p1">
        <div class="single-pro-image">
            <img src="img/products/f1.jpg" width="100%" id="MainImg" alt="">

            <div class="small-img-group">
                <div class="small-img-col">
                    <img src="img/products/f1.jpg" width="100%" class="small-img" alt="">
                </div>
                <div class="small-img-col">
                    <img src="img/products/f2.jpg" width="100%" class="small-img" alt="">
                </div>
                <div class="small-img-col">
                    <img src="img/products/f3.jpg" width="100%" class="small-img" alt="">
                </div>
                <div class="small-img-col">
                    <img src="img/products/f4.jpg" width="100%" class="small-img" alt="">
                </div>
            </div>
        </div>

        <div class="single-pro-details">
            <h6>Home / T-shrit</h6>
            <h4>Men's Fashion T Shirt</h4>
            <h2>₹799</h2>
            <form method="POST" action="add_to_cart.php">
    <input type="hidden" name="product_id" value="1"> <!-- Change this to actual product ID -->
    
    <select name="size">
        <option>Select Size</option>
        <option value="XL">XL</option>
        <option value="XXL">XXL</option>
        <option value="S">Small</option>
        <option value="L">Large</option>
        <option value="M">Medium</option>
    </select>
    
    <input type="number" name="quantity" value="1" min="1">
    <button type="submit">Add To Cart</button>
</form>
            <h4>Product Details</h4>
            <span>The Cartoon Astronaut T-Shirt is a trendy and comfortable casual wear option featuring a fun, eye-catching cartoon-style astronaut graphic. Made from high-quality cotton or a cotton blend, this t-shirt is soft on the skin and breathable, making it perfect for everyday use. It typically comes in a unisex fit with a classic crew neck and half sleeves, offering both style and comfort. The vibrant astronaut design, often depicted floating in space or engaging in playful activities, adds a unique and youthful touch to your outfit. Available in popular colors like black, white, navy blue, and grey, and in sizes ranging from S to XXL, it caters to a wide range of preferences. Whether you're a space enthusiast, a fan of quirky graphic tees, or simply looking for a cool gift idea, the Cartoon Astronaut T-Shirt is a great choice. Easy to maintain, it can be machine washed and is best dried in the shade to preserve the print.
</span>

        </div>

    </section>
    
    <section id="product1"  class="section-p1">
        <h2>Featured Products</h2>
        <p>Summer Collection New Mordern Design</p>
        <div class="pro-container">
            <div class="pro" onclick="window.location.href='newp1.php';">
                <img src="img/products/n1.jpg" alt="">
                <div class="des">
                    <span>adidas</span>
                    <h5>Cartoon Astronaut shirts</h5>
                    <div class="star">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>₹799</h4>
                </div>
            <div class="cart">
                <form method="POST" action="add_to_cart.php" style="display: inline;">
                    <input type="hidden" name="product_id" value="9"> <!-- Change for each product -->
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" style="background: none; border: none; color: inherit;">
                        <i class="fas fa-shopping-cart"></i>
                    </button>
                </form>
            </div>
            </div>
            <div class="pro" onclick="window.location.href='newp2.php';">
                <img src="img/products/n2.jpg" alt="">
                <div class="des">
                    <span>adidas</span>
                    <h5>Urban Vibe Tee shirt</h5>
                    <div class="star">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>₹699</h4>
                </div>
                    <div class="cart">
                <form method="POST" action="add_to_cart.php" style="display: inline;">
                    <input type="hidden" name="product_id" value="10"> <!-- Change for each product -->
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" style="background: none; border: none; color: inherit;">
                        <i class="fas fa-shopping-cart"></i>
                    </button>
                </form>
            </div>
            </div>
            <div class="pro" onclick="window.location.href='newp3.php';">
                <img src="img/products/n3.jpg" alt="">
                <div class="des">
                    <span>adidas</span>
                    <h5>Minimalist Mood shirts</h5>
                    <div class="star">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>₹899</h4>
                </div>
                    <div class="cart">
                <form method="POST" action="add_to_cart.php" style="display: inline;">
                    <input type="hidden" name="product_id" value="11"> <!-- Change for each product -->
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" style="background: none; border: none; color: inherit;">
                        <i class="fas fa-shopping-cart"></i>
                    </button>
                </form>
            </div>
            </div>
            <div class="pro" onclick="window.location.href='newp4.php';">
                <img src="img/products/n4.jpg" alt="">
                <div class="des">
                    <span>gucci</span>
                    <h5>Graphic Rush Shirts</h5>
                    <div class="star">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>₹599</h4>
                </div>
                    <div class="cart">
                <form method="POST" action="add_to_cart.php" style="display: inline;">
                    <input type="hidden" name="product_id" value="12"> <!-- Change for each product -->
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" style="background: none; border: none; color: inherit;">
                        <i class="fas fa-shopping-cart"></i>
                    </button>
                </form>
            </div>
            </div>
           
            </div>
            
        </div>
    </section>

    <section id="newsletter" class=" section-p1 section-m1" >
        <div class="newstext">
            <h4>Sign Up For Newsletters</h4>
            <p>Get E-mail updates about our latest shop and <span>special offers.</span>
            </p>
        </div>
        <div class="form">
            <input type="email" placeholder="Your Email Address">
            <button class="letter">SignUp</button>
            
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

    <script>
        var MainImg=document.getElementById("MainImg");
        var smallimg = document.getElementsByClassName("small-img");

        smallimg[0].onclick= function(){
            MainImg.src=smallimg[0].src;
        }
        smallimg[1].onclick= function(){
            MainImg.src=smallimg[1].src;
        }
        smallimg[2].onclick= function(){
            MainImg.src=smallimg[2].src;
        }
        smallimg[3].onclick= function(){
            MainImg.src=smallimg[3].src;
        }


    </script>

    <script src="script.js"></script>
</body>
</html>