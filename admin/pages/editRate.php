<?php
require_once __DIR__ . "/auth.php";
    include "db-conn.php";
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        header("Location:addDeliveryRate.php");
        exit;
    }
    $geopolitical = $_POST["geopolitical"];

    $id =  $_POST["ID"];
    $kilo =  $_POST["kilo"];
    $cost =  $_POST["cost"];
$sqlProduce = "UPDATE adddelivery SET kilo=?, geopolitical=?, cost=? WHERE id=?";
$sqlProduceParams = array($kilo, $geopolitical, $cost, $id);
if (db_query($conn, $sqlProduce, $sqlProduceParams) === TRUE) {
    echo "Record updated successfully";
    header("Location:addDeliveryRate.php?Edited successfully");
} else {
    echo "Something went wrong. Please try again later.";
}






$conn->close();
?>