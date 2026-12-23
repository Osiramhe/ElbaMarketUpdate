<?php
include "db-conn.php";
start_secure_session();
// define variables and set to empty values
$nameErr = $passwordErr =  "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST["name"])) {
        $nameErr = "Name is required";
    } else {
        $name = test_input($_POST["name"]);
        
    }
    if (empty($_POST["password"])) {
        $passwordErr = "Password is required";
    } else {
        require_csrf();
        $password2 = trim($_POST["password"]);
        $name2 = isset($_POST["name"]) ? trim($_POST["name"]) : "";
        $admin = null;
        $resultCheck = db_query($conn, "SELECT * FROM admin WHERE name = ? OR name = ?", array($name2, test_input($name2)));
        while ($resultCheck && ($row = $resultCheck->fetch_assoc())) {
            $stored = (string) $row["password"];
            $info = password_get_info($stored);
            if (!empty($info["algo"])) {
                $valid = password_verify($password2, $stored) || password_verify(test_input($password2), $stored);
            } else {
                // Older rows hold the password in plain text: check it once, then replace it with a hash.
                $valid = $stored !== "" && (hash_equals($stored, $password2) || hash_equals($stored, test_input($password2)));
                if ($valid) {
                    db_query($conn, "UPDATE admin SET password = ? WHERE id = ?", array(password_hash($password2, PASSWORD_DEFAULT), $row["id"]));
                    $check = db_query($conn, "SELECT password FROM admin WHERE id = ?", array($row["id"]));
                    $saved = $check ? $check->fetch_assoc() : null;
                    if (!$saved || !password_verify($password2, $saved["password"])) {
                        // The column is too short for a hash (needs VARCHAR(255)): do not lock the admin out.
                        db_query($conn, "UPDATE admin SET password = ? WHERE id = ?", array($stored, $row["id"]));
                        error_log("admin.password must be VARCHAR(255) so passwords can be hashed");
                    }
                }
            }
            if ($valid) {
                $admin = $row;
                break;
            }
        }
        if ($admin) {
            session_regenerate_id(true);
            $_SESSION["welcome"] = "Welcome to ELBAMARKET";
            $_SESSION["welcome2"] = "";
            $_SESSION["AdminName"] = $admin["name"];
            $_SESSION["AdminId"] = $admin["id"];
            header("Location:adminProduct.php");
            exit;
        }
        $passwordErr = "Incorrect details. Check your username or password";
        
    }
    
    
}

function test_input($data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;
}
?>  
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Admin || ElbaMarket</title>

    <!-- Bootstrap Core CSS -->
    <link href="../vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <!-- MetisMenu CSS -->
    <link href="../vendor/metisMenu/metisMenu.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="../dist/css/sb-admin-2.css" rel="stylesheet">

    <!-- Custom Fonts -->
    <link href="../vendor/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

</head>

<body>

    <div class="container">
        <div class="row">
            <div class="col-md-4 col-md-offset-4">
                <div class="login-panel panel panel-default">
                    <div class="panel-heading">
                        <h3 class="panel-title">Please Sign In</h3>
                    </div>
                    <div class="panel-body">
                        <form role="form" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post" enctype="multipart/form-data">
<?php echo csrf_field(); ?>
                            <fieldset>
                                <div class="form-group">
                                    <input class="form-control" placeholder="Username" name="name" type="text" autofocus required>
                                    <span>
                                        <?php
                                             echo $nameErr;
                                        ?>
                                    </span>
                                </div>
                                <div class="form-group">
                                    <input class="form-control" placeholder="Password" name="password" type="password" value="" required>
                                    <div class="text-danger">
                                        <?php
                                             echo $passwordErr;
                                        ?>
                                    </div>
                                </div>
                                <!-- Change this to a button or input when using this as a form -->
                                <button name="submit" class="btn btn-lg btn-success btn-block" type="submit">Login</button>
                            </fieldset>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- jQuery -->
    <script src="../vendor/jquery/jquery.min.js"></script>

    <!-- Bootstrap Core JavaScript -->
    <script src="../vendor/bootstrap/js/bootstrap.min.js"></script>

    <!-- Metis Menu Plugin JavaScript -->
    <script src="../vendor/metisMenu/metisMenu.min.js"></script>

    <!-- Custom Theme JavaScript -->
    <script src="../dist/js/sb-admin-2.js"></script>

</body>

</html>
