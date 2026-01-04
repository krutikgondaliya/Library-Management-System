<?php include('header.php'); ?>
<?php require('dbc/dbcon.php'); ?>

<?php
// Assuming the user is logged in and their email is stored in the session
$userId = $_SESSION['user'];

// Fetch user details from the database
$sql = "SELECT `firstname`, `lastname`, `email`, `phone`, `role`, `statues`, `profile_photo` FROM `users` WHERE email = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("s", $userId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    echo "User not found.";
    exit();
}

// Handle form submission
if (isset($_POST['btn_save'])) {
    $fname = $_POST['firstName'];
    $lname = $_POST['lastName'];
    $phone = $_POST['phone'];
    $profile_picture = $user['profile_photo']; // Default profile photo

    // Handle profile picture upload
    if ($_FILES['profile_picture']['name'] != "") {
        $profile_picture = uniqid() . $_FILES['profile_picture']['name'];
        $temp = $_FILES['profile_picture']['tmp_name'];
        move_uploaded_file($temp, "assets/images/profile_pictures/" . $profile_picture);

        // Delete old profile picture if new one is uploaded
        if ($user['profile_photo'] && file_exists("assets/images/profile_pictures/" . $user['profile_photo'])) {
            unlink("assets/images/profile_pictures/" . $user['profile_photo']);
        }
    }

    // Update user details
    $update_query = "UPDATE `users` SET firstname = ?, lastname = ?, phone = ?, profile_photo = ? WHERE email = ?";
    $stmt = $con->prepare($update_query);
    $stmt->bind_param("sssss", $fname, $lname, $phone, $profile_picture, $userId);
    
    if ($stmt->execute()) {
        // Success message and redirect
        setcookie("success", "Profile updated successfully", time() + 5, "/");
        echo '<script>window.location.href = "profile.php";</script>';
    } else {
        // Failure message and redirect
        setcookie("error", "Failed to update profile", time() + 5, "/");
        echo '<script>window.location.href = "profile.php";</script>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Page - Library Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css">
    <link href="css/styles.css" rel="stylesheet"/>

    <!-- jQuery and jQuery Validation Plugin -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="assets/js/jquery.validate.js"></script>
    <script src="assets/js/additional-methods.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        label.error {
            color: red;
            font-size: 0.9em;
            margin-top: 5px;
        }
        input.error, select.error {
            border-color: red;
        }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="row">
        <div class="col-lg-4 col-md-6 text-center">
            <div class="card shadow-sm">
                <div class="card-body">
                    <img src="assets/images/profile_pictures/<?php echo htmlspecialchars($user['profile_photo']); ?>" alt="Profile Picture" class="img-fluid rounded-circle mb-3" style="width: 150px; height: 150px;">
                    <div id="userDetails" class="mt-4">
                        <h5 class="fw-bold">User Details</h5>
                        <p><strong>First Name:</strong> <?php echo htmlspecialchars($user['firstname']); ?></p>
                        <p><strong>Last Name:</strong> <?php echo htmlspecialchars($user['lastname']); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                        <p><strong>Phone:</strong> <?php echo htmlspecialchars($user['phone']); ?></p>
                        <p><strong>Role:</strong> <?php echo htmlspecialchars($user['role']); ?></p>
                        <p><strong>Status:</strong> <?php echo htmlspecialchars($user['statues']); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Profile Edit Form -->
        <div class="col-lg-8 col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">
                    <h4>Edit Profile</h4>
                </div>
                <div class="card-body">
                    <form id="profileForm" method="post" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="profile_picture" class="form-label">Profile Picture</label>
                            <input type="file" class="form-control" id="profile_picture" name="profile_picture">
                        </div>

                        <!-- First Name -->
                        <div class="mb-3">
                            <label for="firstName" class="form-label">First Name</label>
                            <input type="text" class="form-control" id="firstName" name="firstName" value="<?php echo htmlspecialchars($user['firstname']); ?>" placeholder="Enter your first name" required>
                        </div>

                        <!-- Last Name -->
                        <div class="mb-3">
                            <label for="lastName" class="form-label">Last Name</label>
                            <input type="text" class="form-control" id="lastName" name="lastName" value="<?php echo htmlspecialchars($user['lastname']); ?>" placeholder="Enter your last name" required>
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" placeholder="Enter your email" readonly>
                        </div>

                        <!-- Phone Number -->
                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="text" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" placeholder="Enter your phone number" required>
                        </div>

                        <!-- Role -->
                        <div class="mb-3">
                            <label for="role" class="form-label">Role</label>
                            <input type="text" class="form-control" id="role" name="role" value="<?php echo htmlspecialchars($user['role']); ?>" readonly>
                        </div>

                        <!-- Status -->
                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <input type="text" class="form-control" id="status" name="status" value="<?php echo htmlspecialchars($user['statues']); ?>" readonly>
                        </div>

                        <!-- Save Button -->
                        <button type="submit" class="btn btn-success" name="btn_save">Save</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#profileForm').validate({
            rules: {
                firstName: {
                    required: true,
                    lettersOnly: true
                },
                lastName: {
                    required: true,
                    lettersOnly: true
                },
                phone: {
                    required: true,
                    digits: true,
                    minlength: 10,
                    maxlength: 10
                }
            },
            messages: {
                firstName: {
                    required: "First name is required",
                    lettersOnly: "Only letters are allowed"
                },
                lastName: {
                    required: "Last name is required",
                    lettersOnly: "Only letters are allowed"
                },
                phone: {
                    required: "Phone number is required",
                    digits: "Only digits are allowed",
                    minlength: "Phone number must be 10 digits",
                    maxlength: "Phone number must be 10 digits"
                }
            }
        });
    });
</script>

</body>
</html>

<?php include('footer.php'); ?>
