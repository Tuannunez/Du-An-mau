<?php
class ReviewController
{
    public function create()
    {
        require_once './views/review/create.php';
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productId = $_POST['product_id'] ?? null;
            $username = $_POST['username'] ?? 'Ẩn danh';
            $rating = $_POST['rating'] ?? 5;
            $comment = $_POST['comment'] ?? '';

            if ($productId) {
                addReview($productId, $username, $rating, $comment);
                header("Location: index.php?controller=product&action=detail&id=$productId");
                exit;
            } else {
                echo "Thiếu thông tin sản phẩm.";
            }
        }
    }
}
