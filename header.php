<?php
include_once("dbc/dbcon.php");
date_default_timezone_set('Asia/Kolkata');
ob_start();
session_start();
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}
setcookie("error", "9", time() - 578977, "/");
// setcookie("error", "9", time() - 5, "/");
$url = $_SERVER['REQUEST_URI'];
$parsed_url = parse_url($url);
$url1 = $parsed_url['path'];
$parts = explode("/", $url1);
$current_time = date("Y-m-d H:i:s");
$query = "UPDATE offers SET status='Inactive' WHERE NOT ('$current_time' BETWEEN start_date AND end_date)";

mysqli_query($con, $query);
$query = "UPDATE offers SET status='Active' WHERE ('$current_time' BETWEEN start_date AND end_date)";

mysqli_query($con, $query);
$delete_query = "DELETE FROM password_token WHERE expires_at < '$current_time'";
mysqli_query($con, $delete_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <!-- Basic -->
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <!-- Mobile Metas -->
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <!-- Site Metas -->
  <link rel="icon" href="assets/images/favicon.png" type="image/gif" />
  <meta name="keywords" content="" />
  <meta name="description" content="" />
  <meta name="author" content="" />

  <title>Library System</title>
  <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.css" />
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <script src="assets/js/bootstrap.min.js"></script>
  <link href="assets/css/font-awesome.min.css" rel="stylesheet" />
  <link href="assets/css/style.css" rel="stylesheet" />
  <link href="assets/css/responsive.css" rel="stylesheet" />
  <link rel="stylesheet" href="assets/fontawesome/css/all.css">
  <script src="assets/js/jquery-3.7.1.min.js"></script>
  <script src="assets/js/jquery.validate.js"></script>
  <script src="assets/js/additional-methods.js"></script>
  <!-- <script src="assets/js/jquery-3.4.1.min.js"></script> -->
  <script src="assets/js/bootstrap.bundle.min.js"></script>

</head>   
<?php
 if (isset($_SESSION['admin'])) {
    ?>
    <script>
        window.location.href = "admin/index.php";
    </script>
    <?php
?>
<!-- <script>
    window.location.href = "admin/index.php";
</script> -->
<?php
}else if (isset($_SESSION['user'])) {
    $email = $_SESSION['user'];
    $q = "select * from users where email='$email'";
    $result = mysqli_query($con, $q);
?>

    <body>
        <br>
        <div class="container-fluid">
            <div class="row bg-dark">
                <div class="col-12">
                    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
                        <div class="container-fluid">
                            <a class="navbar" href="index.php" style="text-decoration: none;">
                                <!-- <img src="images/logo_white.png" height="10%" width="35%" />--> </a>

                                <a class="navbar-brand" href="#">Library System</a>
                            &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
                            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                                <span class="navbar-toggler-icon"></span>
                            </button>&nbsp; &nbsp; &nbsp; &nbsp;
                            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                                <ul class="navbar-nav me-auto mb-2 mb-90">
                                    <li class="nav-item">
                                        <a class="nav-link text-white <?php if ($parts[2] == "index.php") {
                                                                            echo "active btn btn-succes";
                                                                        } ?>" aria-current="page" href="index.php">Dashboard</a>
                                    </li>&nbsp; &nbsp; &nbsp; &nbsp;
                                    <li class="nav-item">
                                        <a class="nav-link text-white <?php if ($parts[2] == "bookproducts.php") {
                                                                            echo "active btn btn-success    ";
                                                                        } ?>" href="bookproducts.php">Gallery</a>
                                    </li>&nbsp; &nbsp; &nbsp; &nbsp;
                                    <li class="nav-item">
                                        <a class="nav-link text-white <?php if ($parts[2] == "listed-book.php") {
                                                                            echo "active btn btn-success";
                                                                        } ?>" href="listed-book.php">Books</a>
                                    </li>&nbsp; &nbsp; &nbsp; &nbsp;
                                    <li class="nav-item">
                                        <a class="nav-link text-white <?php if ($parts[2] == "view_cart.php") {
                                                                            echo "active btn btn-success    ";
                                                                        } ?>" href="view_cart.php">Cart</a>
                                    </li>&nbsp; &nbsp; &nbsp; &nbsp;
                                    <li class="nav-item">
                                        <a class="nav-link text-white <?php if ($parts[2] == "user_orders.php") {
                                                                            echo "active btn btn-success    ";
                                                                        } ?>" href="user_orders.php">Orders</a>
                                    </li>&nbsp; &nbsp; &nbsp; &nbsp;
                                    <li class="nav-item">
                                        <a class="nav-link text-white <?php if ($parts[2] == "view_wishlist.php") {
                                                                            echo "active btn btn-success    ";
                                                                        } ?>" href="view_wishlist.php">WishList</a>
                                    </li>&nbsp; &nbsp; &nbsp; &nbsp;
                                    <li class="nav-item">
                                        <a class="nav-link text-white <?php if ($parts[2] == "Contact_us.php") {
                                                                            echo "active btn btn-success    ";
                                                                        } ?>" href="Contact_us.php">Contact Us</a>
                                    </li>&nbsp; &nbsp; &nbsp; &nbsp;
                                    <li class="nav-item">
                                        <a class="nav-link text-white <?php if ($parts[2] == "profile.php") {
                                                                            echo "active btn btn-success    ";
                                                                        } ?>" href="profile.php">Profile</a>
                                    </li>&nbsp; &nbsp;
                                    <!-- <li class="nav-item">
                                        <a class="nav-link text-white <?php if ($parts[2] == "site_settings.php") {
                                                                            echo "active btn btn-success    ";
                                                                        } ?>" href="site_settings.php">Site Settings</a>
                                    </li>&nbsp; &nbsp; &nbsp; &nbsp;&nbsp; &nbsp; &nbsp; &nbsp;&nbsp; &nbsp; &nbsp; &nbsp; -->
                                </ul>

                                <?php
                                while ($r = mysqli_fetch_assoc($result)) {
                                ?>
                                    <div class="dropdown">

                                        <button class="btn btn-light dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <img src="<?php echo "assets/images/profile_pictures/" . $r['profile_photo']; ?>" alt="Profile Picture" class="rounded-circle" style="width: 40px; height: 40px;">&nbsp;&nbsp;&nbsp;&nbsp; <?php echo $r['firstname']; ?>
                                        </button>&nbsp; &nbsp; &nbsp; &nbsp;
                                        <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                            <li><a class="dropdown-item" href="change_password.php">Change Password</a></li>
                                            <li><a class="dropdown-item" href="profile.php">View Profile</a></li>
                                            <li><a class="dropdown-item" href="admin/logout.php">Logout</a></li>
                                        </ul>
                                    </div>
                                <?php
                                }
                                ?>
                            </div>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </body>
    <?php
} else {
    ?>

        <body>
            <div class="container-fluid">
                <div class="row bg-dark">
                    <div class="col-12">
                        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
                            <div class="container-fluid">
                                <!-- <a class="navbar" href="index.php"><img src="images/logo_white.png" height="10%" width="35%" />*/ </a> -->
                                <a class="navbar-brand" href="#">Library System</a>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
                                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                                    <span class="navbar-toggler-icon"></span>
                                </button>
                                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                                    <ul class="navbar-nav me-auto mb-2 mb-90">
                                        <li class="nav-item">
                                            <a class="nav-link <?php if ($parts[2] == "index.php") {
                                                                    echo "active btn btn-success";
                                                                } ?>" aria-current="page" href="index.php">Home</a>
                                        </li>&nbsp; &nbsp;
                                        <li class="nav-item">
                                            <a class="nav-link <?php if ($parts[2] == "bookproducts.php") {
                                                                    echo "active btn btn-success    ";
                                                                } ?>" href="bookproducts.php">Gallery</a>
                                        </li>&nbsp; &nbsp;
                                        <li class="nav-item">
                                            <a class="nav-link <?php if ($parts[2] == "listed-book.php") {
                                                                    echo "active btn btn-success    ";
                                                                } ?>" href="listed-book.php">Books</a>
                                        </li>&nbsp; &nbsp;
                                        <li class="nav-item">
                                            <a class="nav-link <?php if ($parts[2] == "about.php") {
                                                                    echo "active btn btn-success    ";
                                                                } ?>" href="about.php">About Us</a>
                                        </li>&nbsp; &nbsp;
                                        <li class="nav-item">
                                            <a class="nav-link <?php if ($parts[2] == "contact.php") {
                                                                    echo "active btn btn-success    ";
                                                                } ?>" href="Contact_us.php">Contact Us</a>
                                        </li>
                                        <!-- <li class="nav-item">
                                    <a class="nav-link" href="Register.php">Link</a>
                                </li> -->

                                        <!-- <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        Dropdown
                                    </a>
                                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                        <li><a class="dropdown-item" href="#">Action</a></li>
                                        <li><a class="dropdown-item" href="#">Another action</a></li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li><a class="dropdown-item" href="#">Something else here</a></li>
                                    </ul>
                                </li> -->
                                        <!-- <li class="nav-item">
                                    <a class="nav-link disabled" href="#" tabindex="-1" aria-disabled="true">Disabled</a>
                                </li> -->
                                    </ul>&nbsp; &nbsp;
                                    <form class="d-flex">
                                        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
                                        &nbsp; &nbsp;&nbsp;
                                        <button class="btn btn-success" type="submit">Search</button>
                                    </form>&nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp;
                                    &nbsp;&nbsp;&nbsp; &nbsp;
                                    <a href="User-Register.php"> <button class="btn btn-success" type="button">Sign Up</button></a>&nbsp;&nbsp;
                                    <a href="userlogin.php"><button class="btn btn-success" type="button">Log In</button></a>&nbsp;
                                </div>
                            </div>
                        </nav>
                    </div>
                </div>
            </div>
        </body>
            <br>
        <?php
    }
        ?>


        <br>
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <?php
                    if (isset($_COOKIE['success'])) {
                    ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong>Success!</strong> <?php echo $_COOKIE['success']; ?>
                            <button type="button" class="btn-close" data-dismiss="alert" aria-label="Close">

                            </button>
                        </div>
                    <?php
                    }
                    if (isset($_COOKIE['error'])) {
                    ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Error!</strong> <?php echo $_COOKIE['error']; ?>
                            <button type="button" class="btn-close" data-dismiss="alert" aria-label="Close">

                            </button>
                        </div>
                    <?php
                    }

                    setcookie('success', '', time() - 3600, '/');
                    setcookie('error', '', time() - 3600, '/');
                    ?>
                </div>
            </div>
        </div>