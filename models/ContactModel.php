<?php
require_once './commons/db.php';

function insertContact($ten, $email, $noidung) {
    $sql = "INSERT INTO contacts (name, email, message) VALUES (:name, :email, :message)";
    $conn = connectDB();
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':name' => $ten,
        ':email' => $email,
        ':message' => $noidung
    ]);
}
