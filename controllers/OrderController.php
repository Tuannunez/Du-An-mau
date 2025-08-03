<?php
class OrderController {
    public function cart() {
        require_once './views/layouts/header.php';
        require_once './views/order/cart.php';
        require_once './views/layouts/footer.php';
    }

    public function addToCart() {
        $id = $_POST['product_id'];
        $quantity = $_POST['quantity'];

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id] += $quantity;
        } else {
            $_SESSION['cart'][$id] = $quantity;
        }

        header("Location: index.php?controller=order&action=cart");
    }

    public function removeFromCart() {
        $id = $_GET['id'];
        unset($_SESSION['cart'][$id]);
        header("Location: index.php?controller=order&action=cart");
    }

    public function submitOrder() {
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?controller=user&action=login");
            return;
        }

        $userId = $_SESSION['user']['id'];
        $cart = $_SESSION['cart'] ?? [];

        if (!empty($cart)) {
            $orderId = insertOrder($userId, $cart);
            unset($_SESSION['cart']);
            $_SESSION['message'] = "Đặt hàng thành công!";
        }

        header("Location: index.php");
    }
}
