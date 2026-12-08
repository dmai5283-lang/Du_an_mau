<?php
// có class chứa các function thực thi xử lý logic 
class ProductController
{
    public $modelProduct;

    public function __construct()
    {
        $this->modelProduct = new ProductModel();
    }

    public function Home()
    {
        $data = $this->modelProduct->getAllCategoriesWithProductCount();
        $products = $this->modelProduct->getFeaturedProducts();
        $banners = $this->modelProduct->getAllBanners();
        require_once './views/trangchu.php';
    }

    public function login_page()
    {
        require_once './views/login.php';
    }
    public function register_page()
    {
        require_once './views/register.php';
    }

    public function admin_home()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '?action=login_page');
            exit();
        }
        if (($_SESSION['role'] ?? '') !== 'admin') {
            http_response_code(403);
            exit('Bạn không có quyền truy cập trang này.');
        }

        $data = $this->modelProduct->getAllCategoriesWithProductCount();
        $products = $this->modelProduct->getFeaturedProducts();
        $banners = $this->modelProduct->getAllBanners();
        if (empty($_SESSION['admin_csrf_token'])) {
            $_SESSION['admin_csrf_token'] = bin2hex(random_bytes(32));
        }
        $csrfToken = $_SESSION['admin_csrf_token'];
        require_once './views/admin/trangchu.php';
    }
    public function clients_home()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '?action=login_page');
            exit();
        }
        if (($_SESSION['role'] ?? '') !== 'user') {
            http_response_code(403);
            exit('Bạn không có quyền truy cập trang này.');
        }

        $data = $this->modelProduct->getAllCate();
        $products = $this->modelProduct->getFeaturedProducts();
        $banners = $this->modelProduct->getAllBanners();
        $cartItemCount = $this->getCartItemCount();
        require_once './views/clients/trangchu.php';
    }

    public function cart_page()
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '?action=login_page');
            exit();
        }

        $cart = $this->modelProduct->getCartByUserId($_SESSION['user_id']);
        $cartItemCount = $this->getCartItemCount();
        require_once './views/clients/cart.php';
    }

    public function cate_list($id)
    {
        $categoryId = filter_var($id, FILTER_VALIDATE_INT);
        if ($categoryId === false || $categoryId < 1) {
            http_response_code(400);
            exit('Danh mục không hợp lệ.');
        }

        $cate = $this->modelProduct->findCate($categoryId);
        if (!$cate) {
            http_response_code(404);
            exit('Không tìm thấy danh mục.');
        }

        $products = $this->modelProduct->getProductsByCategory($categoryId);
        $categories = $this->modelProduct->getAllCate();
        $isClient = !empty($_SESSION['user_id']) && (($_SESSION['role'] ?? '') === 'user');
        $cartItemCount = $isClient ? $this->getCartItemCount() : 0;
        require_once './views/clients/products.php';
    }

    public function detail_page($id)
    {
        $productId = filter_var($id, FILTER_VALIDATE_INT);
        if ($productId === false || $productId < 1) {
            http_response_code(400);
            exit('Sản phẩm không hợp lệ.');
        }

        $product = $this->modelProduct->getProductId($productId);
        if (!$product) {
            http_response_code(404);
            exit('Không tìm thấy sản phẩm.');
        }

        $isClient = !empty($_SESSION['user_id']) && (($_SESSION['role'] ?? '') === 'user');
        $comments = $isClient ? $this->modelProduct->getCommentsByProduct($productId) : [];
        $cartItemCount = $isClient ? $this->getCartItemCount() : 0;
        require_once './views/clients/detailProduct.php';
    }

    public function add_comment()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Phương thức không hợp lệ.');
        }
        
        if (empty($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '?action=login_page');
            exit();
        }

        $productId = filter_var($_POST['product_id'] ?? null, FILTER_VALIDATE_INT);
        $content = trim($_POST['content'] ?? '');
        

        if (!$this->modelProduct->getProductId($productId)) {
            http_response_code(404);
            exit('Không tìm thấy sản phẩm.');
        }

        $this->modelProduct->addComment(
            $productId,
            $_SESSION['user_id'],
            $content
        );
        header('Location: ' . BASE_URL . '?action=detail_page&id=' . $productId);
        exit();
    }

    public function addToCart()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Phương thức không hợp lệ.');
        }

        if (empty($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '?action=login_page');
            exit();
        }

        $productId = filter_var($_POST['product_id'] ?? null, FILTER_VALIDATE_INT);
        $quantity = filter_var($_POST['quantity'] ?? 1, FILTER_VALIDATE_INT);
        $size = $_POST['size'] ?? '';

        if (
            $productId === false || $productId < 1 ||
            $quantity === false || $quantity < 1 ||
            !is_string($size) ||
            !in_array($size, ['S', 'M', 'L', 'XL'], true)
        ) {
            http_response_code(400);
            exit('Thông tin sản phẩm không hợp lệ.');
        }

        if (!$this->modelProduct->getProductId($productId)) {
            http_response_code(404);
            exit('Không tìm thấy sản phẩm.');
        }

        $this->modelProduct->addToCart(
            $_SESSION['user_id'],
            $productId,
            $size,
            $quantity
        );

        header('Location: ' . BASE_URL . '?action=cart_page');
        exit();
    }

    public function updateCartQuantity()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Phương thức không hợp lệ.');
        }

        if (empty($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '?action=login_page');
            exit();
        }

        $cartItemId = filter_var($_POST['cart_item_id'] ?? null, FILTER_VALIDATE_INT);
        $quantity = filter_var($_POST['quantity'] ?? null, FILTER_VALIDATE_INT);

        if ($cartItemId === false || $cartItemId < 1 || $quantity === false) {
            http_response_code(400);
            exit('Thông tin số lượng không hợp lệ.');
        }

        $updated = $this->modelProduct->updateCartItemQuantity(
            $_SESSION['user_id'],
            $cartItemId,
            $quantity
        );

        if (!$updated) {
            http_response_code(404);
            exit('Không tìm thấy sản phẩm trong giỏ hàng.');
        }

        header('Location: ' . BASE_URL . '?action=cart_page');
        exit();
    }

    private function getCartItemCount()
    {
        if (empty($_SESSION['user_id'])) {
            return 0;
        }

        return $this->modelProduct->getCartItemCountByUserId($_SESSION['user_id']);
    }
}
