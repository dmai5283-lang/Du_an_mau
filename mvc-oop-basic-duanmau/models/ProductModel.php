<?php 
require_once __DIR__ . '/BaseModel.php';

// Có class chứa các function thực thi tương tác với cơ sở dữ liệu 
class ProductModel 
{
    public $conn;
    public function __construct()
    {
        $db = new BaseModel();
        $this->conn = $db->getConnection();
    }

    // Viết truy vấn danh sách sản phẩm 
    public function getAllProduct()
    {
        $sql = "
            SELECT products.*, categories.name AS name_cate
            FROM products
            INNER JOIN categories ON categories.id = products.id_cate
        ";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll();
    }

    public function getFeaturedProducts()
    {
        $sql = "
            SELECT products.*, categories.name AS name_cate
            FROM products
            INNER JOIN categories ON categories.id = products.id_cate
            ORDER BY products.id DESC
            LIMIT 4
        ";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll();
    }

    public function getAllCate()
    {
        $sql = "
            SELECT * FROM categories
        ";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll();
    }

    public function getAllCategoriesWithProductCount()
    {
        $sql = "
            SELECT categories.id, categories.name, categories.image, COUNT(products.id) AS product_count
            FROM categories
            LEFT JOIN products ON products.id_cate = categories.id
            GROUP BY categories.id, categories.name, categories.image
            ORDER BY categories.id ASC
        ";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll();
    }

    public function getAllBanners()
    {
        $sql = "
            SELECT id, link
            FROM banners
            WHERE link IS NOT NULL AND link <> ''
            ORDER BY id ASC
        ";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll();
    }
    
    public function findCate($id)
    {
        $sql = "
            SELECT * FROM categories WHERE id = :id
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function updateCategory($id, $name, $image)
    {
        $sql = "
            UPDATE categories
            SET name = :name, image = :image
            WHERE id = :id
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            'name' => $name,
            'image' => $image,
            'id' => $id,
        ]);
    }

    public function createCategory($name, $image)
    {
        $sql = "
            INSERT INTO categories (name, image)
            VALUES (:name, :image)
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            'name' => $name,
            'image' => $image,
        ]);
    }

    public function deleteCategoryWithProducts($categoryId)
    {
        $this->conn->beginTransaction();

        try {
            $stmt = $this->conn->prepare("
                DELETE FROM comments
                WHERE id_product IN (
                    SELECT id FROM products WHERE id_cate = :category_id
                )
            ");
            $stmt->execute(['category_id' => $categoryId]);

            $stmt = $this->conn->prepare("
                DELETE FROM cart_item
                WHERE product_id IN (
                    SELECT id FROM products WHERE id_cate = :category_id
                )
            ");
            $stmt->execute(['category_id' => $categoryId]);

            $stmt = $this->conn->prepare("
                DELETE FROM products WHERE id_cate = :category_id
            ");
            $stmt->execute(['category_id' => $categoryId]);

            $stmt = $this->conn->prepare("
                DELETE FROM categories WHERE id = :category_id
            ");
            $stmt->execute(['category_id' => $categoryId]);
            if ($stmt->rowCount() === 0) {
                throw new RuntimeException('Không tìm thấy danh mục để xóa.');
            }

            $this->conn->commit();
        } catch (Throwable $exception) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            throw $exception;
        }
    }

    public function deleteProductWithRelatedData($productId)
    {
        $this->conn->beginTransaction();

        try {
            $stmt = $this->conn->prepare("
                DELETE FROM comments
                WHERE id_product = :product_id
            ");
            $stmt->execute(['product_id' => $productId]);

            $stmt = $this->conn->prepare("
                DELETE FROM cart_item
                WHERE product_id = :product_id
            ");
            $stmt->execute(['product_id' => $productId]);

            $stmt = $this->conn->prepare("
                DELETE FROM products
                WHERE id = :product_id
            ");
            $stmt->execute(['product_id' => $productId]);
            if ($stmt->rowCount() === 0) {
                throw new RuntimeException('Không tìm thấy sản phẩm để xóa.');
            }

            $this->conn->commit();
        } catch (Throwable $exception) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            throw $exception;
        }
    }

    public function getProductsByCategory($categoryId)
    {
        $sql = "
            SELECT products.*, categories.name AS name_cate
            FROM products
            INNER JOIN categories ON categories.id = products.id_cate
            WHERE products.id_cate = :category_id
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['category_id' => $categoryId]);

        return $stmt->fetchAll();
    }

    public function getProductsByFilters($categoryId = null, $stockStatus = 'all')
    {
        $conditions = [];
        $params = [];

        if ($categoryId !== null) {
            $conditions[] = 'products.id_cate = :category_id';
            $params['category_id'] = $categoryId;
        }

        if ($stockStatus === 'in_stock') {
            $conditions[] = 'products.quantity > 5';
        } elseif ($stockStatus === 'low_stock') {
            $conditions[] = 'products.quantity BETWEEN 1 AND 5';
        } elseif ($stockStatus === 'out_of_stock') {
            $conditions[] = 'products.quantity <= 0';
        }

        $where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';
        $sql = "
            SELECT products.*, categories.name AS name_cate
            FROM products
            INNER JOIN categories ON categories.id = products.id_cate
            $where
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getProductId($id)
    {
        $sql = "
            SELECT * FROM products WHERE id = :id
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function updateProduct($id, $name, $description, $price, $quantity, $categoryId, $image)
    {
        $sql = "
            UPDATE products
            SET name = :name,
                description = :description,
                price = :price,
                quantity = :quantity,
                id_cate = :category_id,
                image = :image
            WHERE id = :id
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            'name' => $name,
            'description' => $description,
            'price' => $price,
            'quantity' => $quantity,
            'category_id' => $categoryId,
            'image' => $image,
            'id' => $id,
        ]);
    }

    public function createProduct($name, $description, $price, $quantity, $categoryId, $image)
    {
        $sql = "
            INSERT INTO products (name, description, price, quantity, id_cate, image)
            VALUES (:name, :description, :price, :quantity, :category_id, :image)
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            'name' => $name,
            'description' => $description,
            'price' => $price,
            'quantity' => $quantity,
            'category_id' => $categoryId,
            'image' => $image,
        ]);

        return (int) $this->conn->lastInsertId();
    }

    // Tạo comments -- 
    public function addComment($productId, $userId, $content)
    {
        $sql = "
            INSERT INTO `comments`(`id_product`, `id_user`, `content`, `created_at`) 
            VALUES (:id_product, :id_user, :content, NOW())
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            'id_product' => $productId,
            'id_user' => $userId,
            'content' => $content,
        ]);
    }

    public function getCommentsByProduct($productId)
    {
        $sql = "
            SELECT comments.id, comments.content, comments.created_at AS date, users.username AS username, users.role AS user_role
            FROM comments
            LEFT JOIN users ON users.id = comments.id_user
            WHERE comments.id_product = :id_product
            ORDER BY comments.created_at DESC
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id_product' => $productId]);

        return $stmt->fetchAll();
    }

    public function deleteCommentByProduct($commentId, $productId)
    {
        $sql = "
            DELETE FROM comments
            WHERE id = :comment_id AND id_product = :product_id
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            'comment_id' => $commentId,
            'product_id' => $productId,
        ]);

        return $stmt->rowCount() > 0;
    }

    // Định vị giỏ hàng theo người dùng -- 
    public function getCartByUserId($userId)
    {
        $sql = "
            SELECT 
                cart_item.id AS cart_item_id,
                cart_item.product_id, 
                cart_item.quantity,
                cart_item.size,
                products.name AS name_Product,
                products.price AS price,
                products.image
            FROM carts
            INNER JOIN cart_item ON cart_item.cart_id = carts.id
            INNER JOIN products ON products.id = cart_item.product_id
            WHERE carts.user_id = :user_id
            ORDER BY carts.update_at DESC
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['user_id' => $userId]);
        
        return $stmt->fetchAll();
        
    }

    public function getCartItemCountByUserId($userId)
    {
        $sql = "
            SELECT COALESCE(SUM(cart_item.quantity), 0)
            FROM carts
            INNER JOIN cart_item ON cart_item.cart_id = carts.id
            WHERE carts.user_id = :user_id
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['user_id' => $userId]);

        return (int) $stmt->fetchColumn();
    }

    public function addToCart($userId, $productId, $size, $quantity)
    {
        $quantity = filter_var($quantity, FILTER_VALIDATE_INT);
        if ($quantity === false || $quantity < 1) {
            throw new InvalidArgumentException('Số lượng phải lớn hơn 0.');
        }

        $stmt = $this->conn->prepare("
            SELECT id
            FROM carts
            WHERE user_id = :user_id
            LIMIT 1
        ");
        $stmt->execute(['user_id' => $userId]);
        $cartId = $stmt->fetchColumn();

        if (!$cartId) {
            $stmt = $this->conn->prepare("
                INSERT INTO carts (user_id, update_at)
                VALUES (:user_id, NOW())
            ");
            $stmt->execute(['user_id' => $userId]);

            $cartId = $this->conn->lastInsertId();
        }

        // Kiểm tra giỏ đã có sản phẩm cùng size chưa
        $stmt = $this->conn->prepare("
            SELECT id, quantity
            FROM cart_item
            WHERE cart_id = :cart_id
            AND product_id = :product_id
            AND size = :size
            LIMIT 1
        ");
        $stmt->execute([
            'cart_id' => $cartId,
            'product_id' => $productId,
            'size' => $size,
        ]);
        $cartItem = $stmt->fetch();

        if ($cartItem) {
            $stmt = $this->conn->prepare("
                UPDATE cart_item
                SET quantity = quantity + :quantity
                WHERE id = :id AND cart_id = :cart_id
            ");
            $stmt->execute([
                'quantity' => $quantity,
                'id' => $cartItem['id'],
                'cart_id' => $cartId,
            ]);
        } else {
            $stmt = $this->conn->prepare("
                INSERT INTO cart_item (cart_id, product_id, size, quantity, created_at)
                VALUES (:cart_id, :product_id, :size, :quantity, NOW())
            ");
            $stmt->execute([
                'cart_id' => $cartId,
                'product_id' => $productId,
                'size' => $size,
                'quantity' => $quantity,
            ]);
        }

        // Cập nhật thời gian giỏ hàng vừa thay đổi
        $stmt = $this->conn->prepare("
            UPDATE carts
            SET update_at = NOW()
            WHERE id = :cart_id
        ");
        $stmt->execute(['cart_id' => $cartId]);
    }

    public function updateCartItemQuantity($userId, $cartItemId, $quantity)
    {
        $quantity = filter_var($quantity, FILTER_VALIDATE_INT);
        if ($quantity === false) {
            throw new InvalidArgumentException('Số lượng không hợp lệ.');
        }

        $stmt = $this->conn->prepare("
            SELECT cart_item.id, cart_item.cart_id
            FROM cart_item
            INNER JOIN carts ON carts.id = cart_item.cart_id
            WHERE cart_item.id = :cart_item_id
              AND carts.user_id = :user_id
            LIMIT 1
        ");
        $stmt->execute([
            'cart_item_id' => $cartItemId,
            'user_id' => $userId,
        ]);
        $cartItem = $stmt->fetch();

        if (!$cartItem) {
            return false;
        }

        if ($quantity < 1) {
            $stmt = $this->conn->prepare("
                DELETE FROM cart_item
                WHERE id = :cart_item_id AND cart_id = :cart_id
            ");
            $stmt->execute([
                'cart_item_id' => $cartItemId,
                'cart_id' => $cartItem['cart_id'],
            ]);
        } else {
            $stmt = $this->conn->prepare("
                UPDATE cart_item
                SET quantity = :quantity
                WHERE id = :cart_item_id AND cart_id = :cart_id
            ");
            $stmt->execute([
                'quantity' => $quantity,
                'cart_item_id' => $cartItemId,
                'cart_id' => $cartItem['cart_id'],
            ]);
        }

        $stmt = $this->conn->prepare("
            UPDATE carts
            SET update_at = NOW()
            WHERE id = :cart_id
        ");
        $stmt->execute(['cart_id' => $cartItem['cart_id']]);

        return true;
    }
}
