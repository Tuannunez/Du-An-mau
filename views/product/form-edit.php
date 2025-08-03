<div class="container my-5">
    <style>
        .form-edit {
            max-width: 600px;
            margin: auto;
            background: #fff;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .form-edit h3 {
            text-align: center;
            margin-bottom: 25px;
            font-weight: bold;
        }

        .form-edit .form-label {
            font-weight: 500;
        }

        .form-edit .btn {
            width: 100%;
            font-weight: bold;
        }
    </style>
<?php require_once PATH_ROOT . '/views/layouts/header.php'; ?>
    <div class="form-edit">
        <h3>Cập nhật sản phẩm</h3>
        <form action="?controller=product&action=update" method="post" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $product['id'] ?>">

            <div class="mb-3">
                <label for="name" class="form-label">Tên sản phẩm</label>
                <input type="text" class="form-control" name="name" value="<?= $product['name'] ?>" required>
            </div>

            <div class="mb-3">
                <label for="price" class="form-label">Giá</label>
                <input type="number" class="form-control" name="price" value="<?= $product['price'] ?>" required>
            </div>

            <div class="mb-3">
                <label for="image" class="form-label">Ảnh hiện tại</label><br>
                <img src="<?= $product['image'] ?>" alt="" style="max-width: 150px; border-radius: 8px;">
            </div>

            <div class="mb-3">
                <label for="image" class="form-label">Đổi ảnh (nếu muốn)</label>
                <input type="file" class="form-control" name="image">
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Mô tả</label>
                <textarea class="form-control" name="description" rows="4"><?= $product['description'] ?></textarea>
            </div>
<!-- 
            <div class="mb-3">
                <label for="category_id" class="form-label">Danh mục</label>
                <select class="form-select" name="category_id" required>
                    <?php foreach ($categories as $cate): ?>
                        <option value="<?= $cate['id'] ?>" <?= $cate['id'] == $product['category_id'] ? 'selected' : '' ?>>
                            <?= $cate['name'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div> -->

            <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
        </form>
    </div>
</div>
<?php require_once PATH_ROOT . '/views/layouts/footer.php'; ?>