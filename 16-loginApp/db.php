<?php

$conn = mysqli_connect(hostname: "localhost", username: "root", password: "", database: "login_app");

if ($conn) {
    echo "Connected";
} else {
    echo "Not connected" . mysqli_connect_error();
}
