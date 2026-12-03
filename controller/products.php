<?php
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$dsn = "mysql:host=localhost;port=3306;dbname=product-management";
$pdo = new PDO($dsn, 'root');

$search = trim($_GET['search'] ?? '');
$perPage = 10;
$page = max(1, (int)($_GET['page'] ?? 1));

if($search != ''){
    $where = 'WHERE name LIKE :search';
}else{
    $where = '';
}

$like = '%' . $search . '%';

$countStatement = $pdo->prepare("SELECT COUNT(*) FROM products $where");
if ($search != '') {
    $countStatement->execute([':search' => $like]);
} else {
    $countStatement->execute();
}
$totalProducts = (int)$countStatement->fetchColumn();

$totalPages = max(1, (int)ceil($totalProducts/$perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$statement = $pdo->prepare("SELECT * FROM products $where LIMIT :limit OFFSET :offset");
if ($search != '') {
    $statement->bindValue(':search', $like, PDO::PARAM_STR);
}
$statement->bindValue(':limit', $perPage, PDO::PARAM_INT);
$statement->bindValue(':offset', $offset, PDO::PARAM_INT);
$statement->execute();

$products = $statement->fetchAll();

if (isset($_GET['ajax']) && $_GET['ajax'] === '1') {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'products' => $products,
        'totalProducts' => $totalProducts,
        'totalPages' => $totalPages,
        'page' => $page,
    ]);
    exit;
}


require "views/products.view.php";