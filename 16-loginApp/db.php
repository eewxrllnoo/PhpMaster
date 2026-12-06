<?php

// $conn = mysqli_connect(hostname: "localhost", username: "root", password: "", database: "login_app");

// if ($conn) {
//     echo "Connected";
// } else {
//     echo "Not connected" . mysqli_connect_error();


$conn = mysqli_connect("localhost", "root", "", "login_app");
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8mb4");
// REMOVE the "Connected" echo!
?>
}
