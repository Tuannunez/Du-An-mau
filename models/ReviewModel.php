<?php

function getReviewsByProduct($product_id) {
    $conn = connectDB();
    $sql = "SELECT r.*, u.username 
            FROM reviews r 
            JOIN users u ON r.user_id = u.id 
            WHERE product_id = :product_id 
            ORDER BY created_at DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':product_id' => $product_id]);
    return $stmt->fetchAll();
}

function addReview($user_id, $product_id, $rating, $comment) {
    $conn = connectDB();
    $sql = "INSERT INTO reviews (user_id, product_id, rating, comment, created_at) 
            VALUES (:user_id, :product_id, :rating, :comment, NOW())";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([
        ':user_id' => $user_id,
        ':product_id' => $product_id,
        ':rating' => $rating,
        ':comment' => $comment
    ]);
}
