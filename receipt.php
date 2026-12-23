<?php
require "db-conn.php";
function test_input($data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;
}
start_secure_session();
//Refill category database
$sqlGenre1 = "SELECT * FROM farmproduce";
$resultGenre1 = $conn->query($sqlGenre1);

if ($resultGenre1->num_rows > 0) {
    // output data of each row
    while($rowGenre1 = $resultGenre1->fetch_assoc()) {
        $genre1 = $rowGenre1["category"];
        // check if the category already exist in category database
        $sqlGenre1New = "SELECT * FROM category WHERE category_name = ?";
        $sqlGenre1NewParams = array($genre1);
        $resultGenre1New = db_query($conn, $sqlGenre1New, $sqlGenre1NewParams);
        if ($resultGenre1New->num_rows > 0) {
            
        }else{
            $sqlInsertGenre1 = "INSERT INTO category (category_name,category_value)
            VALUES (?,?)";
            $sqlInsertGenre1Params = array($genre1, $genre1);

            if (db_query($conn, $sqlInsertGenre1, $sqlInsertGenre1Params) === TRUE) {
            } else {
            }
        }
    }
} else {
}

/* fillCategory */
function fillCategory ($conn){
    $outputGenres = '';
    $sql = "SELECT * FROM category ORDER BY category_name ASC";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // output data of each row
        $incr =2;
        $outputGenres .= '
            <button class="txt-m-104 cl9 hov2 trans-04 p-rl-27 p-b-10 how-active1" data-filter="*">
                All Products
            </button>
        ';
        while($row = $result->fetch_assoc()) {

            $outputGenres .= '
                <button class="txt-m-104 cl9 hov2 trans-04 p-rl-27 p-b-10" data-filter=".'.e($row["category_value"]).'">
                    '.e($row["category_name"]).'
                </button>
            ';
            $incr ++;
        }
    } else {
    }
    return $outputGenres;
}


/* fillproduct */
function fillProduct ($conn){
    $outputGenres = '';
    $sql = "SELECT * FROM farmproduce LIMIT 8";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // output data of each row
        $incr =2;
        while($row = $result->fetch_assoc()) {

            $outputGenres .= '
                <div class="col-sm-6 col-md-4 col-lg-3 p-b-75 isotope-item fruit-juic-fill '.e($row["category"]).'">
                    <!-- Block1 -->
                    <div class="block1">
                        <div class="block1-bg wrap-pic-w bo-all-1 bocl12 hov3 trans-04">
                            <img src="admin/pages/uploads/'.e($row["image"]).'" alt="IMG" class="p-img">

                            <div class="block1-content flex-col-c-m p-b-46">
                                <a href="product-single.php?id='.e($row['product_id']).'" class="txt-m-103 cl3 txt-center hov-cl10 trans-04 js-name-b1">
                                    '.e($row["name"]).'
                                </a>

                                <span class="block1-content-more txt-m-104 cl9 p-t-21 trans-04" style="font-weight:600;color:white">
                                    &#8358 '.e($row['price']).' per '.e($row['packaging']).'kg
                                </span>

                                <div class="block1-wrap-icon flex-c-m flex-w trans-05">
                                    <a href="product-single.php?id='.e($row['product_id']).'" class="block1-icon flex-c-m wrap-pic-max-w">
                                        <img src="images/icons/icon-view.png" alt="ICON">
                                    </a>

                                    <a href="#" class="block1-icon flex-c-m wrap-pic-max-w js-addcart-b1">
                                        <img src="images/icons/icon-cart.png" alt="ICON">
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>	
                </div>
            ';
            $incr ++;
        }
    } else {
    }
    return $outputGenres;
}

/* fillVegetableSpecial */
function fillVegSpecial ($conn){
    $outputGenres = '';
    $sql = "SELECT * FROM farmproduce WHERE category = 'Vegetables' LIMIT 3";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // output data of each row
        $incr =2;
        while($row = $result->fetch_assoc()) {

            $outputGenres .= '
                <!-- item product2 -->
                <a href="product-single.php?id='.e($row['product_id']).'" class="flex-w flex-str size-h-1 bo-all-1 bocl12 hov3 trans-04 m-b-30">
                    <div class="size-w-6 flex-c-m wrap-pic-max-s">
                        <img src="admin/pages/uploads/'.e($row["image"]).'" alt="IMG" class="ps-img">
                    </div>

                    <div class="size-w-7 flex-col-m p-l-30 p-tb-15 p-r-15 p-l-0-ssm">
                        <span class="txt-m-103 cl3">
                            '.e($row["name"]).'
                        </span>

                        <div class="how-line1 m-t-14 m-b-19"></div>

                        <span class="txt-m-104 cl9">
                            &#8358 '.e($row['price']).' per '.e($row['packaging']).'kg
                        </span>
                    </div>
                </a>
            ';
            $incr ++;
        }
    } else {
    }
    return $outputGenres;
}

/* fillTuberSpecial */
function fillTubSpecial ($conn){
    $outputGenres = '';
    $sql = "SELECT * FROM farmproduce WHERE category = 'Tubers' LIMIT 3";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // output data of each row
        $incr =2;
        while($row = $result->fetch_assoc()) {

            $outputGenres .= '
                <!-- item product2 -->
                <a href="product-single.php?id='.e($row['product_id']).'" class="flex-w flex-str size-h-1 bo-all-1 bocl12 hov3 trans-04 m-b-30">
                    <div class="size-w-6 flex-c-m wrap-pic-max-s">
                        <img src="admin/pages/uploads/'.e($row["image"]).'" alt="IMG" class="ps-img">
                    </div>

                    <div class="size-w-7 flex-col-m p-l-30 p-tb-15 p-r-15 p-l-0-ssm">
                        <span class="txt-m-103 cl3">
                            '.e($row["name"]).'
                        </span>

                        <div class="how-line1 m-t-14 m-b-19"></div>

                        <span class="txt-m-104 cl9">
                            &#8358 '.e($row['price']).' per '.e($row['packaging']).'kg
                        </span>
                    </div>
                </a>
            ';
            $incr ++;
        }
    } else {
    }
    return $outputGenres;
}

/* fillGrainsSpecial */
function fillGrainsSpecial ($conn){
    $outputGenres = '';
    $sql = "SELECT * FROM farmproduce WHERE category = 'Grains' LIMIT 3";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // output data of each row
        $incr =2;
        while($row = $result->fetch_assoc()) {

            $outputGenres .= '
                <!-- item product2 -->
                <a href="product-single.php?id='.e($row['product_id']).'" class="flex-w flex-str size-h-1 bo-all-1 bocl12 hov3 trans-04 m-b-30">
                    <div class="size-w-6 flex-c-m wrap-pic-max-s">
                        <img src="admin/pages/uploads/'.e($row["image"]).'" alt="IMG" class="ps-img">
                    </div>

                    <div class="size-w-7 flex-col-m p-l-30 p-tb-15 p-r-15 p-l-0-ssm">
                        <span class="txt-m-103 cl3">
                            '.e($row["name"]).'
                        </span>

                        <div class="how-line1 m-t-14 m-b-19"></div>

                        <span class="txt-m-104 cl9">
                            &#8358 '.e($row['price']).' per '.e($row['packaging']).'kg
                        </span>
                    </div>
                </a>
            ';
            $incr ++;
        }
    } else {
    }
    return $outputGenres;
}

//Count vegetables
function count_veg ($conn){
    $output = '';
    //$user_id = $_SESSION["user_id"];
    $sqlUpload = "SELECT count(category) FROM farmproduce WHERE category = 'Vegetables'";
    $resultUpload = $conn->query($sqlUpload);
    while ($row = mysqli_fetch_array($resultUpload)){
        $output .= $row["count(category)"];
    }
    return $output;
}

//Count fruits
function count_fruits ($conn){
    $output = '';
    //$user_id = $_SESSION["user_id"];
    $sqlUpload = "SELECT count(category) FROM farmproduce WHERE category = 'Fruits'";
    $resultUpload = $conn->query($sqlUpload);
    while ($row = mysqli_fetch_array($resultUpload)){
        $output .= $row["count(category)"];
    }
    return $output;
}

//Count tubers
function count_tub ($conn){
    $output = '';
    //$user_id = $_SESSION["user_id"];
    $sqlUpload = "SELECT count(category) FROM farmproduce WHERE category = 'Tubers'";
    $resultUpload = $conn->query($sqlUpload);
    while ($row = mysqli_fetch_array($resultUpload)){
        $output .= $row["count(category)"];
    }
    return $output;
}

//Count spices
function count_spices ($conn){
    $output = '';
    //$user_id = $_SESSION["user_id"];
    $sqlUpload = "SELECT count(category) FROM farmproduce WHERE category = 'Spices'";
    $resultUpload = $conn->query($sqlUpload);
    while ($row = mysqli_fetch_array($resultUpload)){
        $output .= $row["count(category)"];
    }
    return $output;
}


/* End PHP Script */
?>

<?php
// Only process POST reqeusts.
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["id"], $_POST["num-product1"])) {
    if (update_cart_line($conn, $_POST["id"], $_POST["num-product1"]) !== true) {
        echo "Something went wrong. Please try again later.";
    }
}
?>

<!-- Cart PHP Script -->
<?php
function fillCart ($conn){
    $outputGenres = '';
    // -- Whose cart is this?
    $ip = cart_owner();
    $sql = "SELECT * FROM addCart WHERE address = ?";
    $sqlParams = array($ip);
    $result = db_query($conn, $sql, $sqlParams);
    $total =0;
    if ($result->num_rows > 0) {
        // output data of each row
        while($row = $result->fetch_assoc()) {
            $beat_id = $row["p_id"];
            $sqlImage = "SELECT * FROM farmproduce WHERE product_id = ?";
            $sqlImageParams = array($beat_id);
            $resultImage = db_query($conn, $sqlImage, $sqlImageParams);

            if ($resultImage->num_rows > 0) {
                // output data of each row
                while($rowImage = $resultImage->fetch_assoc()) {
                    $image = $rowImage["image"];
                }
            }
            $outputGenres .= '
							<div class="flex-w flex-str m-b-25">
								<div class="size-w-15 flex-w flex-t">
									<a href="product-single.php" class="wrap-pic-w bo-all-1 bocl12 size-w-16 hov3 trans-04 m-r-14">
										<img src="admin/pages/uploads/'.e($image).'" alt="PRODUCT">
									</a>

									<div class="size-w-17 flex-col-l">
										<a href="product-single.php" class="txt-s-108 cl3 hov-cl10 trans-04">
											'.e($row["p_name"]).'
										</a>

										<span class="txt-s-101 cl9">
											&#8358 '.e($row["price"]).'
										</span>

										<span class="txt-s-109 cl12">
											x'.e($row["quantity"]).'
										</span>
									</div>
								</div>

								<div class="size-w-14 flex-b">
									<button class="lh-10">
										<img src="images/icons/icon-close.png" alt="CLOSE">
									</button>
								</div>
							</div>
            ';
        }
    } else {
    }
    return $outputGenres;

}

//fillCart2 table
function fillCart2 ($conn){
    $outputGenres = '';
    // -- Whose cart is this?
    $ip = cart_owner();
    $sql = "SELECT * FROM addCart WHERE address = ?";
    $sqlParams = array($ip);
    $result = db_query($conn, $sql, $sqlParams);
    $total =0;
    if ($result->num_rows > 0) {
        // output data of each row
        while($row = $result->fetch_assoc()) {
            $beat_id = $row["p_id"];
            $sqlImage = "SELECT * FROM farmproduce WHERE product_id = ?";
            $sqlImageParams = array($beat_id);
            $resultImage = db_query($conn, $sqlImage, $sqlImageParams);

            if ($resultImage->num_rows > 0) {
                // output data of each row
                while($rowImage = $resultImage->fetch_assoc()) {
                    $image = $rowImage["image"];
                }
            }
            $outputGenres .= '
						<tr class="table_row">
                            <form method="POST" enctype="multipart/form-data" action="';$outputGenres .=  htmlspecialchars($_SERVER["PHP_SELF"]); $outputGenres .= '">
							<td class="column-1">
								<div class="flex-w flex-m">
									<div class="wrap-pic-w size-w-50 bo-all-1 bocl12 m-r-30">
										<img src="admin/pages/uploads/'.e($image).'" alt="IMG">
									</div>

									<span>
										'.e($row["p_name"]).'
									</span>
								</div>
							</td>
							<td class="column-2">
								&#8358 '.$row["price"] / $row["quantity"].'
							</td>
							<td class="column-3">
								<div class="wrap-num-product flex-w flex-m bg12 p-rl-10">
									<div class="btn-num-product-down flex-c-m fs-29"></div>

									<input class="txt-m-102 cl6 txt-center num-product" type="number"  name="num-product1" value="'.e($row["quantity"]).'">

									<div class="btn-num-product-up flex-c-m fs-16"></div>
								</div>
							</td>
							<td class="column-4">
								<div class="flex-w flex-sb-m">
									<span>
										&#8358
                                        <span>
                                            '.e($row["price"]).'
                                        </span>
									</span>

									<div class="fs-15 hov-cl10 pointer">
										<a href="deleteMainCart.php?id='.e($row["id"]).'" class="fa fa-times"></a>
									</div>
                                    <div class="fs-15 hov-cl10 pointer">
                                        <input type="text" name="id" style="display:none;" value="'.e($row["id"]).'">
										<button type="submit" class=" text-danger fa fa-edit"></button>
									</div>
								</div>
							</td>
                            </form>
						</tr>
            ';
        }
    } else {
    }
    return $outputGenres;

}

//Total prices
function total ($conn){
    $outputGenres = '';
    // -- Whose cart is this?
    $ip = cart_owner();
    $sql = "SELECT SUM(price) FROM addCart WHERE address = ?";
    $sqlParams = array($ip);
    $result = db_query($conn, $sql, $sqlParams);
    if ($result->num_rows > 0) {
        // output data of each row
        while($row = $result->fetch_assoc()) {
            $outputGenres .= $row["SUM(price)"];
        }
    } else {
    }
    return $outputGenres;

}
//Count all cart
function count_cart ($conn){
    $output = '';
    // -- Whose cart is this?
    $ip = cart_owner();
    $sqlBeat = "SELECT count(p_name) FROM addcart WHERE address = ?";
    $sqlBeatParams = array($ip);
    $resultBeat = db_query($conn, $sqlBeat, $sqlBeatParams);
    while ($row = mysqli_fetch_array($resultBeat)){
        $output .= $row["count(p_name)"];
    }
    return $output;
}
?>
<?php
$delivery_id = $_SESSION["delivery_id"];
$sql = "SELECT * FROM delivery WHERE delivery_id = ?";
$sqlParams = array($delivery_id);
$result = db_query($conn, $sql, $sqlParams);
$total =0;
if ($result->num_rows > 0) {
    // output data of each row
    while($row = $result->fetch_assoc()) {
        $_SESSION["E_name"] = $row["product_name"];
        $_SESSION["E_quantity"] = $row["quantity"];
        $_SESSION["E_price"] = $row["price"];
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <title>Receipt || ElbaMarket</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
<!--===============================================================================================-->	
	<link rel="icon" type="image/png" href="images/icons/elba.png"/>
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/bootstrap/css/bootstrap.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="fonts/font-awesome-4.7.0/css/font-awesome.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="fonts/linearicons-v1.0.0/icon-font.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/animate/animate.css">
<!--===============================================================================================-->	
	<link rel="stylesheet" type="text/css" href="vendor/css-hamburgers/hamburgers.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/animsition/css/animsition.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/select2/select2.min.css">
<!--===============================================================================================-->	
	<link rel="stylesheet" type="text/css" href="vendor/daterangepicker/daterangepicker.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/slick/slick.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/lightbox2/css/lightbox.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/perfect-scrollbar/perfect-scrollbar.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/noui/nouislider.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="css/util.css">
	<link rel="stylesheet" type="text/css" href="css/main.css">
<!--===============================================================================================-->
    
    

<!--===============================================================================================-->	
	<script src="vendor/jquery/jquery-3.7.1.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/animsition/js/animsition.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/bootstrap/js/popper.js"></script>
	<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/select2/select2.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/daterangepicker/moment.min.js"></script>
	<script src="vendor/daterangepicker/daterangepicker.js"></script>
<!--===============================================================================================-->
	<script src="vendor/slick/slick.min.js"></script>
	<script src="js/slick-custom.js"></script>
<!--===============================================================================================-->
	<script src="vendor/parallax100/parallax100.js"></script>
<!--===============================================================================================-->
	<script src="vendor/lightbox2/js/lightbox.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/isotope/isotope.pkgd.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/sweetalert/sweetalert.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/noui/nouislider.min.js"></script>
<!--===============================================================================================-->
    <style>
        .shadow{
            box-shadow: 5px 5px 5px 5px #b2acac;
            margin-top: 2em;
        }
    </style>

</head>

<body>
	<!-- Header -->
	<?php include "header.php" ?>
    <div class="container shadow" style="width:800px;margin-bottom:3em;">
        <div class="row" >
            <h2 class="col-sm-8 text-uppercase" style="font-weight:bolder;margin-top:.5em">Delivery receipt</h2>
            <div class="col-sm-4">
                <div class="row">
                    <div class="col-sm-12 p-2" style="font-weight:bold">
                        Receipt No: <?php echo e($_SESSION["delivery_id"]); ?>
                    </div>
                    <div class="col-sm-12 p-2" style="font-weight:bold">
                        Date: <?php echo e($_SESSION["date"]); ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-6">
                <h2><img src="images/icons/elba.png" width="140px" height="140px" class="ml-5"></h2>
                <h6 class="ml-5" style="font-weight:bold">Office 008, Furniture Plaza, AB, 2 Constitution Rd</h6>
                <h6 class="ml-5" style="font-weight:bold">Kaduna State, Nigeria</h6>
                <h6 class="ml-5" style="font-weight:bold"><i>+234 8185324897<br>+234 8174265864</i></h6>
            </div>
            <div class="col-sm-6 text-left mt-5">
                <h2 class="text-uppercase mt-5" style="font-weight:bold">Pickup details</h2>
                <h6 style="font-weight:bold" class="p-1">Name: <?php echo e($_SESSION["d_name"]); ?></h6>
                <h6 style="font-weight:bold" class="p-1">Address: <?php echo e($_SESSION["d_home"]); ?></h6>
                <h6 style="font-weight:bold" class="p-1">Phone No. <?php echo e($_SESSION["d_phone"]); ?></h6>
            </div>
        </div>
        <div class="row mt-4">
            <h3 style="font-weight:bold" class="ml-5 mt-5">Receipt for
                Food Items worth &#8358 <?php echo e($_SESSION['totalCost']); ?>
            </h3>
            <div class="wrap-table-shopping-cart" style="font-weight:bold;width:80%;margin:0 auto" >
            
                <table class="table-shopping-cart">
                    <tr class="">
                        <th>Name</th>
                        <th>Qty</th>
                        <th>Price</th>
                    </tr>
                    <tr>
                        <td>
                            <?php echo e($_SESSION["E_name"]); ?>
                        </td>
                        <td>
                            <?php echo e($_SESSION["E_quantity"]); ?>
                        </td>
                        <td>
                            <?php echo "&#8358". $_SESSION["E_price"]; ?>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    
    </div>
    <!-- /#wrapper -->
	<!-- Footer -->
	<?php include "footer.php" ?>
</body>
	<script src="js/main.js"></script>

</html>
