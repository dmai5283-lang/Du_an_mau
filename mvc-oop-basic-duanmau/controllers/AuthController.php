<?php
require_once __DIR__ . '/../models/UserModel.php';

class AuthController
{
    private $userModel;
    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    // Phương thức đăng ký
    public function register()
    {
        $errors = [];

        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $username = trim($_POST['username'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $phonenumber = trim($_POST['phonenumber'] ?? '');
            $password = $_POST['password'] ?? '';
            $repassword = $_POST['repassword'] ?? '';

            if($username === '' || $email === '' || $phonenumber === ''|| $password === ''){
                $errors[] = 'Vui lòng nhập đầy đủ thông tin';
            }
            if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Email không hợp lệ';
            }
            if(strlen($password) < 8){
                $errors[] = 'Mật khẩu tối thiểu 8 ký tự';
            }
            if($password !== $repassword){
                $errors[] = "Mật khẩu xác nhận không khớp";
            }
            if(!$errors && $this->userModel->findUserName($username, $email)){
                $errors[] = "Username hoặc email đã được sử dụng";
            }
            if(!$errors){
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);

                $this->userModel->createUser($username, $email, $passwordHash, $phonenumber);
                header('Location: '. BASE_URL . '?action=login_page');
                exit();
            }
        }
        require __DIR__ . '/../views/register.php';
    }

    // Phương thức đăng nhập
    public function login()
    {
        $errors = [];
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            $usernameLength = mb_strlen($username, 'UTF-8');
            $passwordLength = strlen($password);

            if ($username === '') {
                $errors[] = 'Username không được để trống.';
            } elseif ($usernameLength < 3 || $usernameLength > 30) {
                $errors[] = 'Độ dài Username phải nằm trong khoảng 3 đến 30 ký tự.';
            }

            if ($password === '') {
                $errors[] = 'Password không được để trống.';
            } elseif ($passwordLength < 6 || $passwordLength > 10) {
                $errors[] = 'Độ dài Password phải nằm trong khoảng 6 đến 10 ký tự.';
            }

            if (!$errors) {
                $user = $this->userModel->findUserName($username, $username);
                if (!$user || !password_verify($password, $user['password'])) {
                    $errors[] = 'Username hoặc Password đã nhập sai.';
                } else {
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['role'] = $user['role'];

                    if($user['role'] === 'admin') {
                        header('Location: '. BASE_URL . '?action=admin_home');
                        exit();
                    } else {
                        header("Location: ". BASE_URL . '?action=clients_home');
                        exit();
                    }
                }
            }
        }

        require __DIR__ . '/../views/login.php';
    }

    public function accountInfo()
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '?action=login_page');
            exit();
        }

        if (($_SESSION['role'] ?? '') !== 'user') {
            http_response_code(403);
            exit('Bạn không có quyền truy cập trang này.');
        }

        $userId = filter_var($_SESSION['user_id'], FILTER_VALIDATE_INT);
        if ($userId === false || $userId < 1) {
            http_response_code(400);
            exit('Tài khoản không hợp lệ.');
        }

        $user = $this->userModel->findById($userId);
        if (!$user || $user['role'] !== 'user') {
            http_response_code(404);
            exit('Không tìm thấy tài khoản.');
        }

        require __DIR__ . '/../views/clients/accountInfo.php';
    }

    // Chức năng đăng xuất
    public function logout()
    {
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $_SESSION = [];
            session_destroy();
            header('Location: ' . BASE_URL . '?action=login_page&logged_out=1');
            exit();
        }else{
            http_response_code(405);
            exit('Phương thức không được hỗ trợ');
        }
    }
}