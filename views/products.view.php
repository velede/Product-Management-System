<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Product Management System</h1>
            <a href="/products/create" class="btn">Create a product</a>
        </div>

        <form action="/" method="GET" class="search-form">
            <input 
            type="text"
            name="search"
            placeholder="Search product by name..."
            value="<?= htmlspecialchars($search) ?>"
            >
            <button type="submit" class="btn-search">Search</button>
            <?php if($search != ''): ?>
                <!-- <a href="/" class="btn-reset">Reset</a> -->
                 <button type="button" class="btn-reset" onclick="window.location='/'">Reset</button>
            <?php endif; ?>
        </form>

        <?php if (!empty($flash)): ?>
            <div class="alert <?= $flash['type'] == 'success' ? 'alert-success' : 'alert-error' ?>">
                <?= htmlspecialchars($flash['message']) ?>
            </div>
        <?php endif; ?>
        <?php if (empty($products)): ?>
            <p>No products found</p>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Price</th>
                            <th>Image</th>
                            <th>Availability date</th>
                            <th>Stock status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td>
                                    <a href="/product?id=<?= (int) $product['id'] ?>">
                                        <?= htmlspecialchars($product['name']) ?>
                                    </a>
                                </td>
                                <td><?= htmlspecialchars($product['description'] ?? '') ?></td>
                                <td><?= htmlspecialchars((string) $product['price']) ?></td>
                                <td>
                                    <?php if (!empty($product['image'])): ?>
                                        <img
                                            src="/<?= htmlspecialchars(ltrim($product['image'], '/')) ?>"
                                            alt="<?= htmlspecialchars($product['name']) ?>"
                                            class="product-img"
                                        >
                                    <?php else: ?>
                                        No image
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($product['availability_date'] ?? '-') ?></td>
                                <td>
                                    <?php $inStock = !empty(htmlspecialchars($product['stock'])); ?>
                                    <span class="badge <?= $inStock ? 'in-stock' : 'out-of-stock' ?>">
                                        <?= $inStock ? 'In stock' : 'Out of stock' ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="/?page=<?= $page - 1 ?>" class="btn">Previous</a>
            <?php endif; ?>

            <span>Page <?= $page ?> of <?= $totalPages ?></span>

            <?php if ($page < $totalPages): ?>
                <a href="/?page=<?= $page + 1 ?>" class="btn">Next</a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>