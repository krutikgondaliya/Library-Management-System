<!DOCTYPE html>
<html lang="en">
<?php
include("header.php");
include("dbc/dbcon.php");
// include_once 'product-action.php';
// session_start();
error_reporting(0);

if (empty($_SESSION["user"])) {
    header('location:userlogin.php');
    exit();
}

$offers = mysqli_query($db, "SELECT * FROM offers WHERE valid_from <= CURDATE() AND valid_to >= CURDATE()");

$item_total = 0;
if (!empty($_SESSION["cart_item"])) {
    foreach ($_SESSION["cart_item"] as $item) {
        $item_total += ($item["price"] * $item["quantity"]);
    }
}

$discount_amount = 0;
$final_total = $item_total;

if (isset($_POST['apply_offer']) && isset($_POST['offer_id'])) {
    $offer_id = intval($_POST['offer_id']);
    $offer_query = mysqli_query($db, "SELECT * FROM offers WHERE id = $offer_id");
    $selected_offer = mysqli_fetch_assoc($offer_query);

    if ($selected_offer) {
        $discount_amount = ($item_total * $selected_offer['discount_percentage']) / 100;
        $final_total = $item_total - $discount_amount;
    }
}

require('stripe-php-master/init.php');
\Stripe\Stripe::setApiKey('#'); // add your Key

function function_alert($message, $redirect) {
    echo "<script>alert('$message');</script>";
    echo "<script>window.location.replace('$redirect');</script>";
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['payment_method'])) {
    $payment_method = $_POST['payment_method'];

    if ($payment_method == 'cod') {
        foreach ($_SESSION["cart_item"] as $item) {
            $SQL = "INSERT INTO users_orders (u_id, title, quantity, price, final_total, payment_method, status) VALUES (
                '" . $_SESSION["user_id"] . "',
                '" . $item["title"] . "',
                '" . $item["quantity"] . "',
                '" . $item["price"] . "',
                '" . $final_total . "',
                'cash Payment',
                'in process')";
            mysqli_query($db, $SQL);
        }

        unset($_SESSION["cart_item"]);
        function_alert('Thank you! Your order has been placed with Cash on Delivery.', 'your_orders.php');
    } elseif ($payment_method == 'card' && isset($_POST['stripeToken'])) {
        $token = $_POST['stripeToken'];
        try {
            $charge = \Stripe\Charge::create([
                'amount' => $final_total * 100, // Convert to cents
                'currency' => 'usd',
                'description' => 'Order Payment',
                'source' => $token,
            ]);

            if ($charge->status === 'succeeded') {
                foreach ($_SESSION["cart_item"] as $item) {
                    $SQL = "INSERT INTO users_orders (u_id, title, quantity, price, final_total, payment_method, status) VALUES (
                        '" . $_SESSION["user_id"] . "',
                        '" . $item["title"] . "',
                        '" . $item["quantity"] . "',
                        '" . $item["price"] . "',
                        '" . $final_total . "',
                        'Card Payment',
                        'in process')";
                    mysqli_query($db, $SQL);
                }

                unset($_SESSION["cart_item"]);
                function_alert('Thank you! Your payment was successful, and your order has been placed.', 'your_orders.php');
            } else {
                echo "<script>alert('Payment failed. Please try again.');</script>";
            }
        } catch (Exception $e) {
            echo "<script>alert('Error: " . $e->getMessage() . "');</script>";
        }
    }
}
?>

<head>
    <meta charset="utf-8">
    <title>Checkout</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <script src="https://js.stripe.com/v3/"></script>
</head>

<body>
    <div class="container mt-5">
        <h1>Checkout</h1>
        <div class="widget clearfix">
            <div class="widget-body">
                <h4>Cart Summary</h4><br>
                <form method="post" action="">
                    <div class="form-group">
                        <label for="offer">Select an Offer</label>
                        <select class="form-control" name="offer_id" id="offer">
                            <option value="">--select Offer--</option>
                            <?php while ($row = mysqli_fetch_assoc($offers)) { ?>
                                <option value="<?php echo $row['id']; ?>">
                                    <?php echo $row['title'] . " (" . $row['discount_percentage'] . "% Off)"; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                    <button type="submit" name="apply_offer" class="btn btn-primary">Apply Offer</button>
                </form>

                <table class="table">
                    <tbody>
                        <tr>
                            <td>Cart Subtotal</td>
                            <td><?php echo "Rs " . number_format($item_total, 2); ?></td>
                        </tr>
                        <tr>
                            <td>Delivery Charges</td>
                            <td>Free</td>
                        </tr>
                        <?php if ($discount_amount > 0) { ?>
                            <tr>
                                <td>Discount Applied</td>
                                <td>-<?php echo "Rs " . number_format($discount_amount, 2); ?></td>
                            </tr>
                        <?php } ?>
                        <tr>
                            <td><strong>Final Total</strong></td>
                            <td><strong><?php echo "Rs " . number_format($final_total, 2); ?></strong></td>
                        </tr>
                    </tbody>
                </table>

                <h4>Select Payment Method</h4>
                <form id="payment-form" action="checkout.php" method="post">
                    <label>
                        <input type="radio" name="payment_method" value="cod" checked onclick="togglePaymentMethod()">
                        Cash on Delivery
                    </label><br>
                    <label>
                        <input type="radio" name="payment_method" value="card" onclick="togglePaymentMethod()"> Card
                        Payment
                    </label>

                    <div id="card-section" style="display: none; margin-top: 20px;">
                        <div id="card-element"></div>
                        <div id="card-errors" role="alert"></div>
                    </div>

                    <button class="btn btn-success btn-block mt-3" id="submit-btn" type="submit">Place Order</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        var stripe = Stripe('pk_test_51Pdsti2L70MHd4ltRcnHl0DVEx3MhiyrutgFxIv5DcnhNaUnU5uHYH2HP5FHHv7zb95gDEhNN2N5oDgAU7FAMmXV00ghhmdwYv');
        var elements = stripe.elements();
        var style = {
            base: {
                color: "#32325d",
                fontFamily: '"Helvetica Neue", Helvetica, sans-serif',
                fontSmoothing: "antialiased",
                fontSize: "16px",
                "::placeholder": {
                    color: "#aab7c4"
                }
            },
            invalid: {
                color: "#fa755a",
                iconColor: "#fa755a"
            }
        };

        var card = elements.create("card", { style: style });
        card.mount("#card-element");

        card.addEventListener('change', function (event) {
            var displayError = document.getElementById('card-errors');
            displayError.textContent = event.error ? event.error.message : '';
        });

        function togglePaymentMethod() {
            const paymentMethod = document.querySelector('input[name="payment_method"]:checked').value;
            const cardSection = document.getElementById('card-section');
            document.getElementById('submit-btn').innerText = paymentMethod === 'card' ? 'Pay with Card' : 'Place Order';
            cardSection.style.display = paymentMethod === 'card' ? 'block' : 'none';
        }

        var form = document.getElementById('payment-form');
        form.addEventListener('submit', function (event) {
            const paymentMethod = document.querySelector('input[name="payment_method"]:checked').value;
            if (paymentMethod === 'card') {
                event.preventDefault();
                stripe.createToken(card).then(function (result) {
                    if (result.error) {
                        document.getElementById('card-errors').textContent = result.error.message;
                    } else {
                        var hiddenInput = document.createElement('input');
                        hiddenInput.setAttribute('type', 'hidden');
                        hiddenInput.setAttribute('name', 'stripeToken');
                        hiddenInput.setAttribute('value', result.token.id);
                        form.appendChild(hiddenInput);
                        form.submit();
                    }
                });
            }
        });
    </script>
</body>
</html>
