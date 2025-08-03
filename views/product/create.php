<?php require_once PATH_ROOT . '/views/layouts/header.php'; ?>

<h2 style="margin: 20px 0;">Thêm sản phẩm mới</h2>

<form action="index.php?controller=product&action=store" method="POST" enctype="multipart/form-data" style="max-width: 600px;">
    <div style="margin-bottom: 12px;">
        <label for="name">Tên sản phẩm:</label>
        <input type="text" id="name" name="name" required class="form-control">
    </div>

    <div style="margin-bottom: 12px;">
        <label for="price">Giá:</label>
        <input type="number" id="price" name="price" required class="form-control">
    </div>

    <div style="margin-bottom: 12px;">
        <label for="category_id">Danh mục:</label>
        <select id="category_id" name="category_id" class="form-control">
            <?php foreach (getAllCategories() as $cate): ?>
                <option value="<?= $cate['id'] ?>"><?= $cate['name'] ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div style="margin-bottom: 12px;">
        <label for="image">Hình ảnh:</label>
        <input type="file" id="image" name="image" class="form-control">
    </div>

    <div style="margin-bottom: 12px;">
        <label for="description">Mô tả:</label>
        <textarea id="description" name="description" class="form-control" rows="4"></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Thêm sản phẩm</button>
</form>
<?php require_once PATH_ROOT . '/views/layouts/footer.php'; ?>
