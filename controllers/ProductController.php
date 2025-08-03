<?php
require_once './models/ProductModel.php';

class ProductController
{
    public function index() {
    $products = getAllProducts(); // hàm trong models/ProductModel.php
    require_once './views/product/index.php';
}

    public function home()
    {
        $products = getAllProducts();
        require_once './views/layouts/home.php';
    }

    public function create()
    {
        require_once './views/product/create.php';
    }

    public function store()
    {
        if (isset($_POST['name'], $_POST['price'], $_FILES['image'])) {
            $name = $_POST['name'];
            $price = $_POST['price'];

            $image = uploadFile($_FILES['image'], 'uploads'); // truyền đủ 2 tham số

            insertProduct($name, $price, $image);

            header('Location: index.php?controller=product&action=index');
        } else {
            echo "Thiếu thông tin sản phẩm!";
        }
    }

    public function edit()
    {
        if (!isset($_GET['id'])) {
            echo "Thiếu ID sản phẩm!";
            return;
        }

        $id = $_GET['id'];
        $product = getProductById($id);

        if (!$product) {
            echo "Không tìm thấy sản phẩm!";
            return;
        }

        require_once './views/product/form-edit.php';
    }

    public function update()
    {
        if (isset($_POST['id'], $_POST['name'], $_POST['price'])) {
            $id = $_POST['id'];
            $name = $_POST['name'];
            $price = $_POST['price'];

            $product = getProductById($id);

            if (!$product) {
                echo "Không tìm thấy sản phẩm!";
                return;
            }

            $image = $product['image'];
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                deleteFile($image); // xóa ảnh cũ
                $image = uploadFile($_FILES['image'], 'uploads');
            }

            updateProduct($id, $name, $price, $image);

            header('Location: index.php?controller=product&action=index');
        } else {
            echo "Thiếu thông tin cập nhật!";
        }
    }

    public function delete()
    {
        if (!isset($_GET['id'])) {
            echo "Thiếu ID để xoá!";
            return;
        }

        $id = $_GET['id'];
        $product = getProductById($id);

        if ($product) {
            deleteFile($product['image']);
            deleteProduct($id);
        }

        header('Location: index.php?controller=product&action=index');
    }

    public function show() {
    $id = $_GET['id'] ?? null;

    if ($id) {
        $product = getProductById($id); // Hàm trong ProductModel.php
        $categories = getAllCategories(); // Nếu bạn cần hiển thị danh mục kèm theo
        if ($product) {
            require_once './views/product/detail.php';
        } else {
            echo "⚠️ Không tìm thấy sản phẩm với ID $id";
        }
    } else {
        echo "⚠️ Thiếu ID sản phẩm";
    }
}

}
