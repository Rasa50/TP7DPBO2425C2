<?php
require_once __DIR__ . '/../config/db.php';

class Asset {
    private $conn;
    private $table = "assets";

    public function __construct() {
        $this->conn = (new Database())->conn;
    }

    public function readAll() {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} ORDER BY asset_id DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function read($asset_id) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE asset_id = :id LIMIT 1");
        $stmt->execute([':id'=>$asset_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($asset_name, $asset_type, $current_price) {
        $stmt = $this->conn->prepare("INSERT INTO {$this->table} (asset_name, asset_type, current_price) VALUES (:asset_name, :asset_type, :current_price)");
        return $stmt->execute([':asset_name'=>$asset_name, ':asset_type'=>$asset_type, ':current_price'=>$current_price]);
    }

    public function update($asset_id, $asset_name, $asset_type, $current_price) {
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET asset_name=:asset_name, asset_type=:asset_type, current_price=:current_price WHERE asset_id=:id");
        return $stmt->execute([':asset_name'=>$asset_name, ':asset_type'=>$asset_type, ':current_price'=>$current_price, ':id'=>$asset_id]);
    }

    public function delete($asset_id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE asset_id = :id");
        return $stmt->execute([':id'=>$asset_id]);
    }
}
?>
