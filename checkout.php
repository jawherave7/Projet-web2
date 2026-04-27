<?php
session_start();
include "db.php";
include "protect.php";

$total=0;

foreach($_SESSION['cart'] as $id=>$qty){

$stmt=$pdo->prepare("SELECT * FROM products WHERE id=?");
$stmt->execute([$id]);
$p=$stmt->fetch();

$total+=$p['price']*$qty;
}
?>

<link rel="stylesheet" href="http://localhost:9090/panier/style.css?v=123">

<div class="box">

<h2>Validation</h2>

<p>Total: <?= $total ?> TND</p>

<form method="POST">
    <input type="text" name="name" placeholder="Nom" required><br>
    <input type="password" name="password" placeholder="Mot de passe" required><br>
    <button class="btn">Confirmer</button>
</form>

</div>

<?php
if($_POST){

if($_POST['password']!="1234"){
    echo "<p class='error'>Mot de passe incorrect</p>";
    exit;
}

$stmt=$pdo->prepare("INSERT INTO orders(total) VALUES(?) RETURNING id");
$stmt->execute([$total]);
$order_id=$stmt->fetchColumn();

foreach($_SESSION['cart'] as $id=>$qty){

$stmt=$pdo->prepare("INSERT INTO order_items(order_id,product_id,quantity)
VALUES(?,?,?)");

$stmt->execute([$order_id,$id,$qty]);
}

unset($_SESSION['cart']);

echo "<h2 class='success'>Commande validée ✅</h2>";
}
?>