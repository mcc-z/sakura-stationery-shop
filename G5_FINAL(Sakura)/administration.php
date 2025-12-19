<?php

use BcMath\Number;

session_start();
include 'db.php';
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_signin.php");
    exit();
}
?>

<?php
// find the sum of all purchases
// query
$sql_sales = "
             SELECT SUM(od.quantity * p.price) AS total_sales
             FROM order_details od
             JOIN product p ON od.product_id = p.id
             ";
// store result of query
$result_sales = $conn->query($sql_sales);
// sum total (empty for now)
$total_sales = 0;
// if we got a result (meaning query was passed) and if said query gave us a result that we passed on to $row
if ($result_sales && $row = $result_sales->fetch_assoc()) {
    // then + result to total_sales, otherwise no result, by default + 0
    $total_sales = $row['total_sales'] ?? 0;
}

// find total no of orders
$sql_orders = "SELECT COUNT(*) AS total_orders FROM `order`";
$result_orders = $conn->query($sql_orders);
$total_orders = 0;
if ($result_orders && $row = $result_orders->fetch_assoc()) {
    $total_orders = $row['total_orders'] ?? 0;
}

// find total no of products
$sql_products = "SELECT COUNT(*) AS total_products FROM product";
$result_products = $conn->query($sql_products);
$total_products = 0;
if ($result_products && $row = $result_products->fetch_assoc()) {
    $total_products = $row['total_products'] ?? 0;
}

// find total no of customers
$sql_customers = "SELECT COUNT(*) AS total_customers FROM customer";
$result_customers = $conn->query($sql_customers);
$total_customers = 0;
if ($result_customers && $row = $result_customers->fetch_assoc()) {
    $total_customers = $row['total_customers'] ?? 0;
}

// get last 3 orders
$sql_recent = "
              SELECT o.no AS order_no, c.name AS customer_name, o.status, SUM(od.quantity * p.price) AS amount
              FROM `order` o
              JOIN customer c ON o.customer_id = c.id
              JOIN order_details od ON o.no = od.order_no
              JOIN product p ON od.product_id = p.id
              GROUP BY o.no, c.name, o.status
              ORDER BY o.no DESC
              LIMIT 3
              ";
$result_recent = $conn->query($sql_recent);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sakura Stationery Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="style2.css">
</head>
<body>
    <div class="offcanvas offcanvas-start bg-menu" id="menu">
        <div class="offcanvas-header p-3 border-bottom border-black border-2">
            <h1 class="offcanvas-title text-logo3">Menu</h1>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link text-logo3" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link text-logo3" href="shop.php">Shop</a></li>
                <li class="nav-item"><a class="nav-link text-logo3" href="login.php">Sign In</a></li>
            </ul>
        </div>
    </div>

    <nav class="navbar navbar-expand-sm bg-logo fixed-top shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand" data-bs-toggle="offcanvas" href="#menu" role="button" aria-controls="menu">
                <img src="resources/sakura-logo.svg" alt="sakura-logo" width="95px">
                <strong class="text-logo2">Sakura Stationery</strong>
            </a>
            
            <div class="ms-auto">
                <ul class="navbar-nav flex-row align-items-center">
                    <li class="nav-item position-relative me-3">
                        <a class="nav-link" href="#" title="Notifications">
                            <img src="https://img.icons8.com/?size=100&id=DP3QEe2bIL0r&format=png&color=000000" width="30px" alt="bell">
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center p-0" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="https://placehold.co/30x30/14b8a6/white?text=A" class="rounded-circle me-2">
                            <span class="d-none d-sm-inline"><?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid main-content-padding">
        <div class="kpi-container mb-4">
            <div class="kpi-card">
                <div class="kpi-info">
                    <div class="metric-value">$<?php echo number_format($total_sales, 2); ?></div>
                    <div class="metric-label">Total Sales</div>
                </div>
                <div class="kpi-icon kpi-green">
                    <img src="https://img.icons8.com/?size=100&id=21259&format=png&color=000000" alt="sales icon">
                </div>
            </div>
            <div class="kpi-card">
                <div class="kpi-info">
                    <div class="metric-value"><?php echo $total_orders; ?></div>
                    <div class="metric-label">Total Orders</div>
                </div>
                <div class="kpi-icon kpi-blue">
                    <img src="https://img.icons8.com/?size=100&id=hSUoULMc0FvV&format=png&color=000000" alt="orders icon">
                </div>
            </div>
            <div class="kpi-card">
                <div class="kpi-info">
                    <div class="metric-value text-red"><?php echo $total_products; ?></div>
                    <div class="metric-label text-red">Total Products</div>
                </div>
                <div class="kpi-icon kpi-red">
                    <img src="https://img.icons8.com/?size=100&id=Sd2tYsgMJNyn&format=png&color=000000" alt="stock icon">
                </div>
            </div>
            <div class="kpi-card">
                <div class="kpi-info">
                    <div class="metric-value"><?php echo $total_customers; ?></div>
                    <div class="metric-label">Total Customers</div>
                </div>
                <div class="kpi-icon kpi-purple">
                    <img src="https://img.icons8.com/?size=100&id=UCbLbXiYwi2j&format=png&color=000000" alt="customers icon">
                </div>
            </div>
        </div>
        
        <div class="container-fluid main-content-padding">
            <div class="row g-4 mb-4 align-items-stretch"> 
                <div class="col-lg-6">
                    <div class="dashboard-box p-4">
                        <h2 class="section-heading mb-2">Add New Product</h2>
                        <p class="text-muted mb-3">Fill in all the details for the new product.</p>

                        <form action="add_product.php" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">Product Name</label>
                                <input type="text" name="name" class="form-control" placeholder="Enter product name" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Price</label>
                                <input type="number" name="price" step="0.01" class="form-control" placeholder="Enter price" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Image URL</label>
                                <input type="text" name="image" class="form-control" placeholder="Enter image path or url" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Category</label>
                                <select name="category" class="form-select" required>
                                    <option value="" disabled selected>Select a category</option>
                                    <option value="Books">Books</option>
                                    <option value="Pens">Pens</option>
                                    <option value="Stickers">Stickers</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">+ Add Product</button>
                        </form>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="dashboard-box p-4">
                        <h5 class="section-heading mb-3">Top 5 Selling Products</h5>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between">
                                <span>CAPYBARA NOTEBOOK</span>
                                <span class="badge bg-primary rounded-pill">300 Sold</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>CAPYBARA PEN</span>
                                <span class="badge bg-primary rounded-pill">250 Sold</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>CAPYBARA STICKER</span>
                                <span class="badge bg-primary rounded-pill">180 Sold</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>CAPYBARA MOTIF TOTE BAG</span>
                                <span class="badge bg-primary rounded-pill">170 Sold</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>BEAR BOOK</span>
                                <span class="badge bg-primary rounded-pill">165 Sold</span>
                            </li>
                        </ul>
                    </div>
                 </div>
            </div>
        </div>
        
        <div class="row g-4 mb-4 align-items-stretch"> 
            <div class="col-lg-6">
                <div class="dashboard-box p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="section-heading">Recent Orders</h5>
                        <button class="btn btn-sm btn-outline-secondary">View All</button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover table-sm align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Order #</th>
                                    <th>Customer</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($result_recent && $result_recent->num_rows > 0): ?>
                                    <?php while ($row = $result_recent->fetch_assoc()): ?>
                                        <tr>
                                            <td>#<?php echo htmlspecialchars($row['order_no']); ?></td>
                                            <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                                            <td>$<?php echo number_format($row['amount'], 2); ?></td>
                                            <td>
                                                <?php
                                                $status = $row['status'];
                                                if ($status === 'Paid') $badgeClass = 'bg-success';
                                                else $badgeClass = 'bg-warning';
                                                ?>
                                                <span class="badge <?php echo $badgeClass ?>"><?php echo htmlspecialchars($status); ?></span>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="4">No recent orders.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="dashboard-box p-4 d-flex flex-column"> 
                    <h5 class="section-heading mb-3">Top 5 Selling Products (Units)</h5>
                    <div class="chart-container"> 
                        <canvas id="gradePieChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
    

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            new Chart(document.getElementById("gradePieChart"), {
                type: 'pie',
                data: {
                    labels: ["CAPYBARA NOTEBOOK", "CAPYBARA PEN", "CAPYBARA STICKER", "CAPYBARA MOTIF TOTE BAG", "BEAR BOOK"],
                    datasets: [{
                        data: [1200, 950, 810, 750, 620],
                        backgroundColor: ["#4a6cf7","#28d18e","#f7b64a","#f8b30a","#ff6b6b"]
                    }]
                },
                options: { 
                    responsive: true, 
                    maintainAspectRatio: false, 
                    plugins: { 
                        legend: { position: 'bottom' } 
                    } 
                }
            });
        });
    </script>
</body>
</html>