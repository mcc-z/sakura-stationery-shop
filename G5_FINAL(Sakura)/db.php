<?php
    $conn = new mysqli("localhost", "root", "", "sakura_stationery");
    if($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
?>