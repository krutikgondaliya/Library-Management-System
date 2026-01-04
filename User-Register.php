<?php 
include ('header.php'); 
require('dbc/dbcon.php'); 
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
    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.min.css" />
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
    <?php 
    require 'PHPMailer/Exception.php'; 
    require 'PHPMailer/PHPMailer.php'; 
    require 'PHPMailer/SMTP.php';  
    
    use PHPMailer\PHPMailer\PHPMailer; 
    use PHPMailer\PHPMailer\Exception; 
    ?>
<script>
    $(document).ready(function() {
        $("#form1").validate({
            rules: {
                fn: {
                    required: true,
                    minlength: 3,
                    pattern: /^[A-Za-z\s]+$/
                },
                ln: {
                    required: true,
                    minlength: 3,
                    pattern: /^[A-Za-z\s]+$/
                },
                email: {
                    required: true,
                    email: true
                },
                pswd: {
                    required: true,
                    minlength: 8,
                    maxlength: 25,
                    pattern: /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,25}$/
                },
                repswd: {
                    required: true,
                    equalTo: "#pwd"
                },
                address: {
                    required: true,
                    minlength: 10
                },
                gen: {
                    required: true
                },
                mobile: {
                    required: true,
                    digits: true,
                    minlength: 10,
                    maxlength: 10
                },
                pic: {
                    required: true,
                    accept: "image/*"
                }
            },
            messages: {
                fn: {
                    required: "Please enter your first name",
                    minlength: "Full name must be at least 3 characters long",
                    pattern: "Fullname must contain letters and spaces"
                },
                ln: {
                    required: "Please enter your last name",
                    minlength: "Full name must be at least 3 characters long",
                    pattern: "Fullname must contain letters and spaces"
                },
                email: {
                    required: "Please enter your email address",
                    email: "Please enter a valid email address"
                },
                pswd: {
                    required: "Please provide a password",
                    minlength: "Password must be at least 8 characters long",
                    maxlength: "Password must not be greater than 25 characters",
                    pattern: "Password must contain at least one uppercase letter, one lowercase letter, one digit, and one special character"
                },
                repswd: {
                    required: "Please confirm your password",
                    minlength: "Password must be at least 6 characters long",
                    equalTo: "Password and Confirm Passwords do not match"
                },
                // address: {
                //     required: "Please enter your address",
                //     minlength: "Address must be at least 10 characters long"
                // },
                // gen: {
                //     required: "Please select your gender"
                // },
                mobile: {
                    required: "Please enter your mobile number",
                    digits: "Please enter only digits",
                    minlength: "Mobile number must be exactly 10 digits long",
                    maxlength: "Mobile number must be exactly 10 digits long"
                },
                pic: {
                    required: "Please select a profile picture",
                    accept: "Only image files are allowed"
                }
            },
            errorElement: "div",
            errorPlacement: function(error, element) {
                error.addClass("invalid-feedback");
                if (element.attr("name") === "gen") {
                    error.insertAfter("#gen_err");
                } else {
                    error.insertAfter(element);
                }
            },
            highlight: function(element, errorClass, validClass) {
                $(element).addClass("is-invalid").removeClass("is-valid");
            },
            unhighlight: function(element, errorClass, validClass) {
                $(element).addClass('is-valid').removeClass('is-invalid');
            }
        });
    });
</script>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">
                <div class="card shadow-lg">
                    <div class="card-header bg-dark text-white text-center">
                        <h2>Registration</h2>
                    </div>
                    <div class="card-body">
                        <form action="#" method="post" enctype="multipart/form-data" id="form1">
                            <div class="form-group">
                                <label for="fn1"><b>First Name:</b></label>
                                <input type="text" class="form-control" id="fn1" placeholder="Enter First Name" name="fn">
                            </div>
                            <div class="form-group mt-3">
                                <label for="ln1"><b>Last Name:</b></label>
                                <input type="text" class="form-control" id="ln1" placeholder="Enter Last Name" name="ln">
                            </div>
                            <div class="form-group mt-3">
                                <label for="email1"><b>Email:</b></label>
                                <input type="email" class="form-control" id="email1" placeholder="Enter Email" name="email">
                            </div>
                            <div class="form-group mt-3">
                                <label for="pwd"><b>Password:</b></label>
                                <input type="password" class="form-control" id="pwd" placeholder="Enter Password" name="pswd">
                            </div>
                            <div class="form-group mt-3">
                                <label for="repwd"><b>Confirm Password:</b></label>
                                <input type="password" class="form-control" id="repwd" placeholder="Confirm Password" name="repswd">
                            </div>
                            <div class="form-group mt-3">
                                <label for="mobile1"><b>Mobile Number:</b></label>
                                <input type="text" class="form-control" id="mobile1" placeholder="1234567890" name="mobile">
                            </div>
                            <div class="form-group mt-3">
                                <label for="file1"><b>Select Profile Picture:</b></label>
                                <input type="file" class="form-control" id="file1" name="pic">
                            </div>

                            <div class="form-group text-center mt-4">
                                <input type="submit" class="btn btn-success" value="Submit" name="btn">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php  
    if (isset($_POST['btn'])) {
        //Form data extraction
        $fn = $_POST['fn'];
        $ln = $_POST['ln'];
        $email = $_POST['email'];
        $pswd = $_POST['pswd'];
        // $address = $_POST['address']; 
        // $gen = $_POST['gen']; 
        $mobile = $_POST['mobile'];
        $pic = uniqid() . $_FILES['pic']['name'];

        $q = "INSERT INTO `users`(`firstname`, `lastname`, `email`, `password`, `phone`,`profile_photo`) VALUES ('$fn','$ln','$email','$pswd',$mobile,'$pic')";

        if (mysqli_query($con, $q)) {
            if (!is_dir("assets/images/profile_pictures")) {
                mkdir("assets/images/profile_pictures");
            }
            move_uploaded_file($_FILES['pic']['tmp_name'], "assets/images/profile_pictures/$pic");

            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = '#';   // Your Mail Address
                $mail->Password = '#'; // your Application Password
                $mail->SMTPSecure = 'tls';
                $mail->Port = 587;

                $mail->setFrom('parthtank2231@gmail.com', 'Parth');
                $mail->addAddress($email, $fn);

                $mail->isHTML(true);
                $mail->Subject = 'Email Verification';
                $activation_link = "http://localhost/Library%20Management%20System/verify_email.php?em=" . $email;
                $mail->Body    = "<html>
                                    <head>
                                        <style>
                                            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                                            .container { max-width: 600px; margin: 0 auto; padding: 20px; background-color: #f9f9f9; }
                                            h1 { color: black; }
                                            a { text-decoration: none; color: white; }
                                            .button { display: inline-block; padding: 10px 20px; background-color: black; color: white; text-decoration: none; border-radius: 5px; }
                                            .footer { margin-top: 20px; font-size: 0.8em; color: #777; }
                                        </style>
                                    </head>
                                    <body>
                                        <div class='container'>
                                            <h1>Welcome, $fn!</h1>
                                            <p>Thank you for registering. Please click the button below to activate your account:</p>
                                            <p><a href='$activation_link' class='button'>Activate Your Account</a></p>
                                            <p>If you didn't register on our website, please ignore this email.</p>
                                            <div class='footer'>
                                                <p>This is an automated message, please do not reply to this email.</p>
                                            </div>
                                        </div>
                                    </body>
                                </html>";

                $mail->send();
            } catch (Exception $e) {
                setcookie('error', "Error in sending email: " . $mail->ErrorInfo, time() + 5);
            }

            setcookie('success', 'Registration Successful. Verify your Email using the verification link sent to your registered Email Address', time() + 5, "/");
            ?>
            <script>
                window.location.href = "userlogin.php";
            </script>
        <?php 
        } else {
            setcookie('error', 'Error in Registration. Try again.', time() + 5, "/");
            ?>
            <script>
                window.location.href = "User-Register.php";
            </script>
        <?php
        }
    }
    ?>
</body>

</html><br><br>

<?php include('footer.php'); ?>
