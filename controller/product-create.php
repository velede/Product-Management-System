<?php

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$dsn = "mysql:host=localhost;port=3306;dbname=product-management";

$pdo = new PDO($dsn, 'root');




if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $errors = [];
    //var_dump($_POST);
    
        $name = trim($_POST['name']);
        $description = trim($_POST['description']);
        $price = trim($_POST['price']);
        $image = trim($_POST['image']);
        $availability_date = trim($_POST['availability_date']);
        $stock = isset($_POST['stock']) ? 1:0;

        if($name == ''){
            $errors['name'] = "Invalid name product";
        }

        if(!is_numeric($price) || $price==''){
            $errors['price'] = "Invalid price";
        }

        if($availability_date == ''){
            $errors['availability_date'] = "Invalid date";
        }


        if(empty($errors)){

        $statement = $pdo->prepare('INSERT INTO products (name, description, price, image, availability_date, stock) VALUES (:name, :description, :price, :image, :availability_date, :stock)');

        $statement->execute([
            'name' => $name,
            'description' => $description,
            'price' => $price,
            'image' => $image,
            'availability_date' => $availability_date,
            'stock' => $stock
        ]);



        if($statement->rowCount() > 0){
            $_SESSION['flash']=[
                'type' => 'success',
                'message' => 'Product created'
            ];
        } else {
            $_SESSION['flash'] = [
                'type' => 'error',
                'message' => 'Product NOT created'
            ];
        }

        header('Location: /');
        exit;

        }


}


require "views/product-create.view.php";