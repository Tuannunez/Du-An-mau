<?php
require_once './models/UserModel.php';

class UserController
{
    public function register()
    {
        require_once './views/user/register.php';
    }

    public function handleRegister()
    {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        $email    = $_POST['email'] ?? '';

        // Optional: bạn có thể thêm kiểm tra dữ liệu đầu vào ở đây

        insertUser($username, $password, $email);

        // Sau khi đăng ký thành công, chuyển sang trang đăng nhập
        header('Location: index.php?controller=user&action=login');
        exit;
    }

    public function login()
    {
        require_once './views/user/login.php';
    }

    public function handleLogin()
    {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        $user = getUserByUsernameAndPassword($username, $password);

        if ($user) {
            $_SESSION['user'] = $user;
            header('Location: index.php');
            exit;
        } else {
            $error = "Tên đăng nhập hoặc mật khẩu không đúng!";
            require_once './views/user/login.php';
        }
    }

    
    public function logout() {
    unset($_SESSION['user']);
    header('Location: index.php');
    exit;
}
}
