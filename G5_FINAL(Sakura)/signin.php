<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["login_email"];
    $password = $_POST["login_password"];

    $sql = "SELECT * FROM `customer` WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();

        if ($password === $row['password']) {
            $_SESSION["customer_id"] = $row["id"];
            $_SESSION["customer_name"] = $row["name"];

            header("Location: shop.php");
            exit();
        } else {
            echo "<script>alert('Wrong Password'); history.back();</script>";
        }
    } else {
        echo "<script>alert('Email not found'); history.back();</script>";
    }
}
?>