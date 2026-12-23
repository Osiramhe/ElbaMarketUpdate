<?php require_once __DIR__ . "/auth.php"; ?>
<?php
include "db-conn.php";
require_csrf();
$sqlKg = "SELECT * FROM adddelivery";
$resultKg = $conn->query($sqlKg);

if ($resultKg->num_rows > 0) {
    // output data of each row
    while($rowKg = $resultKg->fetch_assoc()) {
        /// Check if kg exists in kilo table
        $idKilo = $rowKg["kilo"];
        $sqlKilo = "SELECT * FROM kilo WHERE kilo = ?";
        $sqlKiloParams = array($idKilo);
        $resultKilo = db_query($conn, $sqlKilo, $sqlKiloParams);

        if ($resultKilo->num_rows <= 0) { 
            
            $sqlAdd = "INSERT INTO kilo (kilo)
            VALUES (?)";
            $sqlAddParams = array($idKilo);

            if (db_query($conn, $sqlAdd, $sqlAddParams) === TRUE) {
                echo "New record created successfully";
                header("Location:adminProduct.php? Successful");
            } else {
                echo "Something went wrong. Please try again later.";
                header("Location:adminProduct.php? Successful");
            }
            
        } else {
            echo "0 results";
            header("Location:adminProduct.php? Successful");
        }
        
        
    }
} else {
    echo "0 results";
}
$conn->close();

?>