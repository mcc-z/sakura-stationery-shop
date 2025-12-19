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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="style.css"> 
    <style>
        body { 
        background: #f4f5f1;
        padding-top: 80px; 
        }
        .invoice-box {
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            margin-top: 30px;
        }
        .invoice-title {
            font-size: 50px;
            font-weight: 700;
            color: #d63384;
            text-align: left;
        }
        .card-img-top { 
            height: 200px; 
            object-fit: cover; 
        }
        /* Cart Button */
        .cart-button {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #d63384; /* Sakura pink */
            color: #fff;
            font-size: 1.2rem;
            padding: 15px 25px;
            border: none;
            border-radius: 50px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .cart-button:hover {
            background: #c12f75; /* Slightly darker pink */
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        }

        .cart-button:active {
            transform: translateY(1px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .nav-tabs .nav-link {
            border-radius: 8px 8px 0 0;
            margin-right: 5px;
            transition: all 0.3s ease;
            color: #555;
            font-weight: 500;
        }
        .nav-tabs .nav-link.active {
            background:#dbe9b7 ; 
            color: #fff; 
            font-weight: 700;
            box-shadow: 0 6px 12px rgba(70, 180, 50, 0.4); 
            transform: scale(1.05); 
            transition: all 0.3s ease;
            border-bottom: 3px solid #7cbc3b; 
            border-radius: 8px 8px 0 0;
        }
        .nav-tabs .nav-link:hover:not(.active) {
            background-color: #e1f0b7; 
            color: #333;
        }
        
        
        @media (max-width: 768px) {
        .cart-button {
            font-size: 1rem;
            padding: 12px 20px;
            bottom: 20px;
            right: 20px;
            }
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
                    <a class="nav-link text-decoration-none text-logo3 active" href="shop.php">Shop</a>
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

    <nav class="navbar navbar-expand-sm bg-logo fixed-top">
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
                        <a class="nav-link text-decoration-none text-logo active" href="shop.php">Shop</a>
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
    <br>
    <!-- PRODUCT DISPLAY -->
    <div>
        <div class="container mt-5" id="shopContent">
            <ul class="nav nav-tabs nav-justified"><li class="nav-item">
               <a class="nav-link active" data-bs-toggle="tab" href="#books">Books</a></li><li class="nav-item">
               <a class="nav-link" data-bs-toggle="tab" href="#pens">Pens</a></li><li class="nav-item">
               <a class="nav-link" data-bs-toggle="tab" href="#stickers">Stickers</a></li>
            </ul>

            <div class="tab-content mt-4">
                <div id="books" class="container tab-pane active fade show">
                    <div class="row g-4">
                        <?php
                            $books = $conn->query("SELECT * FROM product WHERE category = 'Books'");
                            while($row = $books->fetch_assoc()) :
                        ?>
                            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                                <div class="card h-100" data-id="<?php echo $row['id']; ?>">
                                    <img class="card-img-top" src="<?php echo $row['image']; ?>" alt="Books">
                                    <div class="card-body d-flex flex-column justify-content-between">
                                    <h5 class="card-title"><?php echo $row['name']; ?></h5>
                                        <p class="card-text"><?php echo '$' . $row['price']; ?></p>
                                        <div class="d-flex align-items-center mb-2">
                                            <button class="btn btn-outline-secondary btn-sm me-2" onclick="decrease(this)">−</button>
                                            <span class="quantity">1</span>
                                            <button class="btn btn-outline-secondary btn-sm ms-2" onclick="increase(this)">+</button>
                                        </div>
                                        <button class="btn btn-primary add-to-cart">Add to Cart</button>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>

                <div id="pens" class="container tab-pane fade">
                    <div class="row g-4">
                        <?php
                            $pens = $conn->query("SELECT * FROM product WHERE category = 'Pens'");
                            while($row = $pens->fetch_assoc()) :
                        ?>
                            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                                <div class="card h-100" data-id="<?php echo $row['id']; ?>">
                                    <img class="card-img-top" src="<?php echo $row['image']; ?>" alt="Pens">
                                    <div class="card-body d-flex flex-column justify-content-between">
                                        <h5 class="card-title"><?php echo $row['name']; ?></h5>
                                        <p class="card-text"><?php echo '$' . $row['price']; ?></p>
                                        <div class="d-flex align-items-center mb-2">
                                            <button class="btn btn-outline-secondary btn-sm me-2" onclick="decrease(this)">−</button>
                                            <span class="quantity">1</span>
                                            <button class="btn btn-outline-secondary btn-sm ms-2" onclick="increase(this)">+</button>
                                        </div>
                                        <button class="btn btn-primary add-to-cart">Add to Cart</button>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>

                <div id="stickers" class="container tab-pane fade">
                    <div class="row g-4">
                        <?php
                            $stickers = $conn->query("SELECT * FROM product WHERE category = 'Stickers'");
                            while($row = $stickers->fetch_assoc()) :
                        ?>
                            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                                <div class="card h-100" data-id="<?php echo $row['id']; ?>">
                                    <img class="card-img-top" src="<?php echo $row['image']; ?>" alt="Stickers">
                                    <div class="card-body d-flex flex-column justify-content-between">
                                        <h5 class="card-title"><?php echo $row['name']; ?></h5>
                                        <p class="card-text"><?php echo '$' . $row['price']; ?></p>
                                        <div class="d-flex align-items-center mb-2">
                                            <button class="btn btn-outline-secondary btn-sm me-2" onclick="decrease(this)">−</button>
                                            <span class="quantity">1</span>
                                            <button class="btn btn-outline-secondary btn-sm ms-2" onclick="increase(this)">+</button>
                                        </div>
                                        <button class="btn btn-primary add-to-cart">Add to Cart</button>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>
        </div>
        <button class="btn btn-success mt-4 cart-button" data-bs-toggle="modal" data-bs-target="#cartModal">🛒 Cart (0)</button>
    </div>

    <?php
        if(isset($_GET['order_no'])) {
            $order_no = (int)$_GET['order_no'];
            if (!isset($_SESSION['customer_id'])) {
                echo '<div class="alert alert-danger mt-3">Please log in to make a purchase!</div>';
            }
            else {
                $customer_id = (int)$_SESSION['customer_id'];

                $customer = $conn->query("SELECT name, phone, address FROM customer WHERE id = {$customer_id}")->fetch_assoc();
                $order = $conn->query("SELECT * FROM `order` WHERE no = {$order_no} AND customer_id = {$customer_id}")->fetch_assoc();
                $details = $conn->query("
                                        SELECT p.name, p.price, od.quantity
                                        FROM order_details od
                                        JOIN product p ON od.product_id = p.id
                                        WHERE od.order_no = {$order_no}
                                        ");
                $subtotal = 0;
            
        ?>

    <!-- INVOICE DISPLAY -->
    <div id="invoiceSection">
        <div class="invoice-box">
            <div class="row mb-4 align-items-center">
                <div class="col-md-6">
                    <h1 class="invoice-title">INVOICE</h1>
                    <p><strong>Sakura Stationery Shop</strong><br>Phnom Penh, Cambodia</p>
                </div>
                <div class="col-md-6 text-end">
                    <img src="resources/sakura-logo.svg" class="logo" alt="Logo" style="max-height: 100px;"> 
                </div>
            </div>
        <hr>    
            <div class="row mb-4">
                <div class="col-md-6">
                    <h5>Customer Information</h5>
                    <p>
                        Name: <strong><?php echo htmlspecialchars($customer['name']); ?></strong><br>
                        Phone: <?php echo htmlspecialchars($customer['phone']); ?><br>
                        Address: <?php echo htmlspecialchars($customer['address']); ?>
                    </p>
                </div>
                <div class="col-md-6 text-end">
                    <h5>Invoice Details</h5>
                    <p>
                        Invoice No: <strong><?php echo htmlspecialchars($order['no']); ?></strong><br>
                        Date: <strong><?php echo htmlspecialchars($order['date']); ?></strong><br>
                        Status: <strong class="<?php echo ($order['status']=='Paid') ? 'text-success':'text-danger'; ?>"><?php echo htmlspecialchars($order['status']); ?></strong>
                    </p>
                </div>
            </div>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th width="100">Qty</th>
                        <th width="150">Unit Price</th>
                        <th width="150">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    while($row = $details->fetch_assoc()): 
                        $lineTotal = ((float)$row['price']) * ((int)$row['quantity']); // have to be so specific otherwise evryt goes wrong TT
                        $subtotal += $lineTotal;
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo (int)$row['quantity']; ?></td>
                        <td>$<?php echo number_format((float)$row['price'],2); ?></td>
                        <td>$<?php echo number_format($lineTotal,2); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>

            <?php 
            $tax = $subtotal * 0.10;
            $total = $subtotal + $tax;
            ?>
            <div class="row justify-content-end">
                <div class="col-md-4">
                    <table class="table">
                        <tr>
                            <th>Subtotal:</th>
                            <td>$<?php echo number_format($subtotal,2); ?></td>
                        </tr>
                        <tr>
                            <th>Tax (10%):</th>
                            <td>$<?php echo number_format($tax,2); ?></td>
                        </tr>
                        <tr>
                            <th>Total:</th>
                            <td><strong>$<?php echo number_format($total,2); ?></strong></td>
                        </tr>
                    </table>
                </div>
            </div>

            <?php if($order['status']=='Pending'): ?>
            <div class="row mt-4 mb-4 justify-content-center">
                <div class="col-auto">
                    <form action="pay.php" method="POST" style="display:inline;">
                        <input type="hidden" name="order_no" value="<?php echo htmlspecialchars($order['no']); ?>">
                        <button class="btn btn-success me-3" type="submit" name="method" value="cash">Pay by Cash</button>
                    </form>
                    <form action="pay.php" method="POST" style="display:inline;">
                        <input type="hidden" name="order_no" value="<?php echo htmlspecialchars($order['no']); ?>">
                        <button class="btn btn-primary" type="submit" name="method" value="qr">Pay by QR</button>
                    </form>
                </div>
            </div>
            <?php endif; ?>
            <hr>
            <div class="text-center mt-4">
                <button class="btn btn-outline-secondary" onclick="window.print()">Print Invoice</button>
            </div>
            <p class="text-center mt-4">Thank you for shopping with <strong>Sakura Stationery</strong>! 🌸</p>
        </div>
    <?php }} ?>
    </div>
    
    <div class="modal fade" id="thankYouModal" tabindex="-1" aria-labelledby="thankYouModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="thankYouModalLabel">Transaction Complete!</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <h1 class="text-success mb-3">✅</h1> 
                    <p class="fs-4">Thank you for your purchase!</p>
                    <p>Your payment has been successfully processed by Sakura Stationery Shop.🌸</p>
                    <p class="small text-muted">Payment Method: <strong id="paidMethod"></strong></p>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    
    <div class="modal fade" id="cartModal" tabindex="-1" aria-labelledby="cartModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Purchase</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="cartContents"></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary confirm-purchase">Confirm Purchase</button>
                </div>
            </div>
        </div>
    </div>

    <?php if (isset($_GET['paid'])): ?>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const thankYouModal = new bootstrap.Modal(document.getElementById('thankYouModal'));
            thankYouModal.show();

            const params = new URLSearchParams(window.location.search);
            const method = params.get('paid');

            let displayMethod = '';
            if (method === 'cash') {
                displayMethod = 'Cash';
            } else if (method === 'qr') {
                displayMethod = 'QR';
            } else {
                displayMethod = 'Unknown';
            }

            document.getElementById('paidMethod').innerText = displayMethod; 
        });
    </script>
    <?php endif; ?>

    <section class="about-section" style="margin-top: 50px;">
        <div class="container">
            <div class="row align-items-start">
                <div class="col-md-4 mb-4">
                    <h2 class="about-title display-6 fw-bold">
                        About <span>Us</span>
                    </h2>
                </div>
            <div class="col-md-8">
                    <p class="lead text-dark">
                        <strong>Sakura Stationery</strong> is more than just paper and pens—it's a celebration of creativity, craftsmanship, 
                        and connection. Rooted in a passion for elegant design and thoughtful detail, we strive to inspire moments of beauty in everyday writing.
                    </p>
                </div>
            </div>
        </div>
    </section>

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
        // Global array to store the items in the cart
        let cart = [];

        function getProductInfo(cardElement) {
            const productId = cardElement.getAttribute('data-id');
            const titleEl = cardElement.querySelector('.card-title') || cardElement.querySelector('h5');
            const priceEl = cardElement.querySelector('.card-text');
            const quantityEl = cardElement.querySelector('.quantity');
            const imageEl = cardElement.querySelector('.card-img-top');

            if (!productId || !titleEl || !priceEl || !quantityEl) {
                showAlert('Something went wrong reading the product. Please try again.');
                return null;
            }

            const title = titleEl.innerText.trim();
            const priceText = priceEl.innerText.replace('$', '').trim();
            const price = parseFloat(priceText);
            const quantity = parseInt(quantityEl.innerText);
            const imageSrc = imageEl ? imageEl.src : '';

            if (Number.isNaN(price) || Number.isNaN(quantity)) {
                showAlert('Invalid price or quantity for this product.');
                return null;
            }

            return {
                id: String(productId),
                name: title,
                unitPrice: price,
                quantity: quantity,
                image: imageSrc,
                total: price * quantity
            };
        }

        // 1. Quantity Controls
        function increase(button) {
            const quantityElement = button.closest('.d-flex').querySelector('.quantity');
            let quantity = parseInt(quantityElement.innerText);
            quantityElement.innerText = quantity + 1;
        }

        function decrease(button) {
            const quantityElement = button.closest('.d-flex').querySelector('.quantity');
            let quantity = parseInt(quantityElement.innerText);
            if (quantity > 1) { // Prevent quantity from going below 1
                quantityElement.innerText = quantity - 1;
            }
        }

        // 2. Add to Cart Handler
        function addToCart(event) {
            const card = event.target.closest('.card');
            const product = getProductInfo(card);
            if (!product) return;

            const existingItemIndex = cart.findIndex(item => item.id === product.id);
            if (existingItemIndex > -1) {
                cart[existingItemIndex].quantity += product.quantity;
                cart[existingItemIndex].total = cart[existingItemIndex].unitPrice * cart[existingItemIndex].quantity;
            } else {
                cart.push(product);
            }

            showAlert(`${product.quantity} × ${product.name} added to cart!`);
            card.querySelector('.quantity').innerText = '1';
            updateCartButtonCount();
        }

        // 3. Populate Cart Modal
        function updateCartModal() {
            const cartContents = document.getElementById('cartContents');
            let html = '';
            let grandTotal = 0;

            if (cart.length === 0) {
                html = '<p class="text-center text-muted">Your cart is empty. Start shopping!</p>';
            } else {
                html += '<ul class="list-group mb-3">';
                cart.forEach(item => {
                    html += `
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="my-0">${item.name}</h6>
                                <small class="text-muted">${item.quantity} × $${item.unitPrice.toFixed(2)}</small>
                            </div>
                            <span class="text-primary">$${item.total.toFixed(2)}</span>
                        </li>
                    `;
                    grandTotal += item.total;
                });
                html += '</ul>';
                html += `
                    <div class="d-flex justify-content-between fw-bold border-top pt-2">
                        <span>Subtotal (excl. Tax)</span>
                        <span class="text-success">$${grandTotal.toFixed(2)}</span>
                    </div>
                `;
            }

            cartContents.innerHTML = html;
            const confirmBtn = document.querySelector('.confirm-purchase');
            if (confirmBtn) confirmBtn.disabled = cart.length === 0;
        }

        // 4. Generate and Show Invoice
        function confirmPurchase() {
            if (cart.length === 0) {
                alert("Your cart is empty. Cannot proceed to checkout.");
                return;
            }
            fetch('cart_confirm.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(cart)
            })
            .then(res => {
                if (!res.ok) throw new Error('Network response was not ok');
                return res.json();
            })
            .then(data => {
                if (data && data.success && data.order_no) {
                    window.location.href = `shop.php?order_no=${encodeURIComponent(data.order_no)}`;
                } else {
                    showAlert('Checkout failed. Please try again.');
                }
            })
            .catch(() => {
                showAlert('Unable to confirm purchase right now. Please check your connection and try again.');
            });
        }

        // 5. Alert Message (Using Bootstrap Alert Card)
        function showAlert(message) {
            const alertHtml = `
                <div class="alert alert-success alert-dismissible fade show fixed-top mt-2 mx-auto" role="alert" style="max-width: 400px; z-index: 2000;">
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            `;
            document.body.insertAdjacentHTML('afterbegin', alertHtml);

            // Auto-dismiss the alert after a few seconds
            setTimeout(() => {
                const alertElement = document.querySelector('.alert.fixed-top');
                if (alertElement) {
                    const bsAlert = bootstrap.Alert.getInstance(alertElement) || new bootstrap.Alert(alertElement);
                    bsAlert.close();
                }
            }, 3000);
        }

        // 6. Update Cart Button Count
        function updateCartButtonCount() {
            const cartButton = document.querySelector('.cart-button');
            const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
            if (cartButton) {
                cartButton.innerHTML = `🛒 Cart (${totalItems})`;
            }
        }

        // 7. Event Listeners Initialization
        document.addEventListener('DOMContentLoaded', () => {
            // Bind all existing add-to-cart buttons
            document.querySelectorAll('.add-to-cart').forEach(button => {
                button.addEventListener('click', addToCart);
            });

            const cartModalEl = document.getElementById('cartModal');
            if (cartModalEl) {
                cartModalEl.addEventListener('show.bs.modal', updateCartModal);
            }

            const confirmBtn = document.querySelector('.confirm-purchase');
            if (confirmBtn) {
                confirmBtn.addEventListener('click', confirmPurchase);
            }

            updateCartButtonCount();
        });
    </script>
</body>
</html>