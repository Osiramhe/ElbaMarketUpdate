<?php
include "db-conn.php";
start_secure_session();

 $outcost = "";
$kg = isset($_SESSION["E_kg"]) ? $_SESSION["E_kg"] : "";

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
            $geopolitical = $rowState["geopolitical"];
            $sqlCost = "SELECT * FROM adddelivery WHERE geopolitical = ? AND kilo = ?";
            $sqlCostParams = array($geopolitical, $kg);
            
            $resultCost = db_query($conn, $sqlCost, $sqlCostParams);

            if ($resultCost->num_rows > 0) {
                // output data of each row
                while($rowCost = $resultCost->fetch_assoc()) {
                    $deliveryCost = $rowCost["cost"];
                    $cart = $_SESSION["E_cart"];
                    $sub = $_SESSION["E_sub"];
                    $quan = $_SESSION["E_quantity"];
                    $deliveryCost = $quan * $deliveryCost;
                    $total =$deliveryCost + $sub;
                    $_SESSION["newTotal"] = $total;
                    
                    $sqlProduce = "UPDATE cart SET delivery_cost=?, total = ? WHERE cart_id=?";
                    $sqlProduceParams = array($deliveryCost, $total, $cart);
                    $result = db_query($conn, $sqlProduce, $sqlProduceParams);
                        $outcost .= '

                            <li><p class="strong">product</p><p class="strong">details (#)</p></li>
                            <li><p>'.e($_SESSION["E_name"]).'</p><p>'.e($_SESSION["E_price"]).' per '.$kg.' kg</p></li>
                            <li><p class="strong">cart subtotal</p><p class="strong">'.e($_SESSION["E_sub"]).'</p></li>
                            <li><p class="strong">cart quantity</p><p class="strong">'.e($_SESSION["E_quantity"]).'</p></li>
                            <li><p class="strong">cart delivery cost</p><p class="strong">'.$deliveryCost.'</p></li>
                            <li><p class="strong"> total</p><p class="strong">' .$total.'</p></li>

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