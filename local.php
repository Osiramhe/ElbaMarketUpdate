<?php
include "db-conn.php";
start_secure_session();

 $outcost = "";

if (isset($_POST["state"])){
    $state = $_POST["state"];
    if (!is_string($state) || $state === ''){
        die('Error');
    }
    $sqlState = "SELECT * FROM states WHERE name= ?";
    $sqlStateParams = array($state);
    $resultState = db_query($conn, $sqlState, $sqlStateParams);

    if ($resultState->num_rows > 0) {
        // output data of each row
        while($rowState = $resultState->fetch_assoc()) {
            $state_id = $rowState["state_id"];
            $sqlCost = "SELECT * FROM locals WHERE state_id = ?";
            $sqlCostParams = array($state_id);
            
            $resultCost = db_query($conn, $sqlCost, $sqlCostParams);

            if ($resultCost->num_rows > 0) {
                // output data of each row
                while($rowCost = $resultCost->fetch_assoc()) {
                        $outcost .= '
                            <option value = "'.e($rowCost["local_name"]).'">'.e($rowCost["local_name"]).'</option>
                        ';
                }
            } else {
                echo "0 results";
            }
        }
    } else {
        echo "0 results";
    }
    echo $outcost;
}
?>