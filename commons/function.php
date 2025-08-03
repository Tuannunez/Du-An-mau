<?php
// commons/function.php

function uploadFile($file, $target_dir) {
    $target_file = $target_dir . basename($file["name"]);
    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        return $target_file;
    }
    return false;
}

function deleteFile($path) {
    if (file_exists($path)) {
        unlink($path);
    }
}
