<?php
require_once '../app/config/db.php';

class OrderRepository {
    private PDO $pdo;

    public function __construct() {
        $this->pdo = DB::connect();
    }

    public function all() {
        $sql = "
            SELECT o.id, o.order_date, o.total, c.full_name
            FROM orders o
            JOIN customers c ON o.customer_id = c.id
            ORDER BY o.id DESC
        ";
        return $this->pdo->query($sql)->fetchAll();
    }

    public function getCustomers() {
        return $this->pdo->query("SELECT * FROM customers")->fetchAll();
    }

    public function getProducts() {
        return $this->pdo->query("SELECT * FROM products WHERE stock > 0")->fetchAll();
    }

    public function find($id) {
        $stmt = $this->pdo->prepare("
            SELECT o.*, c.full_name
            FROM orders o
            JOIN customers c ON o.customer_id = c.id
            WHERE o.id = ?
        ");
        $stmt->execute([(int)$id]);
        return $stmt->fetch();
    }

    public function items($orderId) {
        $stmt = $this->pdo->prepare("
            SELECT oi.*, p.name
            FROM order_items oi
            JOIN products p ON oi.product_id = p.id
            WHERE oi.order_id = ?
        ");
        $stmt->execute([(int)$orderId]);
        return $stmt->fetchAll();
    }

    public function create($customerId, $items) {
        try {
            $this->pdo->beginTransaction();

            // 1. Tạo order rỗng
            $stmt = $this->pdo->prepare(
                "INSERT INTO orders(customer_id, order_date, total)
                 VALUES (?, CURDATE(), 0)"
            );
            $stmt->execute([(int)$customerId]);
            $orderId = $this->pdo->lastInsertId();

            $total = 0;

            foreach ($items as $productId => $qty) {
                $qty = (int)$qty;
                if ($qty <= 0) continue;

                // 2. Lấy giá + tồn kho
                $stmt = $this->pdo->prepare(
                    "SELECT price, stock FROM products WHERE id = ? FOR UPDATE"
                );
                $stmt->execute([(int)$productId]);
                $product = $stmt->fetch();

                if (!$product || $product['stock'] < $qty) {
                    throw new Exception("Stock not enough");
                }

                $price = $product['price'];
                $total += $qty * $price;

                // 3. Lưu order_items
                $stmt = $this->pdo->prepare(
                    "INSERT INTO order_items(order_id, product_id, qty, price)
                     VALUES (?, ?, ?, ?)"
                );
                $stmt->execute([$orderId, $productId, $qty, $price]);

                // 4. Trừ kho
                $stmt = $this->pdo->prepare(
                    "UPDATE products SET stock = stock - ? WHERE id = ?"
                );
                $stmt->execute([$qty, $productId]);
            }

            // 5. Update total
            $stmt = $this->pdo->prepare(
                "UPDATE orders SET total = ? WHERE id = ?"
            );
            $stmt->execute([$total, $orderId]);

            $this->pdo->commit();
            return $orderId;

        } catch (Exception $e) {
            $this->pdo->rollBack();
            error_log($e->getMessage());
            return false;
        }
    }
}
