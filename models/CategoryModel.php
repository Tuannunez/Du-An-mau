<?php

function getAllCategories() {
    $conn = connectDB();
    $stmt = $conn->query("SELECT * FROM categories ORDER BY id DESC");
    return $stmt->fetchAll();
}
