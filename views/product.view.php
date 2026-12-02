<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Management</title>

    <link rel="stylesheet" href="/style.css">
</head>

<body>

    <div class="container">

        <div class="header">
            <h1>Product Management System</h1>

        </div>

        <div class="product-details">
            <p><?= "Product name: " . htmlspecialchars($product['name']) ?></p>
            <p><?= "Product description: " . htmlspecialchars($product['description']) ?></p>
            <p><?= "Product price: " . htmlspecialchars($product['price']) ?></p>
            <!-- <p><?= "Product image: " . htmlspecialchars($product['image']) ?></p> -->
            <p><?= "Product availability date: " . htmlspecialchars($product['availability_date']) ?></p>
            <p><?= "Product stock: " . htmlspecialchars($product['stock']) ?></p>
        </div>


        <div class="positioning-buttons">

            <p>
                <a href="/product/edit?id=<?= (int) $product['id'] ?>" class="btn">Edit this product</a>
            </p>

            <p>
                <a href="/" class="btn-back-to-products">Back to products</a>
            </p>

            <button type="button" class="btn-delete" onclick="document.getElementById('deleteDialog').showModal()">
                Delete Product
            </button>

            <dialog id="deleteDialog" class="confirm-modal">
                <p>Are you sure?</p>
                <form method="POST" action="/product/delete" style="display: inline;">
                    <input type="hidden" name="id" value="<?= htmlspecialchars((string)($product['id'] ?? '')) ?>">
                    <button type="submit" class="btn-delete">
                        Delete Product
                    </button>
                    <button type="button" class="btn-cancel" onclick="document.getElementById('deleteDialog').close()">Cancel</button>
                </form>
            </dialog>

        </div>


    </div>




</body>

</html>