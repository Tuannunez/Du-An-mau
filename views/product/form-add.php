<div class="container my-5">
    <style>
        .form-add {
            max-width: 600px;
            margin: auto;
            background: #fff;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .form-add h3 {
            text-align: center;
            margin-bottom: 25px;
            font-weight: bold;
        }

        .form-add .form-label {
            font-weight: 500;
        }

        .form-add .btn {
            width: 100%;
            font-weight: bold;
        }
    </style>

    <div class="form-add">
        <h3>Thêm sản phẩm mới</h3>
        <form action="?controller=product&action=store" method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="name" class="form-label">Tên sản phẩm</label>
                <input type="text" class="form-control" name="name" required>
            </div>

            <div class="mb-3">
                <label for="price" class="form-label">Giá</label>
                <input type="number" class="form-control" name="price" required>
            </div>

            <div class="mb-3">
                <label for="image" class="form-label">Ảnh</label>
                <input type="file" class="form-control" name="image" required>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Mô tả</label>
                <textarea class="form-control" name="description" rows="4"></textarea>
            </div>

            <div class="mb-3">
                <label for="category_id" class="form-label">Danh mục</label>
                <select class="form-select" name="category_id" required>
                    <?php foreach ($categories as $cate): ?>
                        <option value="<?= $cate['id'] ?>"><?= $cate['name'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-success">Thêm sản phẩm</button>
        </form>
    </div>
</div>
