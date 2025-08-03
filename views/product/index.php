<?php require_once PATH_ROOT . '/views/layouts/header.php'; ?>

<style>
    .product-list {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        margin-top: 20px;
    }

    .product-card {
        width: 220px;
        border: 1px solid #eee;
        border-radius: 10px;
        padding: 12px;
        text-align: center;
        background-color: #fff;
        transition: transform 0.3s, box-shadow 0.3s;
        position: relative;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .product-card img {
        width: 100%;
        height: 180px;
        object-fit: cover;
        border-radius: 8px;
        margin-bottom: 10px;
    }

    .product-card h3 {
        font-size: 16px;
        font-weight: bold;
        margin-bottom: 5px;
    }

    .product-card .price {
        color: red;
        font-weight: bold;
        margin-bottom: 5px;
    }

    .product-card .actions {
        margin-top: 10px;
        display: flex;
        justify-content: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .product-card .actions a {
        padding: 4px 8px;
        border-radius: 5px;
        font-size: 13px;
        text-decoration: none;
        color: white;
    }

    .btn-detail {
        background-color: #007bff;
    }

    .btn-edit {
        background-color: #28a745;
    }

    .btn-delete {
        background-color: #dc3545;
    }

    .product-section {
        padding: 20px 40px;
    }

    .product-section h2 {
        font-size: 24px;
        font-weight: bold;
        margin-bottom: 20px;
    }
</style>

<div class="product-section">
    <h2>Danh sách sản phẩm</h2>

    <div class="product-list">
        <?php foreach ($products as $product): ?>
            <div class="product-card">
                <img src="<?= $product['image'] ?>" alt="<?= $product['name'] ?>">
                <h3><?= $product['name'] ?></h3>
                <div class="price"><?= number_format($product['price'], 0, ',', '.') ?>đ</div>

                <div class="actions">
                    <a class="btn-detail" href="index.php?controller=product&action=show&id=<?= $product['id'] ?>">Chi tiết</a>
                    <a class="btn-edit" href="index.php?controller=product&action=edit&id=<?= $product['id'] ?>">Sửa</a>
                    <a class="btn-delete" href="index.php?controller=product&action=delete&id=<?= $product['id'] ?>" onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?');">Xóa</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once PATH_ROOT . '/views/layouts/footer.php'; ?>
