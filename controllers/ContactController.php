<?php
require_once PATH_ROOT . '/models/ContactModel.php';

class ContactController
{
    public function form() {
    require_once './views/contact/form.php';
}

   public function handle() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $ten = $_POST['ten'] ?? '';
        $email = $_POST['email'] ?? '';
        $noidung = $_POST['noidung'] ?? '';

        insertContact($ten, $email, $noidung);
        header('Location: index.php?controller=contact&action=thank');
        exit;
    }
}
    public function thank() {
    require_once './views/contact/thank.php';
    }


    public function success()
    {
        echo "<h2>Liên hệ của bạn đã được gửi thành công!</h2>";
    }
   
}