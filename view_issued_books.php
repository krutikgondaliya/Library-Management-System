<?php
include_once("header.php");
include_once("admin_authentication.php");

// Fetch all issued books (without filtering by user)
$issued_books_query = "SELECT b.id, b.product_name, bi.issue_date, bi.return_date 
                        FROM book_issued bi 
                        JOIN products b ON bi.book_id = b.id 
                        WHERE bi.return_date"; // Optionally, you can remove this condition if you want to show all books including returned ones.
$stmt = $con->prepare($issued_books_query);
$stmt->execute();
$issued_books_result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Issued Books</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <script src="assets/js/jquery-3.7.1.min.js"></script>
    <script src="assets/js/jquery.validate.js"></script>
    <script>
        $(document).ready(function() {
            $("#offerCodeForm").validate({
                rules: {
                    offer_code: {
                        required: true,
                    }
                },
                messages: {
                    offer_code: {
                        required: "Please enter an offer code",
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
                    $(element).addClass('is-valid').removeClass('is-invalid');
                }
            });
        });
    </script>
</head>
<body>
<div class="container">
    <h2>Issued Books</h2>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Book ID</th>
                <th>Title</th>
                <th>Issue Date</th>
                <th>Return Date</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($issued_books_result->num_rows > 0) {
                while ($row = $issued_books_result->fetch_assoc()) {
                    echo "<tr>
                            <td>" . $row['id'] . "</td>
                            <td>" . $row['product_name'] . "</td>
                            <td>" . $row['issue_date'] . "</td>";
                    // Display return date or "Not Returned" if return date is NULL
                    echo "<td>" . ($row['return_date'] ? $row['return_date'] : "Not Returned") . "</td>
                        </tr>";
                }
            } else {
                echo "<tr><td colspan='4' class='text-center'>No issued books found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>
</body>
</html>

<?php
include_once("footer.php");
?>
