<?php include("navbar.php"); 
$currentPage = basename($_SERVER['PHP_SELF']);?>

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


    <section id="hero">
        
            <h4>Trade-in-offer</h4>
            <h2>Super value deals</h2>
            <h1>On all products</h1>
            <p style="color:rgb(112, 109, 109)">Save more with coupons & up to 70% off!</p>
            <button>Shop Now</button>
        
    </section>

    <section id="feature" class="section-p1">
        <div class="fe-box">
            <img src="img/features/f1.png" alt="">
            <h6>Free Shipping</h6>
        </div>
        <div class="fe-box">
            <img src="img/features/f2.png" alt="">
            <h6>Online Order</h6>
        </div>
        <div class="fe-box">
            <img src="img/features/f3.png" alt="">
            <h6>Save Money</h6>
        </div>
        <div class="fe-box">
            <img src="img/features/f4.png" alt="">
            <h6>Promotions</h6>
        </div>
        <div class="fe-box">
            <img src="img/features/f5.png" alt="">
            <h6>Happy Sell</h6>
        </div>
        <div class="fe-box">
            <img src="img/features/f6.png" alt="">
            <h6>F24/27 Support</h6>
        </div>
        </section>

    <section id="product1"  class="section-p1">
        <h2>Featured Products</h2>
        <p>Summer Collection New Mordern Design</p>
        <div class="pro-container">
            <div class="pro" onclick="window.location.href='sproduct.php';">
                <img src="img/products/f1.jpg" alt="">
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
                        <a href="#"><i class="fas fa-shopping-cart "></i></a>
                    </div>
            </div>
            <div class="pro"  onclick="window.location.href='secondproduct.php';">
                <img src="img/products/f2.jpg" alt="">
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
                        <a href="#"><i class="fas fa-shopping-cart "></i></a>
                    </div>
            </div>
            <div class="pro" onclick="window.location.href='thirdproduct.php';">
                <img src="img/products/f3.jpg" alt="">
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
                        <a href="#"><i class="fas fa-shopping-cart "></i></a>
                    </div>
            </div>
            <div class="pro"  onclick="window.location.href='fouthproduct.php';">
                <img src="img/products/f4.jpg" alt="">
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
                        <a href="#"><i class="fas fa-shopping-cart "></i></a>
                    </div>
            </div>
            <div class="pro" onclick="window.location.href='fifth.php';">
                <img src="img/products/f5.jpg" alt="">
                <div class="des">
                    <span>redtape</span>
                    <h5>Retro Blend shirts</h5>
                    <div class="star">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>₹999</h4>
                </div>
                    <div class="cart">
                        <a href="#"><i class="fas fa-shopping-cart "></i></a>
                    </div>
            </div>
            <div class="pro" onclick="window.location.href='sixth.php';">
                <img src="img/products/f6.jpg" alt="">
                <div class="des">
                    <span>adidas</span>
                    <h5>Bold Basics shirts</h5>
                    <div class="star">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>₹499</h4>
                </div>
                    <div class="cart">
                        <a href="#"><i class="fas fa-shopping-cart "></i></a>
                    </div>
            </div>
            <div class="pro" onclick="window.location.href='seventh.php';">
                <img src="img/products/f7.jpg" alt="">
                <div class="des">
                    <span>Nike</span>
                    <h5>StreetStyle Statement shorts</h5>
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
                        <a href="#"><i class="fas fa-shopping-cart "></i></a>
                    </div>
            </div>
            <div class="pro" onclick="window.location.href='eighth.php';">
                <img src="img/products/f8.jpg" alt="">
                <div class="des">
                    <span>PUMA</span>
                    <h5>Monochrome Muse shirts</h5>
                    <div class="star">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>₹999</h4>
                </div>
                    <div class="cart">
                        <a href="#"><i class="fas fa-shopping-cart "></i></a>
                    </div>
            </div>
            
        </div>
    </section>

    <section id="banner" class="section-m1">
        <h4>Repair Services</h4>
        <h2>Up to <span>50% Off</span> - All t-shirts & Accessories</h2>
        <button class="ne">Explore More</button>
    </section>

     <section id="product1"  class="section-p1">
        <h2>New Arivals</h2>
        <p>Summer Collection New Mordern Design</p>
        <div class="pro-container">
            <div class="pro"  onclick="window.location.href='newp1.php';">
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
                        <a href="#"><i class="fas fa-shopping-cart "></i></a>
                    </div>
            </div>
            <div class="pro"  onclick="window.location.href='newp2.php';">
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
                        <a href="#"><i class="fas fa-shopping-cart "></i></a>
                    </div>
            </div>
            <div class="pro"  onclick="window.location.href='newp3.php';">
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
                        <a href="#"><i class="fas fa-shopping-cart "></i></a>
                    </div>
            </div>
            <div class="pro"  onclick="window.location.href='newp4.php';">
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
                        <a href="#"><i class="fas fa-shopping-cart "></i></a>
                    </div>
            </div>
            <div class="pro"  onclick="window.location.href='newp5.php';">
                <img src="img/products/n5.jpg" alt="">
                <div class="des">
                    <span>redtape</span>
                    <h5>Retro Blend shirts</h5>
                    <div class="star">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>₹999</h4>
                </div>
                    <div class="cart">
                        <a href="#"><i class="fas fa-shopping-cart "></i></a>
                    </div>
            </div>
            <div class="pro"  onclick="window.location.href='newp6.php';">
                <img src="img/products/n6.jpg" alt="">
                <div class="des">
                    <span>adidas</span>
                    <h5>Bold Basics shirts</h5>
                    <div class="star">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>₹499</h4>
                </div>
                    <div class="cart">
                        <a href="#"><i class="fas fa-shopping-cart "></i></a>
                    </div>
            </div>
            <div class="pro"  onclick="window.location.href='newp7.php';">
                <img src="img/products/n7.jpg" alt="">
                <div class="des">
                    <span>Nike</span>
                    <h5>StreetStyle Statement shorts</h5>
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
                        <a href="#"><i class="fas fa-shopping-cart "></i></a>
                    </div>
            </div>
            <div class="pro"  onclick="window.location.href='newp8.php';">
                <img src="img/products/n8.jpg" alt="">
                <div class="des">
                    <span>PUMA</span>
                    <h5>Monochrome Muse shirts</h5>
                    <div class="star">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>₹999</h4>
                </div>
                    <div class="cart">
                        <a href="#"><i class="fas fa-shopping-cart "></i></a>
                    </div>
            </div>
            
        </div>
    </section>

    <section id="banner-sm" class="section-sm">
        <div class="banner-box">
            <h4>crazy deals</h4>
            <h2>buy 1 get 1 free</h2>
            <span>The best classic dress is on sales at cars</span>
            <button class="white">Learn More</button>
        </div>
        <div class="banner-box banner-box2 ">
            <h4>spring/summer</h4>
            <h2>upcomming season</h2>
            <span>The best classic dress is on sales at cars</span>
            <button class="white">Collection</button>
        </div>

    </section>

    <section id="banner3" >
         <div class="banner-box">
            <h2>SEASONAL SALE</h2>
            <h3>Winter Collection 50% OFF</h3>
        </div>
         <div class="banner-box banner-box4">
            <h2>NEW FOOTWEAR COLLECTION</h2>
            <h3>spring/Summer 2023</h3>
        </div>
         <div class="banner-box banner-box5 ">
            <h2>T-SHIRTS</h2>
            <h3>New Trendy Prints</h3>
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

    <script src="script.js"></script>
</body>
</html>


