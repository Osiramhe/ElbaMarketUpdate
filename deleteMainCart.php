<?php
require "db-conn.php";
start_secure_session();
$id = isset($_GET['id']) ? $_GET['id'] : '';

// Visitors can only remove lines from their own cart.
if (db_query($conn, "DELETE FROM addcart WHERE id = ? AND address = ?", array($id, cart_owner())) === true) {
    header("Location:shop-cart.php?Deleted successfully");
} else {
    echo "Something went wrong. Please try again later.";
}
