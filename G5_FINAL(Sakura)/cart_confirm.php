<?php
session_start();
include 'db.php';

if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit();
}

$customer_id = (int)$_SESSION['customer_id'];

// Read JSON cart data from request body
$input = file_get_contents("php://input");
$cart = json_decode($input, true);

if (empty($cart) || !is_array($cart)) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Cart is empty or invalid"]);
    exit();
}

$order_date = date('Y-m-d');

// Insert order
$sql = "INSERT INTO `order` (date, customer_id, status) VALUES (?, ?, 'Pending')";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $order_date, $customer_id);
$stmt->execute();

$order_no = $stmt->insert_id; // use this consistently

// Insert order items
$sqlDetail = "INSERT INTO order_details (order_no, product_id, quantity) VALUES (?, ?, ?)";
$stmtDetail = $conn->prepare($sqlDetail);

foreach ($cart as $item) {
    $product_id = (int)$item['id'];
    $quantity   = (int)$item['quantity'];
    $stmtDetail->bind_param("iii", $order_no, $product_id, $quantity);
    $stmtDetail->execute();
}

// Respond with JSON for JS redirect
echo json_encode(["success" => true, "order_no" => $order_no]);
exit();
?>