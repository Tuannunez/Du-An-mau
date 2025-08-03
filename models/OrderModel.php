<?php

function createOrder($user_id, $product_id, $quantity) {
    $conn = connectDB();
    $sql = "INSERT INTO orders (user_id, product_id, quantity, created_at) VALUES (:user_id, :product_id, :quantity, NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':user_id' => $user_id,
        ':product_id' => $product_id,
        ':quantity' => $quantity
    ]);
    return $conn->lastInsertId();
}

function getAllOrders() {
    $conn = connectDB();
    $sql = "SELECT o.*, u.username, p.name AS product_name
            FROM orders o
            JOIN users u ON o.user_id = u.id
            JOIN products p ON o.product_id = p.id
            ORDER BY o.id DESC";
    $stmt = $conn->query($sql);
    return $stmt->fetchAll();
}
