<?php
include "init.php";
include "db.php";
include "protect.php";

$total = 0;
?>

<link rel="stylesheet" href="http://localhost:9090/panier/style.css?v=123">

<h2>Panier</h2>

<?php
if (empty($_SESSION['cart'])) {
    echo "Panier vide";
    exit;
}

foreach ($_SESSION['cart'] as $id => $qty) {

$stmt = $pdo->prepare("SELECT * FROM products WHERE id=?");
$stmt->execute([$id]);
$p = $stmt->fetch();

if (!$p) continue;

$sub = $p['price'] * $qty;
$total += $sub;
?>

<div class="card">
    <h3><?= $p['name'] ?></h3>
    <p><?= $qty ?> x <?= $p['price'] ?> = <?= $sub ?></p>

    <a class="btn" href="update.php?id=<?= $id ?>&action=plus">+</a>
    <a class="btn" href="update.php?id=<?= $id ?>&action=minus">-</a>
    <a class="btn red" href="delete.php?id=<?= $id ?>">Delete</a>
</div>

<?php } ?>

<h3>Total: <?= $total ?> TND</h3>

<a class="btn green" href="checkout.php">Valider commande</a>