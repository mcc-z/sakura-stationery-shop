<?php
session_start();
include 'db.php';

if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $order_no    = (int)$_POST['order_no'];
    $customer_id = (int)$_SESSION['customer_id'];
    $method      = isset($_POST['method']) ? $_POST['method'] : '';

    // Verify that the order belongs to this customer
    $sql = "SELECT * FROM `order` WHERE no=? AND customer_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $order_no, $customer_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        // Update order status
        $sqlUpdate = "UPDATE `order` SET status='Paid' WHERE no=?";
        $stmtUpdate = $conn->prepare($sqlUpdate);
        $stmtUpdate->bind_param("i", $order_no);
        $stmtUpdate->execute();

        // Redirect with method info
        header("Location: shop.php?order_no={$order_no}&paid={$method}");
        exit();
    } else {
        die("Invalid order.");
    }
}
?>