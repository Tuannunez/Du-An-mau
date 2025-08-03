<?php
require_once __DIR__ . '/../commons/env.php';
require_once PATH_ROOT . '/commons/db.php';


function getAllProducts()
{
    $conn = connectDB();
    $stmt = $conn->prepare("SELECT * FROM products ORDER BY id DESC");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getProductById($id) {
    $conn = connectDB();
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = :id");
    $stmt->execute(['id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function insertProduct($name, $price, $image)
{
    $conn = connectDB();
    $stmt = $conn->prepare("INSERT INTO products (name, price, image) VALUES (:name, :price, :image)");
    $stmt->execute([
        'name' => $name,
        'price' => $price,
        'image' => $image
    ]);
}

function updateProduct($id, $name, $price, $image)
{
    $conn = connectDB();
    $stmt = $conn->prepare("UPDATE products SET name = :name, price = :price, image = :image WHERE id = :id");
    $stmt->execute([
        'id' => $id,
        'name' => $name,
        'price' => $price,
        'image' => $image
    ]);
}

function deleteProduct($id)
{
    $conn = connectDB();
    $stmt = $conn->prepare("DELETE FROM products WHERE id = :id");
    $stmt->execute(['id' => $id]);
}
