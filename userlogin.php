<?php
include_once ('header.php');
require_once('dbc/dbcon.php');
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

  <!-- bootstrap core css -->
  <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.css" />
  <!-- font awesome style -->
  <link href="assets/css/font-awesome.min.css" rel="stylesheet" />

  <!-- Custom styles for this template -->
  <link href="assets/css/style.css" rel="stylesheet" />
  <!-- responsive style -->
  <link href="assets/css/responsive.css" rel="stylesheet" />
  <script src="assets/js/jquery-3.7.1.min.js"></script>
  <script src="assets/js/jquery.validate.js"></script>
  <script src="assets/js/additional-methods.js"></script>
</head>
<body>
<!-- <section class="contact_section layout_padding">
    <div class="container">
      <div class="row">
        <div class="col-md-6">
          <div class="heading_container">
            <h2>Login Form</h2>
          </div>
          <form action="" method="post">
            <div>
              <input type="text" placeholder="Enter Username" name="uname" id="uname"/>
              <div id="unameError" style="color: red; display: none;"></div>
            </div>
            <div>
              <input type="password" placeholder="Enter Password" name="upass" id="upass"/>
              <button type="button" id="togglePassword" class="btn btn-light btn-sm">
                <i class="fa fa-eye" aria-hidden="true"></i>
              </button>
              <div id="upassError" style="color: red; display: none;"></div>
            </div>
            <div class="btn-box">
              <input type="submit" value="Login" class="btn btn-outline-primary" name="lgn_btn"> 
            </div>
            <div>
              <a href="forgot-password.php">Forgot Password...</a>
            </div><br>
            <div>
              Not a member? <a href="User-Register.php">Signup now</a>
            </div>
          </form>
          <div id="error-message" style="color: red;"></div>
        </div>
        <div class="col-md-6">
          <div class="img-box">
            <img src="assets/images/contact-img.png" alt="">
          </div>
        </div>
      </div>
    </div>
</section> -->
<script>
    $(document).ready(function() {
        $("#form1").validate({
            rules: {
                email: {
                    required: true,
                    email: true
                },
                pswd: {
                    required: true
                }
            },
            messages: {
                email: {
                    required: "Please enter your email",
                    email: "Please enter a valid email address"
                },
                pswd: {
                    required: "Please provide a password"
                }
            },
            errorElement: "div",
            errorPlacement: function(error, element) {
                error.addClass("invalid-feedback");
                error.insertAfter(element);
            },
            highlight: function(element, errorClass, validClass) {
                $(element).addClass("is-invalid").removeClass("is-valid");
            },
            unhighlight: function(element, errorClass, validClass) {
                $(element).addClass("is-valid").removeClass("is-invalid");
            }
        });
    });
</script>
<div class="conatiner">
    <div class="row text-center">
        <div class="col-12 bg-dark text-white p-4 align-center">
            <h1>Login</h1>
        </div>
    </div>
    <div class="row">
        <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-2"></div>
        <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-8 col-xs-12 col-sm-12">
            <br>
            <form action="" method="post" id="form1">
                <div class="form-group">
                    <label for="email"><b>Email:</b></label>
                    <input type="email" class="form-control" id="email" placeholder="Enter email" name="email">
                </div>
                <br>
                <div class="form-group">
                    <label for="pwd"><b>Password:</b></label>
                    <input type="password" class="form-control" id="pwd" placeholder="Enter password" name="pswd">
                </div>
                <br>
                <div class="form-group form-check">
                    <label class="form-check-label">
                        <input class="form-check-input" type="checkbox" name="remember"> Remember me
                    </label>
                </div>
                <a href="forgot-password.php">
                    Forgot Password?
                </a>
                <br>
                <br>
                <input type="submit" class="btn btn-success " value="Submit" name="lgn_btn" />


            </form>
        </div>
    </div>
    <br>

</div>
<script>
    $(document).ready(function() {
        $("#loginForm").validate({
            rules: {
                email: {
                    required: true,
                    email: true
                },
                pswd: {
                    required: true
                }
            },
            messages: {
                email: {
                    required: "Please enter your email",
                    email: "Please enter a valid email address"
                },
                pswd: {
                    required: "Please provide a password"
                }
            },
            errorElement: "div",
            errorPlacement: function(error, element) {
                error.addClass("invalid-feedback");
                error.insertAfter(element);
            },
            highlight: function(element, errorClass, validClass) {
                $(element).addClass("is-invalid").removeClass("is-valid");
            },
            unhighlight: function(element, errorClass, validClass) {
                $(element).addClass("is-valid").removeClass("is-invalid");
            }
        });
    });
</script>
<?php
// if (isset($_POST['lgn_btn'])) {
//     $em = mysqli_real_escape_string($con, $_POST['email']);
//     $pwd = mysqli_real_escape_string($con, $_POST['pswd']);

//     // Modified query to use correct password column 'password'
//     $q = "SELECT * FROM `users` WHERE `email`='$em' AND `password`='$pwd'";
    
//     // Execute the query and check if it succeeded
//     $result = mysqli_query($con, $q);
    
//     if ($result) {
//         if (mysqli_num_rows($result) > 0) {
//             $_SESSION['user'] = $em;
//             ?>
//             <script>
//                 window.location.href="index.php";
//             </script>
//             <?php
//             // echo $_SESSION['user'];
//         }
//         else {
//             echo "<script>alert('Invalid login credentials');</script>";
//         }
//     } else {
//         // If the query failed, show the error for debugging
//         echo "Query failed: " . mysqli_error($con);
//     }
// }
if (isset($_POST['lgn_btn'])) {
    $em = $_POST['email'];
    $pwd = $_POST['pswd'];

    $q = "SELECT * FROM `users` WHERE `email`='$em'";
    $result = mysqli_query($con, $q);
    $count = mysqli_num_rows($result);
    if ($count == 1) {
        while ($r = mysqli_fetch_assoc($result)) {
            if ($r['password'] == $pwd) {
                if ($r['statues'] == 'Active') {
                    if ($r['role'] == 'admin') {
                        setcookie('success', 'Login Successful', time() + 5, "/");
                        $_SESSION['admin'] = $em;
?>
                        <script>
                            window.location.href = "admin/index.php";
                        </script>
                    <?php
                    } else {
                        $_SESSION['user'] = $em;
                        setcookie('success', 'Login Successful', time() + 5, "/");
                    ?>
                        <script>
                            window.location.href = "index.php";
                        </script>
                    <?php
                    }
                } else {
                    setcookie("error", "Email is not verified", time() + 5, "/");
                    ?>
                    <script>
                        window.location.href = "userlogin.php";
                    </script>
                <?php
                }
            } else {
                setcookie("error", "Incorrect Password", time() + 5, "/");
                ?>
                <script>
                    window.location.href = "userlogin.php";
                </script>
        <?php
            }
        }
    } else {
        setcookie("error", "Email is not registered", time() + 5, "/");
        ?>
        <script>
            window.location.href = "userlogin.php"
        </script>

<?php
    }
}
?>


</body>
</html>

<?php
include('footer.php');
?>
