<?php
include_once('admin/dbc/dbc.php');
?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <link rel="icon" href="assets/images/favicon.png" type="image/gif" />
    <meta name="keywords" content="" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Library System</title>
    <link href="assets/js/dataTables/dataTables.bootstrap.css" rel="stylesheet" />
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
    <script src="assets/js/bootstrap.bundle.min.js"></script>

    <style>
        /* Custom styles for the books layout */
        .book-card {
            border: 1px solid #ddd;
            border-radius: 10px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
            margin: 10px;
            padding: 15px;
            text-align: center;
            transition: transform 0.3s ease;
            height: auto;
        }

        .book-card:hover {
            transform: scale(1.05);
        }

        .book-card img {
            max-height: 150px;
            margin-bottom: 10px;
        }

        .book-card h5 {
            font-size: 18px;
            margin-bottom: 10px;
        }

        .book-card p {
            font-size: 14px;
            margin-bottom: 10px;
        }

        .btn-issue {
            background-color: #28a745;
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            text-decoration: none;
        }

        .btn-issue.disabled {
            background-color: #ccc;
            cursor: not-allowed;
        }

        .book-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
        }

        /* Ensures the book cards are responsive and adjust with screen size */
        .book-card-wrapper {
            flex: 1 1 calc(25% - 20px); /* Default 4 items per row */
            margin: 10px;
        }

        @media (max-width: 1200px) {
            .book-card-wrapper {
                flex: 1 1 calc(33.33% - 20px); /* 3 items per row on medium screens */
            }
        }

        @media (max-width: 768px) {
            .book-card-wrapper {
                flex: 1 1 calc(50% - 20px); /* 2 items per row on smaller screens */
            }
        }

        @media (max-width: 576px) {
            .book-card-wrapper {
                flex: 1 1 calc(100% - 20px); /* 1 item per row on mobile screens */
            }
        }
    </style>
</head>
<body>
    <!-- MENU SECTION START-->
    <?php include('header.php'); ?>
    <!-- MENU SECTION END-->
    <div class="content-wrapper">
        <div class="container">
            <div class="row pad-botm">
            <div class="card-header bg-dark text-white text-center">
                        <h2>Books</h2>
                    </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <!-- Advanced Tables -->
                    <div class="panel panel-default">
                        <div class="panel-body">
                            <div class="book-container">
                                <?php
                                $sql = "SELECT books.Book_Name, category_master.Category_Name, authors.Author_Name, books.ISBNNumber, books.BookPrice, books.id as bookid, books.bookImage, books.isIssued from books JOIN category_master on category_master.id=books.CatId JOIN authors on authors.author_id=books.AuthorId";
                                $query = $con1->prepare($sql);
                                $query->execute();
                                $results = $query->fetchAll(PDO::FETCH_OBJ);
                                if ($query->rowCount() > 0) {
                                    foreach ($results as $result) {
                                ?>  
                                <div class="book-card-wrapper">
                                    <div class="book-card">
                                        <!-- Book Image -->
                                        <img src="assets/images/booksimages/<?php echo htmlentities($result->bookImage);?>" alt="<?php echo htmlentities($result->Book_Name); ?>" class="img-fluid">
                                        <!-- Book Name -->
                                        <h5><?php echo htmlentities($result->Book_Name); ?></h5>
                                        <!-- Category Name -->
                                        <p><strong>Category:</strong> <?php echo htmlentities($result->Category_Name); ?></p>
                                        <!-- Author Name -->
                                        <p><strong>Author:</strong> <?php echo htmlentities($result->Author_Name); ?></p>
                                        <!-- ISBN -->
                                        <p><strong>ISBN:</strong> <?php echo htmlentities($result->ISBNNumber); ?></p>

                                        <!-- Issue Button -->
                                        <?php if($result->isIssued == '1'): ?>
                                            <p style="color:red; font-weight: bold;">Book Already Issued</p>
                                        <?php else: ?>
                                            <a href="issue_book.php?id=<?php echo htmlentities($result->bookid); ?>" class="btn-issue">Issue Book</a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <?php 
                                    } 
                                } else {
                                    echo "<p>No books available.</p>";
                                }
                                ?>  
                            </div>
                        </div>
                    </div>
                    <!-- End Advanced Tables -->
                </div>
            </div>
        </div>
    </div>
    <!-- CONTENT-WRAPPER SECTION END-->
    <?php include('footer.php'); ?>
    <!-- FOOTER SECTION END-->

    <!-- JAVASCRIPT FILES PLACED AT THE BOTTOM TO REDUCE THE LOADING TIME -->
    <!-- CORE JQUERY -->
    <script src="assets/js/jquery-3.7.1.min.js"></script>
    <!-- BOOTSTRAP SCRIPTS -->
    <script src="assets/js/bootstrap.js"></script>
    <!-- DATATABLE SCRIPTS -->
    <script src="assets/js/dataTables/jquery.dataTables.js"></script>
    <script src="assets/js/dataTables/dataTables.bootstrap.js"></script>
    <!-- CUSTOM SCRIPTS -->
    <script src="assets/js/custom.js"></script>

</body>
</html>
