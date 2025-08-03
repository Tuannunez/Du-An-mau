<?php
function connectDB() {
    $host = 'localhost';
    $dbname = 'tuanph_005';
    $username = 'root';
    $password = '';
    $port = 3306;

    try {
        $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8";
        $pdo = new PDO($dsn, $username, $password);
        return $pdo;
    } catch (PDOException $e) {
        die("Lỗi kết nối: " . $e->getMessage());
    }
}

?>
