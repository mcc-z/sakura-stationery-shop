<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $sql = "SELECT * FROM admin WHERE username = ? AND password = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ss', $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows === 1) {
        $admin = $result->fetch_assoc();
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];

        header("Location: administration.php");
        exit();
    }
    else {
        echo "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
    <link rel="stylesheet"  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', sans-serif;
        }

        .body1 {
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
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

        .container-1 {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            padding: 50px 40px;
            max-width: 400px;
            width: 100%;
            transition: all 0.3s ease-in-out;
        }

        /* Inner Container */
        .container-2 {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* Form Styling */
        form {
            width: 100%;
            display: flex;
            flex-direction: column;
            gap: 20px;
            text-align: center;
        }

        /* Form Heading */
        form h2 {
            font-size: 28px;
            color: #333;
            margin-bottom: 5px;
            font-weight: 600;
        }

        /* Subheading */
        form span {
            font-size: 14px;
            color: #666;
            margin-bottom: 20px;
            display: block;
        }

        .container-2 input {
            background-color: #f1f1f1;
            border: none;
            padding: 12px 15px;
            font-size: 14px;
            border-radius: 10px;
            width: 100%;
            outline: none;
            transition: 0.3s ease;
        }

        .container-2 input:focus {
            background-color: #e0e0e0;
            box-shadow: 0 0 8px rgba(116, 235, 213, 0.5);
        }

        /* Sign In Button */
        form button {
            background:#f899bd;
            color: #fff;
            padding: 12px 20px;
            font-size: 16px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s ease;
        }

        form button:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 15px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>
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
                    <a class="nav-link text-decoration-none text-logo3" href="login.php">Sign In</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-decoration-none text-logo3 active" href="admin_signin.php">Administration</a>
                </li>
            </ul>
        </div>
    </div>

    <nav class="navbar navbar-expand-sm bg-logo fixed-top border-bottom border-2 border-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">
            <img src="resources/sakura-logo.svg" alt="sakura-logo" width="95px">
            <strong class="text-logo2">Sakura Stationery</strong>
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
                    <a class="nav-link text-decoration-none text-logo" href="login.php">Sign In</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-decoration-none text-logo active" href="admin_signin.php">Administration</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
    <br><br>
    <div class="body1">
        <div class="container-1">
            <div class="container-2">
                <form method="POST" action="">
                    <h2>Administration</h2>
                    <span>Use Your Information For Sign In</span>
                    <input type="text" name="username" placeholder="Username" required>
                    <input type="password" name="password" placeholder="Password" required>
                    <button type="submit">Sign In</button>
                </form>
            </div>
        </div>
    </div>

    <section class="about-section">
        <div class="container">
            <div class="row align-items-start">
                <!-- Left: Title -->
                <div class="col-md-4 mb-4">
                    <h2 class="about-title display-6 fw-bold">
                        <span>About Us</span>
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
            © 2025 Sakura Stationer.
        </div>  
    </footer>
</body>
</html>