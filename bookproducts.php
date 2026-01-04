<?php
include_once("header.php");
// include_once("admin_authentication.php");
?>
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <link rel="icon" href="assets/images/favicon.png" type="image/gif" />
    <title>Library System</title>
    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.css" />
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link href="assets/css/font-awesome.min.css" rel="stylesheet" />
    <link href="assets/css/style.css" rel="stylesheet" />
    <link href="assets/css/responsive.css" rel="stylesheet" />
    <script src="assets/js/jquery-3.7.1.min.js"></script>
    <script src="assets/js/jquery.validate.js"></script>
    <script src="assets/js/additional-methods.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <style>
        .card {
            height: 100%; /* Make all cards the same height */
        }
        .card-body {
            display: flex;
            flex-direction: column;
            justify-content: space-between; /* Space out the content */
        }
        product-card {
        border: 1px solid #ccc;
        padding: 15px;
        margin: 10px;
        border-radius: 5px;
        width: 200px;
        text-align: center;
        opacity: 1;
    }

    .out-of-stock {
        opacity: 0.5;
        pointer-events: none;
    }

    .disabled-button {
        background-color: #ccc;
        color: #666;
        cursor: not-allowed;
    }

    .out-of-stock-text {
        top: 0;
        left: 0;
        width: 100%;
        height: auto;
        background: rgba(211, 211, 211, 0.5);
        color: red;
        font-weight: bold;
        font-size: 18px;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 5px;
    }

    @media (max-width: 768px) {
        .container {
            text-align: center;
        }
    }
    </style>
</head>
<div class="container">
    <div class="row text-center">
        <div class="col-12 bg-dark text-white p-4 align-center">
            <h1>Product Gallery</h1>
        </div>
    </div>
    <br>

    <div class="col-md-8 col-12 mb-2 mb-md-0">
                        <form method="GET" action="">
                            <div class="input-group">
                                <input type="text" name="search" class="form-control" placeholder="Search..." value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
                                <div class="input-group-append">
                                    <button class="btn btn-dark" type="submit">Search</button>
                                </div>
                            </div>
                        </form>
                    </div>

    <?php
    // Fetch products from the database
    $search = isset($_GET['search']) ? $_GET['search'] : '';

    // Modify the SQL query to include the search condition
    $search_query = '';
    if (!empty($search)) {
        $search_query = "WHERE product_name LIKE '%$search%'  OR category_id LIKE '%$search%' OR discounted_price LIKE '%$search%' OR status LIKE '%$search%'";
    }

    // Get the total number of records matching the search query
    $query = "SELECT * FROM products $search_query";
    $result = mysqli_query($con, $query);
    $total_records = mysqli_num_rows($result);
    ?>
    <div class="row p-4 gy-4">
        <?php
        // Check if there are products
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
        ?>
                <div class="col-xxl-3 col-xl-3 col-lg-4 col-md-6 col-sm-12 text-center">
                    <div class="card <?php if ($row['quantity'] == 0) echo 'out-of-stock'; ?>" style="position: relative;">
                        <?php if ($row['quantity'] == 0): ?>
                            <div class="out-of-stock-text">Out of Stock</div>
                        <?php endif; ?>
                        <div class="ratio ratio-1x1">
                            <img src="admin/assets/book_imgs/<?php echo $row['main_image']; ?>" class="card-img-top img-fluid" alt="<?php echo $row['product_name']; ?>">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $row['product_name']; ?></h5>
                            <?php if ($row['price'] > 0 && $row['discount'] != 0): ?>
                                <?php $discounted_price = $row['price'] - ($row['discount'] * $row['price'] / 100); ?>
                                <span class="card-text" style="text-decoration: line-through;">Price: Rs. <?php echo $row['price']; ?></span><br>
                                <span class="cart-text"><?php echo $row['discount'] . "% Discount"; ?></span><br>
                                <span class="card-text">Price: Rs. <?php echo number_format($discounted_price, 2); ?></span><br>
                            <?php else: ?>
                                <span class="card-text">Price: Rs. <?php echo number_format($row['price'], 2); ?></span><br>
                            <?php endif; ?>
                            <br>
                            <div class="d-flex justify-content-between">
                                <a href="add_to_cart.php?id=<?php echo $row['id']; ?>" class="btn btn-success"><i class="fa fa-cart-plus"></i></a>
                                <a href="view_product.php?id=<?php echo $row['id']; ?>" class="btn btn-success"><i class="fa fa-eye"></i></a>
                                <a href="add_to_wishlist.php?id=<?php echo $row['id']; ?>" class="btn btn-success"><i class="fa fa-heart"></i></a>
                                <a href="issue_book.php?id=<?php echo $row['id']; ?>" class="btn btn-warning">Issue</a> 
                                </div>
                        </div>
                    </div>
                </div>
        <?php
            }
        } else {
            echo '<div class="col-12">
                    <p>No products found.</p>
                </div>';
        }
        ?>
    </div>
</div>

<?php
include_once("footer.php");
?>