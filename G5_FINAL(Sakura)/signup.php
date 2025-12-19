<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $address = $_POST['address'] ?? '';
    $email = $_POST['signup_email'] ?? '';
    $password = $_POST['signup_password'] ?? '';

    if ($name && $phone && $address && $email && $password) {
        $sql = "INSERT INTO customer (name, phone, address, email, password)
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('sssss', $name, $phone, $address, $email, $password);

        if($stmt->execute()) {
            header("Location: login.php");
            exit();
        }
        else {
            echo "ERROR! There's an issue with the database: " . $conn->error;
        }
    } else {
        echo "Please fill in all fields.";
    }
}

$conn->close();
?>
