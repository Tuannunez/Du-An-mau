<div class="container my-5">
    <style>
        .product-list h3 {
            text-align: center;
            margin-bottom: 25px;
            font-weight: bold;
        }

        .product-list .btn-add {
            margin-bottom: 15px;
        }

        .product-list table {
            width: 100%;
            border-collapse: collapse;
        }

        .product-list table th, .product-list table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        .product-list table th {
            background-color: #f2f2f2;
        }

        .product-list img {
            max-width: 80px;
        }

        .product-list .actions a {
            margin: 0 5px;
        }
    </style>

    <div class="product-list">
        <h3>Danh sách sản phẩm</h3>
        <div class="text-end btn-add">
            <a href="?controller=product&action=create" class="btn btn-success">+ Thêm sản phẩm</a>
        </div>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Tên</th>
                    <th>Giá</th>
                    <th>Hình ảnh</th>
                    <th>Danh mục</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $index => $product): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= $product['name'] ?></td>
                        <td><?= number_format($product['price'], 0, ',', '.') ?>đ</td>
                        <td><img src="<?= $product['image'] ?>" alt="<?= $product['name'] ?>"></td>
                        <td><?= $product['category_name'] ?? 'Không rõ' ?></td>
                        <td class="actions">
                            <a href="?controller=product&action=info&id=<?= $product['id'] ?>" class="btn btn-info btn-sm">Xem</a>
                            <a href="?controller=product&action=edit&id=<?= $product['id'] ?>" class="btn btn-warning btn-sm">Sửa</a>
                            <a href="?controller=product&action=delete&id=<?= $product['id'] ?>" onclick="return confirm('Xác nhận xóa?')" class="btn btn-danger btn-sm">Xóa</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
