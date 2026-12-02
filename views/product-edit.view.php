<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Product Management System</h1>

        </div>
        <form class="form-group" method="POST" enctype="multipart/form-data">
            <label for="name">Name (max. 100 characters)</label>
            <div>
                <input
                    type="text"
                    name="name"
                    id="name"
                    minlength="1"
                    maxlength="100"
                    value="<?= htmlspecialchars($_POST['name'] ?? $product['name'] ?? '') ?>"
                    required
                >

                <?php if (!empty($errors['name'])): ?>
                    <p class="error-text"><?= htmlspecialchars($errors['name']) ?></p>
                <?php endif; ?>
            </div>

            <label for="description">Description (max. 200 characters)</label>
            <div>
                <textarea name="description" id="description" maxlength="200"><?= htmlspecialchars($_POST['description'] ?? $product['description'] ?? '') ?></textarea>
            </div><br>

            <label for="price">Price (min.0)</label>
            <div>
                <input
                    type="number"
                    name="price"
                    id="price"
                    step="0.01"
                    min="0"
                    max="1000000"
                    value="<?= htmlspecialchars((string) ($_POST['price'] ?? $product['price'] ?? '')) ?>"
                    required
                >

                <?php if (!empty($errors['price'])): ?>
                    <p class="error-text"><?= htmlspecialchars($errors['price']) ?></p>
                <?php endif; ?>
            </div>

            <br>

            <label for="image">Image</label>
            <div>
                <?php if (!empty($product['image'])): ?>
                    <div>
                        <img 
                        src="/<?= htmlspecialchars(ltrim($product['image'], '/')) ?>" 
                        alt="<?= htmlspecialchars($product['name'] ?? 'Product image') ?>"
                        style="max-width: 150px; height: auto; border-radius: 6px; display: block;"
                        >
                        
                    </div>
                <?php endif; ?>
                <input type="file" name="image" id="image" accept=".png, .jpg, .jpeg, .image">

            </div>
            <br>

            <label for="availability_date">Availability date</label>
            <div>
                <input
                    type="date"
                    name="availability_date"
                    id="availability_date"
                    value="<?= htmlspecialchars($_POST['availability_date'] ?? $product['availability_date'] ?? '') ?>"
                    required
                >

                <?php if (!empty($errors['availability_date'])): ?>
                    <p class="error-text"><?= htmlspecialchars($errors['availability_date']) ?></p>
                <?php endif; ?>
            </div>
            <br>

            <label for="stock">Stock</label>
            <div>
                <?php $inStock = isset($_POST['name']) ? isset($_POST['stock']) : !empty($product['stock']); ?>
                <input type="checkbox" name="stock" id="stock" value="1" <?= $inStock ? 'checked' : '' ?>> In stock
            </div>
            <br>

            <p>
                <button class="btn" type="submit">Update</button>
            </p>

            <div>
                <a href="/product?id=<?= (int) $product['id'] ?>" class="btn-back-to-products">Back to product</a>
            </div>
        </form>
    </div>
</body>
</html>