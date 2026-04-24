<?php
// File: config.php
session_start();

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'bongsu_signature');

// Autoload classes
spl_autoload_register(function ($class_name) {
    include 'classes/' . $class_name . '.php';
});

// Database connection
try {
    $db = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME, DB_USER, DB_PASS);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Base class for common functionality
class Base {
    protected $db;
    
    public function __construct($db) {
        $this->db = $db;
    }
    
    public function redirect($url) {
        header("Location: $url");
        exit();
    }
    
    protected function sanitize($data) {
        return htmlspecialchars(strip_tags(trim($data)));
    }
    
    protected function generateOrderNumber() {
        return 'BONGSU' . date('YmdHis') . mt_rand(100, 999);
    }
}

// User class
class User extends Base {
    public function register($name, $email, $phone, $password) {
        try {
            $name = $this->sanitize($name);
            $email = $this->sanitize($email);
            $phone = $this->sanitize($phone);
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $this->db->prepare("INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)");
            return $stmt->execute([$name, $email, $phone, $hashed_password]);
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                return false; // Duplicate email
            }
            throw $e;
        }
    }

    public function login($email, $password) {
        $email = $this->sanitize($email);
        
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            return true;
        }
        return false;
    }

    public function logout() {
        session_destroy();
        header("Location: index.php");
        exit;
    }

    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    public function isAdmin() {
        return isset($_SESSION['role']) && $_SESSION['role'] == 'admin';
    }

    public function getUserById($id) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateProfile($user_id, $name, $phone) {
        $stmt = $this->db->prepare("UPDATE users SET name = ?, phone = ? WHERE id = ?");
        return $stmt->execute([$name, $phone, $user_id]);
    }

    public function changePassword($user_id, $new_password) {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("UPDATE users SET password = ? WHERE id = ?");
        return $stmt->execute([$hashed_password, $user_id]);
    }
}

// Coffee class
class Coffee extends Base {
    public function getAllCategories() {
        $stmt = $this->db->query("SELECT * FROM categories ORDER BY name");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getCoffeesByCategory($category_id) {
        $stmt = $this->db->prepare("SELECT * FROM coffee_menu WHERE category_id = ? AND is_available = 1 ORDER BY name");
        $stmt->execute([$category_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getAllCoffees() {
        $stmt = $this->db->query("
            SELECT cm.*, c.name as category_name 
            FROM coffee_menu cm 
            JOIN categories c ON cm.category_id = c.id 
            ORDER BY cm.created_at DESC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getCoffeeById($id) {
        $stmt = $this->db->prepare("
            SELECT cm.*, c.name as category_name 
            FROM coffee_menu cm 
            JOIN categories c ON cm.category_id = c.id 
            WHERE cm.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function updateStock($coffee_id, $quantity) {
        $stmt = $this->db->prepare("UPDATE coffee_menu SET stock = stock - ? WHERE id = ?");
        return $stmt->execute([$quantity, $coffee_id]);
    }
    
    public function addCoffee($name, $category_id, $price, $description, $image_url, $stock, $caffeine_level, $preparation_time) {
        $stmt = $this->db->prepare("INSERT INTO coffee_menu (name, category_id, price, description, image_url, stock, caffeine_level, preparation_time) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$name, $category_id, $price, $description, $image_url, $stock, $caffeine_level, $preparation_time]);
    }
    
    public function updateCoffee($id, $name, $category_id, $price, $description, $image_url, $stock, $caffeine_level, $preparation_time) {
        $stmt = $this->db->prepare("UPDATE coffee_menu SET name = ?, category_id = ?, price = ?, description = ?, image_url = ?, stock = ?, caffeine_level = ?, preparation_time = ? WHERE id = ?");
        return $stmt->execute([$name, $category_id, $price, $description, $image_url, $stock, $caffeine_level, $preparation_time, $id]);
    }
    
    public function deleteCoffee($id) {
        $stmt = $this->db->prepare("DELETE FROM coffee_menu WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function searchCoffees($search_term) {
        $search_term = "%$search_term%";
        $stmt = $this->db->prepare("
            SELECT cm.*, c.name as category_name 
            FROM coffee_menu cm 
            JOIN categories c ON cm.category_id = c.id 
            WHERE cm.name LIKE ? OR cm.description LIKE ? OR c.name LIKE ?
            ORDER BY cm.name
        ");
        $stmt->execute([$search_term, $search_term, $search_term]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

// Order class
class Order extends Base {
    public function createOrder($order_data, $items) {
    try {
        $this->db->beginTransaction();
        
        // DEBUG: Log sebelum create order
        error_log("=== CREATE ORDER DEBUG ===");
        error_log("Order Data: " . print_r($order_data, true));
        
        // Create order - PASTIKAN STATUS 'pending'
        $order_number = $this->generateOrderNumber();
        $status = 'pending'; // Force status to pending
        
        $stmt = $this->db->prepare("
            INSERT INTO orders (user_id, order_number, total_amount, status, order_type, table_number, notes) 
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        
        $params = [
            $order_data['user_id'],
            $order_number,
            $order_data['total_amount'],
            $status, // Use explicit status
            $order_data['order_type'],
            $order_data['table_number'] ?? null,
            $order_data['notes'] ?? null
        ];
        
        error_log("SQL Params: " . print_r($params, true));
        $stmt->execute($params);
        $order_id = $this->db->lastInsertId();
        
        error_log("Order Created with ID: " . $order_id);
        
        // Create order items and update stock
        foreach ($items as $item) {
            $stmt = $this->db->prepare("
                INSERT INTO order_items (order_id, coffee_id, quantity, size, sugar_level, milk_type, temperature, unit_price, subtotal, special_instructions) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $order_id,
                $item['coffee_id'],
                $item['quantity'],
                $item['size'],
                $item['sugar_level'],
                $item['milk_type'],
                $item['temperature'],
                $item['unit_price'],
                $item['subtotal'],
                $item['special_instructions'] ?? null
            ]);
            
            // Update stock
            $coffee = new Coffee($this->db);
            $coffee->updateStock($item['coffee_id'], $item['quantity']);
        }
        
        $this->db->commit();
        
        // DEBUG: Verify the created order
        $verify_order = $this->getOrderById($order_id);
        error_log("Verified Order Status: " . $verify_order['status']);
        
        return $order_id;
        
    } catch (Exception $e) {
        $this->db->rollBack();
        error_log("Order Creation Error: " . $e->getMessage());
        throw $e;
    }
}
    public function getOrderById($id) {
        $stmt = $this->db->prepare("
            SELECT o.*, u.name as customer_name, u.email as customer_email 
            FROM orders o 
            JOIN users u ON o.user_id = u.id 
            WHERE o.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function getOrderItems($order_id) {
        $stmt = $this->db->prepare("
            SELECT oi.*, cm.name as coffee_name, cm.image_url as coffee_image 
            FROM order_items oi 
            JOIN coffee_menu cm ON oi.coffee_id = cm.id 
            WHERE oi.order_id = ?
        ");
        $stmt->execute([$order_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getUserOrders($user_id) {
        $stmt = $this->db->prepare("
            SELECT o.* 
            FROM orders o 
            WHERE o.user_id = ? 
            ORDER BY o.created_at DESC
        ");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getAllOrders() {
        $stmt = $this->db->query("
            SELECT o.*, u.name as customer_name 
            FROM orders o 
            JOIN users u ON o.user_id = u.id 
            ORDER BY o.created_at DESC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function processPayment($payment_data) {
        $stmt = $this->db->prepare("
            INSERT INTO payments (order_id, amount, payment_method, payment_status, transaction_id) 
            VALUES (?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $payment_data['order_id'],
            $payment_data['amount'],
            $payment_data['payment_method'],
            $payment_data['payment_status'],
            $payment_data['transaction_id'] ?? null
        ]);
    }
    
    public function completePayment($order_id) {
        $stmt = $this->db->prepare("
            UPDATE payments SET payment_status = 'paid', paid_at = NOW() 
            WHERE order_id = ?
        ");
        return $stmt->execute([$order_id]);
    }
    
    public function updateOrderStatus($order_id, $status) {
        $stmt = $this->db->prepare("UPDATE orders SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $order_id]);
    }
    
    public function getSalesReport($start_date, $end_date) {
        $stmt = $this->db->prepare("
            SELECT 
                DATE(created_at) as date,
                COUNT(*) as order_count,
                SUM(total_amount) as total_revenue,
                AVG(total_amount) as avg_order_value
            FROM orders 
            WHERE DATE(created_at) BETWEEN ? AND ?
            GROUP BY DATE(created_at)
            ORDER BY date
        ");
        $stmt->execute([$start_date, $end_date]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getProductPerformance($start_date, $end_date) {
        $stmt = $this->db->prepare("
            SELECT 
                cm.name as product_name,
                c.name as category_name,
                SUM(oi.quantity) as total_quantity,
                SUM(oi.subtotal) as total_revenue,
                COUNT(DISTINCT oi.order_id) as order_count
            FROM order_items oi
            JOIN coffee_menu cm ON oi.coffee_id = cm.id
            JOIN categories c ON cm.category_id = c.id
            JOIN orders o ON oi.order_id = o.id
            WHERE DATE(o.created_at) BETWEEN ? AND ?
            GROUP BY cm.id
            ORDER BY total_revenue DESC
        ");
        $stmt->execute([$start_date, $end_date]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCustomerAnalysis($start_date, $end_date) {
        $stmt = $this->db->prepare("
            SELECT 
                u.name as customer_name,
                u.email,
                COUNT(o.id) as order_count,
                SUM(o.total_amount) as total_spent,
                AVG(o.total_amount) as avg_order_value,
                MAX(o.created_at) as last_order_date
            FROM orders o
            JOIN users u ON o.user_id = u.id
            WHERE DATE(o.created_at) BETWEEN ? AND ?
            GROUP BY u.id
            ORDER BY total_spent DESC
        ");
        $stmt->execute([$start_date, $end_date]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getLatestActiveOrderByUser($user_id) {
        $stmt = $this->db->prepare("
            SELECT * FROM orders 
            WHERE user_id = ? AND status IN ('pending', 'processing', 'ready') 
            ORDER BY created_at DESC LIMIT 1
        ");
        $stmt->execute([$user_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function getLatestOrderByUser($user_id) {
        $stmt = $this->db->prepare("
            SELECT * FROM orders 
            WHERE user_id = ? 
            ORDER BY created_at DESC LIMIT 1
        ");
        $stmt->execute([$user_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getActiveOrders() {
        $stmt = $this->db->query("
            SELECT o.*, u.name as customer_name 
            FROM orders o 
            JOIN users u ON o.user_id = u.id 
            WHERE o.status IN ('pending', 'processing', 'ready')
            ORDER BY o.created_at DESC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getOrdersByStatus($status) {
        $stmt = $this->db->prepare("
            SELECT o.*, u.name as customer_name 
            FROM orders o 
            JOIN users u ON o.user_id = u.id 
            WHERE o.status = ?
            ORDER BY o.created_at DESC
        ");
        $stmt->execute([$status]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function progressOrderStatus($order_id) {
        $order = $this->getOrderById($order_id);
        if (!$order) return false;

        $current_status = $order['status'];
        $next_status = '';

        switch ($current_status) {
            case 'pending':
                $next_status = 'processing';
                break;
            case 'processing':
                $next_status = 'ready';
                break;
            case 'ready':
                $next_status = 'completed';
                break;
            default:
                return false;
        }

        return $this->updateOrderStatus($order_id, $next_status);
    }

    public function cancelOrder($order_id) {
        return $this->updateOrderStatus($order_id, 'cancelled');
    }
}

// Promo Class
class Promo extends Base {
    public function getAllPromos() {
        $stmt = $this->db->query("SELECT * FROM promos WHERE is_active = 1 ORDER BY created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getPromoByCode($promo_code) {
        $stmt = $this->db->prepare("SELECT * FROM promos WHERE promo_code = ? AND is_active = 1 AND start_date <= NOW() AND end_date >= NOW()");
        $stmt->execute([$promo_code]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function claimPromo($user_id, $promo_id) {
        try {
            $stmt = $this->db->prepare("INSERT INTO promo_claims (user_id, promo_id) VALUES (?, ?)");
            return $stmt->execute([$user_id, $promo_id]);
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                return false; // Already claimed
            }
            throw $e;
        }
    }
    
    public function hasClaimedPromo($user_id, $promo_id) {
        $stmt = $this->db->prepare("SELECT * FROM promo_claims WHERE user_id = ? AND promo_id = ?");
        $stmt->execute([$user_id, $promo_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) !== false;
    }

    public function getAvailablePromosForUser($user_id) {
        $stmt = $this->db->prepare("
            SELECT p.* 
            FROM promos p 
            WHERE p.is_active = 1 
            AND p.start_date <= NOW() 
            AND p.end_date >= NOW()
            AND (p.usage_limit IS NULL OR p.used_count < p.usage_limit)
            AND NOT EXISTS (
                SELECT 1 FROM promo_claims pc 
                WHERE pc.promo_id = p.id AND pc.user_id = ?
            )
            ORDER BY p.discount_value DESC
        ");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function applyPromo($promo_code, $total_amount) {
        $promo = $this->getPromoByCode($promo_code);
        if (!$promo) {
            return ['success' => false, 'message' => 'Invalid promo code'];
        }

        if ($total_amount < $promo['min_purchase']) {
            return ['success' => false, 'message' => 'Minimum purchase not met'];
        }

        $discount = 0;
        if ($promo['discount_type'] == 'percentage') {
            $discount = $total_amount * ($promo['discount_value'] / 100);
            if ($promo['max_discount'] && $discount > $promo['max_discount']) {
                $discount = $promo['max_discount'];
            }
        } else {
            $discount = $promo['discount_value'];
        }

        $final_amount = $total_amount - $discount;

        return [
            'success' => true,
            'discount' => $discount,
            'final_amount' => $final_amount,
            'promo' => $promo
        ];
    }
}

// Category Class
class Category extends Base {
    public function getAllCategoriesWithCount() {
        $stmt = $this->db->query("
            SELECT c.*, COUNT(cm.id) as coffee_count 
            FROM categories c 
            LEFT JOIN coffee_menu cm ON c.id = cm.category_id 
            GROUP BY c.id 
            ORDER BY c.name
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function addCategory($name, $description, $image_url) {
        $stmt = $this->db->prepare("INSERT INTO categories (name, description, image_url) VALUES (?, ?, ?)");
        return $stmt->execute([$name, $description, $image_url]);
    }
    
    public function updateCategory($id, $name, $description, $image_url) {
        $stmt = $this->db->prepare("UPDATE categories SET name = ?, description = ?, image_url = ? WHERE id = ?");
        return $stmt->execute([$name, $description, $image_url, $id]);
    }
    
    public function deleteCategory($id) {
        // Check if category has coffees
        $stmt = $this->db->prepare("SELECT COUNT(*) as coffee_count FROM coffee_menu WHERE category_id = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result['coffee_count'] > 0) {
            return false; // Cannot delete category with coffees
        }
        
        $stmt = $this->db->prepare("DELETE FROM categories WHERE id = ?");
        return $stmt->execute([$id]);
    }
}

// Settings Class
class Settings extends Base {
    public function getSettings() {
        $stmt = $this->db->query("SELECT * FROM coffee_shop_settings WHERE id = 1");
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function updateSettings($shop_name, $contact_email, $contact_phone, $address, $opening_time, $closing_time) {
        $stmt = $this->db->prepare("
            UPDATE coffee_shop_settings 
            SET shop_name = ?, contact_email = ?, contact_phone = ?, address = ?, opening_time = ?, closing_time = ? 
            WHERE id = 1
        ");
        return $stmt->execute([$shop_name, $contact_email, $contact_phone, $address, $opening_time, $closing_time]);
    }
}

// Notification Class
class Notification extends Base {
    public function createNotification($user_id, $title, $message, $type = 'info') {
        $stmt = $this->db->prepare("
            INSERT INTO notifications (user_id, title, message, type, is_read) 
            VALUES (?, ?, ?, ?, 0)
        ");
        return $stmt->execute([$user_id, $title, $message, $type]);
    }
    
    public function getUserNotifications($user_id, $limit = 10) {
        $stmt = $this->db->prepare("
            SELECT * FROM notifications 
            WHERE user_id = ? 
            ORDER BY created_at DESC 
            LIMIT ?
        ");
        $stmt->execute([$user_id, $limit]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function markAsRead($notification_id) {
        $stmt = $this->db->prepare("UPDATE notifications SET is_read = 1 WHERE id = ?");
        return $stmt->execute([$notification_id]);
    }
    
    public function getUnreadCount($user_id) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND is_read = 0");
        $stmt->execute([$user_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'];
    }
}

// Analytics Class
class Analytics extends Base {
    public function getDashboardStats() {
        $stats = [];
        
        // Total orders today
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM orders WHERE DATE(created_at) = CURDATE()");
        $stats['orders_today'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
        // Total revenue today
        $stmt = $this->db->query("SELECT COALESCE(SUM(total_amount), 0) as total FROM orders WHERE DATE(created_at) = CURDATE() AND status != 'cancelled'");
        $stats['revenue_today'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Total customers
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM users WHERE role = 'customer'");
        $stats['total_customers'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
        // Low stock items
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM coffee_menu WHERE stock < 10 AND is_available = 1");
        $stats['low_stock'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
        return $stats;
    }
    
    public function getPopularProducts($limit = 5) {
        $stmt = $this->db->prepare("
            SELECT cm.name, SUM(oi.quantity) as total_sold
            FROM order_items oi
            JOIN coffee_menu cm ON oi.coffee_id = cm.id
            JOIN orders o ON oi.order_id = o.id
            WHERE o.status != 'cancelled'
            GROUP BY cm.id
            ORDER BY total_sold DESC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

// Initialize main classes
$user_class = new User($db);
$coffee_class = new Coffee($db);
$order_class = new Order($db);
$promo_class = new Promo($db);
$category_class = new Category($db);
$settings_class = new Settings($db);
$notification_class = new Notification($db);
$analytics_class = new Analytics($db);
?>