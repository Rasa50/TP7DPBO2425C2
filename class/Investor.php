<?php
require_once __DIR__ . '/../config/db.php';

class Investor {
    private $conn;
    private $table = "investors";

    public function __construct() {
        $this->conn = (new Database())->conn;
    }

    // Read all
    public function readAll() {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} ORDER BY investor_id DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Read single
    public function read($investor_id) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE investor_id = :id LIMIT 1");
        $stmt->execute([':id' => $investor_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Create
    public function create($name, $email, $join_date) {
        $stmt = $this->conn->prepare("INSERT INTO {$this->table} (name, email, join_date) VALUES (:name, :email, :join_date)");
        return $stmt->execute([':name'=>$name, ':email'=>$email, ':join_date'=>$join_date]);
    }

    // Update
    public function update($investor_id, $name, $email, $join_date) {
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET name=:name, email=:email, join_date=:join_date WHERE investor_id=:id");
        return $stmt->execute([':name'=>$name, ':email'=>$email, ':join_date'=>$join_date, ':id'=>$investor_id]);
    }

    // Delete
    public function delete($investor_id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE investor_id = :id");
        return $stmt->execute([':id'=>$investor_id]);
    }
}
?>
