<?php
require "db-conn.php";
start_secure_session();

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST["id"], $_POST["num-product1"])) {
    http_response_code(400);
    die("Bad request");
}
if (update_cart_line($conn, $_POST["id"], $_POST["num-product1"]) !== true) {
    echo "Something went wrong. Please try again later.";
}
