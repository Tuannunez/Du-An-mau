<?php
session_start();

// Load file cấu hình và hàm dùng chung
require_once './commons/env.php';
require_once './commons/function.php';
require_once './commons/db.php';

// Load tất cả Controllers cần thiết
require_once './controllers/ProductController.php';
require_once './controllers/UserController.php';
require_once './controllers/OrderController.php';
require_once './controllers/ContactController.php';
require_once './controllers/ReviewController.php';

// Load Models cần thiết
require_once './models/ProductModel.php';
require_once './models/CategoryModel.php';
require_once './models/UserModel.php';
require_once './models/OrderModel.php';
require_once './models/ReviewModel.php';
require_once './models/ContactModel.php'; // nếu có

// Lấy controller và action từ URL, mặc định nếu không có thì về trang chủ
$controllerName = $_GET['controller'] ?? 'product';
$actionName = $_GET['action'] ?? 'home';

// Tạo tên class Controller từ controllerName
$controllerClass = ucfirst($controllerName) . 'Controller';

// Kiểm tra và gọi phương thức phù hợp
if (class_exists($controllerClass)) {
    $controller = new $controllerClass();

    if (method_exists($controller, $actionName)) {
        $controller->$actionName();
    } else {
        // Không có phương thức trong Controller
        echo "<h2>⚠️ 404 - Không tìm thấy phương thức <strong>$actionName</strong> trong <strong>$controllerClass</strong></h2>";
    }
} else {
    // Không có controller
    echo "<h2>⚠️ 404 - Không tìm thấy Controller: <strong>$controllerClass</strong></h2>";
}
