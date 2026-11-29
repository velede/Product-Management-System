<?php

$dsn = "mysql:host=localhost;port=3306;dbname=product-management";

$pdo = new PDO($dsn, 'root');

$id = $_GET['id'];
// $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$statement = $pdo->prepare('SELECT * FROM products WHERE id = :id');
$statement->execute(['id' => $id]);
$product = $statement->fetch(PDO::FETCH_ASSOC);


require "views/product.view.php";