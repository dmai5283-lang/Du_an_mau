<?php
require_once __DIR__ . '/../models/ProductModel.php';
require_once __DIR__ . '/../models/UserModel.php';

class AdminController
{
    public $admin;
    private $userModel;

    public function __construct()
    {
        $this->admin = new ProductModel();
        $this->userModel = new UserModel();
    }

    public function productManagement($id = null, $stockStatus = 'all')
    {
        $this->requireAdmin();
        $allowedStockStatuses = ['all', 'in_stock', 'low_stock', 'out_of_stock'];
        if (!is_string($stockStatus) || !in_array($stockStatus, $allowedStockStatuses, true)) {
            http_response_code(400);
            exit('Trạng thái tồn kho không hợp lệ.');
        }

        $categories = $this->admin->getAllCate();

        if ($id === null || $id === '') {
            $categoryId = null;
        } else {
            $categoryId = filter_var($id, FILTER_VALIDATE_INT);
            if ($categoryId === false || $categoryId < 1) {
                http_response_code(400);
                exit('Danh mục không hợp lệ.');
            }

            if (!$this->admin->findCate($categoryId)) {
                http_response_code(404);
                exit('Không tìm thấy danh mục.');
            }
        }

        $products = $this->admin->getProductsByFilters($categoryId, $stockStatus);
        require_once './views/admin/productManagement.php';
    }

    public function updateCategory()
    {
        $this->requireAdmin();
        $this->requirePost();
        $this->verifyCsrfToken();

        $categoryId = filter_var($_POST['category_id'] ?? null, FILTER_VALIDATE_INT);
        $nameInput = $_POST['name'] ?? '';
        if (
            $categoryId === false || $categoryId < 1 ||
            !is_string($nameInput) || trim($nameInput) === ''
        ) {
            http_response_code(400);
            exit('Thông tin danh mục không hợp lệ.');
        }

        $category = $this->admin->findCate($categoryId);
        if (!$category) {
            http_response_code(404);
            exit('Không tìm thấy danh mục.');
        }

        $image = $category['image'] ?? '';
        $uploadedImage = $this->storeCategoryImage();
        if ($uploadedImage !== null) {
            $image = $uploadedImage;
        }

        $this->admin->updateCategory($categoryId, trim($nameInput), $image);
        header('Location: ' . BASE_URL . '?action=admin_home&category_updated=1#admin-categories');
        exit();
    }

    public function createCategory()
    {
        $this->requireAdmin();
        $this->requirePost();
        $this->verifyCsrfToken();

        $nameInput = $_POST['name'] ?? '';
        if (!is_string($nameInput) || trim($nameInput) === '') {
            http_response_code(400);
            exit('Tên danh mục không hợp lệ.');
        }

        $image = $this->storeCategoryImage() ?? '';
        $this->admin->createCategory(trim($nameInput), $image);

        header('Location: ' . BASE_URL . '?action=admin_home&category_created=1#admin-categories');
        exit();
    }

    public function deleteCategory()
    {
        $this->requireAdmin();
        $this->requirePost();
        $this->verifyCsrfToken();

        $categoryId = filter_var($_POST['category_id'] ?? null, FILTER_VALIDATE_INT);
        if ($categoryId === false || $categoryId < 1) {
            http_response_code(400);
            exit('Danh mục không hợp lệ.');
        }

        if (!$this->admin->findCate($categoryId)) {
            http_response_code(404);
            exit('Không tìm thấy danh mục.');
        }

        $this->admin->deleteCategoryWithProducts($categoryId);
        header('Location: ' . BASE_URL . '?action=admin_home&category_deleted=1#admin-categories');
        exit();
    }

    public function productInfo($id)
    {
        $this->requireAdmin();
        $productId = filter_var($id, FILTER_VALIDATE_INT);
        if ($productId === false || $productId < 1) {
            http_response_code(400);
            exit('Sản phẩm không hợp lệ.');
        }

        $product = $this->admin->getProductId($productId);
        if (!$product) {
            http_response_code(404);
            exit('Không tìm thấy sản phẩm.');
        }

        $categories = $this->admin->getAllCate();
        $comments = $this->admin->getCommentsByProduct($productId);
        if (empty($_SESSION['admin_csrf_token'])) {
            $_SESSION['admin_csrf_token'] = bin2hex(random_bytes(32));
        }
        $csrfToken = $_SESSION['admin_csrf_token'];
        require_once './views/admin/productInfo.php';
    }

    public function newProduct()
    {
        $this->requireAdmin();
        $categories = $this->admin->getAllCate();
        if (empty($_SESSION['admin_csrf_token'])) {
            $_SESSION['admin_csrf_token'] = bin2hex(random_bytes(32));
        }
        $csrfToken = $_SESSION['admin_csrf_token'];
        require_once './views/admin/addProduct.php';
    }

    public function createProduct()
    {
        $this->requireAdmin();
        $this->requirePost();
        $this->verifyCsrfToken();

        $nameInput = $_POST['name'] ?? '';
        $descriptionInput = $_POST['description'] ?? '';
        $price = $_POST['price'] ?? null;
        $quantity = filter_var($_POST['quantity'] ?? null, FILTER_VALIDATE_INT);
        $categoryId = filter_var($_POST['id_cate'] ?? null, FILTER_VALIDATE_INT);

        if (
            !is_string($nameInput) || trim($nameInput) === '' ||
            !is_string($descriptionInput) ||
            !is_numeric($price) || (float) $price < 0 ||
            $quantity === false || $quantity < 0 ||
            $categoryId === false || $categoryId < 1
        ) {
            http_response_code(400);
            exit('Thông tin sản phẩm không hợp lệ.');
        }

        if (!$this->admin->findCate($categoryId)) {
            http_response_code(400);
            exit('Danh mục không hợp lệ.');
        }

        $image = $this->storeProductImage();
        if ($image === null) {
            http_response_code(400);
            exit('Vui lòng chọn ảnh sản phẩm.');
        }

        $productId = $this->admin->createProduct(
            trim($nameInput),
            trim($descriptionInput),
            (float) $price,
            $quantity,
            $categoryId,
            $image
        );

        header('Location: ' . BASE_URL . '?action=admin_product_info&id=' . $productId . '&created=1');
        exit();
    }

    public function userManagement()
    {
        $this->requireAdmin();
        $users = $this->userModel->getAllUsers();
        require_once './views/admin/userManagement.php';
    }

    public function userInfo($id)
    {
        $this->requireAdmin();
        $userId = filter_var($id, FILTER_VALIDATE_INT);
        if ($userId === false || $userId < 1) {
            http_response_code(400);
            exit('Tài khoản không hợp lệ.');
        }

        $user = $this->userModel->findById($userId);
        if (!$user || $user['role'] !== 'user') {
            http_response_code(404);
            exit('Không tìm thấy tài khoản người dùng.');
        }

        require_once './views/admin/userInfo.php';
    }

    public function updateProduct()
    {
        $this->requireAdmin();
        $this->requirePost();
        $this->verifyCsrfToken();

        $productId = filter_var($_POST['product_id'] ?? null, FILTER_VALIDATE_INT);
        $price = $_POST['price'] ?? null;
        $quantity = filter_var($_POST['quantity'] ?? null, FILTER_VALIDATE_INT);
        $categoryId = filter_var($_POST['id_cate'] ?? null, FILTER_VALIDATE_INT);
        $nameInput = $_POST['name'] ?? '';
        $descriptionInput = $_POST['description'] ?? '';

        if (
            $productId === false || $productId < 1 ||
            !is_string($nameInput) || trim($nameInput) === '' ||
            !is_string($descriptionInput) ||
            !is_numeric($price) || (float) $price < 0 ||
            $quantity === false || $quantity < 0 ||
            $categoryId === false || $categoryId < 1
        ) {
            http_response_code(400);
            exit('Thông tin sản phẩm không hợp lệ.');
        }

        $name = trim($nameInput);
        $description = trim($descriptionInput);
        $product = $this->admin->getProductId($productId);
        if (!$product) {
            http_response_code(404);
            exit('Không tìm thấy sản phẩm.');
        }
        if (!$this->admin->findCate($categoryId)) {
            http_response_code(400);
            exit('Danh mục không hợp lệ.');
        }

        $image = $product['image'];
        $uploadedImage = $this->storeProductImage();
        if ($uploadedImage !== null) {
            $image = $uploadedImage;
        }

        $this->admin->updateProduct(
            $productId,
            $name,
            $description,
            (float) $price,
            $quantity,
            $categoryId,
            $image
        );

        header('Location: ' . BASE_URL . '?action=admin_product_info&id=' . $productId . '&updated=1');
        exit();
    }

    public function deleteProduct()
    {
        $this->requireAdmin();
        $this->requirePost();
        $this->verifyCsrfToken();

        $productId = filter_var($_POST['product_id'] ?? null, FILTER_VALIDATE_INT);
        if ($productId === false || $productId < 1) {
            http_response_code(400);
            exit('Sản phẩm không hợp lệ.');
        }

        if (!$this->admin->getProductId($productId)) {
            http_response_code(404);
            exit('Không tìm thấy sản phẩm.');
        }

        $this->admin->deleteProductWithRelatedData($productId);
        header('Location: ' . BASE_URL . '?action=product_management&product_deleted=1');
        exit();
    }

    public function deleteProductComment()
    {
        $this->requireAdmin();
        $this->requirePost();
        $this->verifyCsrfToken();

        $productId = filter_var($_POST['product_id'] ?? null, FILTER_VALIDATE_INT);
        $commentId = filter_var($_POST['comment_id'] ?? null, FILTER_VALIDATE_INT);
        if (
            $productId === false || $productId < 1 ||
            $commentId === false || $commentId < 1
        ) {
            http_response_code(400);
            exit('Thông tin bình luận không hợp lệ.');
        }

        if (!$this->admin->getProductId($productId)) {
            http_response_code(404);
            exit('Không tìm thấy sản phẩm.');
        }
        if (!$this->admin->deleteCommentByProduct($commentId, $productId)) {
            http_response_code(404);
            exit('Không tìm thấy bình luận của sản phẩm này.');
        }

        header('Location: ' . BASE_URL . '?action=admin_product_info&id=' . $productId . '&comment_deleted=1');
        exit();
    }

    public function createProductComment()
    {
        $this->requireAdmin();
        $this->requirePost();
        $this->verifyCsrfToken();

        $productId = filter_var($_POST['product_id'] ?? null, FILTER_VALIDATE_INT);
        $contentInput = $_POST['content'] ?? '';
        if (
            $productId === false || $productId < 1 ||
            !is_string($contentInput) || trim($contentInput) === ''
        ) {
            http_response_code(400);
            exit('Nội dung bình luận không hợp lệ.');
        }

        $content = trim($contentInput);
        $contentLength = function_exists('mb_strlen')
            ? mb_strlen($content, 'UTF-8')
            : strlen($content);
        if ($contentLength > 3000) {
            http_response_code(400);
            exit('Bình luận không được vượt quá 3000 ký tự.');
        }

        if (!$this->admin->getProductId($productId)) {
            http_response_code(404);
            exit('Không tìm thấy sản phẩm.');
        }

        $this->admin->addComment($productId, $_SESSION['user_id'], $content);
        header('Location: ' . BASE_URL . '?action=admin_product_info&id=' . $productId . '&comment_created=1#product-comments');
        exit();
    }

    private function requireAdmin()
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '?action=login_page');
            exit();
        }

        if (($_SESSION['role'] ?? '') !== 'admin') {
            http_response_code(403);
            exit('Bạn không có quyền truy cập trang này.');
        }
    }

    private function requirePost()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Phương thức không hợp lệ.');
        }
    }

    private function verifyCsrfToken()
    {
        $submittedToken = $_POST['csrf_token'] ?? '';
        $sessionToken = $_SESSION['admin_csrf_token'] ?? '';
        if (!is_string($submittedToken) || $sessionToken === '' || !hash_equals($sessionToken, $submittedToken)) {
            http_response_code(400);
            exit('Yêu cầu không hợp lệ. Vui lòng tải lại trang và thử lại.');
        }
    }

    private function storeProductImage()
    {
        return $this->storeImageUpload('imgproduct', 'Ảnh sản phẩm');
    }

    private function storeCategoryImage()
    {
        return $this->storeImageUpload('imgcategories', 'Ảnh danh mục');
    }

    private function storeImageUpload($folder, $label)
    {
        $file = $_FILES['image'] ?? null;
        if ($file === null || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 5 * 1024 * 1024) {
            http_response_code(400);
            exit($label . ' tải lên không hợp lệ hoặc vượt quá 5 MB.');
        }

        $mimeType = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        $extensions = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];
        if (!isset($extensions[$mimeType])) {
            http_response_code(400);
            exit($label . ' phải có định dạng JPG, PNG hoặc WebP.');
        }

        $directory = PATH_ASSETS_UPLOADS . $folder;
        if (!is_dir($directory) || !is_writable($directory)) {
            http_response_code(500);
            exit('Thư mục lưu ' . $label . ' không khả dụng.');
        }

        $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mimeType];
        if (!move_uploaded_file($file['tmp_name'], $directory . DIRECTORY_SEPARATOR . $filename)) {
            http_response_code(500);
            exit('Không thể lưu ' . $label . '.');
        }

        return $folder . '/' . $filename;
    }
}