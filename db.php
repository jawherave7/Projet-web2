<?php
$pdo = new PDO("pgsql:host=localhost;dbname=panier_db", "postgres", "1234");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>