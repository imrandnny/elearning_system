<?php
$conn = new mysqli("localhost:3306", "dothatcc_group_pro1_dbuser", "Asyrif123_", "dothatcc_group_pro1");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

?>