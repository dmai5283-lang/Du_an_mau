<?php 

session_start();
// Require toàn bộ các file khai báo môi trường, thực thi,...(không require view)

// Require file Common
require_once './commons/env.php'; // Khai báo biến môi trường
require_once './commons/function.php'; // Hàm hỗ trợ

// Require toàn bộ file Controllers
require_once './controllers/ProductController.php';
require_once './controllers/AdminController.php';

require_once './controllers/AuthController.php';

// Require toàn bộ file Models
require_once './models/ProductModel.php';

// Route
$action = $_GET['action'] ?? '/';


// Để bảo bảo tính chất chỉ gọi 1 hàm Controller để xử lý request thì mình sử dụng match

match ($action) {
    // Trang chủ
    '/'=>(new ProductController())->Home(),
    'login_page' => (new ProductController())->login_page(),
    'register_page' => (new ProductController())->register_page(),
    'register' => (new AuthController())->register(),
    'login' => (new AuthController())->login(),
    'admin_home' => (new ProductController())->admin_home(),
    'clients_home' => (new ProductController())->clients_home(),
    'account_info' => (new AuthController())->accountInfo(),
    'logout' => (new AuthController())->logout(),
    'cart_page' => (new ProductController())->cart_page(),
    'cate_list' => (new ProductController())->cate_list($_GET['id'] ?? null),
    'detail_page' => (new ProductController())->detail_page($_GET['id'] ?? null),
    'add_comment' => (new ProductController())->add_comment(),
    'addToCart' => (new ProductController())->addToCart(),
    'updateCartQuantity' => (new ProductController())->updateCartQuantity(),
    'product_management' => (new AdminController())->productManagement($_GET['id'] ?? null, $_GET['status'] ?? 'all'),
    'admin_product_new' => (new AdminController())->newProduct(),
    'admin_product_create' => (new AdminController())->createProduct(),
    'admin_product_info' => (new AdminController())->productInfo($_GET['id'] ?? null),
    'admin_product_update' => (new AdminController())->updateProduct(),
    'admin_product_delete' => (new AdminController())->deleteProduct(),
    'admin_product_comment_delete' => (new AdminController())->deleteProductComment(),
    'admin_product_comment_create' => (new AdminController())->createProductComment(),
    'admin_category_create' => (new AdminController())->createCategory(),
    'admin_category_update' => (new AdminController())->updateCategory(),
    'admin_category_delete' => (new AdminController())->deleteCategory(),
    'user_management' => (new AdminController())->userManagement(),
    'admin_user_info' => (new AdminController())->userInfo($_GET['id'] ?? null),
};