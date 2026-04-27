<?php
include "init.php";
include "db.php";
include "protect.php";

$stmt = $pdo->query("SELECT * FROM products");
$products = $stmt->fetchAll();
?>

<link rel="stylesheet" href="http://localhost:9090/panier/style.css?v=123">

<h2>Produits</h2>

<a class="btn" href="cart.php">🛒 Panier</a>
<a class="btn" href="logout.php">Logout</a>

<?php foreach ($products as $p): ?>
<div class="card">
    <h3><?= $p['name'] ?></h3>
    <p><?= $p['price'] ?> TND</p>
    <a class="btn" href="add.php?id=<?= $p['id'] ?>">Ajouter</a>
</div>
<?php endforeach; ?>