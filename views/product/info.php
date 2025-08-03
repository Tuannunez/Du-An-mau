<div class="container my-5">
    <style>
        .product-info {
            max-width: 800px;
            margin: auto;
            background: #f9f9f9;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .product-info h3 {
            margin-bottom: 25px;
            text-align: center;
            font-weight: bold;
        }

        .product-info img {
            max-width: 250px;
            border-radius: 10px;
        }

        .product-info .field {
            margin-bottom: 15px;
        }

        .product-info .field label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
        }
    </style>

    <div class="product-info">
        <h3>Thông tin sản phẩm</h3>

        <div class="field">
            <label>Tên sản phẩm:</label>
            <div><?= $product['name'] ?></div>
        </div>

        <div class="field">
            <label>Giá:</label>
            <div><?= number_format($product['price'], 0, ',', '.') ?>đ</div>
        </div>

        <div class="field">
            <label>Ảnh sản phẩm:</label>
            <div><img src="<?= $product['image'] ?>" alt="<?= $product['name'] ?>"></div>
        </div>

        <div class="field">
            <label>Danh mục:</label>
            <div><?= $categoryName ?? 'Không rõ' ?></div>
        </div>

        <div class="field">
            <label>Mô tả:</label>
            <div><?= nl2br($product['description']) ?></div>
        </div>
    </div>
</div>
