<?php
include "init.php";
include "protect.php";

$id = $_GET['id'];
unset($_SESSION['cart'][$id]);

header("Location: cart.php");
exit;
?>