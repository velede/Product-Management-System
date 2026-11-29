<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Management</title>
    <style>
        * {
            box-sizing: border-box;
        }

        .btn-delete{      

            display: inline-block;
            padding: 0.55rem 1rem;
            background: #dc2626;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
        }

        .btn-delete:hover{
            background: #991b1b;
        }

        .form-group {
            width: 100%;
            max-width: 420px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.35rem;
        }

        body {
            font-family: system-ui, -apple-system, sans-serif;
            margin: 0;
            padding: 1.5rem;
            background: #f6f7f9;
            color: #1f2937;
            line-height: 1.5;
        }

        .container {
            max-width: 1100px;
            text-align: center;
            margin: 0 auto;
            background: #ffffff;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
        }

        .header {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.25rem;
        }

        h1 {
            margin: 0;
            font-size: 1.6rem;
        }

        .btn {
            display: inline-block;
            padding: 0.55rem 1rem;
            background: #2563eb;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
        }

        .btn:hover {
            background: #1d4ed8;
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 680px;
        }

        th, td {
            padding: 0.75rem 0.9rem;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
            vertical-align: middle;
        }

        th {
            background: #f3f4f6;
            font-weight: 600;
            font-size: 0.9rem;
        }

        tr:hover td {
            background: #f9fafb;
        }

        .product-img {
            width: 72px;
            height: 72px;
            object-fit: cover;
            border-radius: 6px;
            display: block;
        }

        .badge {
            display: inline-block;
            padding: 0.2rem 0.55rem;
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .in-stock {
            background: #dcfce7;
            color: #166534;
        }

        .out-of-stock {
            background: #fee2e2;
            color: #991b1b;
        }

        .modal {
            border: none;
            border-radius: 10px;
            padding: 0;
            max-width: 420px;
            width: 90%;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        .modal::backdrop {
            background: rgba(17, 24, 39, 0.55);
        }

        .modal-content {
            padding: 1.5rem;
            text-align: center;
        }

        .modal-content h2 {
            margin: 0 0 0.5rem;
            font-size: 1.25rem;
        }

        .modal-content p {
            margin: 0 0 1.25rem;
            color: #4b5563;
        }

        .modal-actions {
            display: flex;
            justify-content: center;
            gap: 0.75rem;
        }

        .btn-cancel {
            padding: 0.55rem 1rem;
            background: #e5e7eb;
            color: #1f2937;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-cancel:hover {
        background: #d1d5db;
}


    </style>
</head>
<body>
    
        <div class="container">
            <p><?= "Product name: " . htmlspecialchars($product['name']) ?></p>
            <p><?= "Product description: " . htmlspecialchars($product['description']) ?></p>
            <p><?= "Product price: " . htmlspecialchars($product['price']) ?></p>
            <p><?= "Product image: " . htmlspecialchars($product['image']) ?></p>
            <p><?= "Product availability date: " . htmlspecialchars($product['availability_date']) ?></p>
            <p><?= "Product stock: " . htmlspecialchars($product['stock']) ?></p>







            <form method="POST" action="/product/delete" style="display: inline;">
                <input type="hidden" name="id" value="<?= htmlspecialchars((string)($product['id'] ?? '')) ?>">
                <button type="submit" class="btn-delete">
                    Delete Product
                </button>
            </form>

            <p>
                <a href="/product/edit?id=<?= (int) $product['id'] ?>" class="btn">Edit this product</a>
            </p>

            <p>
                <a href="/">Back to products</a>
            </p>
        </div>
        
    

    
</body>
</html>