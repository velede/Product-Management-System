<?php
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$dsn = "mysql:host=localhost;port=3306;dbname=product-management";

$pdo = new PDO($dsn, 'root');

$id = $_POST['id'];

$deleteStatement = $pdo->prepare("delete from products where id = :id");
$deleteStatement->execute(['id'=>$id]);

if($deleteStatement->rowCount() > 0){
    $_SESSION['flash']=[
        'type' => 'success',
        'message' => 'Product deleted'
    ];
} else {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Product NOT deleted'
    ];
}
header('Location: /');
exit;