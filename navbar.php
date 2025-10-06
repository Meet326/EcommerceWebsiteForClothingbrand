
<section id="header">
        <a href="index.php"><img src="img/logo.png" class="logo"  alt="logo"></a>
        
        <div>
            <ul id="navbar">
                <li><a class="<?= ($currentPage == 'index.php') ? 'active' : '' ?>" href="index.php">Home</a></li>
                <li><a class="<?= ($currentPage == 'shop.php') ? 'active' : '' ?>"href="shop.php">Shop</a></li>
                <li><a class="<?= ($currentPage == 'blog.php') ? 'active' : '' ?>"href="blog.php">Blog</a></li>
                <li><a class="<?= ($currentPage == 'about.php') ? 'active' : '' ?>"href="about.php">About</></li>
                <li><a class="<?= ($currentPage == 'contact.php') ? 'active' : '' ?>"href="contact.php">Contact</a></li>
                <li><a class="<?= ($currentPage == 'cart.php') ? 'active' : '' ?>"id="lg-bag" href="cart.php"><i class="fas fa-bag-shopping"></i></a></li>
                <?php session_start(); ?>

<!-- Navbar section, where auth buttons go -->
                <div class="nav-auth">
                    <?php if (isset($_SESSION['email'])): ?>
                        <div class="profile-menu">
                        👤 <?php echo $_SESSION['email']; ?>
                        <div class="profile-dropdown">
                            <a href="profile.php">My Profile</a>
                            <a href="edit_profile.php">Edit Profile</a>
                            <a href="orders.php">My Orders</a>
                            <a href="logout.php">Logout</a>
                            </div>

                        </div>
                    <?php else: ?>
                        <a href="login.html">Login/</a>
                        <a href="login.html">Create Account</a>
                    <?php endif; ?>
                </div>
                <a href="#" id="close"><i class="fas fa-times"></i></a>

            </ul>


        </div>
        <div id="mobile">
            <a href="cart.html"><i class="fas fa-bag-shopping"></i></a>
            <i id="bar" class="fas fa-outdent"></i>
        </div>
    </section>