<?php
include_once("header.php");
include("dbc/dbcon.php");

$id = $_GET['id'];

$query = "DELETE FROM `orders` where sub_order_id='$id'";
// $query = "DELETE FROM `users` WHERE user_id = '$id'";

if(mysqli_query($con, $query)) 
{
    setcookie('success', "order Canceled successfully", time() + 5, "/");
} 
else 
{
    setcookie('error', "Error in Cencelling order", time() + 5, "/");
}
?>
<script>
    window.location.href = "user_orders.php";
</script>

<?php
include_once("footer.php");

?>