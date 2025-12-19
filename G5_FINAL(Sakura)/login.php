<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet"  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <title>sign-in</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</head>
<style>
    .text-logo{
    color:rgb(53, 51, 51) ;
    background: #e4f5bb;
    font-weight: 700;
    box-shadow: 0 6px 12px rgba(70, 180, 50, 0.4);
    transform: scale(1.05);
    transition: all 0.3s ease;
    border-bottom: 3px solid #7cbc3b;
    border-radius: 20px;
    padding:   10px 30px; 
    margin: 10px;        
    gap: 25px;
    transition: 0.3s ease;
    }
    .text-logo:hover {
    background-color: #e1f0b7; 
    color:#2e760d;
    transform: translateY(-5px);
    }
</style>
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
                    <a class="nav-link text-decoration-none text-logo3" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-decoration-none text-logo3" href="shop.php">Shop</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-decoration-none text-logo3 active" href="login.php">Sign In</a>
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
                    <a class="nav-link text-decoration-none text-logo" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-decoration-none text-logo" href="shop.php">Shop</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-decoration-none text-logo active" href="login.php">Sign In</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-decoration-none text-logo" href="admin_signin.php">Administration</a>
                </li>
            </ul>
        </div>
    </div>
</nav>  
<br>
    
    <div class="body1">
        <div class="container-1" id="container-1">
            <div class="form-container sign-up">
                <form action="signup.php" method="POST">
                    <h2>Create Account</h2>
                    <span>Use Your Email For Create Account</span>
                    <input type="text" name="name" placeholder="Name" required>
                    <input type="text" name="phone" placeholder="Phone" required>
                    <input type="text" name="address" placeholder="Address" required>
                    <input type="email" name="signup_email" placeholder="Email" required>
                    <input type="password" name="signup_password" placeholder="Password" required>
                    <button type="submit">Sign Up</button>
                </form>
            </div>
            <div class="form-container sign-in">
                <form action="signin.php" method="POST">
                    <h2>Sign In</h2>
                    <span>Use Your Information For Sign In</span>
                    <input type="email" name="login_email" placeholder="Email" required>
                    <input type="password" name="login_password" placeholder="Password" required>
                    <a href="#">Forget Your Password?</a>
                    <button type="submit">Sign In</button>
                </form>
            </div>
            <div class="toggle-container">
                <div class="toggle">
                    <div class="toggle-panel toggle-left">
                        <h1>Welcome Back!</h1>
                        <p>Enter Your Personal Details To Use All Of Site Feature</p>
                        <button class="hidden" id="login">Sign In</button>
                    </div>
                    <div class="toggle-panel toggle-right">
                        <h1>Welcome To Our Store</h1>
                        <p>Register with your Personal Details To Use All Of Site Feature</p>
                        <button class="hidden" id="register">Sign Up</button>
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
    <script>
        const container = document.getElementById('container-1');
        const registerBtn = document.getElementById('register');
        const loginBtn = document.getElementById('login');

        registerBtn.addEventListener('click',() =>{
            container.classList.add("active");
        });

        loginBtn.addEventListener('click',() =>
        {
            container.classList.remove("active");
        })
    </script>
</body>
</html>