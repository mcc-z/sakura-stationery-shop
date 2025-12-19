<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_signin.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $price = trim($_POST['price']);
    $image = trim($_POST['image']);
    $category = trim($_POST['category']);

    $sql = "INSERT INTO product(name, price, image, category) VALUES(?,?,?,?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('sdss', $name, $price, $image, $category);

    if ($stmt->execute()) {
        echo "Product successfully added!";
        header("Location: administration.php");
        exit();
    }
    else {
        echo "ERROR! " . $conn->error;
    }
}
?>