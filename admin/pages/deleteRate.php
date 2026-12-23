<?php
require_once __DIR__ . "/auth.php";
include "db-conn.php";
require_csrf();
$id = $_GET["id"];
// sql to delete a record
$sql = "DELETE FROM adddelivery WHERE id=?";
$sqlParams = array($id);
if (db_query($connProduce, $sql, $sqlParams)) {
    echo "Record deleted successfully";
    header("Location:addDeliveryRate.php");
} else {
    echo "Something went wrong. Please try again later.";
}

mysqli_close($conn);

?>