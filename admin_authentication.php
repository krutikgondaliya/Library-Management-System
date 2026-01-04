<?php
if (!isset($_SESSION['user'])) {
?>
    <script>
        window.location.href = "userlogin.php";
    </script>
<?php
}
?>