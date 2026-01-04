<?php
session_start();
include('header.php');

// Initialize the cart if it doesn't exist
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add to cart functionality
if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];

    // Add the product to the cart
    $_SESSION['cart'][$product_id] = [
        'name' => $product_name,
        'price' => $product_price,
        'quantity' => 1
    ];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">

<div class="container mx-auto mt-10">
    <h1 class="text-2xl font-bold mb-6">Products</h1>
    
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="bg-white p-5 rounded shadow">
            <h2 class="text-lg font-semibold">Product 1</h2>
            <p>$10.00</p>
            <form method="POST">
                <input type="hidden" name="product_id" value="1">
                <input type="hidden" name="product_name" value="Product 1">
                <input type="hidden" name="product_price" value="10.00">
                <button type="submit" name="add_to_cart" class="mt-3 px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Add to Cart</button>
            </form>
        </div>

        <div class="bg-white p-5 rounded shadow">
            <h2 class="text-lg font-semibold">Product 2</h2>
            <p>$20.00</p>
            <form method="POST">
                <input type="hidden" name="product_id" value="2">
                <input type="hidden" name="product_name" value="Product 2">
                <input type="hidden" name="product_price" value="20.00">
                <button type="submit" name="add_to_cart" class="mt-3 px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Add to Cart</button>
            </form>
        </div>

        <!-- Add more products as needed -->
    </div>

    <h1 class="text-2xl font-bold mt-10">Shopping Cart</h1>
    <div class="bg-white p-5 rounded shadow mt-5">
        <?php if (empty($_SESSION['cart'])): ?>
            <p>Your cart is empty.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($_SESSION['cart'] as $item): ?>
                    <li class="flex justify-between">
                        <span><?php echo $item['name']; ?></span>
                        <span>$<?php echo $item['price']; ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</div>

</body>
</html>

<?php
include('footer.php');

?>