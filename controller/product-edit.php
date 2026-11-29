<?php

$dsn = "mysql:host=localhost;port=3306;dbname=product-management";
$pdo = new PDO($dsn, 'root');

$id =$_GET['id'];

$statement = $pdo->prepare('SELECT * FROM products WHERE id = :id');
$statement->execute(['id' => $id]);
$product = $statement->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = $_POST['price'] ?? 0;
    $availabilityDate = $_POST['availability_date'] ?? null;
    $stock = isset($_POST['stock']) ? 1 : 0;
    $image = $product['image'];

    if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $fileName = time() . '_' . basename($_FILES['image']['name']);
        $targetPath = 'uploads/' . $fileName;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
            $image = $targetPath;
        }
    }

    if ($name !== '') {
        $update = $pdo->prepare('
            UPDATE products
            SET name = :name,
                description = :description,
                price = :price,
                image = :image,
                availability_date = :availability_date,
                stock = :stock
            WHERE id = :id
        ');

        $update->execute([
            'name' => $name,
            'description' => $description,
            'price' => $price,
            'image' => $image,
            'availability_date' => $availabilityDate,
            'stock' => $stock,
            'id' => $id,
        ]);

        $_SESSION['flash'] = [
            'type' => 'success',
            'message' => 'Product updated',
        ];

        header('Location: /');
        exit;
    }
}

require "views/product-edit.view.php";