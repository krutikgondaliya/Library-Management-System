<?php
include("header.php");
include('dbc/dbcon.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Online Library Management System | Contact Us</title>
    <!-- BOOTSTRAP CORE STYLE  -->
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link href="css/styles.css" rel="stylesheet"/>
    <!-- jQuery and jQuery Validation Plugin -->
    <script src="assets/js/jquery-3.7.1.min.js"></script>
    <script src="assets/js/jquery.validate.js"></script>
    <script src="assets/js/additional-methods.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <!-- FONT AWESOME STYLE  -->
    <link href="assets/css/font-awesome.css" rel="stylesheet" />
    <!-- CUSTOM STYLE  -->
    <link href="assets/css/style.css" rel="stylesheet" />
    <!-- GOOGLE FONT -->
    <link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css' />
    <!-- JQUERY LIBRARY -->
    <script src="assets/js/jquery-3.7.1.min.js"></script>
    <script src="assets/js/jquery.validate.js"></script>
    <script src="assets/js/additional-methods.js"></script>
    <style>
        .error {
            color: red;
        }
    </style>
</head>
<body>
  <section class="contact_section layout_padding">
    <div class="container" id="Contact">
      <div class="row">
        <div class="col-md-6 ">
          <div class="heading_container ">
            <h2>Contact Us</h2>
          </div>
          <form action="#" method="post" id="contactForm">
            <div>
              <input type="text" placeholder="Enter Name" name="uname" id="cname"/>
            </div><br>
            <div>
              <input type="email" placeholder="Enter Email" name="email" id="cmail"/>
            </div><br>
            <div>
              <input type="text" placeholder="Enter Phone Number" name="pno" id="cpno"/>
            </div><br>
            <div>
            <input type="text" class="message-box" placeholder="Enter Message" name="msg" id="cmsg"/>
            </div><br>
            <div>
              <button class="btn btn-outline-dark" type="submit" name="btnsend">Submit</button>
            </div>
          </form>
        </div>
        <div class="col-md-6">
          <div class="img-box">
            <img src="assets/images/contact-img.png" alt="Contact Image">
          </div>
        </div>
      </div>
    </div>
  </section>
<?php
if(isset($_POST['btnsend']))
{
  $name = $_POST['uname'];
  $email = $_POST['email'];
  $phone = $_POST['pno'];
  $msg = $_POST['msg'];

  $query = "INSERT INTO `contact_form`(`name`, `email`, `phone`, `message`) VALUES ('$name','$email','$phone','$msg')";
  if(mysqli_query($con, $query))
  {
        ?>
        <script>
          alert('Contact Added SuccessFully....');
        </script>
        <?php
  }
  else
  {
    ?>
    <script>
      alert('Please Enter Valid Details');
    </script>
    <?php
  }
  
}
?>
  <script>
    $(document).ready(function () {
      $('#contactForm').validate({
        rules: {
          uname: {
            required: true,
            minlength: 3,
            maxlength: 20,
            lettersonly: true // Custom rule for letters only
          },
          email: {
            required: true,
            email: true
          },
          pno: {
            required: true,
            digits: true,
            minlength: 10,
            maxlength: 10
          },
          msg: {
            required: true
          }
        },
        messages: {
          uname: {
            required: "Please enter your full name.",
            minlength: "Name should be at least 3 characters long.",
            maxlength: "Name should not exceed 20 characters.",
            lettersonly: "Name should contain only letters."
          },
          email: {
            required: "Please enter your email address.",
            email: "Please enter a valid email address."
          },
          pno: {
            required: "Please enter your phone number.",
            digits: "Phone number should contain only digits.",
            minlength: "Phone number should be 10 digits.",
            maxlength: "Phone number should be 10 digits."
          },
          msg: {
            required: "Please enter your message."
          }
        }
      });

      // Custom method for letters only
      $.validator.addMethod("lettersonly", function (value, element) {
        return this.optional(element) || /^[a-zA-Z\s]+$/.test(value);
      }, "Letters only please");
    });
  </script>
</body>
</html>
<?php
include("footer.php");
?>
