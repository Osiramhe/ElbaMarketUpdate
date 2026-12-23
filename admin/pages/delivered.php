<?php
require_once __DIR__ . "/auth.php";
include "db-conn.php";
require_csrf();
$id=$_GET["id"];
$sqlDelivered = "UPDATE delivery SET delivered = 'Yes' WHERE delivery_id = ?";
$sqlDeliveredParams = array($id);
if (db_query($conn, $sqlDelivered, $sqlDeliveredParams) === TRUE){
    header("Location:latestOrder.php: Delivered Successfully");
}else{
    echo "Something went wrong. Please try again later.";
}


?>