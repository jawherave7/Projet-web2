<?php
include "init.php";
include "protect.php";

$id = $_GET['id'];

$_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;

header("Location: index.php");
exit;
?>