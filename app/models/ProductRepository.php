<?php
require_once '../app/config/db.php';

class ProductRepository {
    private PDO $pdo;

    public function __construct() {
        $this->pdo = DB::connect();
    }

    public function all($search = '') {
        $sql = "SELECT * FROM products WHERE name LIKE :s OR sku LIKE :s";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['s' => "%$search%"]);
        return $stmt->fetchAll();
    }

    public function find($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([(int)$id]);
        return $stmt->fetch();
    }

    public function create($data) {
        $stmt = $this->pdo->prepare(
            "INSERT INTO products(name, sku, price, stock) VALUES (?, ?, ?, ?)"
        );
        return $stmt->execute($data);
    }

    public function update($id, $data) {
        $stmt = $this->pdo->prepare(
            "UPDATE products SET name=?, sku=?, price=?, stock=? WHERE id=?"
        );
        return $stmt->execute([...$data, (int)$id]);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM products WHERE id=?");
        return $stmt->execute([(int)$id]);
    }
}
