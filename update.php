<?php
session_start();
include "protect.php";

$id=$_GET['id'];
$action=$_GET['action'];

if($action=="plus") $_SESSION['cart'][$id]++;
if($action=="minus"){
    $_SESSION['cart'][$id]--;
    if($_SESSION['cart'][$id]<=0) unset($_SESSION['cart'][$id]);
}

header("Location: cart.php");
exit;
?>