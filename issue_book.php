<!DOCTYPE html>
<html>
<head>
  <title>Issue Book</title>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
</head>
<body>

  <?php
  include_once('admin/dbc/dbc.php');

  // Fetch book data from the database
 /* $sql = "SELECT id, Book_Name FROM books";
  $result = $con1->query($sql);

  if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {*/
    $sql = "SELECT id, Book_Name FROM books";
$result = $con1->query($sql);
$books = $result->fetchAll(PDO::FETCH_ASSOC);

if (count($books) > 0) {
    foreach ($books as $row) {

      ?>
      <div>
        <p>Book Name: <?php echo $row["Book_Name"]; ?></p>
        <button class="issueButton" data-id="<?php echo $row["id"]; ?>">Issue</button>
      </div>
      <?php
    }
  } else {
    echo "No books found.";
  }

  ?>

  <script>
  $(document).ready(function() {
    $(".issueButton").click(function() {
      var bookId = $(this).data("id");
      window.location.href = "issue_book.php" + bookId;
    });
  });
  </script>

</body>
</html>

<?php
// Import PHPMailer classes
require 'PHPMailer/Exception.php'; 
require 'PHPMailer/PHPMailer.php'; 
require 'PHPMailer/SMTP.php';  

use PHPMailer\PHPMailer\PHPMailer; 
use PHPMailer\PHPMailer\Exception; 

// Check if book ID is passed
if (isset($_GET['id'])) {
    $bookid = $_GET['id'];

    // Start the session to retrieve session variables
    session_start();

    // Ensure user is logged in and email is stored in the session
    if (isset($_SESSION['user'])) {
        $userEmail = $_SESSION['user'];  // Assuming user email is stored in session as 'user_email'
    } else {
        echo "User not logged in.";
        exit;
    }

    // Fetch the book details to check availability
    $sqlBook = "SELECT Book_Name, isIssued FROM books WHERE id = :bookid";
    $queryBook = $con1->prepare($sqlBook);
    $queryBook->bindParam(':bookid', $bookid, PDO::PARAM_INT);
    $queryBook->execute();
    $book = $queryBook->fetch(PDO::FETCH_OBJ);

    if ($book) {
        // Check if the book is already issued
        if ($book->isIssued == 1) {
            echo "This book is already issued.";
            exit;
        }

        // Mark the book as issued in the database
        $sqlUpdate = "UPDATE books SET isIssued = 1 WHERE id = :bookid";
        $queryUpdate = $con1->prepare($sqlUpdate);
        $queryUpdate->bindParam(':bookid', $bookid, PDO::PARAM_INT);
        $queryUpdate->execute();

        $sqlInsertIssue = "INSERT INTO `issue_book` (BookId, Book_Name, Email) VALUES (:bookid, :bookname, :userEmail)";
        $queryInsert = $con1->prepare($sqlInsertIssue);
        $queryInsert->bindParam(':bookid', $bookid, PDO::PARAM_INT);
        $queryInsert->bindParam(':bookname', $book->Book_Name, PDO::PARAM_STR); // Insert the Book Name
        $queryInsert->bindParam(':userEmail', $userEmail, PDO::PARAM_STR);
        $queryInsert->execute();

        // Prepare the email content
        $subject = "Book Issued: " . $book->Book_Name;
        $message = "Dear user,\n\nThis is to inform you that the book titled \"" . $book->Book_Name . "\" has been successfully issued to you.\n\nThank you for using our library system.\n\nBest regards,\nLibrary Team";
        
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'krutikgondaliya22@gmail.com'; // Replace with your email
            $mail->Password = 'fzjf jrwp inlj inwx'; // Replace with your email password
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('krutikgondaliya22@gmail.com', 'Library');
            $mail->addAddress($userEmail);

            $mail->isHTML(true);
            $mail->Subject = $subject;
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
                                        <h1>Welcome, $userEmail!</h1>
                                        <p>Thank you for issuing the book. Please kindly contact the Library Admin in 1-2 days and collect the book.</p>
                                        <p>If you didn't issue the book on our website, please ignore this email.</p>
                                        <div class='footer'>
                                            <p>This is an automated message, please do not reply to this email.</p>
                                        </div>
                                        <p>$message</p>
                                    </div>
                                </body>
                            </html>";

            $mail->send();
            echo "Book issued successfully and email sent.";
        } catch (Exception $e) {
            echo "Error in sending email: " . $mail->ErrorInfo;
        }

    } else {
        echo "Book not found.";
    }
} else {
    echo "No book selected.";
}
?>
