<?php require_once __DIR__ . "/auth.php"; ?>
<?php
include "db-conn.php";
require_csrf();
$sqlKilo = "SELECT * FROM kilo";
$resultKilo = $conn->query($sqlKilo);

if ($resultKilo->num_rows > 0) { 
    while($rowKilo = $resultKilo->fetch_assoc()) {
        $id = $rowKilo["id"];
        $sql = "DELETE FROM kilo WHERE id = ?";
        $sqlParams = array($id);
        if (db_query($conn, $sql, $sqlParams) === TRUE) {
            echo "New record created successfully";
            header("Location:addDeliveryRate.php? Successful");
        } else {
            echo "Something went wrong. Please try again later.";
            header("Location:addDeliveryRate.php? Unsuccessful");
        }
    }
}


?>