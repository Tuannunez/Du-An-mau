<?php include PATH_ROOT . '/views/layouts/header.php'; ?>

<style>
    .product-detail-container {
        max-width: 1000px;
        margin: 40px auto;
        display: flex;
        flex-wrap: wrap;
        gap: 30px;
    }

    .product-image {
        flex: 1;
        min-width: 280px;
        max-width: 400px;
    }

    .product-image img {
        width: 100%;
        height: auto;
        border-radius: 10px;
        object-fit: cover;
        box-shadow: 0 0 8px rgba(0, 0, 0, 0.1);
    }

    .product-info {
        flex: 2;
        min-width: 300px;
    }

    .product-info h2 {
        font-size: 26px;
        margin-bottom: 10px;
    }

    .product-price {
        font-size: 22px;
        color: #e74c3c;
        margin-bottom: 20px;
    }

    .product-info form {
        margin-bottom: 20px;
    }

    .product-info label {
        font-weight: bold;
        margin-right: 10px;
    }

    .product-description {
        margin-top: 30px;
    }

    .product-description h4 {
        margin-bottom: 10px;
    }

    .product-description p {
        background: #f7f7f7;
        padding: 10px;
        border-radius: 5px;
    }

    .btn-submit {
        background-color: #333;
        color: #fff;
        padding: 8px 16px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
    }

    .btn-submit:hover {
        background-color: #555;
    }
</style>

<?php require_once './views/layouts/header.php'; ?>

<div class="container mt-5">
    <h2><?= $product['name'] ?></h2>
    <img src="<?= $product['image'] ?>" alt="<?= $product['name'] ?>" style="width: 300px;">
    <p><strong>Giá:</strong> <?= number_format($product['price']) ?>đ</p>
    <p><strong>Mô tả:</strong> <?= nl2br($product['description'] ?? '') ?></p>
</div>

<?php require_once './views/layouts/footer.php'; ?>


