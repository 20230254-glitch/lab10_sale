<?php
require_once '../app/config/db.php';

class CustomerRepository {
    private PDO $pdo;

    public function __construct() {
        $this->pdo = DB::connect();
    }

    public function all() {
        return $this->pdo->query("SELECT * FROM customers ORDER BY id DESC")->fetchAll();
    }

    public function find($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM customers WHERE id = ?");
        $stmt->execute([(int)$id]);
        return $stmt->fetch();
    }

    public function create($data) {
        $stmt = $this->pdo->prepare(
            "INSERT INTO customers(full_name, email, phone) VALUES (?, ?, ?)"
        );
        return $stmt->execute($data);
    }

    public function update($id, $data) {
        $stmt = $this->pdo->prepare(
            "UPDATE customers SET full_name=?, email=?, phone=? WHERE id=?"
        );
        return $stmt->execute([...$data, (int)$id]);
    }
}
