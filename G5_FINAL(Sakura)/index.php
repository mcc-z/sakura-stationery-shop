<?php
session_start();
include 'db.php';

$isLoggedIn = isset($_SESSION['customer_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sakura Stationery</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- Offcanvas Menu -->
    <div class="offcanvas offcanvas-start bg-menu" id="menu">
        <div class="offcanvas-header p-3 border-bottom border-black border-2">
            <h1 class="offcanvas-title">Menu</h1>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link text-decoration-none text-logo3 active" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-decoration-none text-logo3" href="shop.php">Shop</a>
                </li>
                <li class="nav-item">
                    <?php if($isLoggedIn): ?>
                        <a class="nav-link text-decoration-none text-logo3" href="logout.php">Logout</a>
                    <?php else: ?>
                        <a class="nav-link text-decoration-none text-logo3" href="login.php">Sign In</a>
                    <?php endif; ?>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-decoration-none text-logo3" href="admin_signin.php">Administration</a>
                </li>
            </ul>
        </div>
    </div>

    <nav class="navbar navbar-expand-sm bg-logo fixed-top border-bottom border-2 border-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">
            <img src="resources/sakura-logo.svg" alt="sakura-logo" width="95px">
            <strong class="text-logo2 ">Sakura Stationery</strong>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div id="menu" class="collapse navbar-collapse d-sm-none d-sm-block pe-3 justify-content-end">
            <ul class="navbar-nav link-bold">
                <li class="nav-item">
                    <a class="nav-link text-decoration-none text-logo active" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-decoration-none text-logo" href="shop.php">Shop</a>
                </li>
                <li class="nav-item">
                    <?php if($isLoggedIn): ?>
                        <a class="nav-link text-decoration-none text-logo" href="logout.php">Logout</a>
                    <?php else: ?>
                        <a class="nav-link text-decoration-none text-logo" href="login.php">Sign In</a>
                    <?php endif; ?>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-decoration-none text-logo" href="admin_signin.php">Administration</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

    <!-- Hero -->
    <div class="container-fluid hero py-5">
        <div class="row d-flex align-items-stretch">
            <!-- Text Column -->
            <div class="col-md-5 d-flex flex-column justify-content-center text-center text-md-start p-4">
                <h1 class="display-4">Welcome to <span class="text-pink">Sakura Stationery</span></h1>
                <p class="lead">Discover elegant designs, premium paper, and everything you need to write beautifully.</p>
                <div>
                   <a href="shop.php" class="btn-2 btn-primary mt-3 align-self-md-start">Shop Now</a> 
                </div>
            </div>

            <!-- Image Column -->
            <div class="col-md-7">
                <img src="resources/hero.webp" alt="stationary-img" class="img-fluid h-100 w-100 object-fit-cover">
            </div>
        </div>
    </div>

    <!-- Carousel Slide -->
    <div id="item-display" class="carousel slide" data-bs-ride="carousel">

        <!-- Button Switches -->
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#item-display" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#item-display" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#item-display" data-bs-slide-to="2"></button>
        </div>
        
        <!-- Carousel Images -->
        <div class="carousel-inner">
            <div class="carousel-item active">
                <a href="shop.php">
                    <div class="carousel-image-wrapper">
                        <img src="resources/carousel-books.webp" alt="stationary-books" class="d-block w-100">
                    </div>
                </a>
                <div class="carousel-caption">
                    <h3>Pastel Books</h3>
                    <p>New season, new books! Available for a limited time</p>
                </div>
            </div>
            <div class="carousel-item">
                <a href="shop.php">
                    <div class="carousel-image-wrapper">
                        <img src="resources/carousel-pens.jpg" alt="stationary-pens" class="d-block w-100">
                    </div>
                </a>
                <div class="carousel-caption">
                    <h3>Space Pens</h3>
                    <p>Our adorable Space Pens are back in stock!</p>
                </div> 
            </div>
            <div class="carousel-item">
                <a href="shop.php">
                    <div class="carousel-image-wrapper">
                        <img src="resources/carousel-stickers.jpg" alt="stationary-stickers" class="d-block w-100">
                    </div>
                </a>
                <div class="carousel-caption">
                    <h3>Sticker Bundles</h3>
                    <p>Decorate your items with these brand new stickers!</p>
                </div>  
            </div>
        </div>
        
        <!-- Prev/Next Buttons -->
        <button class="carousel-control-prev" type="button" data-bs-target="#item-display" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#item-display" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    <!-- best seller -->
    <div class="container-best mt-4">

        <div class="text-center">
            <h1>🌟 Best of the Month 🌟</h1>
            <p>Discover this month’s top-rated and most-loved products chosen by our customers!</p>
        </div>

        <!-- Product Cards -->
        <div class="tab-content mt-4">
            <div id="books" class="container tab-pane active fade show"><br>
                <div class="row g-4">

                    <!-- CARD 1 -->
                    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                        <div class="card h-100 shadow-sm rounded-4 position-relative">
                            <button class="btn btn-light position-absolute top-0 end-0 m-2 rounded-circle shadow-sm">❤️</button>

                            <img src="resources/Best1.jpg" class="card-img-top" alt="Book">

                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title text-center">CAPYBARA NOTEBOOK</h5>
                                <p class="card-text text-center">$3</p>
                                <div class="text-center mb-2">
                                    <span class="text-warning">★ ★ ★ ★ ★ </span>
                                    <span class="text-muted">(5.0)</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- CARD 2 -->
                    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                        <div class="card h-100 shadow-sm rounded-4 position-relative">
                            <button class="btn btn-light position-absolute top-0 end-0 m-2 rounded-circle shadow-sm">❤️</button>
                            <img src="resources/Best2.jpg" class="card-img-top" alt="Book">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title text-center">CAPYBARA PEN</h5>
                                <p class="card-text text-center">$2</p>

                                <div class="text-center mb-2">
                                    <span class="text-warning">★ ★ ★ ★ ★ </span>
                                    <span class="text-muted">(5.0)</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- CARD 3 -->
                    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                        <div class="card h-100 shadow-sm rounded-4 position-relative">
                            <button class="btn btn-light position-absolute top-0 end-0 m-2 rounded-circle shadow-sm">❤️</button>
                            <img src="resources/Best3.jpg" class="card-img-top" alt="Book">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title text-center">CAPYBARA STICKER</h5>
                                <p class="card-text text-center">$1.5</p>
                                <div class="text-center mb-2">
                                    <span class="text-warning">★ ★ ★ ★ ★ </span>
                                    <span class="text-muted">(5.0)</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                        <div class="card h-100 shadow-sm rounded-4 position-relative">
                            <button class="btn btn-light position-absolute top-0 end-0 m-2 rounded-circle shadow-sm">❤️</button>
                            <img src="resources/Best4.jpg" class="card-img-top" alt="Book">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title text-center">CAPYBARA MOTIF TOTE BAG</h5>
                                <p class="card-text text-center">$5</p>
                                <div class="text-center mb-2">
                                    <span class="text-warning">★ ★ ★ ★ ★ </span>
                                    <span class="text-muted">(5.0)</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="about-section">
        <div class="container">
            <div class="row align-items-start">
                <!-- Left: Title -->
                <div class="col-md-4 mb-4">
                    <h2 class="about-title display-6 fw-bold">
                        About <span>Us</span>
                    </h2>
                </div>
            <!-- Right: Text -->
                <div class="col-md-8">
                    <p class="lead text-dark">
                        <strong>Sakura Stationery</strong> is more than just paper and pens—it's a celebration of creativity, craftsmanship, 
                        and connection. Rooted in a passion for elegant design and thoughtful detail, we strive to inspire moments of beauty in everyday writing.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER (Quick Links Removed) -->
    <footer>
        <div class="container">
            <div class="row text-center text-md-start">
                <!-- Contact Us -->
                <div class="col-md-4 col-12 mb-4">
                    <h4>Contact Us</h4>
                    <p><strong>Tel:</strong> +855 96 893 0035</p>
                    <p><strong>Email:</strong> group5@gmail.com</p>
                    <p><strong>Website:</strong> <a href="#">www.sakura.kh</a></p>
                    <p><strong>Location:</strong> Toul Kork, Phnom Penh</p>
                </div>

                <!-- Business Hours -->
                <div class="col-md-4 col-12 mb-4">
                    <h4>Business Hours</h4>
                    <p>Mon - Fri: 08:00 AM – 06:00 PM</p>
                    <p>Saturday: 09:00 AM – 03:00 PM</p>
                    <p class="text-danger">Sunday: Closed</p>
                </div>
        <div class="col-md-4 col-12 mb-4">
            <h4>Follow Us</h4>
            <div class="d-flex justify-content-center justify-content-md-start" style="gap: 8px;">
                <a href="https://facebook.com" target="_blank">
                    <img src="https://img.icons8.com/ios-filled/50/FFFFFF/facebook-new.png" width="30" alt="Facebook">
                </a>

                <a href="https://instagram.com" target="_blank">
                    <img src="https://img.icons8.com/ios-filled/50/FFFFFF/instagram-new.png" width="30" alt="Instagram">
                </a>

                <a href="https://x.com" target="_blank">
                    <img src="https://img.icons8.com/ios-filled/50/FFFFFF/twitterx.png" width="30" alt="X">
                </a>

            </div>
        </div>
        
        <div class="copyright ">
            © 2025 Sakura Stationery.
        </div>  
    </footer>
</body>
</html>