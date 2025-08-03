<div class="container my-5">
    <style>
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
        }
        .product-card {
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            background-color: #fff;
            transition: box-shadow 0.3s;
        }
        .product-card:hover {
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .product-card img {
            max-width: 100%;
            height: 180px;
            object-fit: contain;
            margin-bottom: 10px;
        }
        .product-card h5 {
            font-size: 18px;
            margin-bottom: 5px;
        }
        .product-card .price {
            font-size: 16px;
            color: #e74c3c;
        }
        .product-card a.btn {
            margin-top: 10px;
        }
    </style>
<?php require_once PATH_ROOT . '/views/layouts/header.php'; ?>
    <h2 class="mb-4">Sản phẩm mới nhất</h2>
    <div class="product-grid">
        <?php foreach ($products as $product): ?>
            <div class="product-card">
                <img src="<?= $product['image'] ?>" alt="<?= $product['name'] ?>">
                <h5><?= $product['name'] ?></h5>
                <div class="price"><?= number_format($product['price'], 0, ',', '.') ?>đ</div>
                <a href="?controller=product&action=detail&id=<?= $product['id'] ?>" class="btn btn-primary">Xem chi tiết</a>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once PATH_ROOT . '/views/layouts/footer.php'; ?>