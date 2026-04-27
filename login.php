<?php
include "init.php";
?>

<link rel="stylesheet" href="http://localhost:9090/panier/style.css?v=123">
<div class="box">
<h2>Login</h2>

<form method="POST">
    <input type="text" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Mot de passe" required>
    <button class="btn">Login</button>
    
</form>

<?php
if ($_POST) {

    if ($_POST['email']=="admin@test.com" && $_POST['password']=="1234") {

        $_SESSION['user']="admin";
        $_SESSION['cart'] = [];

        header("Location: index.php");
        exit;

    } else {
        echo "<p class='error'>Login incorrect</p>";
    }
}
?>
</div>